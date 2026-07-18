<x-layout>
    <main class="py-10">
        <h1>
            Dashboard
        </h1>
        @auth
            <div>
                <p>Bem vindo(a) {{ auth()->user()->name }}!</p>
            </div>
        @endauth
    </main>
</x-layout>
