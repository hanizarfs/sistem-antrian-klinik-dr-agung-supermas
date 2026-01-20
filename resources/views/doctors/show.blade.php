<x-app-layout :title="'Detail Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Informasi lengkap mengenai dokter') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header Card --}}
                <div class="px-6 py-4 border-b bg-white">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Informasi Dokter
                    </h3>
                    <p class="text-sm text-gray-500">
                        Detail data dokter yang terdaftar
                    </p>
                </div>

                {{-- Body --}}
                <div class="divide-y">

                    {{-- Nama --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Nama Dokter</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->name }}</div>
                    </div>

                    {{-- SIP --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">SIP</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->sip ?? '-' }}</div>
                    </div>

                    {{-- Spesialisasi --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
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


                    {{-- Email --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Email</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->email ?? '-' }}</div>
                    </div>

                    {{-- Telepon --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Telepon</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->phone ?? '-' }}</div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Jenis Kelamin</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->gender ?? '-' }}</div>
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Tanggal Lahir</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">
                            {{ $doctor->birth_date ? \Carbon\Carbon::parse($doctor->birth_date)->format('d-m-Y') : '-' }}
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Alamat</div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">{{ $doctor->address ?? '-' }}</div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">Status</div>
                        <div class="col-span-12 sm:col-span-9">
                            @if ($doctor->is_active)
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

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                    <a href="{{ route('doctors.index') }}"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('doctors.edit', $doctor) }}"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="bi bi-pencil-square"></i>
                        Edit Dokter
                    </a>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
