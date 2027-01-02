<x-layout title="Fortune Cookies">
    <header
        class="text-center py-20 bg-cover bg-center border-b-2 border-b-yellow-100 text-white px-32"
        style="background-image: url('{{ asset('images/starry_background.jpg') }}');">
        <h1 class="text-4xl"
            style="text-shadow: 2px 2px 2px black, -2px 2px 2px black, -2px -2px 2px black, 2px -2px 2px black;">
            Fortune Cookies</h1>
        <br>
        <p class="text-2xl"
           style="text-shadow: 2px 2px 2px black, -2px 2px 2px black, -2px -2px 2px black, 2px -2px 2px black;">
            You can open a total of {{ $cookieCount }} different fortune cookies here! Use the filters to look for
            messages from a specific theme or creator and feel free to create cookies yourself!</p>
        <p class="text-lg pt-2"
           style="text-shadow: 2px 2px 2px black, -2px 2px 2px black, -2px -2px 2px black, 2px -2px 2px black;">
            Please do not use slurs or spread hate while creating cookies.</p>
    </header>

    <section>
        <p>Filter on categories</p>
        <button>Love</button>
        <button>Friendship</button>
        <button>Motivation</button>
        <button>Random</button>
    </section>
</x-layout>
