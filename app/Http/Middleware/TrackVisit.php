<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visit;
use Carbon\Carbon;

class TrackVisit
{
    public function handle(Request $request, Closure $next)
    {
        // Jangan track saat local / development
        if (app()->environment('local')) {
            return $next($request);
        }

        // Jangan track admin
        if ($request->is('admin/*')) {
            return $next($request);
        }

        $ip = $request->ip();

        $alreadyVisitedToday = Visit::where('ip_address', $ip)
            ->whereDate('created_at', Carbon::today())
            ->exists();

        if (!$alreadyVisitedToday) {
            Visit::create([
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'url' => $request->path()
            ]);
        }

        return $next($request);
    }
}
