@php
    use App\Models\Doctor;
    use App\Models\Polyclinic;
    use App\Models\Specialization;
    use App\Models\Queue;

    use Illuminate\Support\Facades\DB;
    use Carbon\Carbon;

@endphp

{{-- SELECT
    q.id AS queue_id,
    q.doctor_schedule_id,
    q.patient_name,
    q.patient_phone,
    q.queue_code,
    q.queue_number,
    q.queue_date_time,
    q.status,
    q.called_at,
    q.served_at,
    q.finished_at,
    q.cancelled_at,
    q.created_at AS queue_created_at,
    q.updated_at AS queue_updated_at,

    dsch.id AS doctor_schedule_id,
    dsch.doctor_id,
    dsch.polyclinic_id,
    dsch.day_of_week,
    dsch.start_time,
    dsch.end_time,
    dsch.room,
    dsch.notes,
    dsch.is_active,
    dsch.quota,
    dsch.created_at AS schedule_created_at,
    dsch.updated_at AS schedule_updated_at,

    doc.id AS doctor_id,
    doc.name AS doctor_name,

    poli.id AS polyclinic_id,
    poli.name AS polyclinic_name,
    poli.code AS polyclinic_code,
    poli.is_active AS polyclinic_is_active

FROM `queues` AS q
JOIN `doctor_schedules` AS dsch
    ON q.doctor_schedule_id = dsch.id
JOIN `doctors` AS doc
    ON dsch.doctor_id = doc.id
JOIN `polyclinics` AS poli
    ON dsch.polyclinic_id = poli.id
WHERE DATE(q.queue_date_time) = CURDATE(); --}}

<x-app-layout :title="'Dashboard'">
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ __('Ringkasan dan kontrol seluruh sistem') }}
            </p>
        </div>
    </x-slot>

    {{-- Session Success --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('success') }}",
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    @php
        $doctorsCount = Doctor::count();
        $specializationsCount = Specialization::count();
        $polyclinicsCount = Polyclinic::count();
        $queuesTodayCount = Queue::whereDate('queue_date_time', now())->count();
        $queuesWaiting = Queue::where('status', 'Menunggu')->count();
        $queuesServing = Queue::where('status', 'Sedang Dilayani')->count();

        $polyclinics = Polyclinic::all();

        // tanggal hari ini
        $today = Carbon::now()->startOfDay();
        $tomorrow = Carbon::now()->addDay()->startOfDay();

        // ambil semua queue hari ini dengan relasi
        $queuesToday = Queue::with('doctorSchedule.polyclinic')
            ->where('queue_date_time', '>=', $today)
            ->where('queue_date_time', '<', $tomorrow)
            ->get();

        // hitung per poliklinik
        $queueCountsArr = [];
        foreach ($polyclinics as $p) {
            $queueCountsArr[] = $queuesToday
                ->filter(function ($q) use ($p) {
                    return $q->doctorSchedule && $q->doctorSchedule->polyclinic_id === $p->id;
                })
                ->count();
        }

        $latestQueues = Queue::with('doctorSchedule.polyclinic', 'doctorSchedule.doctor')
            ->orderByDesc('queue_date_time')
            ->take(10)
            ->get();
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Cards Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-blue-600 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Dokter</h3>
                    <p class="text-2xl font-bold">{{ $doctorsCount }}</p>
                </div>
                <div class="bg-green-600 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Spesialisasi</h3>
                    <p class="text-2xl font-bold">{{ $specializationsCount }}</p>
                </div>
                <div class="bg-yellow-500 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Poliklinik</h3>
                    <p class="text-2xl font-bold">{{ $polyclinicsCount }}</p>
                </div>
                <div class="bg-red-600 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Antrian Hari Ini</h3>
                    <p class="text-2xl font-bold">{{ $queuesTodayCount }}</p>
                </div>
                <div class="bg-indigo-600 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Sedang Dilayani</h3>
                    <p class="text-2xl font-bold">{{ $queuesServing }}</p>
                </div>
                <div class="bg-gray-700 text-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-semibold">Menunggu</h3>
                    <p class="text-2xl font-bold">{{ $queuesWaiting }}</p>
                </div>
            </div>

            {{-- Chart Antrian Per Poliklinik --}}
            {{-- <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Antrian Per Poliklinik Hari Ini</h3>
                <canvas id="queueChart" class="w-full h-64"></canvas>

                @php
                    dd($queuesToday);
                @endphp
            </div> --}}

            {{-- Tabel Antrian Terbaru --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">10 Antrian Terbaru</h3>
                {{-- Tombol Kontrol Antrian --}}
                <div class="flex flex-wrap gap-4 mb-6">
                    <a href="{{ url('/queues') }}"
                        class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        <i class="bi bi-card-list text-lg"></i> {{-- ikon list --}}
                        Lihat Detail Antrian
                    </a>

                    <a href="{{ url('/display') }}" target="_blank"
                        class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                        <i class="bi bi-tv text-lg"></i> {{-- ikon TV --}}
                        Tampilkan Display TV
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Dokter</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Poliklinik
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nomor
                                    Antrian</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($latestQueues as $key => $q)
                                <tr>
                                    <td class="px-4 py-2">{{ $key + 1 }}</td>
                                    <td class="px-4 py-2">{{ $q->patient_name }}</td>
                                    <td class="px-4 py-2">{{ $q->doctorSchedule->doctor->name }}</td>
                                    <td class="px-4 py-2">{{ $q->doctorSchedule->polyclinic->name }}</td>
                                    <td class="px-4 py-2">{{ $q->queue_code }}</td>
                                    <td class="px-4 py-2">{{ $q->status }}</td>
                                    <td class="px-4 py-2">{{ $q->queue_date_time->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('queueChart').getContext('2d');

            const labels = [
                @foreach ($polyclinics as $p)
                    "{{ $p->name }}",
                @endforeach
            ];

            const data = {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Antrian',
                    data: [{{ implode(',', $queueCountsArr) }}],
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                }]
            };

            new Chart(document.getElementById('queueChart').getContext('2d'), {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
