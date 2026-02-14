<?php

namespace App\Http\Controllers;

use App\Models\Serie;
use Illuminate\Http\Request;

class SerieController extends Controller
{
    public function all(Request $request)
    {
        $minAge = $request->query('minAge', 12);
        return view('series-all', [
            'series' => Serie::where('min_age', '<=', $minAge)->paginate(12)->appends($request->query()),
            'minAge' => $minAge
        ]);
    }

    public function show(Request $request, string $slug)
    {
        $episode = $request->query('ep', 1);
        $serie = Serie::with(['episodes' => function ($query) {
            $query->orderBy('position', 'desc');
        }])->where('slug', $slug)->first();

        if (!$serie) {
            return redirect('/');
        }
        if (!isset($serie->episodes[count($serie->episodes) - $episode])) {
            return redirect('/');
        }

        return view('series-show', [
            'serie' => $serie,
            'episode' => $serie->episodes[count($serie->episodes) - $episode]
        ]);
    }
}