<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    public function index()
    {
        $cvs = Auth::user()->cvs()->latest()->get();
        return view('cv.index', compact('cvs'));
    }

    public function show(Cv $cv)
    {
        $this->authorize('view', $cv);
        return view('cv.show', compact('cv'));
    }
}