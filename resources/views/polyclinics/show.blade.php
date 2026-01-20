<x-app-layout :title="'Detail Poliklinik'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Poliklinik') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Informasi lengkap mengenai poliklinik') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header Card --}}
                <div class="px-6 py-4 border-b bg-white">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Informasi Poliklinik
                    </h3>
                    <p class="text-sm text-gray-500">
                        Detail layanan dan data poliklinik terpilih
                    </p>
                </div>

                {{-- Body --}}
                <div class="divide-y">

                    {{-- Nama polyclinic --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Nama Poliklinik
                        </div>
                        <div class="col-span-12 sm:col-span-9 text-gray-800">
                            {{ $polyclinic->name }}
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Status
                        </div>
                        <div class="col-span-12 sm:col-span-9">
                            @if ($polyclinic->is_active)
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
                            {{ $polyclinic->created_at->format('d M Y H:i') }}
                        </div>
                    </div>

                    {{-- Terakhir Diubah --}}
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                        <div class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                            Terakhir Diubah
                        </div>
                        <div class="col-span-12 sm:col-span-9">
                            {{ $polyclinic->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                    <a href="{{ route('polyclinics.index') }}"
                        class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('polyclinics.edit', $polyclinic) }}"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="bi bi-pencil-square"></i>
                        Edit Poliklinik
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
