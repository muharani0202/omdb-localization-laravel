<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::latest()->get();

        return view(
            'panel_control.My',
            compact('favorites')
        );
    }

    public function store(Request $request)
    {
        Favorite::firstOrCreate(
            [
                'imdb_id' => $request->imdb_id
            ],
            [
                'title'  => $request->title,
                'year'   => $request->year,
                'poster' => $request->poster,
                'type'   => $request->type
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Movie berhasil ditambahkan ke favorite'
        ]);
    }

    public function destroy($id)
{
    Favorite::findOrFail($id)->delete();

    return response()->json([
        'success' => true,
        'message' => 'Favorite berhasil dihapus'
    ]);
}
}