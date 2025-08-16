<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visitor;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        // Mendapatkan alamat IP pengunjung
        $ipAddress = $request->ip();

        // Mendapatkan informasi user agent (browser)
        $userAgent = $request->header('User-Agent');

        // Menyimpan data pengunjung ke dalam database
        Visitor::create([
            'ip_address' => $ipAddress,
            'visited_at' => $userAgent,
        ]);

        return $next($request);
    }
}

