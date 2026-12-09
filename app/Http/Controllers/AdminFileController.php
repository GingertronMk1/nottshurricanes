<?php

namespace App\Http\Controllers;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminFileController extends Controller
{
    public function __invoke(Request $request, string $path): StreamedResponse
    {
        $user = $request->user();
        $panel = Filament::getPanel('admin');

        if ($panel === null || ! $user instanceof FilamentUser || ! $user->canAccessPanel($panel)) {
            abort(403);
        }

        if (str_contains($path, '..') || ! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->response($path);
    }
}
