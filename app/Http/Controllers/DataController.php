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
            $logs = ActivityLog::latest()
                ->take(8)
                ->get()
                ->map(function ($item) {
                    $jam = $item->created_at?->format('H.i') ?? now()->format('H.i');
                    return "[{$jam}] {$item->pesan}";
                })
                ->values();
        }

        return response()->json([
            'user' => $user,
            'logs' => $logs,
        ]);
    }
}