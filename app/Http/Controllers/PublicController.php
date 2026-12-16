<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Guru;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        return view('public.dashboard');
    }

    public function guru(Request $request)
    {
        $search = $request->query('search');
        $gurus = Guru::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$search}%");
        })->orderBy('id')->get();

        return view('public.guru', compact('gurus', 'search'));
    }

    public function about()
    {
        $about = About::first();
        return view('public.about', compact('about'));
    }
}