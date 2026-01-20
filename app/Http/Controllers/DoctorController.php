<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Queue;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function index()
    {
        // Tampilkan semua dokter terbaru
        $doctors = Doctor::latest()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'       => 'required|string|max:255',
            'sip'        => 'nullable|string|max:50|unique:doctors,sip',
            'email'      => 'nullable|email|unique:doctors,email',
            'phone'      => 'nullable|string|max:20',
            'gender'     => 'nullable|in:Laki-laki,Perempuan,Lainnya',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string|max:500',
            'is_active'  => 'boolean',
        ]);

        // Simpan dokter baru
        Doctor::create([
            'name'       => $request->name,
            'sip'        => $request->sip,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'gender'     => $request->gender,
            'birth_date' => $request->birth_date,
            'address'    => $request->address,
            'is_active'  => $request->is_active ?? 1, // default aktif
        ]);

        return redirect()->route('doctors.index')
            ->with('success', 'Dokter berhasil ditambahkan!');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'doctor_schedule_id' => 'required|exists:doctor_schedules,id',
    //         'patient_name' => 'required|string|max:100',
    //         'patient_phone' => 'required|string|max:20',
    //     ]);

    //     $schedule = DoctorSchedule::with('doctor', 'polyclinic')
    //         ->where('id', $request->doctor_schedule_id)
    //         ->where('is_active', true)
    //         ->firstOrFail();

    //     $today = Carbon::now();
    //     $todayName = $today->translatedFormat('l');
    // // Senin, Selasa, dst (pastikan locale id)

    //     /** 🔴 VALIDASI HARI */
    //     if ($schedule->day_of_week !== $todayName) {
    //         return back()->withErrors([
    //             'doctor_schedule_id' => 'Jadwal dokter tidak tersedia hari ini'
    //         ]);
    //     }

    //     /** 🔴 VALIDASI JAM (OPSIONAL, UNTUK BATASI TERLALU DINI) */
    //     if ($today->format('H:i') > $schedule->end_time) {
    //         return back()->withErrors([
    //             'doctor_schedule_id' => 'Jam praktik dokter sudah berakhir'
    //         ]);
    //     }

    //     /** 🔴 VALIDASI KUOTA */
    //     $todayQueueCount = Queue::where('doctor_schedule_id', $schedule->id)
    //         ->whereDate('queue_date_time', $today->toDateString())
    //         ->count();

    //     if ($schedule->quota && $todayQueueCount >= $schedule->quota) {
    //         return back()->withErrors([
    //             'doctor_schedule_id' => 'Kuota antrian dokter sudah penuh'
    //         ]);
    //     }

    //     DB::transaction(function () use ($request, $schedule, $today, $todayQueueCount) {

    //         $queueNumber = $todayQueueCount + 1;

    //         Queue::create([
    //             'doctor_schedule_id' => $schedule->id,
    //             'polyclinic_id' => $schedule->polyclinic_id,
    //             'patient_name' => $request->patient_name,
    //             'patient_phone' => $request->patient_phone,
    //             'queue_number' => $queueNumber,
    //             'queue_code' => strtoupper(
    //                 $schedule->polyclinic->code ?? 'POL'
    //             ) . '-' . now()->format('Ymd') . '-' . str_pad($queueNumber, 3, '0', STR_PAD_LEFT),
    //             'queue_date_time' => now(),
    //             'status' => 'Menunggu',
    //         ]);
    //     });

    //     return redirect()
    //         ->route('queues.index')
    //         ->with('success', 'Antrian berhasil dibuat');
    // }


    public function show(Doctor $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'sip'        => 'nullable|string|max:50|unique:doctors,sip,' . $doctor->id,
            'email'      => 'nullable|email|unique:doctors,email,' . $doctor->id,
            'phone'      => 'nullable|string|max:20',
            'gender'     => 'nullable|in:Laki-laki,Perempuan,Lainnya',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string|max:500',
            'is_active'  => 'boolean',
        ]);

        $doctor->update($request->only([
            'name',
            'sip',
            'email',
            'phone',
            'gender',
            'birth_date',
            'address',
            'is_active'
        ]));

        return redirect()->route('doctors.index')
            ->with('success', 'Dokter berhasil diubah!');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')
            ->with('success', 'Dokter berhasil dihapus!');
    }

    public function updateStatus(Request $request, Doctor $doctor)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $doctor->update([
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'success'   => true,
            'is_active' => $doctor->is_active
        ]);
    }

    public function editSpecializations(Doctor $doctor)
    {
        $specializations = Specialization::where('is_active', 1)->get();
        $assigned = $doctor->specializations()->pluck('specialization_id')->toArray();

        return view('doctors.edit-specializations', compact('doctor', 'specializations', 'assigned'));
    }

    public function updateSpecializations(Request $request, Doctor $doctor)
    {
        // validasi input
        $request->validate([
            'specializations' => 'nullable|array',
            'specializations.*' => 'exists:specializations,id'
        ]);

        // sync relasi many-to-many
        $doctor->specializations()->sync($request->specializations ?? []);

        return redirect()->route('doctors.index')->with('success', 'Spesialisasi dokter berhasil diperbarui.');
    }
}
