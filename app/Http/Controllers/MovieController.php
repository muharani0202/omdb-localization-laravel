<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\MovieService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MovieController extends Controller
{
    protected $movieService;

    // constructor
    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index(Request $request)
    {
        try {

            $query = $request->get('q', '');
            $page  = $request->get('page', 1);

            // jika ajax dan query kosong
            if ($request->ajax() && empty($query)) {

                return response()->json([
                    'movies' => [],
                    'total'  => 0,
                    'error'  => null
                ]);
            }

            // search movie
            $result = $this->movieService->search($query, $page);

            // response ajax
            if ($request->ajax()) {
                return response()->json($result);
            }

            // tampilkan view
            return view('panel-control.movie.index', $result);

        } catch (\Throwable $th) {

            Log::error([
                'line'    => $th->getLine(),
                'file'    => $th->getFile(),
                'message' => $th->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan');
        }
    }
}