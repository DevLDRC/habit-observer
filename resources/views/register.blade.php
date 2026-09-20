<x-layout>
    <main>
        <section class="bg-white max-w-150 mx-auto p-10 border-2 mt-4 text-slate-950">

            <h1 class="font-bold text-3xl">
                Cadastre-se
            </h1>

            <p class="mb-4">
                Insira seus dados para criar uma conta
            </p>

            <form class="flex flex-col" action="{{ route('auth.register') }}" method="POST">
                @csrf

                <div class="flex flex-col gap-2 mb-2">
                    <label for="name">
                        Nome
                    </label>
                    <input type="text" name="name" placeholder="Seu nome"
                        class="bg-white p-2 border-2 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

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

                <div class="flex flex-col gap-2 mb-4">
                    <label for="password_confirmation">
                        Confirmar Senha
                    </label>

                    <input type="password" name="password_confirmation" placeholder="********"
                        class="bg-white p-2 border-2 @error('password_confirmation') border-red-500 @enderror">

                    @error('password_confirmation')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all">
                    Criar conta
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
                Já tem uma conta?
                <a href="{{ route('site.login') }}" class="underline hover:opacity-50 transition">
                    Faça login
                </a>
            </p>

        </section>
    </main>
</x-layout>
