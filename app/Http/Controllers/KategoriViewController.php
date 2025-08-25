<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\KategoriController;

class KategoriViewController extends Controller
{
    public function index()
    {
        return view('kategori.index');
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function edit($id)
    {
        return view('kategori.edit', ['id' => $id]);
    }
}
