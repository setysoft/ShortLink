<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\UrlShortenerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Exception;

class UrlShortenerController extends Controller
{
    public function __construct(readonly private UrlShortenerService $shortenerService)
    {
        //
    }

    public function shorten(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'url' => 'required|url|max:2048'
            ]);

            $hash = $this->shortenerService->shorten($validated['url']);

            return response()->json([
                'success' => true,
                'hash' => $hash,
                'short_url' => url("/{$hash}"),
                'original_url' => $validated['url']
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to shorten URL',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function redirect(string $hash): RedirectResponse|JsonResponse
    {
        $url = $this->shortenerService->getUrl($hash);

        if (!$url) {
            return response()->json([
                'success' => false,
                'message' => 'Short URL not found'
            ], 404);
        }

        return redirect($url, 301);
    }
}
