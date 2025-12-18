<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemoryCardController extends Controller
{
    public function index()
    {
        return view('memory-card');
    }
}