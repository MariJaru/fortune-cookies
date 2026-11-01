{{--custom navigation--}}
<nav>
    <x-navLink href="{{route('home')}}" :active="request()->routeIs('home')">Tasty Fortune</x-navLink>
    <x-navLink href="{{route('fortune-cookies')}}" :active="request()->routeIs('fortune-cookies')">Fortune Cookies
    </x-navLink>
    <x-navLink href="{{route('contact')}}" :active="request()->routeIs('contact')">Contact us</x-navLink>
    @auth
        <x-navLink href="{{route('history')}}" :active="request()->routeIs('history')">My fortune cookie history
        </x-navLink>
        {{--<x-navLink href="{{route('logout')}}" :active="request()->routeIs('logout')">Log out</x-navLink>--}}
    @endauth
    @guest
        <x-navLink href="{{route('login')}}" :active="request()->routeIs('login')">Login</x-navLink>
        <x-navLink href="{{route('register')}}" :active="request()->routeIs('register')">Register</x-navLink>
    @endguest
</nav>
