<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UzuniEventsController extends Controller
{
    public function index()
    {
        return view('pages.uzuni-events.index');
    }

    public function create()
    {
        return view('pages.uzuni-events.create');
    }
}
