<x-app-layout :title="'Assign Spesialisasi Dokter'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Assign Spesialisasi Dokter') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Assign spesialisasi untuk dokter ini') }}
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

            <form action="{{ route('doctors.specializations.update', $doctor->id) }}" method="POST">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">

                    {{-- Header Card --}}
                    <div class="px-6 py-4 border-b bg-white">
                        <h3 class="text-lg font-semibold text-gray-700">
                            Spesialisasi Dokter: {{ $doctor->name }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            Pilih spesialisasi yang ingin ditambahkan untuk dokter ini
                        </p>
                    </div>

                    {{-- Body Card --}}
                    <div class="divide-y">

                        @foreach ($specializations as $index => $spec)
                            <div
                                class="grid grid-cols-12 gap-4 px-6 py-4 items-center {{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                                <label for="spec-{{ $spec->id }}"
                                    class="col-span-12 sm:col-span-3 font-medium text-gray-600">
                                    {{ $spec->name }}
                                </label>
                                <div class="col-span-12 sm:col-span-9 flex items-center">
                                    <input type="checkbox" name="specializations[]" value="{{ $spec->id }}"
                                        id="spec-{{ $spec->id }}"
                                        class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                                        {{ in_array($spec->id, $assigned) ? 'checked' : '' }}>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- Footer Card --}}
                    <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                        <a href="{{ route('doctors.index') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <i class="bi bi-save"></i>
                            Simpan Spesialisasi
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</x-app-layout>
