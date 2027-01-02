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

        <form action="{{ route('fortune-cookies.index') }}" method="GET"
              id="cookie-filter"
              class="card mb-8 p-4 sm:p-5">

            <div class="flex flex-col gap-4">

                {{--Category and creator filters--}}
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">

                    {{--Category--}}
                    <div class="flex flex-col gap-1 flex-1">
                        <label for="category" class="text-sm font-semibold">
                            Category
                        </label>

                        <select name="category" id="category" class="form-control">
                            <option value="">Random (all categories)</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{--Creator--}}
                    <div class="flex flex-col gap-1 flex-1">
                        <label for="user" class="text-sm font-semibold">
                            Created by
                        </label>

                        <select name="user" id="user" class="form-control">
                            <option value="">Everyone</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ request('user') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{--Search bar and submit button--}}
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                    <label for="search" class="sr-only">
                        Search fortune cookies
                    </label>

                    <div class="relative flex-1">
                        <input type="text"
                               name="search"
                               id="search"
                               value="{{ request('search') }}"
                               class="form-control w-full"
                               placeholder="Search fortune cookies...">
                    </div>

                    <button type="submit" class="rounded-lg bg-yellow-100 p-2 shrink-0">
                        Find cookies!
                    </button>
                </div>
            </div>
        </form>

        {{--Gonna make a grid with cookie images etc. here...--}}
    </section>
</x-layout>
