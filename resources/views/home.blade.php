<x-layout title="Home">
    <header class="text-4xl text-center py-20">
        @auth
            <h1>Welcome back to Tasty Fortune {{ Auth::user()->name }}!</h1>
        @endauth

        @guest
            <h1>Welcome to Tasty Fortune!</h1>
        @endguest
    </header>

    {{--Maybe add cards/backgrounds for some of these things and add starry background--}}
    <section class="text-2xl text-center px-32">
        <p>On this website you can discover your fate with our delicious fortune cookies!
            You can choose from multiple different categories to see {{ $fortuneCookieCount }}
            different messages in total.
            More about the origin of fortune cookies and how/why and by whom Tasty Fortune and this website was
            made/founded.</p>
    </section>

    <section class="flex flex-row gap-6 justify-center py-20">
        <x-navLink href="{{route('fortune-cookies.index')}}" :active="request()->routeIs('fortune-cookies')"
                   hoverBackground activeBackground class="rounded-lg bg-yellow-100 p-2">
            Open Fortune Cookies ->
        </x-navLink>
        @guest
            <x-navLink href="{{route('login')}}" :active="request()->routeIs('login')" hoverBackground
                       activeBackground class="rounded-lg bg-white p-2">
                Login
            </x-navLink>

            <x-navLink href="{{route('register')}}" :active="request()->routeIs('register')" hoverBackground
                       activeBackground
                       class="rounded-lg bg-yellow-100 p-2">
                Register
            </x-navLink>
        @endguest
    </section>
</x-layout>
