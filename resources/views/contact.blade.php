<x-layout title="Contact Us">
    {{--might be fun to put a starry background that gives fortune vibes--}}
    <header
        class="text-center py-20 bg-cover bg-center border-b-2 border-b-yellow-100 text-white"
        style="background-image: url('{{ asset('images/starry_background.jpg') }}');">
        <h1 class="text-4xl"
            style="text-shadow: 2px 2px 2px black, -2px 2px 2px black, -2px -2px 2px black, 2px -2px 2px black;">
            Contact</h1>
        <br>
        <p class="text-2xl px-32"
           style="text-shadow: 2px 2px 2px black, -2px 2px 2px black, -2px -2px 2px black, 2px -2px 2px black;">
            You can get in touch with us here. Please feel free to ask any questions you may have using this form,
            and we will do our best to provide you with the best possible assistance.</p>
    </header>

    <div>
        <h2 class="text-center py-10 text-3xl">Form</h2>
    </div>

    <section class="flex justify-center text-2xl">
        <form>
            <div class="flex flex-col mb-4">
                <label for="first-name">First name:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="first-name" name="first-name"
                       placeholder="Voornaam" required>
            </div>

            <div class="flex flex-col mb-4">
                <label for="last-name">Last name:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="last-name" name="last-name"
                       placeholder="Last name" required>
            </div>

            <div class="flex flex-col mb-4">
                <label for="email">Email:</label>
                <input class="border border-black rounded-sm p-2" type="email" id="email" name="email"
                       placeholder="someone@hr.nl" required>
            </div>

            <div class="flex flex-col mb-4">
                <label for="phone-number">Phone number:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="phone-number" name="phone-number"
                       placeholder="Phone number">
            </div>

            <div class="flex flex-col mb-4">
                <label for="City">City:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="City" name="City" placeholder="City">
            </div>

            <div class="flex flex-col mb-4">
                <label for="street">Street:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="street" name="street"
                       placeholder="Street">
            </div>

            <div class="flex flex-col mb-4">
                <label for="house-number">House number:</label>
                <input class="border border-black rounded-sm p-2" type="text" id="house-number" name="house-number"
                       placeholder="House number">
            </div>

            <div class="flex flex-col mb-4">
                <label for="birth-date">Birth date:</label>
                <input class="border border-black rounded-sm p-2" type="date" id="birth-date" name="birth-date">
            </div>

            <div class="flex flex-col mb-4">
                <label for="gender">Gender:</label>
                <select class="border border-black rounded-sm p-2" id="gender" name="gender">
                    <option value="" disabled selected>Gender</option>
                    <option value="man">Man</option>
                    <option value="woman">Woman</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="flex flex-col mb-4">
                <label for="subject">Subject:</label>
                <select class="border border-black rounded-sm p-2" id="subject" name="subject">
                    <option value="" disabled selected>Select subject of the message..</option>
                    <option value="question">Question</option>
                    <option value="problem">Problem</option>
                    <option value="help">Help</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="flex flex-col mb-4">
                <label for="message">Message:</label>
                <textarea class="border border-black rounded-sm p-2" id="message" name="message"
                          placeholder="Your message here..." required></textarea>
            </div>

            <div class="flex flex-row items-center gap-2 mb-4">
                <label for="agree">I agree to the general terms and conditions</label>
                <input class="border border-black rounded-sm p-2" type="checkbox" id="agree" name="agree" required>
            </div>

            <div class="flex flex-col mb-4">
                <button class="btn bg-yellow-100 hover:bg-purple-500 border border-black rounded-sm" type="submit"
                        id="send-to" name="send-to">Send
                </button>
            </div>
        </form>
    </section>

</x-layout>
