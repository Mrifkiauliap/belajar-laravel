<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view("mahasiswa.index", compact("mahasiswas"));
    }

    public function create()
    {
        return view("mahasiswa.create");
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            "nama_mahasiswa" => "required",
            "nim" => "required",
            "semester" => "nullable|integer",
        ]);

        Mahasiswa::create($validate);
        return redirect()->route("mahasiswa.index");
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view("mahasiswa.edit", compact("mahasiswa"));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validate = $request->validate([
            "nama_mahasiswa" => "required",
            "nim" => "required|unique:mahasiswas,nim," . $mahasiswa->id,
            "semester" => "nullable|integer",
        ]);

        $mahasiswa->update($validate);
        return redirect()->route("mahasiswa.index");
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route("mahasiswa.index");
    }
}
