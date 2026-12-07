<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Enums\Format;

class PdfController extends Controller
{
    public function preview(Cv $cv)
    {
        return view('cv-templates.' . $cv->template, compact('cv'));
    }

    public function download(Cv $cv)
    {
        $filename = \Str::slug($cv->full_name) . '-cv.pdf';

        return Pdf::view('cv-templates.' . $cv->template, compact('cv'))
            ->format(Format::A4)
            ->download($filename);
    }
}