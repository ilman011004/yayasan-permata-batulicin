<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class YayasanController extends Controller
{
    public function index()
    {
        return view('tentang-kami.index');
    }

    public function bcc()
    {
        $galleries = Gallery::with('agenda')->latest()->get();

        return view('tentang-kami.bcc', compact('galleries'));
    }
}