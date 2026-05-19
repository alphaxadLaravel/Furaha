<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContributionsController extends Controller
{
    public function index()
    {
        return view('pages.contributions.index');
    }

    public function create()
    {
        return view('pages.contributions.create');
    }

    public function bulk()
    {
        return view('pages.contributions.bulk');
    }
}
