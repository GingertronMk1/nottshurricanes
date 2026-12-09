<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Illuminate\View\View;

class TouchFixturesController extends Controller
{
    public function index(): View
    {
        return view('fixtures.touch.index', [
            'fixtures' => Fixture::query()
                ->where('type', 'touch')
                ->orderByDesc('fixtures.start')
                ->paginate(10),
        ]);
    }

    public function show(Fixture $fixture): View
    {
        return view('fixtures.touch.show', [
            'fixture' => $fixture,
        ]);
    }
}
