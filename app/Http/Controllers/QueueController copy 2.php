<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\DoctorSchedule;
use App\Models\Polyclinic;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    /* =====================================================
     | ADMIN - LIST
     ===================================================== */
    public function index(Request $request)
    {
        $queues = Queue::with([
            'doctorSchedule.doctor',
            'doctorSchedule.polyclinic'
        ])
            ->when(
                $request->status,
                fn($q) => $q->where('status', $request->status)
            )
            ->when(
                $request->date,
                fn($q) => $q->whereDate('queue_date_time', $request->date)
            )
            ->orderBy('queue_date_time')
            ->orderBy('queue_number')
            ->paginate(15);

        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('queues.index', compact('queues', 'polyclinics'));
    }

    /* =====================================================
     | ADMIN - CREATE FORM
     ===================================================== */
    public function create()
    {
        $todayName = Carbon::now()->translatedFormat('l'); // Senin, Selasa, dst
        $nowTime   = Carbon::now()->format('H:i:s');

        $schedules = DoctorSchedule::with(['doctor', 'polyclinic'])
            ->where('is_active', true)
            ->where('day_of_week', $todayName)
            ->whereTime('end_time', '>', $nowTime)
            ->get()
            ->filter(function ($schedule) {
                if (!$schedule->quota) return true;

                $todayCount = $schedule->queues()
                    ->whereDate('queue_date_time', today())
                    ->count();

                return $todayCount < $schedule->quota;
            });

        return view('queues.create', compact('schedules'));
    }

    /* =====================================================
    | STORE (ADMIN & PUBLIK)
    ===================================================== */
    public function store(Request $request)
    {
        $request->validate([
            'doctor_schedule_id' => 'required|exists:doctor_schedules,id',
            'patient_name'       => 'required|string|max:255',
            'patient_phone'      => 'required|string|max:20',
        ]);

        return DB::transaction(function () use ($request) {

            $schedule = DoctorSchedule::with(['queues', 'polyclinic'])
                ->lockForUpdate()
                ->findOrFail($request->doctor_schedule_id);

            /* =========================================
            | VALIDASI HARI (harus hari ini)
            ========================================= */
            if (strtolower($schedule->day_of_week) !== strtolower(now()->translatedFormat('l'))) {
                abort(403, 'Jadwal ini bukan untuk hari ini');
            }

            /* =========================================
            | VALIDASI JAM PRAKTEK
            ========================================= */
            if (now()->format('H:i:s') > $schedule->end_time) {
                abort(403, 'Jadwal sudah berakhir');
            }

            /* =========================================
            | VALIDASI KUOTA
            ========================================= */
            if ($schedule->quota) {
                $todayCount = $schedule->queues()
                    ->whereDate('queue_date_time', today())
                    ->count();

                if ($todayCount >= $schedule->quota) {
                    abort(403, 'Kuota antrian sudah penuh');
                }
            }

            /* =========================================
            | GENERATE NOMOR ANTRIAN
            ========================================= */
            $lastQueue = $schedule->queues()
                ->whereDate('queue_date_time', today())
                ->max('queue_number');

            $queueNumber = ($lastQueue ?? 0) + 1;

            /* =========================================
            | GENERATE KODE POLIKLINIK (DARI NAME)
            | Poliklinik Anak -> PA
            ========================================= */
            $polyclinicName = $schedule->polyclinic->name;

            $ignoreWords = ['poliklinik', 'klinik'];

            $prefix = strtoupper($schedule->polyclinic->code);

            $queueCode = $prefix . '-' . str_pad($queueNumber, 3, '0', STR_PAD_LEFT);

            /* =========================================
            | SIMPAN ANTRIAN
            ========================================= */
            $queue = Queue::create([
                'doctor_schedule_id' => $schedule->id,
                'patient_name'       => $request->patient_name,
                'patient_phone'      => $request->patient_phone,
                'queue_code'         => $queueCode,
                'queue_number'       => $queueNumber,
                'queue_date_time'    => now(),
                'status'             => 'Menunggu',
            ]);

            /* ===============================
            | REDIRECT BERDASARKAN ROLE
            =============================== */
            if (request()->routeIs('queue.public.store')) {
                return redirect()
                    ->route('queue.public.success', $queue->id);
            }

            return redirect()
                ->route('queues.index')
                ->with('success', 'Antrian berhasil ditambahkan');
        });
    }


    /* =====================================================
     | ADMIN - DETAIL
     ===================================================== */
    public function show(Queue $queue)
    {
        $queue->load([
            'doctorSchedule.doctor',
            'doctorSchedule.polyclinic'
        ]);

        return view('queues.show', compact('queue'));
    }

    /* =====================================================
     | ADMIN - EDIT FORM
     ===================================================== */
    public function edit(Queue $queue)
    {
        $schedules = DoctorSchedule::with(['doctor', 'polyclinic'])->get();

        return view('queues.edit', compact('queue', 'schedules'));
    }

    /* =====================================================
     | ADMIN - UPDATE
     ===================================================== */
    public function update(Request $request, Queue $queue)
    {
        $request->validate([
            'doctor_schedule_id' => 'required|exists:doctor_schedules,id',
            'patient_name'       => 'required|string|max:255',
            'patient_phone'      => 'required|string|max:20',
            'status'             => 'required|in:Menunggu,Sedang Dilayani,Selesai,Batal,Lewat',
        ]);

        return DB::transaction(function () use ($request, $queue) {

            /* =========================================
             | JIKA JADWAL TIDAK BERUBAH
             ========================================= */
            if ($queue->doctor_schedule_id == $request->doctor_schedule_id) {

                $queue->update([
                    'patient_name'  => $request->patient_name,
                    'patient_phone' => $request->patient_phone,
                    'status'        => $request->status,
                ]);

                return redirect()
                    ->route('queues.index')
                    ->with('success', 'Data antrian berhasil diperbarui');
            }

            /* =========================================
             | JIKA JADWAL BERUBAH → PERLAKUKAN SEPERTI ANTRIAN BARU
             ========================================= */
            $schedule = DoctorSchedule::with(['queues', 'polyclinic'])
                ->lockForUpdate()
                ->findOrFail($request->doctor_schedule_id);

            // VALIDASI HARI
            if (strtolower($schedule->day_of_week) !== strtolower(now()->translatedFormat('l'))) {
                abort(403, 'Jadwal ini bukan untuk hari ini');
            }

            // VALIDASI JAM
            if (now()->format('H:i:s') > $schedule->end_time) {
                abort(403, 'Jadwal sudah berakhir');
            }

            // VALIDASI KUOTA
            if ($schedule->quota) {
                $todayCount = $schedule->queues()
                    ->whereDate('queue_date_time', today())
                    ->count();

                if ($todayCount >= $schedule->quota) {
                    abort(403, 'Kuota antrian sudah penuh');
                }
            }

            // GENERATE NOMOR BARU
            $lastQueue = $schedule->queues()
                ->whereDate('queue_date_time', today())
                ->max('queue_number');

            $queueNumber = ($lastQueue ?? 0) + 1;

            // GENERATE KODE (PAKAI CODE POLI LANGSUNG)
            $prefix    = strtoupper($schedule->polyclinic->code);
            $queueCode = $prefix . '-' . str_pad($queueNumber, 3, '0', STR_PAD_LEFT);

            // UPDATE DATA
            $queue->update([
                'doctor_schedule_id' => $schedule->id,
                'patient_name'       => $request->patient_name,
                'patient_phone'      => $request->patient_phone,
                'queue_number'       => $queueNumber,
                'queue_code'         => $queueCode,
                'queue_date_time'    => now(),
                'status'             => $request->status,
            ]);

            return redirect()
                ->route('queues.index')
                ->with('success', 'Data antrian berhasil diperbarui');
        });
    }

    /* =====================================================
     | ADMIN - DELETE
     ===================================================== */
    public function destroy(Queue $queue)
    {
        $queue->delete();

        return back()->with('success', 'Antrian berhasil dihapus');
    }

    public function updateStatus(Request $request, Queue $queue)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Sedang Dilayani,Selesai,Batal,Lewat',
        ]);

        $status = $request->status;
        $data = ['status' => $status];

        switch ($status) {
            case 'Sedang Dilayani':
                // Jika belum dipanggil, set called_at
                if (!$queue->called_at) {
                    $data['called_at'] = now();
                }
                break;

            case 'Selesai':
                // Jika belum mulai, set served_at dulu
                if (!$queue->served_at) {
                    $data['served_at'] = now();
                }
                // Set finished_at
                $data['finished_at'] = now();
                break;

            case 'Batal':
                if (!$queue->cancelled_at) {
                    $data['cancelled_at'] = now();
                }
                break;

            case 'Lewat':
                // Bisa set finished_at atau cancelled_at sesuai kebutuhan
                if (!$queue->finished_at && !$queue->cancelled_at) {
                    $data['finished_at'] = now();
                }
                break;

            case 'Menunggu':
                // Reset waktu terkait jika mau rollback ke menunggu
                $data['called_at'] = null;
                $data['served_at'] = null;
                $data['finished_at'] = null;
                $data['cancelled_at'] = null;
                break;
        }

        $queue->update($data);

        return response()->json([
            'message' => 'Status antrian berhasil diperbarui',
        ]);
    }

    /* =====================================================
    | PUBLIK - POLLING STATUS (TANPA API)
    ===================================================== */
    public function pollStatus(Queue $queue)
    {
        $queue->load('doctorSchedule');

        $currentQueue = Queue::where('doctor_schedule_id', $queue->doctor_schedule_id)
            ->where('status', 'Sedang Dilayani')
            ->latest('called_at')
            ->value('queue_code');

        return response()->json([
            'status'        => $queue->status,
            'queue_code'    => $queue->queue_code,
            'current_queue' => $currentQueue,
        ]);
    }




    /**
     * Hitung estimasi waktu tunggu pasien berdasarkan antrian dan system setting
     */
    public function getEstimatedWaitTime($queueId)
    {
        $queue = Queue::findOrFail($queueId);
        $schedule = $queue->doctorSchedule;
        $setting = SystemSetting::getActiveSettings();

        // Ambil semua pasien sebelum nomor kita
        $pastQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('queue_number', '<', $queue->queue_number)
            ->orderBy('queue_number')
            ->get();

        $waitTime = 0;

        foreach ($pastQueues as $pq) {
            if ($pq->served_at && $pq->finished_at) {
                // pasien sudah selesai → pakai durasi nyata
                $waitTime += ceil((strtotime($pq->finished_at) - strtotime($pq->served_at)) / 60);
            } elseif ($pq->queue_number <= $setting->initial_patient_count) {
                // pasien default pertama → pakai default setting
                $waitTime += $setting->initial_patient_duration;
            } else {
                // pasien belum selesai → pakai estimasi rata-rata pelayanan
                $waitTime += $setting->initial_patient_duration;
            }
        }

        return $waitTime; // hasil dalam menit
    }


    /**
     * PUBLIK / POLLING - Ambil data antrian secara realtime
     */
    public function poll(Queue $queue)
    {
        $queue->load(['doctorSchedule.doctor', 'doctorSchedule.polyclinic']);
        $schedule = $queue->doctorSchedule;
        $setting = SystemSetting::getActiveSettings();

        // ================= Ambil semua pasien sebelum nomor kita =================
        $pastQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('queue_number', '<', $queue->queue_number)
            ->orderBy('queue_number')
            ->get();

        // ================= Hitung rata-rata durasi pasien sebelumnya =================
        $durations = [];
        foreach ($pastQueues as $pq) {
            if ($pq->served_at && $pq->finished_at) {
                // pasien sudah selesai → pakai durasi nyata
                $durations[] = ceil((strtotime($pq->finished_at) - strtotime($pq->served_at)) / 60);
            } elseif ($pq->queue_number <= $setting->initial_patient_count) {
                // pasien default pertama → pakai initial_patient_duration
                $durations[] = $setting->initial_patient_duration;
            } else {
                // pasien belum selesai → pakai estimasi initial_patient_duration
                $durations[] = $setting->initial_patient_duration;
            }
        }

        // rata-rata waktu pelayanan pasien sebelumnya
        $avgServiceTime = count($durations) ? array_sum($durations) / count($durations) : $setting->initial_patient_duration;

        // ================= Nomor pasien yang sedang dilayani =================
        $currentQueue = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Sedang Dilayani')
            ->orderBy('queue_number')
            ->first();

        $currentNumber = $currentQueue ? $currentQueue->queue_number : 0;
        $myNumber = $queue->queue_number;

        // ================= Hitung jumlah pasien yang menunggu sebelum nomor kita =================
        $waitingPatients = max($myNumber - $currentNumber - 1, 0);

        // ================= Estimasi waktu tunggu =================
        $estimatedWait = round($waitingPatients * $avgServiceTime);

        // ================= Ambil 5 antrian berikutnya =================
        $nextQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Menunggu')
            ->where('queue_number', '>', $queue->queue_number)
            ->orderBy('queue_number')
            ->take(5)
            ->get()
            ->map(function ($q) {
                return [
                    'queue_code' => $q->queue_code,
                    'patient_name' => $q->patient_name,
                    'status' => $q->status,
                ];
            })
            ->toArray();

        return response()->json([
            'status' => $queue->status,
            'current_queue' => $currentQueue->queue_code ?? null,
            'estimated_wait' => round($estimatedWait),
            'next_queues' => $nextQueues,
        ]);
    }

    /**
     * PUBLIK - DETAIL ANTRIAN SAYA
     */
    public function publicShow(Queue $queue)
    {
        $queue->load(['doctorSchedule.doctor', 'doctorSchedule.polyclinic']);
        $schedule = $queue->doctorSchedule;
        $setting = SystemSetting::getActiveSettings();

        // ================= Ambil pasien sebelumnya =================
        $pastQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('queue_number', '<', $queue->queue_number)
            ->orderBy('queue_number')
            ->get();

        // ================= Hitung rata-rata durasi pasien sebelumnya =================
        $durations = [];
        foreach ($pastQueues as $pq) {
            if ($pq->served_at && $pq->finished_at) {
                $durations[] = ceil((strtotime($pq->finished_at) - strtotime($pq->served_at)) / 60);
            } elseif ($pq->queue_number <= $setting->initial_patient_count) {
                $durations[] = $setting->initial_patient_duration;
            } else {
                $durations[] = $setting->initial_patient_duration;
            }
        }

        $avgServiceTime = count($durations) ? array_sum($durations) / count($durations) : $setting->initial_patient_duration;

        // ================= Hitung estimasi tunggu pasien =================
        $currentQueue = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Sedang Dilayani')
            ->orderBy('queue_number')
            ->first();

        $currentNumber = $currentQueue ? $currentQueue->queue_number : 0;
        $myNumber = $queue->queue_number;

        $waitingPatients = max($myNumber - $currentNumber - 1, 0);
        $estimatedWait = round($waitingPatients * $avgServiceTime);

        // ================= Ambil 5 antrian berikutnya =================
        $nextQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Menunggu')
            ->where('queue_number', '>', $queue->queue_number)
            ->orderBy('queue_number')
            ->take(5)
            ->get();

        return view('public.my-queue', compact('queue', 'estimatedWait', 'nextQueues'));
    }








    /* =====================================================
    | PUBLIK - FORM AMBIL ANTRIAN
    ===================================================== */
    public function createPublic()
    {
        $todayName = Carbon::now()->translatedFormat('l');
        $nowTime   = Carbon::now()->format('H:i:s');

        $schedules = DoctorSchedule::with(['doctor', 'polyclinic'])
            ->where('is_active', true)
            ->where('day_of_week', $todayName)
            ->whereTime('end_time', '>', $nowTime)
            ->get()
            ->filter(function ($schedule) {
                if (!$schedule->quota) return true;

                $todayCount = $schedule->queues()
                    ->whereDate('queue_date_time', today())
                    ->count();

                return $todayCount < $schedule->quota;
            });

        return view('public.queue-create', compact('schedules'));
    }
}
