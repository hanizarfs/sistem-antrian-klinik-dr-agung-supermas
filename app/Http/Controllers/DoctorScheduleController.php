<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Polyclinic;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DoctorScheduleController extends Controller
{
    /**
     * List semua jadwal
     */
    public function index()
    {
        $schedules = DoctorSchedule::with(['doctor', 'polyclinic'])
            ->latest()
            ->paginate(10);

        return view('doctor_schedules.index', compact('schedules'));
    }

    /**
     * Form tambah jadwal
     */
    public function create()
    {
        return view('doctor_schedules.create', [
            'doctors'         => Doctor::where('is_active', 1)->with('specializations')->get(),
            'polyclinics'     => Polyclinic::where('is_active', 1)->get(),
            'specializations' => Specialization::where('is_active', 1)->get(),
        ]);
    }

    public function store(Request $request)
    {
        /** =========================
         * VALIDASI DASAR
         * ========================= */
        $request->validate([
            'doctor_id'         => 'required|exists:doctors,id',
            'polyclinic_id'     => 'required|exists:polyclinics,id',

            'schedules' => 'required|array',

            'schedules.*.*.start_time' => 'required|date_format:H:i',
            'schedules.*.*.end_time'   => 'required|date_format:H:i',

            'schedules.*.*.room'      => 'nullable|string|max:255',
            'schedules.*.*.quota'     => 'nullable|integer|min:1',
            'schedules.*.*.is_active' => 'required|in:0,1',
        ]);

        $insertData = [];
        $hasValidSession = false;
        $sessionChecker = [];

        foreach ($request->schedules as $day => $sessions) {

            if (!is_array($sessions)) continue;

            foreach ($sessions as $session) {

                if (empty($session['start_time']) || empty($session['end_time'])) {
                    continue;
                }

                /** 🔴 VALIDASI END > START */
                if ($session['end_time'] <= $session['start_time']) {
                    throw ValidationException::withMessages([
                        'schedules' =>
                        "Jam selesai harus lebih besar dari jam mulai (Hari {$day})."
                    ]);
                }

                /** 🔴 BENTROK SESAMA INPUT */
                $sessionChecker[$day] ??= [];

                foreach ($sessionChecker[$day] as $existing) {
                    if (
                        $session['start_time'] < $existing['end_time'] &&
                        $session['end_time'] > $existing['start_time']
                    ) {
                        throw ValidationException::withMessages([
                            'schedules' =>
                            "Jadwal bentrok dalam input: Hari {$day} "
                                . "{$existing['start_time']} - {$existing['end_time']} "
                                . "bentrok dengan {$session['start_time']} - {$session['end_time']}."
                        ]);
                    }
                }

                $sessionChecker[$day][] = [
                    'start_time' => $session['start_time'],
                    'end_time'   => $session['end_time'],
                ];

                /** 🔴 BENTROK DATABASE */
                $conflict = DoctorSchedule::where('doctor_id', $request->doctor_id)
                    ->where('day_of_week', $day)
                    ->where(function ($q) use ($session) {
                        $q->where('start_time', '<', $session['end_time'])
                            ->where('end_time', '>', $session['start_time']);
                    })
                    ->exists();

                if ($conflict) {
                    throw ValidationException::withMessages([
                        'schedules' =>
                        "Jadwal bentrok: Dokter sudah memiliki jadwal hari {$day} "
                            . "pada jam {$session['start_time']} - {$session['end_time']}."
                    ]);
                }

                $hasValidSession = true;

                $insertData[] = [
                    'doctor_id'         => $request->doctor_id,
                    'polyclinic_id'     => $request->polyclinic_id,
                    'day_of_week'       => $day,
                    'start_time'        => $session['start_time'],
                    'end_time'          => $session['end_time'],
                    'room'              => $session['room'] ?? null,
                    'quota'             => $session['quota'] ?? null,
                    'is_active'         => (int) $session['is_active'],
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
            }
        }

        if (!$hasValidSession) {
            throw ValidationException::withMessages([
                'schedules' => 'Minimal 1 sesi jadwal dokter harus diisi.'
            ]);
        }

        DoctorSchedule::insert($insertData);

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }


    /**
     * Detail jadwal
     */
    public function show(DoctorSchedule $doctorSchedule)
    {
        // load relasi jadwal yang diperlukan
        $doctorSchedule->load(['doctor', 'polyclinic', 'queues']);

        // ambil dokter terkait jadwal ini
        $doctor = Doctor::with('specializations')
            ->where('is_active', 1)
            ->find($doctorSchedule->doctor_id); // ambil berdasar doctor_id

        return view('doctor_schedules.show', compact('doctorSchedule', 'doctor'));
    }

    /**
     * Form edit jadwal
     */
    public function edit(DoctorSchedule $doctorSchedule)
    {
        return view('doctor_schedules.edit', [
            'doctorSchedule' => $doctorSchedule,
            'doctors'        => Doctor::where('is_active', 1)->with('specializations')->get(),
            'polyclinics'    => Polyclinic::where('is_active', 1)->get(),
            'specializations' => Specialization::where('is_active', 1)->get(),
        ]);
    }

    /**
     * Update jadwal
     */
    public function update(Request $request, DoctorSchedule $doctorSchedule)
    {
        /** =========================
         * NORMALISASI JAM (AMAN)
         * ========================= */
        $request->merge([
            'start_time' => substr($request->start_time, 0, 5),
            'end_time'   => substr($request->end_time, 0, 5),
        ]);

        /** =========================
         * VALIDASI
         * ========================= */
        $validated = $request->validate([
            'doctor_id'         => 'required|exists:doctors,id',
            'polyclinic_id'     => 'required|exists:polyclinics,id',
            'day_of_week'       => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',

            'start_time'        => 'required|date_format:H:i',
            'end_time'          => 'required|date_format:H:i',

            'room'              => 'nullable|string|max:255',
            'quota'             => 'nullable|integer|min:1',
            'is_active'         => 'required|in:0,1',
            'notes'             => 'nullable|string|max:500',
        ]);

        /** =========================
         * TAMBAH DETIK
         * ========================= */
        $validated['start_time'] .= ':00';
        $validated['end_time']   .= ':00';

        /** =========================
         * END > START
         * ========================= */
        if ($validated['end_time'] <= $validated['start_time']) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.'
            ]);
        }

        /** =========================
         * CEK BENTROK (KECUALI DIRI SENDIRI)
         * ========================= */
        $conflict = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('id', '!=', $doctorSchedule->id)
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'start_time' => 'Jadwal bentrok dengan jadwal lain.'
            ]);
        }

        /** =========================
         * UPDATE
         * ========================= */
        $doctorSchedule->update([
            'doctor_id'         => $validated['doctor_id'],
            'polyclinic_id'     => $validated['polyclinic_id'],
            'day_of_week'       => $validated['day_of_week'],
            'start_time'        => $validated['start_time'],
            'end_time'          => $validated['end_time'],
            'room'              => $validated['room'],
            'quota'             => $validated['quota'],
            'is_active'         => (int) $validated['is_active'],
            'notes'             => $validated['notes'],
        ]);

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    /**
     * Hapus jadwal
     */
    public function destroy(DoctorSchedule $doctorSchedule)
    {
        $doctorSchedule->delete();

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    /**
     * Update status aktif (AJAX)
     */
    public function updateStatus(Request $request, DoctorSchedule $doctorSchedule)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $doctorSchedule->update([
            'is_active' => (bool) $validated['is_active'],
        ]);

        return response()->json([
            'success'   => true,
            'is_active' => $doctorSchedule->is_active,
        ]);
    }
}
