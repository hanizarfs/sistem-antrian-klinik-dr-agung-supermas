<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DoctorScheduleController extends Controller
{
    /**
     * Tampilkan semua jadwal dokter
     */
    public function index()
    {
        $schedules = DoctorSchedule::with('doctor')->get();
        return view('doctor_schedules.index', compact('schedules'));
    }

    /**
     * Tampilkan form create
     */
    public function create()
    {
        $doctors = Doctor::all();
        return view('doctor_schedules.create', compact('doctors'));
    }

    /**
     * Simpan jadwal baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id'   => 'required|exists:doctors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'status'      => 'nullable|boolean',
            'room'        => 'nullable|string|max:255',
            'notes'       => 'nullable|string|max:500',
        ]);

        // Cek bentrok jadwal
        $conflict = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'start_time' => ['Jadwal dokter bentrok dengan jadwal lain. Silakan pilih jam lain.'],
            ]);
        }

        DoctorSchedule::create($validated);

        return redirect()->route('doctor-schedules.index')->with('success', 'Jadwal dokter berhasil ditambahkan!');
    }


    public function show(DoctorSchedule $doctorSchedule)
    {
        return view('doctor_schedules.show', compact('doctorSchedule'));
    }

    /**
     * Tampilkan form edit
     */
    public function edit(DoctorSchedule $doctorSchedule)
    {
        $doctors = Doctor::all();
        return view('doctor_schedules.edit', compact('doctorSchedule', 'doctors'));
    }

    /**
     * Update jadwal dokter
     */
    public function update(Request $request, DoctorSchedule $doctorSchedule)
    {
        $validated = $request->validate([
            'doctor_id'   => 'required|exists:doctors,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'status'      => 'required|boolean',
            'room'        => 'nullable|string|max:255',
            'notes'       => 'nullable|string|max:500',
        ]);

        // Cek bentrok jadwal (kecuali jadwal yang sedang diupdate)
        $conflict = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('id', '!=', $doctorSchedule->id)
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'start_time' => ['Jadwal dokter bentrok dengan jadwal lain. Silakan pilih jam lain.'],
            ]);
        }

        $doctorSchedule->update($validated);

        return redirect()->route('doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil diperbarui!');
    }
    /**
     * Hapus jadwal dokter
     */
    public function destroy(DoctorSchedule $doctorSchedule)
    {
        $doctorSchedule->delete();
        return redirect()->route('doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil dihapus!');
    }
}
