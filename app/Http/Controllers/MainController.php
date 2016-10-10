<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

class MainController extends Controller
{
    public function index()
    {
        return view('main.index');
    }

    public function dictionaries()
    {
        return view('main.dictionaries');
    }

    public function words()
    {
        return view('main.words');
    }

    public function translations()
    {
        return view('main.translations');
    }

    public function editor()
    {
        return view('main.editor');
    }
}
