<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index() {
        $sessions = DB::table('sessions')
        ->leftJoin('users', 'sessions.user_id', '=', 'users.id')
        ->select('sessions.id', 'sessions.user_id', 'sessions.ip_address', 'sessions.user_agent', 'sessions.last_activity', 'users.name as user')
        ->get()
        ->map(function ($session) {
            $session->last_activity = Carbon::createFromTimestamp($session->last_activity)->toDateTimeString();
            return $session;
        });

        return response()->json($sessions);
    }

    public function actual(Request $request) {
        return response()->json([
            'session_id' => $request->session()->getId(),
            'ip' => $request->ip(),
            'user_agent' =>$request->userAgent(),
            'user' => $request->user()?->name ?? 'Guest',
        ]);
    }
}
