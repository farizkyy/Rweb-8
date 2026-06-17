<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PegawaiService;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    protected $pegawaiService;

    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    public function index()
    {
        return response()->json($this->pegawaiService->getAll());
    }

    public function store(Request $request)
    {
        // VALIDASI KETAT SESUAI GOOGLE FORM DOSEN LU
        $validated = $request->validate([
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email',
        ]);

        $pegawai = $this->pegawaiService->create($validated);
        return response()->json($pegawai, 201); // 201 Created
    }

    public function show($id)
    {
        return response()->json($this->pegawaiService->getById($id));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip,' . $id,
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email,' . $id,
        ]);

        $pegawai = $this->pegawaiService->update($id, $validated);
        return response()->json($pegawai);
    }

    public function destroy($id)
    {
        $this->pegawaiService->delete($id);
        return response()->json(['message' => 'Data pegawai berhasil dihapus']);
    }
}