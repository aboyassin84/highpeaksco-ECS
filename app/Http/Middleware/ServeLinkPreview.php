<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ServeLinkPreview
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isHome($request) || ! $this->isPreviewCrawler($request)) {
            return $next($request);
        }

        return response()
            ->view('link-preview')
            ->header('Cache-Control', 'public, max-age=600');
    }

    private function isHome(Request $request): bool
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return false;
        }

        $path = trim($request->path(), '/');

        return $path === '' || $path === '/';
    }

    private function isPreviewCrawler(Request $request): bool
    {
        $ua = strtolower((string) $request->userAgent());
        if ($ua === '') {
            return false;
        }

        foreach ([
            'whatsapp',
            'facebookexternalhit',
            'facebot',
            'twitterbot',
            'linkedinbot',
            'slackbot',
            'telegrambot',
            'discordbot',
            'skypeuripreview',
            'vkshare',
            'pinterest',
        ] as $bot) {
            if (str_contains($ua, $bot)) {
                return true;
            }
        }

        return false;
    }
}
