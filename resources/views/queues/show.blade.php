<x-app-layout :title="'Detail Antrian'">

    {{-- ================= HEADER ================= --}}
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Antrian
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap antrian pasien
            </p>
        </div>
    </x-slot>

    <div class="py-6 text-gray-900">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- ================= HEADER CARD ================= --}}
                <div class="px-6 py-4 border-b bg-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">
                            Kode Antrian:
                            <span class="text-blue-600">{{ $queue->queue_code }}</span>
                        </h3>
                        <p class="text-sm text-gray-500">
                            Dibuat pada {{ $queue->created_at->format('d M Y H:i') }}
                        </p>
                    </div>

                    {{-- Status Badge --}}
                    <span
                        class="px-3 py-1 rounded-full text-sm font-semibold
                        @class([
                            'bg-yellow-100 text-yellow-700' => $queue->status === 'Menunggu',
                            'bg-blue-100 text-blue-700' => $queue->status === 'Sedang Dilayani',
                            'bg-green-100 text-green-700' => $queue->status === 'Selesai',
                            'bg-red-100 text-red-700' => in_array($queue->status, ['Batal', 'Lewat']),
                        ])
                    ">
                        {{ $queue->status }}
                    </span>
                </div>

                {{-- ================= BODY ================= --}}
                <div class="divide-y">

                    {{-- ================= INFO PASIEN ================= --}}
                    <div class="px-6 py-4">
                        <h4 class="font-semibold text-gray-700 mb-3">
                            Informasi Pasien
                        </h4>

                        <div class="grid grid-cols-12 gap-4 text-sm">
                            <div class="col-span-4 text-gray-500">Nama Pasien</div>
                            <div class="col-span-8 font-medium">{{ $queue->patient_name }}</div>

                            <div class="col-span-4 text-gray-500">Nomor HP</div>
                            <div class="col-span-8 font-medium">{{ $queue->patient_phone }}</div>
                        </div>
                    </div>

                    {{-- ================= INFO ANTRIAN ================= --}}
                    <div class="px-6 py-4 bg-gray-50">
                        <h4 class="font-semibold text-gray-700 mb-3">
                            Informasi Antrian
                        </h4>

                        <div class="grid grid-cols-12 gap-4 text-sm">
                            <div class="col-span-4 text-gray-500">Nomor Antrian</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->queue_number }}
                            </div>

                            <div class="col-span-4 text-gray-500">Tanggal & Waktu</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->queue_date_time->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>

                    {{-- ================= INFO DOKTER & POLI ================= --}}
                    <div class="px-6 py-4">
                        <h4 class="font-semibold text-gray-700 mb-3">
                            Dokter & Poliklinik
                        </h4>

                        <div class="grid grid-cols-12 gap-4 text-sm">
                            <div class="col-span-4 text-gray-500">Dokter</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->doctorSchedule->doctor->name }}
                            </div>

                            <div class="col-span-4 text-gray-500">Poliklinik</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->doctorSchedule->polyclinic->name }}
                            </div>

                            <div class="col-span-4 text-gray-500">Hari Praktek</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->doctorSchedule->day_of_week }}
                            </div>

                            <div class="col-span-4 text-gray-500">Jam Praktek</div>
                            <div class="col-span-8 font-medium">
                                {{ \Carbon\Carbon::parse($queue->doctorSchedule->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($queue->doctorSchedule->end_time)->format('H:i') }}
                            </div>

                            <div class="col-span-4 text-gray-500">Ruangan</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->doctorSchedule->room ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- ================= TIMESTAMP STATUS ================= --}}
                    <div class="px-6 py-4 bg-gray-50">
                        <h4 class="font-semibold text-gray-700 mb-3">
                            Riwayat Status
                        </h4>

                        <div class="grid grid-cols-12 gap-4 text-sm">
                            <div class="col-span-4 text-gray-500">Dipanggil</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->called_at?->format('d M Y H:i') ?? '-' }}
                            </div>

                            <div class="col-span-4 text-gray-500">Mulai Dilayani</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->served_at?->format('d M Y H:i') ?? '-' }}
                            </div>

                            <div class="col-span-4 text-gray-500">Selesai</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->finished_at?->format('d M Y H:i') ?? '-' }}
                            </div>

                            <div class="col-span-4 text-gray-500">Dibatalkan</div>
                            <div class="col-span-8 font-medium">
                                {{ $queue->cancelled_at?->format('d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ================= FOOTER ================= --}}
                <div class="px-6 py-4 border-t flex justify-end gap-2 bg-white">
                    <a href="{{ route('queues.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Kembali
                    </a>

                    <a href="{{ route('queues.edit', $queue) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Edit Antrian
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
