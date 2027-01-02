<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $logs = [];

        if ($user && $user->role === 'admin') {
<<<<<<< HEAD
            $logs = ActivityLog::latest('id')
                ->take(8)
                ->get()
                ->map(function (ActivityLog $log) {
                    $jam = $log->created_at?->format('H.i') ?? now()->format('H.i');
                    return "[{$jam}] {$log->pesan}";
=======
            $logs = ActivityLog::latest()
                ->take(8)
                ->get()
                ->map(function ($item) {
                    $jam = $item->created_at?->format('H.i') ?? now()->format('H.i');
                    return "[{$jam}] {$item->pesan}";
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
                })
                ->values();
        }

        return response()->json([
            'user' => $user,
            'logs' => $logs,
        ]);
    }
}