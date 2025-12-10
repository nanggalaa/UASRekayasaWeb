<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function store(Request $request)
    {
        $data = Guru::create($request->all());
        return response()->json([
            'message' => 'Data guru berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function index()
    {
        return response()->json(Guru::all());
    }

    public function show($id)
    {
        $data = Guru::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $data = Guru::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->update($request->all());

        return response()->json([
            'message' => 'Data guru berhasil diupdate',
            'data' => $data
        ]);
    }

    public function destroy($id)
    {
        $data = Guru::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Data guru berhasil dihapus']);
    }
}
