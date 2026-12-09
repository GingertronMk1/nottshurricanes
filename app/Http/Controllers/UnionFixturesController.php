<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Illuminate\View\View;

class UnionFixturesController extends Controller
{
    public function index(): View
    {
        return view('fixtures.union.index', [
            'fixtures' => Fixture::query()
                ->where('type', 'union')
                ->orderByDesc('fixtures.start')
                ->paginate(10),
        ]);
    }

    public function show(Fixture $fixture): View
    {
        return view('fixtures.union.show', [
            'fixture' => $fixture,
        ]);
    }
}
