<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index() {

    $data = ['nama_user' => 'Rizal ahmad pramukti',
    'email_user' => 'rizalwonosari@gmail.com',
    'sekolah_user' =>'SMK YAPPI WONOSARI',
    'Jurusan_user'=> 'Namberan,karangasem paliyan',
    ];
    
        return view('biodata', compact('data'));

    }
}
