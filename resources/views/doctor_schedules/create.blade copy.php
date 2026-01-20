<x-app-layout :title="'Tambah Jadwal Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Jadwal Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Tambahkan jadwal praktek baru untuk dokter') }}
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

            <form action="{{ route('doctor-schedules.store') }}" method="POST">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Informasi Jadwal Dokter
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    <div class="divide-y">

                        {{-- Dokter --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Dokter <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="doctor_id" id="doctor_id" class="w-full border-gray-300 rounded-md"
                                    required>
                                    <option value="">Pilih Dokter</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Spesialisasi --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Spesialisasi <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="specialization_id" id="specialization_id"
                                    class="w-full border-gray-300 rounded-md" required>
                                    <option value="">Pilih Spesialisasi</option>
                                    @foreach ($specializations as $spec)
                                        <option value="{{ $spec->id }}"
                                            {{ old('specialization_id') == $spec->id ? 'selected' : '' }}>
                                            {{ $spec->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Poliklinik --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Poliklinik <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="polyclinic_id" class="w-full border-gray-300 rounded-md" required>
                                    <option value="">Pilih Poliklinik</option>
                                    @foreach ($polyclinics as $poli)
                                        <option value="{{ $poli->id }}"
                                            {{ old('polyclinic_id') == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Hari --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Hari <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="day_of_week" class="w-full border-gray-300 rounded-md" required>
                                    <option value="">Pilih Hari</option>
                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                        <option value="{{ $day }}"
                                            {{ old('day_of_week') == $day ? 'selected' : '' }}>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Waktu Mulai --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Waktu Mulai <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="time" name="start_time" class="w-full"
                                    value="{{ old('start_time') }}" required />
                            </div>
                        </div>

                        {{-- Waktu Selesai --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Waktu Selesai <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="time" name="end_time" class="w-full"
                                    value="{{ old('end_time') }}" required />
                            </div>
                        </div>

                        {{-- Ruangan --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">Ruangan</label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="room" class="w-full" value="{{ old('room') }}"
                                    placeholder="Opsional" />
                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">Catatan</label>
                            <div class="col-span-12 sm:col-span-9">
                                <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-md" placeholder="Opsional">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="is_active" class="w-full border-gray-300 rounded-md" required>
                                    <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak Aktif
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Kuota --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">Kuota Pasien</label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="number" name="quota" class="w-full" value="{{ old('quota') }}"
                                    placeholder="Opsional" min="1" />
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                        <a href="{{ route('doctor-schedules.index') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Simpan Jadwal
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Optional: JS untuk memfilter spesialisasi berdasarkan dokter --}}
    <script>
        const doctorsSpecializations = @json($doctors->mapWithKeys(fn($d) => [$d->id => $d->specializations->map(fn($s) => ['id' => $s->id, 'name' => $s->name])]));
        const doctorSelect = document.getElementById('doctor_id');
        const specSelect = document.getElementById('specialization_id');

        doctorSelect.addEventListener('change', function() {
            const specs = doctorsSpecializations[this.value] || [];
            specSelect.innerHTML = '<option value="">Pilih Spesialisasi</option>';
            specs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.text = s.name;
                specSelect.appendChild(opt);
            });
        });
    </script>

</x-app-layout>
