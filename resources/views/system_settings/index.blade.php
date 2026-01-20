<x-app-layout :title="'Pengaturan Sistem'">

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pengaturan Sistem Antrian') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Kelola pengaturan default antrian dan jadwal pasien di klinik') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error Handling --}}
            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        @foreach ($errors->all() as $error)
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: "{{ $error }}",
                                confirmButtonColor: '#3085d6',
                            });
                        @endforeach
                    });
                </script>
            @endif

            {{-- Card Form --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header Card --}}
                <div class="px-6 py-4 border-b bg-white">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Form Pengaturan Sistem
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Field bertanda <span class="text-red-500">*</span> wajib diisi
                    </p>
                </div>

                {{-- Body Form --}}
                <form action="{{ route('system-settings.store') }}" method="POST" class="divide-y">
                    @csrf

                    {{-- Waktu pasien default --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Waktu pasien default (menit) <span class="text-red-500">*</span>
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <input type="number" name="initial_patient_duration"
                                value="{{ old('initial_patient_duration', $setting->initial_patient_duration ?? 10) }}"
                                class="w-full rounded-md border-gray-300 px-3 py-2" required>
                        </div>
                    </div>

                    {{-- Jumlah pasien default --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Jumlah pasien default <span class="text-red-500">*</span>
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <input type="number" name="initial_patient_count"
                                value="{{ old('initial_patient_count', $setting->initial_patient_count ?? 3) }}"
                                class="w-full rounded-md border-gray-300 px-3 py-2" required>
                        </div>
                    </div>

                    {{-- Jeda antar pasien --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Jeda antar pasien (menit)
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <input type="number" name="break_time"
                                value="{{ old('break_time', $setting->break_time ?? 0) }}"
                                class="w-full rounded-md border-gray-300 px-3 py-2">
                        </div>
                    </div>

                    {{-- Sistem Antrian Aktif --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Sistem Antrian Aktif <span class="text-red-500">*</span>
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <select name="is_queue_active" required class="w-full border-gray-300 rounded-md px-3 py-2">
                                <option value="1"
                                    {{ old('is_queue_active', $setting->is_queue_active ?? 1) == 1 ? 'selected' : '' }}>
                                    Aktif</option>
                                <option value="0"
                                    {{ old('is_queue_active', $setting->is_queue_active ?? 1) == 0 ? 'selected' : '' }}>
                                    Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    {{-- Auto calculate quota --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Hitung quota otomatis <span class="text-red-500">*</span>
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <select name="auto_calculate_quota" required
                                class="w-full border-gray-300 rounded-md px-3 py-2">
                                <option value="1"
                                    {{ old('auto_calculate_quota', $setting->auto_calculate_quota ?? 1) == 1 ? 'selected' : '' }}>
                                    Ya</option>
                                <option value="0"
                                    {{ old('auto_calculate_quota', $setting->auto_calculate_quota ?? 1) == 0 ? 'selected' : '' }}>
                                    Tidak</option>
                            </select>
                        </div>
                    </div>

                    {{-- Extra settings --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-start bg-white">
                        <label class="col-span-12 sm:col-span-3 font-medium text-gray-600 mt-1">
                            Pengaturan tambahan (JSON)
                        </label>
                        <div class="col-span-12 sm:col-span-9">
                            <textarea name="extra_settings" rows="4" class="w-full rounded-md border-gray-300 px-3 py-2">{{ old('extra_settings', isset($setting->extra_settings) ? json_encode($setting->extra_settings) : '') }}</textarea>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="px-6 py-4 border-t bg-white flex justify-end gap-2">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i> Simpan Pengaturan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
