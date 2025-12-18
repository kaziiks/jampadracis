<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TypingSpeedController extends Controller
{
    public function index()
    {
        return view('typing-speed');
    }
}