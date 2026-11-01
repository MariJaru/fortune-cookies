<x-layout title="Home">
    <header>
        @auth
            <h1>Welcome back to Tasty Fortune {{ Auth::user()->name }}!</h1>
        @endauth

        @guest
            <h1>Welcome to Tasty Fortune!</h1>
        @endguest
    </header>
    <section id="description">
        <p>On this website you can discover your fate with our delicious fortune cookies!
            You can choose from multiple different categories to see {{ $fortuneCookieCount }}
            different messages in total.
            More about the origin of fortune cookies and how/why and by whom Tasty Fortune and this website was
            made/founded.</p>
    </section>
</x-layout>
