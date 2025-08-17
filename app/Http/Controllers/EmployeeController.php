<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Employee;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $departments = Departement::orderBy('departement_name', 'ASC')->get();

        if ($request->ajax()) {
            $query = Employee::with(['departement'])->orderBy('name', 'ASC');

            return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('action', function ($item){
                        return '
                            <div class="d-flex gap-2 btn-icon-list">
                                <a id="edit" class="btn btn-warning btn-circle" data-id="' . $item->id . '">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <a id="delete" class="btn btn-danger btn-circle" data-id="' . $item->id . '">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <a id="show" class="btn btn-info btn-circle" data-id="' . $item->id . '">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }

        return view('employee.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
                            'name' => 'required',
                            'departement_id' => 'required',
                            'address' => 'required',
                        ]);
        Employee::create([
            'employee_id' => 'EMP' . str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT),
            'name' => $validateData['name'],
            'departement_id' => $validateData['departement_id'],  // langsung simpan
            'address' => $validateData['address'], // langsung simpan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department berhasil disimpan!'
        ]);
    }

    public function edit(string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($employee);
    }
    
    public function show(string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return view('employee.attendance', compact('employee'));
    }

    public function update(Request $request, string $id) {
        $validateData = $request->validate([
                            'name' => 'required',
                            'departement_id' => 'required',
                            'address' => 'required',
                        ]);

        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $employee->update($validateData);

        return response()->json(['success' => true, 'message' => 'User berhasil diperbarui!']);
    }

    public function destroy(string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

         $employee->delete();

         return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
