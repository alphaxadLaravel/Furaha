<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FurahaEventsController extends Controller
{
    public function index()
    {
        return view('pages.furaha-events.index');
    }

    public function create()
    {
        return view('pages.furaha-events.create');
    }
}
