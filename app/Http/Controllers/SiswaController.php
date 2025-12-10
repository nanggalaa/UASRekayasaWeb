<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // create
    public function store(Request $request)
    {
        $data = Siswa::create($request->all());
        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan',
            'data' => $data
        ]);
    }

    // read
    public function index()
    {
        return response()->json(Siswa::all());
    }

    // read by id
    public function show($id)
    {
        $data = Siswa::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    // update
    public function update(Request $request, $id)
    {
        $data = Siswa::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->update($request->all());

        return response()->json([
            'message' => 'Data siswa berhasil diupdate',
            'data' => $data
        ]);
    }

    // delete
    public function destroy($id)
    {
        $data = Siswa::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Data siswa berhasil dihapus']);
    }
}
