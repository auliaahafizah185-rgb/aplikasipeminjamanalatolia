<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('admin.peminjaman.index');
    }

    public function create(){}
    public function store(){}
    public function show($id){}
    public function edit($id){}
    public function update(){}
    public function destroy($id){}
}