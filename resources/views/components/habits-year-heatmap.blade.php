@props(['heatmap', 'availableYears', 'selectedYear', 'habits', 'selectedDate' => null])

<div class="flex flex-col gap-4 rounded-2xl border-2 border-app-orange-light p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm font-medium text-slate-700">
            <span class="font-bold text-slate-950">{{ $heatmap['totalCompletions'] }}</span>
            {{ $heatmap['totalCompletions'] === 1 ? 'conclusão registrada' : 'conclusões registradas' }} em
            {{ $selectedYear }}
        </p>

        <form method="GET" action="{{ route('habits.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="tab" value="year">
            <label for="heatmap-year-select" class="text-sm font-medium text-slate-700">
                Ano:
            </label>
            <select id="heatmap-year-select" name="year" onchange="this.form.submit()"
                class="rounded-lg border-2 border-app-orange-light bg-white px-3 py-1.5 text-sm font-semibold text-slate-950 focus:border-app-orange-dark focus:outline-none cursor-pointer">
                @foreach ($availableYears as $yearOption)
                    <option value="{{ $yearOption }}" @selected($yearOption === $selectedYear)>
                        {{ $yearOption }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="overflow-x-auto pb-2">
        <div class="inline-flex flex-col gap-1.5">
            {{-- Month labels aligned to week columns --}}
            <div class="flex gap-1 pl-8 text-xs font-medium text-slate-500">
                @foreach ($heatmap['weeks'] as $weekIndex => $week)
                    <div class="w-3.5 shrink-0 overflow-visible whitespace-nowrap">
                        {{ $heatmap['monthLabels'][$weekIndex] ?? '' }}
                    </div>
                @endforeach
            </div>

            <div class="flex gap-2">
                {{-- Day-of-week labels --}}
                <div class="grid grid-rows-7 gap-1 text-xs font-medium text-slate-500 w-6 shrink-0">
                    <span class="h-3.5 leading-3.5"></span>
                    <span class="h-3.5 leading-3.5">Seg</span>
                    <span class="h-3.5 leading-3.5"></span>
                    <span class="h-3.5 leading-3.5">Qua</span>
                    <span class="h-3.5 leading-3.5"></span>
                    <span class="h-3.5 leading-3.5">Sex</span>
                    <span class="h-3.5 leading-3.5"></span>
                </div>

                {{-- Weeks grid --}}
                <div class="flex gap-1" role="grid"
                    aria-label="Mapa anual de hábitos concluídos em {{ $selectedYear }}">
                    @foreach ($heatmap['weeks'] as $week)
                        <div class="grid grid-rows-7 gap-1">
                            @foreach ($week as $day)
                                @if ($day['inYear'])
                                    @php
                                        $tooltip =
                                            $day['count'] === 0
                                                ? "{$day['formattedDate']}: Nenhum hábito concluído"
                                                : ($day['count'] === 1
                                                    ? "{$day['formattedDate']}: 1 hábito concluído"
                                                    : "{$day['formattedDate']}: {$day['count']} hábitos concluídos");
                                        if ($day['isToday']) {
                                            $tooltip .= ' (Hoje)';
                                        }
                                    @endphp
                                    @if ($day['isPast'])
                                        <a href="{{ route('habits.index', ['tab' => 'year', 'year' => $selectedYear, 'date' => $day['date']]) }}"
                                            @class([
                                                'block w-3.5 h-3.5 rounded-xs transition-transform hover:scale-125 cursor-pointer',
                                                $day['colorClass'],
                                                'ring-2 ring-app-orange-dark' => $selectedDate === $day['date'],
                                            ])
                                            title="{{ $tooltip }} (Clique para alterar)"
                                            aria-label="{{ $tooltip }} (Clique para alterar)"
                                            data-habit-day="{{ $day['date'] }}" data-count="{{ $day['count'] }}"></a>
                                    @else
                                        <div @class([
                                            'w-3.5 h-3.5 rounded-xs transition-transform hover:scale-125',
                                            $day['colorClass'],
                                            'ring-2 ring-inset ring-slate-950' => $day['isToday'],
                                        ]) title="{{ $tooltip }}"
                                            data-count="{{ $day['count'] }}"
                                            @if ($day['isToday']) data-today="true" @endif>
                                        </div>
                                    @endif
                                @else
                                    <div class="w-3.5 h-3.5 opacity-0 pointer-events-none" aria-hidden="true"></div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-4 text-xs text-slate-600">
        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded-xs ring-2 ring-inset ring-slate-950 inline-block"></span>
            <span>Data de Hoje</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded-xs bg-slate-200 inline-block"></span>
            <span>Nenhum</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded-xs bg-app-orange-light inline-block"></span>
            <span>Parcial</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded-xs bg-green-500 inline-block"></span>
            <span>Completo</span>
        </div>
    </div>

    @if ($selectedDate)
        <div id="selected-day-habits" class="flex flex-col gap-3 border-t-2 border-slate-100 pt-4">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-lg font-bold text-slate-950">
                    Hábitos em {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                </h3>
                <a href="{{ route('habits.index', ['tab' => 'year', 'year' => $selectedYear]) }}"
                    class="rounded-lg border-2 border-app-orange-light px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-app-orange-light hover:text-slate-950 transition-all">
                    Fechar
                </a>
            </div>

            <x-habit-list :habits="$habits" :date="$selectedDate" tab="year" :year="$selectedYear" :is-past-date="true" />
        </div>
    @endif
</div>
