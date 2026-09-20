<x-layout>
    <main>
        <section class="bg-white max-w-150 mx-auto p-10 border-2 mt-4 text-slate-950">

            <h1 class="font-bold text-3xl">
                Faça Login
            </h1>

            <p class="mb-4">
                Insira seus dados para acessar
            </p>

            <form class="flex flex-col" action="{{ route('auth.login') }}" method="POST">
                @csrf

                @error('email')
                    <p class="text-red-500 text-xl mt-1">
                        {{ $message }}
                    </p>
                @enderror

                <div class="flex flex-col gap-2 mb-2">
                    <label for="email">
                        Email
                    </label>
                    <input type="email" name="email" placeholder="your@email.com"
                        class="bg-white p-2 border-2 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2 mb-4">
                    <label for="password">
                        Senha
                    </label>

                    <input type="password" name="password" placeholder="********"
                        class="bg-white p-2 border-2 @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all">
                    Entrar
                </button>
            </form>

            @if ($errors->has('errors'))
                <div class="text-red-500">
                    @foreach ($errors->get('errors') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <p class="text-center mt-4">
                Ainda não tem uma conta?
                <a href="{{ route('site.register') }}" class="underline hover:opacity-50 transition">
                    Registre-se
                </a>
            </p>

        </section>
    </main>
</x-layout>
