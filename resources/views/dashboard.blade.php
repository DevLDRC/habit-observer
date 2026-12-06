<x-layout>
    <main>
        <section class="flex flex-col gap-6 items-center justify-center">
            {{-- @dd($habits) --}}
            <div>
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
            </div>


            <div class="flex w-full justify-center items-center">
                <a href="{{ route('habits.create') }}"
                    class="flex items-center justify-center w-3/4 rounded-lg bg-app-orange-light px-4 py-3 text-sm font-semibold text-slate-950 transition-all border-4 border-transparent hover:bg-app-orange-dark hover:border-white cursor-pointer">
                    Criar um novo hábito
                </a>
            </div>

            <div class="flex flex-col w-full justify-center items-center gap-2 text-slate-950">

                @session('success')
                    <p id="toast"
                        class="w-3/4 bg-green-100 border-2 border-green-400 text-green-700 p-3 mb-4 rounded-2xl">
                        {{ session('success') }}
                    </p>
                @endsession

                <div
                    class="flex flex-col gap-4 bg-white w-3/4 p-10 rounded-2xl shadow-app-orange-light shadow-sm hover:shadow-lg transition-all">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b-2 border-slate-100 pb-4">
                        <h2 class="text-4xl font-bold">Meus Habitos</h2>

                        <nav class="flex gap-2" role="tablist" aria-label="Visualização dos hábitos">
                            <button type="button" role="tab" data-habit-tab="today"
                                aria-selected="{{ $activeTab === 'today' ? 'true' : 'false' }}"
                                aria-controls="tab-panel-today"
                                class="px-4 py-2 rounded-lg text-sm font-semibold border-2 transition-all cursor-pointer {{ $activeTab === 'today' ? 'bg-app-orange-light border-app-orange-dark text-slate-950' : 'bg-white border-transparent text-slate-600 hover:bg-slate-100' }}">
                                Hoje - {{ now()->format('d/m/Y') }}
                            </button>
                            <button type="button" role="tab" data-habit-tab="year"
                                aria-selected="{{ $activeTab === 'year' ? 'true' : 'false' }}"
                                aria-controls="tab-panel-year"
                                class="px-4 py-2 rounded-lg text-sm font-semibold border-2 transition-all cursor-pointer {{ $activeTab === 'year' ? 'bg-app-orange-light border-app-orange-dark text-slate-950' : 'bg-white border-transparent text-slate-600 hover:bg-slate-100' }}">
                                Ano
                            </button>
                        </nav>
                    </div>

                    <div id="tab-panel-today" role="tabpanel" @class(['flex flex-col gap-2', 'hidden' => $activeTab !== 'today'])>
                        <x-habit-list :habits="$habits" />
                    </div>

                    <div id="tab-panel-year" role="tabpanel" @class(['hidden' => $activeTab !== 'year'])>
                        <x-habits-year-heatmap :heatmap="$heatmap" :available-years="$availableYears" :selected-year="$selectedYear" :habits="$habits" :selected-date="$selectedDate" />
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-layout>
