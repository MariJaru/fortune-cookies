{{--custom navigation and Laravel navigation combined--}}
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-16">

            {{-- Left: Logo and company name --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}">
                    <img src="{{asset('images/tasty_fortune_logo.png')}}" alt="Tasty Fortune logo" class="h-10 w-auto">
                </a>

                <x-navLink href="{{ route('home') }}" :active="request()->routeIs('home')">
                    Tasty Fortune
                </x-navLink>
            </div>

            {{-- Middle: Main navigation --}}
            <div class="flex items-center gap-6">
                <x-navLink href="{{route('fortune-cookies')}}" :active="request()->routeIs('fortune-cookies')">
                    Fortune Cookies
                </x-navLink>

                <x-navLink href="{{route('contact')}}" :active="request()->routeIs('contact')">
                    Contact us
                </x-navLink>

                @auth
                    <x-navLink href="{{route('history')}}" :active="request()->routeIs('history')">
                        History
                    </x-navLink>

                    <x-navLink href="{{route('favorites')}}" :active="request()->routeIs('favorites')">
                        Favorites
                    </x-navLink>
                @endauth
            </div>

            {{-- Right: Account navigation --}}
            <div class="flex items-center gap-4">
                @auth
                    <x-navLink href="{{route('profile.edit')}}" :active="request()->routeIs('profile.*')">
                        Profile
                    </x-navLink>

                    <form method="POST" action="{{route('logout')}}">
                        @csrf
                        <button type="submit">Log out</button>
                    </form>
                @endauth

                @guest
                    <x-navLink href="{{route('login')}}" :active="request()->routeIs('login')">
                        Login
                    </x-navLink>

                    <x-navLink href="{{route('register')}}" :active="request()->routeIs('register')">
                        Register
                    </x-navLink>
                @endguest
            </div>

        </div>
    </div>
</nav>
