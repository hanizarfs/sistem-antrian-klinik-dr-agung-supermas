<x-guest-layout :title="'Lupa Password'">

    {{-- Session Status / Success --}}
    @if (session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('status') }}",
                    timer: 2500,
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

        {{-- Form --}}
        <form method="POST" action="{{ route('password.direct') }}">
            @csrf

            <div class="px-6 py-6 space-y-5">

                {{-- Header --}}
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">
                        Lupa Password Admin
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan email admin untuk mengatur ulang password.
                    </p>
                </div>

                {{-- Email --}}
                <div>
                    <x-input-label for="email">
                        Email Admin <span class="text-red-500">*</span>
                    </x-input-label>
                    <x-text-input id="email" type="email" name="email" class="mt-1 block w-full"
                        :value="old('email')" required autofocus placeholder="admin@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

            </div>

            {{-- Action --}}
            <div class="px-6 py-4 bg-gray-50 border-t">
                <button type="submit"
                    class="w-full flex justify-center items-center
                           px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold
                           rounded-lg hover:bg-blue-700 transition duration-200">
                    Kirim Link Reset Password
                </button>

                <p class="text-sm text-center text-gray-600 mt-4">
                    Ingat password?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                        Kembali ke Login
                    </a>
                </p>
            </div>

        </form>

    </div>
</x-guest-layout>
