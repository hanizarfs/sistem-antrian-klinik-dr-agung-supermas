<x-app-layout :title="'Detail Spesialisasi'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Spesialisasi') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Informasi lengkap mengenai spesialisasi dokter') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header Card --}}
                <div class="px-6 py-4 border-b bg-white">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Informasi Spesialisasi
                    </h3>
                    <p class="text-sm text-gray-500">
                        Detail spesialisasi yang terdaftar, digunakan untuk mengaitkan dokter dan layanan
                    </p>
                </div>

                {{-- Body --}}
                <div class="divide-y">

                    {{-- Spesialisasi --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Spesialisasi
                        </div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">
                            {{ $specialization->name }}
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Status
                        </div>
                        <div class="col-span-12 sm:col-span-9">
                            @if ($specialization->is_active)
                                <span
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                    <i class="bi bi-check-circle"></i> Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-red-100 text-red-700 whitespace-nowrap">
                                    <i class="bi bi-x-circle"></i> Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Dibuat --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Dibuat Pada
                        </div>
                        <div class="col-span-12 sm:col-span-9">
                            {{ $specialization->created_at->format('d M Y H:i') }}
                        </div>
                    </div>

                    {{-- Terakhir Diubah --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Terakhir Diubah
                        </div>
                        <div class="col-span-12 sm:col-span-9">
                            {{ $specialization->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                    <a href="{{ route('specializations.index') }}"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('specializations.edit', $specialization) }}"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="bi bi-pencil-square"></i>
                        Edit Spesialisasi
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
