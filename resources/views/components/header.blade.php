<header class="bg-white border-b-2 flex items-center justify-between p-4 text-slate-950">
    <a href="{{ route('habits.index') }}" class="text-2xl font-bold hover:scale-95 transition">
        <h2>
            Habit Observer
        </h2>
    </a>

    <div>
        @auth
            <form action="{{ route('auth.logout') }}"
                class="bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all" method="post">
                @csrf
                <button type="submit" class="cursor-pointer">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('site.login') }}"
                class="bg-white border-2 p-2 cursor-pointer hover:rounded-2xl transition-all">Login</a>
        @endguest
    </div>
</header>
