<?php

namespace Modules\AdminDashboard\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackWebsiteVisit
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $response = $next($request);

        if (
            $request->isMethod('GET') &&
            $response->isSuccessful() &&
            str_contains(
                $response->headers->get('Content-Type', ''),
                'text/html'
            )
        ) {
            DB::table('website_visits')->insert([
                'user_id' => auth('web')->id(),
                'path' => substr($request->path(), 0, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $response;
    }
}
