<x-app-layout :title="'Ubah Jadwal Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ubah Jadwal Dokter
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui jadwal praktek dokter
            </p>
        </div>
    </x-slot>

    <div class="py-6">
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

            <form action="{{ route('doctor-schedules.update', $doctorSchedule->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- HEADER --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Form Ubah Jadwal Dokter
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    <div class="divide-y">

                        {{-- DOKTER --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Dokter <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select id="doctor_id" name="doctor_id" class="w-full border-gray-300 rounded-md"
                                    required>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id', $doctorSchedule->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- SPESIALISASI --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Spesialisasi
                            </div>
                            <div class="col-span-12 sm:col-span-9 flex flex-wrap gap-2">
                                <div id="doctor-specializations" class="flex gap-2">
                                    <span class="text-gray-400 text-sm">Pilih dokter untuk melihat spesialisasi</span>
                                </div>
                            </div>
                        </div>


                        {{-- POLIKLINIK --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Poliklinik <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="polyclinic_id" class="w-full border-gray-300 rounded-md" required>
                                    @foreach ($polyclinics as $poli)
                                        <option value="{{ $poli->id }}"
                                            {{ old('polyclinic_id', $doctorSchedule->polyclinic_id) == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- HARI --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Hari <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="day_of_week" class="w-full border-gray-300 rounded-md" required>
                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                        <option value="{{ $day }}"
                                            {{ old('day_of_week', $doctorSchedule->day_of_week) == $day ? 'selected' : '' }}>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- JAM --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Jam Praktek <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9 grid grid-cols-2 gap-4">
                                <input type="time" name="start_time"
                                    value="{{ old('start_time', \Carbon\Carbon::parse($doctorSchedule->start_time)->format('H:i')) }}"
                                    class="w-full border-gray-300 rounded-md" required>

                                <input type="time" name="end_time"
                                    value="{{ old('end_time', \Carbon\Carbon::parse($doctorSchedule->end_time)->format('H:i')) }}"
                                    class="w-full border-gray-300 rounded-md" required>

                            </div>
                        </div>

                        {{-- RUANGAN --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Ruangan
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <input type="text" name="room" value="{{ old('room', $doctorSchedule->room) }}"
                                    class="w-full border-gray-300 rounded-md">
                            </div>
                        </div>

                        {{-- KUOTA --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Kuota
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <input type="number" min="1" name="quota"
                                    value="{{ old('quota', $doctorSchedule->quota) }}"
                                    class="w-full border-gray-300 rounded-md">
                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="is_active" class="w-full border-gray-300 rounded-md" required>
                                    <option value="1"
                                        {{ old('is_active', $doctorSchedule->is_active) == 1 ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', $doctorSchedule->is_active) == 0 ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- CATATAN --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Catatan
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-md">{{ old('notes', $doctorSchedule->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                        <a href="{{ route('doctor-schedules.index') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Update Jadwal
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const doctors = @json($doctors); // langsung dari Blade
            const doctorSelect = document.getElementById('doctor_id'); // pastikan id ini ada di <select> dokter
            const specContainer = document.getElementById('doctor-specializations');

            function renderSpecializations(doctorId) {
                const doctor = doctors.find(d => d.id == doctorId);

                if (!doctor || !doctor.specializations || doctor.specializations.length === 0) {
                    specContainer.innerHTML = '<span class="text-gray-400 text-sm">Belum ada spesialisasi</span>';
                    return;
                }

                specContainer.innerHTML = doctor.specializations.map(spec => {
                    return `<span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-600 border border-blue-200">
                        ${spec.name}
                    </span>`;
                }).join('');
            }

            // render ketika dokter diubah
            doctorSelect.addEventListener('change', function() {
                renderSpecializations(this.value);
            });

            // render pertama kali (untuk edit atau old input)
            renderSpecializations(doctorSelect.value);
        });
    </script>

</x-app-layout>
