<x-guest-layout :title="'Login'">

    {{-- Session Success --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('success') }}",
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    <div class="w-full mb-6 max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Branding --}}
        <div class="p-6 text-center">
            <a href="/" class="inline-flex justify-center mb-4">
                <img src="{{ asset('logo.webp') }}" alt="Logo" class="w-20 h-20 object-contain">
            </a>

            <h1 class="text-xl font-semibold text-gray-800">
                Klinik dr. Agung Supermas
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Sistem Antrian Klinik
            </p>
        </div>

        {{-- Divider --}}
        <div class="border-t"></div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mx-6 mt-4 px-4 py-3 rounded-lg bg-green-100 text-green-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="px-6 py-6 space-y-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">
                        Login Admin
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Akses terbatas khusus untuk admin klinik.
                    </p>
                </div>

                {{-- Email --}}
                <div>
                    <x-input-label for="email">
                        Email Admin <span class="text-red-500">*</span>
                    </x-input-label>
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                        :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <x-input-label for="password">
                        Password Admin <span class="text-red-500">*</span>
                    </x-input-label>

                    <div class="relative mt-1">
                        <x-text-input id="password" name="password" x-bind:type="show ? 'text' : 'password'"
                            class="block w-full pr-10" required autocomplete="current-password" />

                        {{-- Toggle --}}
                        <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700 focus:outline-none"
                            tabindex="-1">
                            <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>


                {{-- Remember --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.direct.request') }}" class="text-sm text-blue-600 hover:underline">
                            Lupa password?
                        </a>
                    @endif
                </div>

            </div>

            {{-- Action --}}
            <div class="px-6 py-4 bg-gray-50 border-t">
                <button type="submit"
                    class="w-full flex justify-center items-center gap-2
                               px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold
                               rounded-lg hover:bg-blue-700 transition duration-200">
                    Login ke Dashboard
                </button>

                <p class="text-sm text-center text-gray-600 mt-4">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">
                        Register di sini
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
