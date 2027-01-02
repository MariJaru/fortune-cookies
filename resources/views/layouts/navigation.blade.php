{{--custom navigation and Laravel navigation combined--}}
<nav class="bg-white sticky top-0 z-50 border-b-2 border-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-16">

            {{-- Left: Logo and company name --}}
            <div>
                <x-navLink href="{{ route('home') }}" :active="request()->routeIs('home')"
                           class="flex flex-row items-center gap-3 text-lg">
                    <img src="{{asset('images/tasty_fortune_logo.png')}}" alt="Tasty Fortune logo" class="h-10 w-auto">
                    Tasty Fortune
                </x-navLink>
            </div>

            {{-- Middle: Main navigation --}}
            <div class="flex items-center gap-6">
                <x-navLink href="{{route('fortune-cookies.index')}}"
                           :active="request()->routeIs('fortune-cookies.index')"
                           hoverBackground activeBackground>
                    Fortune Cookies
                </x-navLink>

                <x-navLink href="{{route('contact')}}" :active="request()->routeIs('contact')" hoverBackground
                           activeBackground>
                    Contact us
                </x-navLink>

                @auth
                    <x-navLink href="{{route('history')}}" :active="request()->routeIs('history')" hoverBackground
                               activeBackground>
                        History
                    </x-navLink>

                    <x-navLink href="{{route('favorites')}}" :active="request()->routeIs('favorites')" hoverBackground
                               activeBackground>
                        Favorites
                    </x-navLink>
                @endauth
            </div>

            {{-- Right: Account navigation --}}
            <div class="flex items-center gap-4">
                @auth
                    <x-navLink href="{{route('profile.edit')}}" :active="request()->routeIs('profile.*')"
                               hoverBackground activeBackground>
                        Profile
                    </x-navLink>

                    <x-navLink href="{{route('profile.edit')}}" :active="request()->routeIs('profile.*')"
                               hoverBackground activeBackground>
                        <form method="POST" action="{{route('logout')}}">
                            @csrf
                            <button type="submit">Log out</button>
                        </form>
                    </x-navLink>
                @endauth

                @guest
                    <x-navLink href="{{route('login')}}" :active="request()->routeIs('login')" hoverBackground
                               activeBackground>
                        Login
                    </x-navLink>

                    <x-navLink href="{{route('register')}}" :active="request()->routeIs('register')" hoverBackground
                               activeBackground
                               class="rounded-lg bg-yellow-100 p-2">
                        Register
                    </x-navLink>
                @endguest
            </div>
        </div>
    </div>
</nav>
