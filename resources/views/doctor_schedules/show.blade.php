<x-app-layout :title="'Detail Jadwal Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Jadwal Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Informasi lengkap jadwal praktek dokter') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header Card --}}
                <div class="px-6 py-4 border-b bg-white">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Informasi Jadwal Dokter
                    </h3>
                    <p class="text-sm text-gray-500">
                        Detail lengkap jadwal dokter {{ $doctorSchedule->doctor->name }}
                    </p>
                </div>

                {{-- Body --}}
                <div class="divide-y">

                    {{-- Dokter --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Nama Dokter</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctorSchedule->doctor->name }}</div>
                    </div>

                    {{-- Spesialisasi --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Spesialisasi</div>
                        <div class="col-span-12 sm:col-span-9 flex flex-wrap gap-2">
                            @forelse ($doctor->specializations as $spec)
                                <span
                                    class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-600 border border-blue-200">
                                    {{ $spec->name }}
                                </span>
                            @empty
                                <span class="text-gray-400 text-sm">Belum ada spesialisasi</span>
                            @endforelse
                        </div>
                    </div>
                    {{-- Poliklinik --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Poliklinik</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">
                            {{ $doctorSchedule->polyclinic->name ?? '-' }}
                        </div>
                    </div>

                    {{-- Hari --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Hari</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctorSchedule->day_of_week }}</div>
                    </div>

                    {{-- Jam --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Jam</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">
                            {{ \Carbon\Carbon::parse($doctorSchedule->start_time)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($doctorSchedule->end_time)->format('H:i') }}
                        </div>
                    </div>

                    {{-- Ruangan --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Ruangan</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctorSchedule->room ?? '-' }}</div>
                    </div>

                    {{-- Kuota --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Kuota</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctorSchedule->quota ?? '-' }}</div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Status</div>
                        <div class="col-span-12 sm:col-span-9">
                            @if ($doctorSchedule->is_active)
                                <span
                                    class="flex w-fit rounded-full items-center gap-2 px-3 py-2 whitespace-nowrap text-green-600 text-sm font-medium bg-green-100 border-2 border-green-200">
                                    <i class="bi bi-check-circle"></i> Aktif
                                </span>
                            @else
                                <span
                                    class="flex w-fit rounded-full items-center gap-2 px-3 py-2 whitespace-nowrap text-red-600 text-sm font-medium bg-red-100 border-2 border-red-200">
                                    <i class="bi bi-x-circle"></i> Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Catatan --}}
                    @if ($doctorSchedule->notes)
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Catatan</div>
                            <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctorSchedule->notes }}</div>
                        </div>
                    @endif

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                    <a href="{{ route('doctor-schedules.index') }}"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('doctor-schedules.edit', $doctorSchedule) }}"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="bi bi-pencil-square"></i>
                        Edit Jadwal
                    </a>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
