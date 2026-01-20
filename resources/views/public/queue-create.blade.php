<x-guest-layout :title="'Ambil Nomor Antrian'">

    <style>
        @keyframes blink {

            0%,
            100% {
                opacity: 0.3;
            }

            20%,
            80% {
                opacity: 1;
            }
        }

        .blink {
            animation: blink 1.5s infinite;
        }

        /* Modal / Popup jika perlu */
        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
        }
    </style>

    <div class="min-h-screen  flex items-center justify-center px-4 py-6">

        <div class="w-full max-w-md">

            <!-- CARD UTAMA -->
            <div class="bg-white rounded-3xl shadow-xl p-6 space-y-6">

                <!-- HEADER -->
                <div class="text-center space-y-2">
                    <img src="{{ asset('logo.webp') }}" alt="Logo" class="w-24 h-24 mx-auto object-contain">
                    <h2 class="text-2xl font-extrabold text-gray-800">Ambil Nomor Antrian</h2>
                    <p class="text-sm text-gray-500">Silakan lengkapi data di bawah</p>
                </div>

                <!-- ALERT ERROR -->
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM -->
                <form method="POST" action="{{ route('queue.public.store') }}" class="space-y-5">
                    @csrf

                    <!-- POLI / DOKTER -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Pilih Poli / Dokter <span class="text-red-500">*</span>
                        </label>
                        <select name="doctor_schedule_id" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-700
                                   focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Poli & Dokter --</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}"
                                    {{ old('doctor_schedule_id') == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->polyclinic->name }} — {{ $schedule->doctor->name }}
                                    ({{ substr($schedule->start_time, 0, 5) }} -
                                    {{ substr($schedule->end_time, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- NAMA -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Pasien <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="patient_name" value="{{ old('patient_name') }}" required
                            placeholder="Contoh: Budi Santoso"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-700
                                   focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- NO HP -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            No. HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="patient_phone" value="{{ old('patient_phone') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-700
                                   focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-400 mt-1">Digunakan untuk cek status antrian</p>
                    </div>

                    <!-- SUBMIT -->
                    <button type="submit"
                        class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition">
                        <i class="bi bi-ticket-fill"></i>
                        Ambil Nomor Antrian
                    </button>

                </form>

                <!-- FOOTER -->
                <div class="mt-6 text-center text-xs text-gray-400">
                    © {{ date('Y') }} Sistem Antrian Klinik
                </div>

            </div>
        </div>
    </div>

    <!-- Tambahkan SweetAlert jika ada message -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonColor: '#3085d6'
            });
        @endif
    </script>

</x-guest-layout>
