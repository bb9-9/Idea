<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <a href="/" class="flex items-center">
            <img src="/images/logo.png" alt="Idea Logo" class="h-10 w-auto">
        </a>

        <div class="flex items-center gap-5">
            @auth
                <a href="{{ route('profile.edit') }}">Edit profile</a>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn">Logout</button>
                </form>
            @endauth

            @guest
                    <a href="/login">Sign In</a>
                    <a href="/register" class="btn">Register</a>
            @endguest
        </div>
    </div>
</nav>
