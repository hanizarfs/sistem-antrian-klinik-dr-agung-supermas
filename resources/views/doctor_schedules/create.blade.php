<x-app-layout :title="'Tambah Jadwal Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Jadwal Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Masukkan jadwal praktek baru untuk dokter') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error Handling --}}
            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            html: `{!! implode('<br>', $errors->all()) !!}`,
                            confirmButtonColor: '#3085d6',
                        }).then(() => {
                            window.location.reload();
                        });
                    });
                </script>
            @endif


            <form action="{{ route('doctor-schedules.store') }}" method="POST">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Form Jadwal Dokter Baru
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
                                    <option value="" disabled {{ old('doctor_id') ? '' : 'selected' }}>
                                        Pilih Dokter
                                    </option>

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
                            <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Spesialisasi
                            </div>
                            <div class="col-span-12 sm:col-span-9 flex flex-wrap gap-2">
                                <div id="doctor-specializations">
                                    <span class="text-gray-400 text-sm">Pilih dokter untuk melihat spesialisasi</span>
                                </div>
                            </div>
                        </div>

                        {{-- Poliklinik --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Poliklinik <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="polyclinic_id" class="w-full border-gray-300 rounded-md" required>
                                    <option value="" disabled {{ old('polyclinic_id') ? '' : 'selected' }}>
                                        Pilih Poliklinik
                                    </option>
                                    @foreach ($polyclinics as $poli)
                                        <option value="{{ $poli->id }}"
                                            {{ old('polyclinic_id') == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Jadwal Praktek --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-start bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Jadwal Praktek <span class="text-red-500">*</span>
                            </label>

                            <div class="col-span-12 sm:col-span-9 space-y-4">

                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                    @php
                                        $sessions = old("schedules.$day", []);
                                        $activeDay = count($sessions) > 0;
                                    @endphp

                                    <div class="border rounded-md p-4">

                                        {{-- Header Hari --}}
                                        <div class="flex items-center justify-between mb-3">
                                            <label class="flex items-center gap-3 cursor-pointer">
                                                <input type="checkbox" class="day-toggle rounded border-gray-300"
                                                    data-day="{{ $day }}" {{ $activeDay ? 'checked' : '' }}>

                                                <span class="flex items-center gap-2 font-semibold text-gray-700">
                                                    <i class="bi bi-calendar-event"></i>
                                                    {{ $day }}
                                                </span>
                                            </label>
                                        </div>


                                        {{-- Container Session --}}
                                        <div id="sessions-{{ $day }}"
                                            class="space-y-3 {{ $activeDay ? '' : 'hidden' }}">

                                            {{-- Existing / Old Sessions --}}
                                            @if ($activeDay)
                                                @foreach ($sessions as $i => $s)
                                                    <div class="grid grid-cols-12 gap-3 items-center session-row">

                                                        {{-- Jam --}}
                                                        <div class="col-span-12 sm:col-span-2">
                                                            <input type="time"
                                                                class="w-full border-gray-300 rounded-md" required>
                                                        </div>

                                                        <div class="col-span-12 sm:col-span-2">
                                                            <input type="time"
                                                                class="w-full border-gray-300 rounded-md" required>
                                                        </div>

                                                        {{-- Ruangan --}}
                                                        <div class="col-span-12 sm:col-span-3">
                                                            <input type="text"
                                                                class="w-full border-gray-300 rounded-md"
                                                                placeholder="Ruangan">
                                                        </div>

                                                        {{-- Kuota --}}
                                                        <div class="col-span-12 sm:col-span-2">
                                                            <input type="number" min="1"
                                                                class="w-full border-gray-300 rounded-md"
                                                                placeholder="Kuota">
                                                        </div>

                                                        {{-- Status --}}
                                                        <div class="col-span-10 sm:col-span-2">
                                                            <select class="w-full border-gray-300 rounded-md">
                                                                <option value="1">Aktif</option>
                                                                <option value="0">Tidak Aktif</option>
                                                            </select>
                                                        </div>

                                                        {{-- Hapus --}}
                                                        <div class="col-span-2 sm:col-span-1 text-center">
                                                            <button type="button"
                                                                class="remove-session bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm"
                                                                title="Hapus sesi">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                            {{-- Button tambah sesi --}}
                                            <button type="button"
                                                class="add-session inline-flex items-center gap-2 text-sm bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md justify-center"
                                                data-day="{{ $day }}">
                                                <i class="bi bi-plus-circle"></i>
                                                Tambah Sesi
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">Catatan</label>
                            <div class="col-span-12 sm:col-span-9">
                                <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-md" placeholder="Opsional">{{ old('notes') }}</textarea>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.day-toggle').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const day = this.dataset.day;
                    const container = document.getElementById('sessions-' + day);

                    container.classList.toggle('hidden', !this.checked);

                    if (this.checked && container.querySelectorAll('.session-row').length === 0) {
                        addSession(day);
                    }
                });
            });

            document.querySelectorAll('.add-session').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    addSession(this.dataset.day);
                });
            });

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.remove-session');
                if (!btn) return;

                btn.closest('.session-row').remove();
            });

            function addSession(day) {
                const container = document.getElementById('sessions-' + day);
                const index = container.querySelectorAll('.session-row').length;

                const row = document.createElement('div');
                row.className = 'grid grid-cols-12 gap-2 items-center session-row';

                row.innerHTML = `
                    <div class="col-span-12 sm:col-span-2">
                        <input type="time" name="schedules[${day}][${index}][start_time]"
                            class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="col-span-12 sm:col-span-2">
                        <input type="time" name="schedules[${day}][${index}][end_time]"
                            class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="col-span-12 sm:col-span-3">
                        <input type="text" name="schedules[${day}][${index}][room]"
                            class="w-full border-gray-300 rounded-md" placeholder="Ruangan">
                    </div>

                    <div class="col-span-12 sm:col-span-2">
                        <input type="number" min="1" name="schedules[${day}][${index}][quota]"
                            class="w-full border-gray-300 rounded-md" placeholder="Kuota">
                    </div>

                    <div class="col-span-10 sm:col-span-2">
                        <select name="schedules[${day}][${index}][is_active]"
                            class="w-full border-gray-300 rounded-md">
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="col-span-2 sm:col-span-1 text-center">
                        <button type="button"
                            class="remove-session bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md flex items-center justify-center text-sm"
                            title="Hapus sesi">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    `;
                container.insertBefore(row, container.querySelector('.add-session'));
            }

        });
    </script>
    <script>
        const doctors = @json($doctors);
        const doctorSelect = document.getElementById('doctor_id');
        const specContainer = document.getElementById('doctor-specializations');

        function renderSpecializations(doctorId) {
            const doctor = doctors.find(d => d.id == doctorId);
            if (!doctor || !doctor.specializations || doctor.specializations.length === 0) {
                specContainer.innerHTML = '<span class="text-gray-400 text-sm">Belum ada spesialisasi</span>';
                return;
            }
            specContainer.innerHTML = doctor.specializations.map(s =>
                `<span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-600 border border-blue-200">${s.name}</span>`
            ).join('');
        }

        doctorSelect.addEventListener('change', e => renderSpecializations(e.target.value));

        // Jika old input ada
        @if (old('doctor_id'))
            renderSpecializations({{ old('doctor_id') }});
        @endif
    </script>

</x-app-layout>
