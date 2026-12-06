<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HabitController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $user = Auth::user();

        $habits = $user->habits()
            ->with('habitLogs')
            ->get();

        $activeTab = in_array($request->query('tab'), ['today', 'year'], true)
            ? $request->query('tab')
            : 'today';

        $currentYear = Carbon::today()->year;

        $availableYears = HabitLog::query()
            ->where('user_id', $user->id)
            ->select('completed_at')
            ->distinct()
            ->pluck('completed_at')
            ->map(fn (string $date): int => Carbon::parse($date)->year)
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();

        $requestedYear = (int) $request->query('year', $currentYear);
        $selectedYear = $availableYears->contains($requestedYear) ? $requestedYear : $currentYear;

        $selectedDate = null;
        $requestedDate = $request->query('date');
        if (is_string($requestedDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate) === 1) {
            $parsedDate = CarbonImmutable::createFromFormat('Y-m-d', $requestedDate);
            if ($parsedDate !== false && $parsedDate->year === $selectedYear && $parsedDate->lt(Carbon::today())) {
                $selectedDate = $parsedDate->toDateString();
            }
        }

        $heatmap = $this->buildYearHeatmap($user->id, $selectedYear, $habits->count());

        return view('dashboard', compact(
            'habits',
            'activeTab',
            'availableYears',
            'selectedYear',
            'selectedDate',
            'heatmap',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request)
    {
        $validatedDatas = $request->validated();

        Auth::user()->habits()->create($validatedDatas);

        $habitName = $validatedDatas['name'];

        return redirect()
            ->route('habits.index')
            ->with('success', "Hábito \"$habitName\" criado com sucesso!");

    }

    /**
     * Display the specified resource.
     */
    public function show(Habit $habit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        $this->authorize('update', $habit);

        return view('habits.edit', compact('habit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HabitRequest $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $habit->update($request->all());

        return redirect()
            ->route('habits.index')
            ->with('success', "Hábito \"{$habit->name}\" foi atualizado com sucesso!");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit)
    {
        $this->authorize('delete', $habit);

        $habit->delete($habit->id);

        return redirect()
            ->route('habits.index')
            ->with('success', "Hábito \"{$habit->name}\" foi deletado com sucesso!");

    }

    public function toggle(Request $request, Habit $habit)
    {
        $this->authorize('toggle', $habit);

        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'before:today'],
            'tab' => ['nullable', 'in:today,year'],
            'year' => ['nullable', 'integer'],
        ]);

        $targetDate = $validated['date'] ?? Carbon::today()->toDateString();

        $log = HabitLog::query()
            ->where('habit_id', $habit->id)
            ->where('completed_at', $targetDate)
            ->first();

        if ($log) {
            $log->delete($log->id);
            $message = "Hábito \"{$habit->name}\" foi desmarcado.";
        } else {
            HabitLog::create([
                'user_id' => Auth::user()->id,
                'habit_id' => $habit->id,
                'completed_at' => $targetDate,
            ]);

            $message = "Hábito \"{$habit->name}\" foi marcado.";
        }

        $redirectParams = array_filter([
            'tab' => $validated['tab'] ?? null,
            'year' => $validated['year'] ?? null,
            'date' => $validated['date'] ?? null,
        ], fn (mixed $value): bool => $value !== null);

        return redirect()
            ->route('habits.index', $redirectParams)
            ->with('success', $message);
    }

    /**
     * Build the GitHub-style annual heatmap grid for the given user and year.
     *
     * @return array{
     *     weeks: array<int, array<int, array{date: string, formattedDate: string, count: int, colorClass: string, inYear: bool, isToday: bool, isPast: bool}>>,
     *     monthLabels: array<int, string>,
     *     totalCompletions: int,
     * }
     */
    private function buildYearHeatmap(int $userId, int $year, int $totalHabits): array
    {
        $startOfYear = CarbonImmutable::create($year, 1, 1);
        $endOfYear = CarbonImmutable::create($year, 12, 31);

        $logsByDate = HabitLog::query()
            ->where('user_id', $userId)
            ->whereBetween('completed_at', [$startOfYear->toDateString(), $endOfYear->toDateString()])
            ->selectRaw('completed_at, COUNT(*) as total')
            ->groupBy('completed_at')
            ->pluck('total', 'completed_at');

        $monthNames = [
            1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez',
        ];

        $today = CarbonImmutable::today();
        $gridStart = $startOfYear->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $endOfYear->endOfWeek(Carbon::SATURDAY);

        $weeks = [];
        $monthLabels = [];
        $cursor = $gridStart;
        $weekIndex = 0;

        while ($cursor->lessThanOrEqualTo($gridEnd)) {
            $days = [];

            for ($dayOfWeek = 0; $dayOfWeek < 7; $dayOfWeek++) {
                $inYear = $cursor->year === $year;
                $dateKey = $cursor->toDateString();
                $count = $inYear ? (int) ($logsByDate[$dateKey] ?? 0) : 0;

                if ($inYear && $cursor->day === 1) {
                    $monthLabels[$weekIndex] = $monthNames[$cursor->month];
                }

                if ($count <= 0) {
                    $colorClass = 'bg-slate-200';
                } elseif ($totalHabits > 0 && $count < $totalHabits) {
                    $colorClass = 'bg-app-orange-light';
                } else {
                    $colorClass = 'bg-green-500';
                }

                $days[] = [
                    'date' => $dateKey,
                    'formattedDate' => $cursor->format('d/m/Y'),
                    'count' => $count,
                    'colorClass' => $colorClass,
                    'inYear' => $inYear,
                    'isToday' => $cursor->isSameDay($today),
                    'isPast' => $inYear && $cursor->lt($today),
                ];

                $cursor = $cursor->addDay();
            }

            $weeks[] = $days;
            $weekIndex++;
        }

        return [
            'weeks' => $weeks,
            'monthLabels' => $monthLabels,
            'totalCompletions' => (int) $logsByDate->sum(),
        ];
    }
}
