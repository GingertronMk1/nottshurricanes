<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Illuminate\View\View;

class FixturesController extends Controller
{
    public function touchIndex(): View
    {
        return $this->indexForType('touch');
    }

    public function touchShow(Fixture $fixture): View
    {
        return view('fixtures.touch.show', [
            'fixture' => $fixture,
        ]);
    }

    public function unionIndex(): View
    {
        return $this->indexForType('union');
    }

    public function unionShow(Fixture $fixture): View
    {
        return view('fixtures.union.show', [
            'fixture' => $fixture,
        ]);
    }

    private function indexForType(string $type): View
    {
        return view("fixtures.{$type}.index", [
            'fixtures' => Fixture::query()
                ->where('type', $type)
                ->orderByDesc('fixtures.start')
                ->paginate(10),
        ]);
    }
}
