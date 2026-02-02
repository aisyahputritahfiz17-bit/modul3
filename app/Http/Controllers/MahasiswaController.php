<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Aisyah Putri Agustin',
            'nim' => '09020582428071',
        ];
        return view('Mahasiswa.index', $data);
    }
}
