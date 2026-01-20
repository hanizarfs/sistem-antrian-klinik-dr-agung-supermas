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
                    ->route('queue.public.success', $queue->queue_code);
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
            'status'             => 'required|in:Menunggu,Dipanggil,Sedang Dilayani,Selesai,Batal,Lewat',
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

    /* =====================================================
     | ADMIN ACTIONS
     ===================================================== */
    public function call(Queue $queue)
    {
        return $this->handleStatusChange('Dipanggil', $queue);
    }

    public function serve(Queue $queue)
    {
        return $this->handleStatusChange('Sedang Dilayani', $queue);
    }

    public function finish(Queue $queue)
    {
        return $this->handleStatusChange('Selesai', $queue);
    }

    public function cancel(Queue $queue)
    {
        return $this->handleStatusChange('Batal', $queue);
    }

    public function skip(Queue $queue)
    {
        return $this->handleStatusChange('Lewat', $queue);
    }

    public function updateStatus(Request $request, Queue $queue)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Dipanggil,Sedang Dilayani,Selesai,Batal,Lewat',
        ]);

        return $this->handleStatusChange($request->status, $queue);
    }



    /* =====================================================
      | CORE STATUS HANDLER
      ===================================================== */
    private function handleStatusChange(string $status, Queue $queue)
    {
        $data = ['status' => $status];

        switch ($status) {
            case 'Dipanggil':
                if (!$queue->called_at) {
                    $data['called_at'] = now();
                }
                break;

            case 'Sedang Dilayani':
                if (!$queue->served_at) {
                    $data['served_at'] = now();
                }
                break;

            case 'Selesai':
                if (!$queue->served_at) {
                    $data['served_at'] = now();
                }
                $data['finished_at'] = now();
                break;

            case 'Batal':
                $data['cancelled_at'] = now();
                break;

            case 'Lewat':
                $data['finished_at'] = now();
                break;

            case 'Menunggu':
                $data['called_at'] = null;
                $data['served_at'] = null;
                $data['finished_at'] = null;
                $data['cancelled_at'] = null;
                break;
        }

        $queue->update($data);

        return response()->json([
            'message' => "Status diubah ke {$status}",
            'status'  => $status
        ]);
    }

    public function activeJson()
    {
        $queues = Queue::with(['doctorSchedule.doctor', 'doctorSchedule.polyclinic'])
            ->whereIn('status', ['Menunggu', 'Sedang Dilayani'])
            ->orderBy('queue_number')
            ->get();

        return response()->json($queues);
    }

    // QueueController.php
    public function activePublicJson()
    {
        $queues = Queue::with(['doctorSchedule.doctor', 'doctorSchedule.polyclinic'])
            ->whereIn('status', ['Menunggu', 'Dipanggil', 'Sedang Dilayani'])
            ->orderBy('queue_number')
            ->get();

        // Format JSON sesuai Blade
        $queuesJson = $queues->map(fn($q) => [
            'id' => $q->id,
            'queue_code' => $q->queue_code,
            'queue_number' => $q->queue_number,
            'patient_name' => $q->patient_name,
            'patient_phone' => $q->patient_phone,
            'status' => $q->status,
            'queue_date_time' => $q->queue_date_time->toDateTimeString(),
            'doctor_schedule' => $q->doctorSchedule ? [
                'id' => $q->doctorSchedule->id,
                'doctor' => $q->doctorSchedule->doctor ? [
                    'id' => $q->doctorSchedule->doctor->id,
                    'name' => $q->doctorSchedule->doctor->name
                ] : null,
                'polyclinic' => $q->doctorSchedule->polyclinic ? [
                    'id' => $q->doctorSchedule->polyclinic->id,
                    'name' => $q->doctorSchedule->polyclinic->name
                ] : null
            ] : null,
        ]);

        return response()->json($queuesJson);
    }

    // QueueController.php
    public function tableQueuePublicJson()
    {
        $queues = Queue::with(['doctorSchedule.doctor', 'doctorSchedule.polyclinic'])
            ->whereIn('status', ['Menunggu', 'Dipanggil', 'Sedang Dilayani', 'Selesai', 'Batal', 'Lewat'])
            ->orderBy('queue_number')
            ->get();

        // Format JSON sesuai Blade
        $queuesJson = $queues->map(fn($q) => [
            'id' => $q->id,
            'queue_code' => $q->queue_code,
            'queue_number' => $q->queue_number,
            'patient_name' => $q->patient_name,
            'patient_phone' => $q->patient_phone,
            'status' => $q->status,
            'queue_date_time' => $q->queue_date_time->toDateTimeString(),
            'doctor_schedule' => $q->doctorSchedule ? [
                'id' => $q->doctorSchedule->id,
                'doctor' => $q->doctorSchedule->doctor ? [
                    'id' => $q->doctorSchedule->doctor->id,
                    'name' => $q->doctorSchedule->doctor->name
                ] : null,
                'polyclinic' => $q->doctorSchedule->polyclinic ? [
                    'id' => $q->doctorSchedule->polyclinic->id,
                    'name' => $q->doctorSchedule->polyclinic->name
                ] : null
            ] : null,
        ]);

        return response()->json($queuesJson);
    }


    private function calculateAverageServiceTime($schedule)
    {
        $setting = SystemSetting::first();

        // 1. seed data awal
        $durations = array_fill(
            0,
            $setting->initial_patient_count,
            $setting->initial_patient_duration
        );

        // 2. ambil pasien yang SUDAH SELESAI
        $finishedQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->whereNotNull('served_at')
            ->whereNotNull('finished_at')
            ->orderBy('queue_number')
            ->get();

        foreach ($finishedQueues as $q) {
            $durations[] = ceil(
                (strtotime($q->finished_at) - strtotime($q->served_at)) / 60
            );
        }

        return array_sum($durations) / count($durations);
    }

    public function poll(Queue $queue)
    {
        // Load relasi yang dibutuhkan
        $queue->load('doctorSchedule');
        $schedule = $queue->doctorSchedule;

        $avgServiceTime = $this->calculateAverageServiceTime($schedule);

        // Antrian sedang dilayani
        $currentQueue = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Sedang Dilayani')
            ->orderBy('queue_number')
            ->first();

        $currentNumber = $currentQueue?->queue_number ?? 0;

        /* =============================
       HITUNG ESTIMASI (FINAL)
    ============================= */
        if (in_array($queue->status, ['Sedang Dilayani', 'Selesai', 'Batal', 'Lewat'])) {
            $estimatedWait = 0;
        } else {
            // Hitung jumlah pasien di depan saya yang aktif
            $blockingQueues = Queue::where('doctor_schedule_id', $schedule->id)
                ->whereIn('status', ['Menunggu', 'Dipanggil', 'Sedang Dilayani'])
                ->where('queue_number', '<', $queue->queue_number)
                ->count();

            $estimatedWait = $blockingQueues * $avgServiceTime;
        }

        // Ambil 5 antrian berikutnya
        $nextQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->whereIn('status', ['Menunggu', 'Dipanggil'])
            ->orderBy('queue_number')
            ->limit(5)
            ->get();

        return response()->json([
            'status'         => $queue->status,
            'queue_code'     => $queue->queue_code,
            'current_queue'  => $currentQueue?->queue_code,
            'estimated_wait' => $estimatedWait,
            'next_queues'    => $nextQueues->map(fn($q) => [
                'queue_code' => $q->queue_code,
                'patient_name' => $q->patient_name,
                'status' => $q->status,
            ]),
        ]);
    }

    public function publicShow(string $queue_code)
    {
        $queue = Queue::with(['doctorSchedule.doctor', 'doctorSchedule.polyclinic'])
            ->where('queue_code', $queue_code)
            ->first();

        if (!$queue) {
            return redirect()->to('/') // ganti '/' sesuai URL welcome
                ->with('error', 'Kode antrian tidak ditemukan.');
        }

        $schedule = $queue->doctorSchedule;
        $avgServiceTime = $this->calculateAverageServiceTime($schedule);

        $currentQueue = Queue::where('doctor_schedule_id', $schedule->id)
            ->where('status', 'Sedang Dilayani')
            ->orderBy('queue_number')
            ->first();

        $currentNumber = $currentQueue?->queue_number ?? 0;

        if (in_array($queue->status, ['Sedang Dilayani', 'Selesai', 'Batal', 'Lewat'])) {
            $estimatedWait = 0;
        } else {
            $blockingQueues = Queue::where('doctor_schedule_id', $schedule->id)
                ->whereIn('status', ['Menunggu', 'Dipanggil', 'Sedang Dilayani'])
                ->where('queue_number', '<', $queue->queue_number)
                ->count();

            $estimatedWait = $blockingQueues * $avgServiceTime;
        }

        $nextQueues = Queue::where('doctor_schedule_id', $schedule->id)
            ->whereIn('status', ['Menunggu', 'Dipanggil'])
            ->where('queue_number', '>=', $currentNumber)
            ->orderBy('queue_number')
            ->limit(5)
            ->get();

        return view('public.my-queue', compact(
            'queue',
            'estimatedWait',
            'avgServiceTime',
            'nextQueues',
            'currentQueue'
        ));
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
