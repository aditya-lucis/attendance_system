<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceHistory;
use App\Models\Departement;
use App\Models\Employee;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class AtttendanceController extends Controller
{
    public function clockIn(Employee $employee)
    {
        $attendanceId = 'IN-' . str_pad(Attendance::count() + 1, 4, '0', STR_PAD_LEFT);

        Attendance::create([
            'employee_id' => $employee->employee_id, // pakai unique employee_id
            'attendance_id' => $attendanceId,
            'clock_in' => now(),
        ]);

        AttendanceHistory::create([
            'employee_id' => $employee->employee_id,
            'attendance_id' => $attendanceId,
            'date_attendance' => now(),
            'attendance_type' => 1,
            'description' => 'Absen Masuk'
        ]);

        return response()->json(['success' => true, 'message' => 'Clock In berhasil!']);
    }

    public function clockOut(Employee $employee)
    {
        $attendance = Attendance::where('employee_id', $employee->employee_id)
                                ->latest()
                                ->firstOrFail();

        $attendance->update(['clock_out' => now()]);

        AttendanceHistory::create([
            'employee_id' => $employee->employee_id,
            'attendance_id' => $attendance->attendance_id,
            'date_attendance' => now(),
            'attendance_type' => 2,
            'description' => 'Absen Keluar'
        ]);

        return response()->json(['success' => true, 'message' => 'Clock Out berhasil!']);
    }

    public function getLogs(Request $request)
    {
        $departements = Departement::all();

        if ($request->ajax()) {
            try {
                $query = Attendance::with(['employee.departement']);

                $date = $request->date ?? now()->toDateString();
                $query->whereDate('clock_in', $date);

                if ($request->departement_id) {
                    $query->whereHas('employee', function($q) use ($request) {
                        $q->where('departement_id', $request->departement_id);
                    });
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('employee', fn($att) => $att->employee?->name ?? '-')
                    ->addColumn('departement', fn($att) => $att->employee?->departement?->departement_name ?? '-')
                    ->addColumn('ontime_in', function($att){
                        $dept = $att->employee?->departement;
                        if (!$att->clock_in || !$dept) return '-';
                        $clockIn = Carbon::parse($att->clock_in)->format('H:i:s');
                        return $clockIn <= $dept->max_clock_in_time
                            ? '<span class="badge badge-success">Tepat Waktu</span>'
                            : '<span class="badge badge-danger">Terlambat</span>';
                    })
                    ->addColumn('ontime_out', function($att){
                        $dept = $att->employee?->departement;
                        if (!$att->clock_out || !$dept) return '-';
                        $clockOut = Carbon::parse($att->clock_out)->format('H:i:s');
                        return $clockOut >= $dept->max_clock_out_time
                            ? '<span class="badge badge-success">Sesuai</span>'
                            : '<span class="badge badge-warning">Pulang Cepat</span>';
                    })
                    ->rawColumns(['ontime_in','ontime_out'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        return view('attendance.logs', compact('departements'));
    }

}
