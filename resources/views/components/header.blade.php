<header class="bg-white border-b-2 flex items-center justify-between p-4">
    <div>
        Logo
    </div>

    <div>
        @auth
            <form action="{{ route('auth.logout') }}" class="bg-white p-2 border-2" method="post">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('site.login') }}" class="bg-white p-2 border-2">Login</a>
        @endguest
    </div>
</header>
