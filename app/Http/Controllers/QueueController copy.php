<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\DoctorSchedule;
use App\Models\Polyclinic;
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
            Queue::create([
                'doctor_schedule_id' => $schedule->id,
                'patient_name'       => $request->patient_name,
                'patient_phone'      => $request->patient_phone,
                'queue_code'         => $queueCode,
                'queue_number'       => $queueNumber,
                'queue_date_time'    => now(),
                'status'             => 'Menunggu',
            ]);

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

    /* =====================================================
    | ADMIN - UPDATE STATUS (INLINE)
    ===================================================== */
    public function updateStatus(Request $request, Queue $queue)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Sedang Dilayani,Selesai,Batal,Lewat',
        ]);

        $queue->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Status antrian berhasil diperbarui',
        ]);
    }


    /* =====================================================
     | FLOW ANTRIAN
     ===================================================== */

    public function call(Queue $queue)
    {
        $queue->update([
            'status' => 'Sedang Dilayani',
            'called_at' => now(),
        ]);

        return back()->with('success', 'Pasien dipanggil');
    }

    public function serve(Queue $queue)
    {
        $queue->update([
            'served_at' => now(),
        ]);

        return back()->with('success', 'Pasien mulai dilayani');
    }

    public function finish(Queue $queue)
    {
        $queue->update([
            'status' => 'Selesai',
            'finished_at' => now(),
        ]);

        return back()->with('success', 'Pelayanan selesai');
    }

    public function cancel(Queue $queue)
    {
        $queue->update([
            'status' => 'Batal',
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Antrian dibatalkan');
    }

    /* =====================================================
     | PUBLIK - CEK ANTRIAN
     ===================================================== */
    public function myQueue(Request $request)
    {
        $request->validate([
            'queue_code' => 'required',
            'patient_phone' => 'required',
        ]);

        $queue = Queue::with('doctorSchedule.doctor')
            ->where('queue_code', $request->queue_code)
            ->where('patient_phone', $request->patient_phone)
            ->firstOrFail();

        return view('public.my-queue', compact('queue'));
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

        return view('public.take-queue', compact('schedules'));
    }
}
