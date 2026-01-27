<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipe;

class TipeController extends Controller
{
    //
    public function index()
    {
        $tipes = Tipe::latest()->paginate(10);
        return view('pages.admin.tipes.index', compact('tipes'));
    }
}
