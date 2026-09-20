<x-layout>
    <main class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
        {{-- @dd($habits) --}}
        <h1 class="text-center text-4xl">
            Veja seus hábitos ganharem vida
        </h1>
        @auth
            <div>
                <p class="text-center text-2xl">Bem vindo(a) <span class="font-bold">{{ auth()->user()->name }}</span>!
                </p>
            </div>
        @endauth
    </main>
</x-layout>
