<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $title = "Home";
        return view('home', compact('title'));
    }

    public function profil()
    {
        $title = "Profil";
        $nama = "Achmad Radja Azmi";
        $npm = "238160029";

        return view('profil', compact('title', 'nama', 'npm'));
    }

    public function pendidikan()
    {
        $title = "Pendidikan";
        $kampus = "Universitas Medan Area";
        $prodi = "Teknik Informatika";

        return view('pendidikan', compact('title', 'kampus', 'prodi'));
    }

    public function keahlian()
    {
        $title = "Keahlian";
        $skill = "Bermain Bola";

        return view('keahlian', compact('title', 'skill'));
    }
}