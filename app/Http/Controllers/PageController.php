<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function index() {
        return 'Selamat Datang';
    }

    public function about() {
        return 'Nama: Keenan Raditya Prasaja - NIM: 244107020075';
    }

    public function articles($id) {
        return 'Halaman Artikel dengan ID ' . $id;
    }
}