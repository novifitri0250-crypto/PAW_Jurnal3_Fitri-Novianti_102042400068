<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // ==================2==================
        // - Buat object mahasiswa dengan data dummy (nama, nim, email, jurusan, fakultas, foto)
        // - Kirim object tersebut ke view 'profil'
        $mahasiswa = (object)[
            'nama' => 'Dimas Arkaan',
            'nim' => '1201224072',
            'email' => 'dimasarkaan11@gmail.com',
            'jurusan' => 'Sistem Informasi',
            'fakultas' => 'Fakultas Rekayasa Industri',
            'foto' => 'profile.jpeg'
        ];
        
        return view('profil', ['mahasiswa' => $mahasiswa]);
    }
}
