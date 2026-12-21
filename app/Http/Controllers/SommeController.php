<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Http\Services\SommeService;

class SommeController extends Controller
{
    public function index($x, $y): View
    {
        $result = (new SommeService)->somme($x, $y);

        return view('somme', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'x' => $result[0],
            'y' => $result[1],
            'somme' => $result[2]
        ]);
    }
}