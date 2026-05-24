<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\NfcCard;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'serial_number' => 'required|string',
            'subject'       => 'nullable|string|max:100',
        ]);

        $serialNumber = strtoupper(trim($request->serial_number));
        $subject      = $request->subject ?? 'Umum';
        $now          = Carbon::now('Asia/Jakarta');
        $today        = $now->toDateString();
        $timeIn       = $now->toTimeString();

        // Cari kartu NFC
        $card = NfcCard::with('student')
            ->where('serial_number', $serialNumber)
            ->where('is_active', true)
            ->first();

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu NFC tidak dikenali atau belum terdaftar.',
                'serial'  => $serialNumber,
            ], 404);
        }

        $student = $card->student;

        // Cek apakah sudah absen hari ini
        $existing = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->where('subject', $subject)
            ->first();

        if ($existing) {
            return response()->json([
                'success'   => false,
                'message'   => "{$student->name} sudah absen hari ini.",
                'student'   => $this->formatStudent($student, $existing),
                'duplicate' => true,
            ], 200);
        }

        // Tentukan status hadir atau terlambat
        $batasJam = Carbon::createFromTimeString('08:00:00', 'Asia/Jakarta');
        $status   = $now->greaterThan($batasJam) ? 'terlambat' : 'hadir';

        // Simpan absensi
        $attendance = Attendance::create([
            'student_id'    => $student->id,
            'serial_number' => $serialNumber,
            'date'          => $today,
            'time_in'       => $timeIn,
            'status'        => $status,
            'subject'       => $subject,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Absensi berhasil untuk {$student->name}.",
            'student' => $this->formatStudent($student, $attendance),
        ], 201);
    }

    public function registerCard(Request $request)
    {
        $request->validate([
            'serial_number' => 'required|string|unique:nfc_cards,serial_number',
            'student_id'    => 'required|exists:students,id',
        ]);

        $card = NfcCard::create([
            'student_id'    => $request->student_id,
            'serial_number' => strtoupper(trim($request->serial_number)),
            'is_active'     => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kartu berhasil didaftarkan.',
            'card'    => $card->load('student'),
        ], 201);
    }

    public function todayReport(Request $request)
    {
        $subject = $request->subject ?? null;
        $today   = Carbon::now('Asia/Jakarta')->toDateString();

        $query = Attendance::with('student')->where('date', $today);

        if ($subject) {
            $query->where('subject', $subject);
        }

        $records   = $query->orderBy('time_in')->get();
        $hadir     = $records->where('status', 'hadir')->count();
        $terlambat = $records->where('status', 'terlambat')->count();

        return response()->json([
            'date'      => $today,
            'total'     => $records->count(),
            'hadir'     => $hadir,
            'terlambat' => $terlambat,
            'records'   => $records->map(fn($a) => [
                'name'    => $a->student->name,
                'nim'     => $a->student->nim,
                'time_in' => $a->time_in,
                'status'  => $a->status,
            ]),
        ]);
    }

    public function students()
    {
        $students = Student::with('activeCard')->orderBy('name')->get()
            ->map(fn($s) => [
                'id'          => $s->id,
                'nim'         => $s->nim,
                'name'        => $s->name,
                'class'       => $s->class,
                'has_card'    => $s->activeCard !== null,
                'card_serial' => $s->activeCard?->serial_number,
            ]);

        return response()->json($students);
    }

    private function formatStudent(Student $student, Attendance $attendance): array
    {
        return [
            'id'      => $student->id,
            'nim'     => $student->nim,
            'name'    => $student->name,
            'class'   => $student->class,
            'time_in' => $attendance->time_in,
            'status'  => $attendance->status,
            'subject' => $attendance->subject,
            'date'    => $attendance->date,
        ];
    }
}