<x-app-layout :title="'Ubah Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Ubah Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Perbarui data dokter yang sudah ada') }}
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error Handling --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('doctors.update', $doctor) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Form Ubah Data Dokter
                        </h3>
                        <p class="text-sm text-gray-500">
                            Field bertanda <span class="text-red-500">*</span> wajib diisi
                        </p>
                    </div>

                    {{-- Body --}}
                    <div class="divide-y">

                        {{-- Nama --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Nama Dokter <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="name" class="w-full" value="{{ old('name', $doctor->name) }}"
                                    required />
                            </div>
                        </div>

                        {{-- SIP --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                SIP
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="sip" class="w-full" value="{{ old('sip', $doctor->sip) }}"
                                    placeholder="Nomor SIP dokter" />
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Email
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="email" name="email" class="w-full"
                                    value="{{ old('email', $doctor->email) }}" />
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Telepon
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input name="phone" class="w-full"
                                    value="{{ old('phone', $doctor->phone) }}" />
                            </div>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Jenis Kelamin
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="gender" class="w-full border-gray-300 rounded-md">
                                    <option value="">Pilih</option>
                                    <option value="Laki-laki"
                                        {{ old('gender', $doctor->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="Perempuan"
                                        {{ old('gender', $doctor->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                    </option>
                                    <option value="Lainnya"
                                        {{ old('gender', $doctor->gender) == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Tanggal Lahir
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <x-text-input type="date" name="birth_date" class="w-full"
                                    value="{{ old('birth_date', $doctor->birth_date) }}" />
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-gray-50">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Alamat
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <textarea name="address" rows="2" class="w-full border-gray-300 rounded-md">{{ old('address', $doctor->address) }}</textarea>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center bg-white">
                            <label class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="col-span-12 sm:col-span-9">
                                <select name="is_active" class="w-full border-gray-300 rounded-md">
                                    <option value="1"
                                        {{ old('is_active', $doctor->is_active) == 1 ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', $doctor->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif
                                    </option>
                                </select>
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

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Update Dokter
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</x-app-layout>
