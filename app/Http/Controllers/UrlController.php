<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response as ResponseCode;

class UrlController extends Controller
{
    public function create(): Factory|View
    {
        return view('urls.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'original_url' => 'required|url',
            'lifetime_minutes' => 'nullable|integer|min:1',
        ]);

        do {
            $short_code = Str::random(6);
        } while (Url::where('short_code', $short_code)->exists());

        $originalUrl = $request->original_url;
        $lifetime = intval($request->lifetime_minutes);

        $url = Url::create([
            'original_url' => $originalUrl,
            'short_code' => $short_code,
            'expires_at' => $lifetime
                ? now()->addMinutes($lifetime)
                : null
        ]);

        return redirect()->route('urls.stats', $url->short_code);
    }

    public function redirect($short_code): Response|Redirector|RedirectResponse
    {
        $url = Url::where('short_code', $short_code)->firstOrFail();

        if ($url->isExpired()) {
            return response()->view('urls.expired', [], ResponseCode::HTTP_GONE);
        }

        $url->increment('clicks');

        return redirect($url->original_url);
    }

    public function stats($short_code): Factory|View
    {
        $url = Url::where('short_code', $short_code)->firstOrFail();

        return view('urls.stats', compact('url'));
    }
}
