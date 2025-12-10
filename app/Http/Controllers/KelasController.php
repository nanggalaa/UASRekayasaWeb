<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function store(Request $request)
    {
        $data = Kelas::create($request->all());
        return response()->json([
            'message' => 'Data kelas berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function index()
    {
        return response()->json(Kelas::all());
    }

    public function show($id)
    {
        $data = Kelas::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $data = Kelas::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->update($request->all());

        return response()->json([
            'message' => 'Data kelas berhasil diupdate',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        $data = Kelas::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Data kelas berhasil dihapus']);
    }
}
