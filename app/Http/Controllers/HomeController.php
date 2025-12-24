<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Event;

class HomeController extends Controller
{
    //
    public function index()
    {
        $categories = Kategori::all();

        $eventsQuery = Event::with('kategori');

        // Filter berdasarkan ID kategori (sesuai dengan view home.blade.php)
        if (request()->has('kategori')) {
            $kategoriId = request()->input('kategori');
            $eventsQuery->where('kategori_id', $kategoriId);
        }

        $events = $eventsQuery->get();

        return view('home', [
            'categories' => $categories,
            'events' => $events,
        ]);
    }
}
