<x-app-layout :title="'Tambah Antrian'">

    {{-- ================= HEADER ================= --}}
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Antrian') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Tambahkan antrian pasien ke sistem') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ================= ERROR ================= --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('queues.store') }}" method="POST">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- ================= CARD HEADER ================= --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Informasi Antrian
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    {{-- ================= BODY ================= --}}
                    <div class="divide-y">

                        {{-- Jadwal Dokter --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Jadwal Dokter <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="doctor_schedule_id" class="w-full border-gray-300 rounded-md" required>
                                    <option value="">Pilih Jadwal</option>
                                    @foreach ($schedules as $schedule)
                                        <option value="{{ $schedule->id }}"
                                            {{ old('doctor_schedule_id') == $schedule->id ? 'selected' : '' }}>
                                            {{ $schedule->day_of_week }},
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }} |
                                            {{ $schedule->doctor->name }} |
                                            {{ $schedule->polyclinic->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Nama Pasien --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Nama Pasien <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="patient_name" class="w-full" value="{{ old('patient_name') }}"
                                    required />
                            </div>
                        </div>

                        {{-- Nomor Telepon --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="patient_phone" class="w-full" value="{{ old('patient_phone') }}"
                                    placeholder="08xxxxxxxxxx" required />
                            </div>
                        </div>

                    </div>

                    {{-- ================= FOOTER ================= --}}
                    <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">

                        <a href="{{ route('queues.index') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Simpan Antrian
                        </button>

                    </div>

                </div>
            </form>
        </div>
    </div>

</x-app-layout>
