<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class HistoryController extends Controller
{
    // Agar til URL da bo'lsa: /uz/history yoki /en/history
    public function index(?string $locale = null)
    {
        if ($locale) {
            App::setLocale($locale);
        }
        return view('history');
    }
}
