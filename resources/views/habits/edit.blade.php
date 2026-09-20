<x-layout>
    <main>
        <h1 class="text-center text-2xl font-bold">
            Editar hábito
        </h1>
        <p class="text-center text-xl">{{ $habit->name }}</p>

        <section class="bg-white max-w-150 mx-auto p-10 pb-6 border-2 mt-4 text-slate-950">
            <form action="{{ route('habits.update', $habit) }}" method="POST" class="flex flex-col">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-2 mb-2">
                    <label for="name">
                        Nome do Hábito
                    </label>
                    <input type="text" name="name" placeholder="Ex: Ler 10 páginas" value="{{ $habit->name }}"
                        class="bg-white p-2 border-2 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all">
                    Salvar edição
                </button>
            </form>
        </section>
    </main>
</x-layout>
