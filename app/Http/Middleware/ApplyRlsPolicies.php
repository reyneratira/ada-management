<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ApplyRlsPolicies
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sedang login di Laravel
        if (Auth::check()) {
            $userId = Auth::id();

            // ambil PostgreSQL Backend PID untuk referensi
            $pid = DB::scalar('SELECT pg_backend_pid()');

            // Log untuk debugging
            \Illuminate\Support\Facades\Log::info("RLS Middleware: User Login terdeteksi. ID: {$userId}. DB PID: {$pid}");

            // 2. Kirim ID user ke PostgreSQL Session Variable
            // Ini akan dibaca oleh fungsi get_my_uid() di SQL nanti
            DB::statement("SET app.current_user_id = '{$userId}'");
        } else {
            // Log untuk debugging
            \Illuminate\Support\Facades\Log::info('RLS Middleware: User TIDAK terdeteksi (Auth::check false)');
        }

        return $next($request);
    }
}
