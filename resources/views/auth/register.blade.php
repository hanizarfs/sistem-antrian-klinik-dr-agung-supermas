<x-guest-layout :title="'Register'">

    <div class="w-full mb-6 max-w-xl bg-white rounded-2xl shadow-xl overflow-hidden">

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

        {{-- Form --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="px-6 py-6 space-y-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">
                        Registrasi Admin
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Pendaftaran hanya untuk admin yang berwenang.
                    </p>
                </div>

                {{-- Nama --}}
                <div>
                    <x-input-label for="name">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </x-input-label>
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                        :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                {{-- Email --}}
                <div>
                    <x-input-label for="email">
                        Email Admin <span class="text-red-500">*</span>
                    </x-input-label>
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                        :value="old('email')" required autocomplete="username" />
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

                {{-- Konfirmasi Password --}}
                <div x-data="{ show: false }">
                    <x-input-label for="password_confirmation">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </x-input-label>

                    <div class="relative mt-1">
                        <x-text-input id="password_confirmation" name="password_confirmation"
                            x-bind:type="show ? 'text' : 'password'" class="block w-full pr-10" required
                            autocomplete="current-password" />

                        {{-- Toggle --}}
                        <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700 focus:outline-none"
                            tabindex="-1">
                            <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                {{-- Konfirmasi Password --}}
                {{-- <div>
                    <x-input-label for="password_confirmation">
                        <span class="text-red-500">*</span>
                    </x-input-label>
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        class="mt-1 block w-full" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div> --}}

            </div>

            {{-- Action --}}
            <div class="px-6 py-4 bg-gray-50 border-t">
                <button type="submit"
                    class="w-full flex justify-center items-center gap-2
                           px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold
                           rounded-lg hover:bg-blue-700 transition duration-200">
                    Daftarkan Admin
                </button>

                <p class="text-sm text-center text-gray-600 mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                        Login di sini
                    </a>
                </p>
            </div>

        </form>

    </div>
</x-guest-layout>
