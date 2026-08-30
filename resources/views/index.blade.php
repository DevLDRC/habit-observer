<x-layout>
    <main class="py-10">
        <h1 class="text-center text-4xl">
            Veja seus hábitos ganharem vida
        </h1>
        @auth
            <div>
                <p class="text-center text-2xl">Bem vindo(a) <span class="font-bold">{{ auth()->user()->name }}</span>!</p>
            </div>
        @endauth
    </main>
</x-layout>
