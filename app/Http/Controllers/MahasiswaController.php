<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class MahasiswaController extends Controller
{
    public static function index()
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan!');
    }

}
