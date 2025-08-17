<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Departement::orderBy('departement_name', 'ASC');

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
                            </div>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }

        return view('department.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
                            'departement_name' => 'required',
                            'max_clock_in_time' => 'required|date_format:H:i',
                            'max_clock_out_time' => 'required|date_format:H:i',
                        ]);
        Departement::create([
            'departement_name' => $validateData['departement_name'],
            'max_clock_in_time' => $validateData['max_clock_in_time'],  // langsung simpan
            'max_clock_out_time' => $validateData['max_clock_out_time'], // langsung simpan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department berhasil disimpan!'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $departement = Departement::find($id);

        if (!$departement) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($departement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validateData = $request->validate([
                            'departement_name' => 'required',
                            'max_clock_in_time' => 'required|date_format:H:i',
                            'max_clock_out_time' => 'required|date_format:H:i',
                        ]);

        $departement = Departement::find($id);

        if (!$departement) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $departement->update($validateData);

        return response()->json(['success' => true, 'message' => 'User berhasil diperbarui!']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $departement = Departement::find($id);

        if (!$departement) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

         $departement->delete();

         return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }
}
