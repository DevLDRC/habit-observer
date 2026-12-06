@props([
    'habits',
    'date' => null,
    'tab' => 'today',
    'year' => null,
    'isPastDate' => false,
])

@php
    $targetDate = $date ?? \Carbon\Carbon::today()->toDateString();
@endphp

<div class="flex flex-col gap-2">
    @forelse ($habits as $habit)
        @php
            $isCompleted = $habit->wasCompletedOn($targetDate);
        @endphp
        <div
            class="flex flex-col sm:flex-row items-center justify-between p-3 border-2 rounded-2xl border-app-orange-light hover:-translate-x-2 hover:bg-app-orange-light hover:border-app-orange-dark transition-all">
            <div class="flex flex-col sm:flex-row items-center gap-2">
                <form class="w-full sm:w-12 h-auto" action="{{ route('habits.toggle', $habit->id) }}" method="POST"
                    id="form-{{ $tab }}-{{ $habit->id }}">
                    @csrf
                    @if ($isPastDate)
                        <input type="hidden" name="date" value="{{ $targetDate }}">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        @if ($year)
                            <input type="hidden" name="year" value="{{ $year }}">
                        @endif
                    @endif
                    <button type="submit"
                        class="w-full h-full border-4 border-transparent text-white p-2 rounded-lg cursor-pointer transition-all {{ $isCompleted ? 'bg-green-500 hover:border-yellow-600' : 'bg-yellow-600 hover:border-green-500' }}">
                        @if ($isCompleted)
                            <x-icons.check />
                        @else
                            <x-icons.hourglass />
                        @endif
                    </button>
                </form>
                <div>
                    <p>{{ $habit->name }} - {{ $habit->created_at->format('d/m/Y') }}</p>
                    <p>Quantidade de alterações: {{ $habit->habitLogs->count() }}</p>
                </div>
            </div>
            <div class="w-full sm:w-auto flex gap-4">
                <a href="{{ route('habits.edit', $habit) }}"
                    class="w-full flex justify-center bg-yellow-600 hover:bg-yellow-900 p-2 text-white rounded-lg cursor-pointer transition-all">
                    <x-icons.edit />
                </a>
                <form class="w-full sm:w-auto" action="{{ route('habits.destroy', $habit) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="w-full flex justify-center sm:w-auto bg-red-500 hover:bg-red-800 p-2 text-white rounded-lg cursor-pointer transition-all">
                        <x-icons.trash />
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div>
            <h2>Você ainda não possui hábitos cadastrados.</h2>
            <p>Cadastre um novo hábito agora</p>
            <a href="{{ route('habits.create') }}"
                class="mt-2 flex items-center justify-center rounded-lg bg-app-orange-light px-4 py-3 text-sm font-semibold text-black transition hover:bg-app-orange-dark">
                Cadastrar Hábito
            </a>
        </div>
    @endforelse
</div>
