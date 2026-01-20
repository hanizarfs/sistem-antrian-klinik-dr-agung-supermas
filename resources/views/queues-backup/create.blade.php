<x-app-layout :title="'Tambah Antrian'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Antrian') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Tambahkan antrian baru untuk pasien') }}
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

            <form action="{{ route('queues.store') }}" method="POST">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Informasi Antrian
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    {{-- Body --}}
                    <div class="divide-y">

                        {{-- Nomor Antrian --}}
                        {{-- <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                No Antrian <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="number" name="queue_number" class="w-full"
                                    value="{{ old('queue_number') }}" required placeholder="Contoh: 001" />
                            </div>
                        </div> --}}

                        {{-- Nama Pasien --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Nama Pasien <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="text" name="patient_name" class="w-full"
                                    value="{{ old('patient_name') }}" required placeholder="Nama lengkap pasien" />
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Telepon
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="text" name="patient_phone" class="w-full"
                                    value="{{ old('patient_phone') }}" placeholder="Opsional" />
                            </div>
                        </div>

                        {{-- Dokter --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Dokter <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="doctor_id" class="w-full border-gray-300 rounded-md" required>
                                    <option value="">Pilih Dokter</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }} - {{ $doctor->specialization ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Tanggal --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Tanggal & Waktu Antrian <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="datetime-local" name="queue_date" class="w-full"
                                    value="{{ old('queue_date', now()->format('Y-m-d\TH:i')) }}" required />
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="status" class="w-full border-gray-300 rounded-md" required>
                                    <option value="Menunggu"
                                        {{ old('status', 'Menunggu') == 'Menunggu' ? 'selected' : '' }}>Menunggu
                                    </option>
                                    <option value="Sedang Dilayani"
                                        {{ old('status') == 'Sedang Dilayani' ? 'selected' : '' }}>
                                        Sedang Dilayani</option>
                                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai
                                    </option>
                                    <option value="Batal" {{ old('status') == 'Batal' ? 'selected' : '' }}>Batal
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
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
