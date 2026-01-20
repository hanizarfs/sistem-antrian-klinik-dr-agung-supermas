<x-app-layout :title="'Ubah Poliklinik'">

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ubah Poliklinik') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Perbarui data poliklinik') }}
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

            <form action="{{ route('polyclinics.update', $polyclinic) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Form Ubah Data Poliklinik
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    {{-- Body --}}
                    <div class="divide-y">

                        {{-- Nama Poliklinik --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Nama Poliklinik <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="text" name="name" class="w-full"
                                    value="{{ old('name', $polyclinic->name) }}" required
                                    placeholder="Contoh: polyclinic Penyakit Dalam" />
                            </div>
                        </div>

                        {{-- Kode Poliklinik --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Kode Poliklinik <span class="text-red-500">*</span>
                            </label>

                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="text" name="code" class="w-full"
                                    value="{{ old('code', $polyclinic->code) }}" required
                                    placeholder="Contoh: PD, PA, PU" />
                                <p class="text-xs text-gray-500 mt-1">
                                    Gunakan huruf besar & angka, tanpa spasi. Digunakan untuk kode antrian (contoh:
                                    <strong>PA-001</strong>).
                                </p>
                            </div>
                        </div>


                        {{-- Status --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>

                            <div class="col-span-12 sm:col-span-9">
                                <select name="is_active" class="w-full border-gray-300 rounded-md" required>
                                    <option value="1"
                                        {{ old('is_active', $polyclinic->is_active) == 1 ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', $polyclinic->is_active) == 0 ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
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

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Update polyclinic
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>
