<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Event;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $eventsQuery = Event::with('kategori');

        // Filter berdasarkan ID kategori (sesuai dengan view home.blade.php)
        if ($request->has('kategori')) {
            $kategoriId = $request->input('kategori');
            $eventsQuery->where('kategori_id', $kategoriId);
        }

        // Filter berdasarkan pencarian (search)
        if ($request->has('search')) {
            $search = $request->input('search');
            $eventsQuery->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        $events = $eventsQuery->get();

        return view('home', [
            'categories' => $categories,
            'events' => $events,
        ]);
    }
}
