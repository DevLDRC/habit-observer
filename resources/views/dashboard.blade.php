<x-layout>
    <main class="py-10">
        {{-- @dd($habits) --}}
        <h1>
            Dashboard
        </h1>
        @auth
            <div>
                <p>Bem vindo(a) {{ auth()->user()->name }}!</p>
            </div>
        @endauth

        <hr class="my-10" />

        <div class="flex w-full justify-center items-center">
            <a href="{{ route('habit.create') }}"
                class="flex items-center justify-center w-3/4 rounded-lg bg-[#ffc880] px-4 py-3 text-sm font-semibold text-black transition hover:bg-[hsl(34,100%,80%)]">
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
                        <div
                            class="p-3 border-2 rounded-2xl border-[#ffc880] hover:-translate-x-2 hover:bg-[hsl(34,100%,80%)] hover:border-[hsl(34,100%,80%)] transition-all">
                            <p>• {{ $habit->name }} - {{ $habit->created_at->format('d/m/Y') }}</p>
                            <p>Quantidade de alterações: {{ $habit->habitLogs->count() }}</p>
                        </div>
                    @empty
                        <div>
                            <h2>Você ainda não possui hábitos cadastrados.</h2>
                            <p>Cadastre um novo hábito agora</p>
                            <a {{-- href="{{ route('habit.register') }}" --}} href="#"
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
