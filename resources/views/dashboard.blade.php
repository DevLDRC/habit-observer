<x-layout>
    <main class="py-10">
        {{-- @dd($habits) --}}
        <h1 class="text-center text-4xl">
            Dashboard
        </h1>
        @auth
            <div>
                <p class="text-center text-2xl">
                    Bem vindo(a) <span class="font-bold">{{ auth()->user()->name }}</span>!
                </p>
            </div>
        @endauth

        <hr class="my-10" />

        <div class="flex w-full justify-center items-center">
            <a href="{{ route('habits.create') }}"
                class="flex items-center justify-center w-3/4 rounded-lg bg-[hsl(34,100%,80%)] px-4 py-3 text-sm font-semibold text-black transition-all hover:bg-[#ffc880] hover:scale-102 cursor-pointer">
                Criar um novo hábito
            </a>
        </div>

        <hr class="my-10" />

        <div class="flex flex-col w-full justify-center items-center gap-2">

            @session('success')
                <p class="w-3/4 bg-green-100 border-2 border-green-400 text-green-700 p-3 mb-4 rounded-2xl">
                    {{ session('success') }}
                </p>
            @endsession

            <div class="flex flex-col gap-4 bg-white w-3/4 p-10 rounded-2xl shadow-lg hover:shadow-xl transition-all">
                <h2 class="text-2xl font-bold">Meus Habitos</h2>
                <div class="flex flex-col gap-2">
                    @forelse ($habits as $habit)
                        @php
                            $wasCompletedToday = $habit->habitLogs
                                ->where('user_id', auth()->id())
                                ->where('completed_at', \Carbon\Carbon::today()->toDateString())
                                ->isNotEmpty();
                        @endphp
                        <div
                            class="flex items-center justify-between p-3 border-2 rounded-2xl border-[#ffc880] hover:-translate-x-2 hover:bg-[hsl(34,100%,80%)] hover:border-[hsl(34,100%,80%)] transition-all">
                            <div class="flex items-center gap-2">
                                <form
                                    class="w-7 h-7"
                                    action="{{ route('habits.toggle', $habit->id) }}"
                                    method="POST"
                                    id="form-{{ $habit->id }}"
                                >
                                    @csrf


                                    <input
                                        type="checkbox"
                                        class="w-full h-full {{ $habit->is_completed ? 'checked' : '' }}"
                                        {{ $wasCompletedToday ? 'checked' : '' }}
                                        onchange="document.getElementById('form-{{ $habit->id }}').submit()"
                                    />
                                </form>
                                <div>
                                    <p>{{ $habit->name }} - {{ $habit->created_at->format('d/m/Y') }}</p>
                                    <p>Quantidade de alterações: {{ $habit->habitLogs->count() }}</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <a href="{{ route('habits.edit', $habit) }}"
                                    class="bg-yellow-600 hover:bg-yellow-900 p-2 text-white rounded-lg cursor-pointer transition-all">
                                    <x-icons.edit />
                                </a>
                                <form action="{{ route('habits.destroy', $habit) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-800 p-2 text-white rounded-lg cursor-pointer transition-all">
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
                                class="mt-2 flex items-center justify-center rounded-lg bg-[#ffc880] px-4 py-3 text-sm font-semibold text-black transition hover:bg-[hsl(34,100%,80%)]">
                                Cadastrar Hábito
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </main>
</x-layout>
