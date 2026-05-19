<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function categories()
    {
        return view('pages.settings.categories');
    }
}
