<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Beasiswa;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $logs = [];

        if ($user && $user->role === 'admin') {
            $logs = ActivityLog::latest('id')
                ->take(8)
                ->get()
                ->map(function (ActivityLog $log) {
                    $jam = $log->created_at?->format('H.i') ?? now()->format('H.i');
                    return "[{$jam}] {$log->pesan}";
                })
                ->values();
        }

        $beasiswa = Beasiswa::orderBy('urutan')->get()->map->keUi();

        return response()->json([
            'user' => $user,
            'logs' => $logs,
            'beasiswa' => $beasiswa,
        ]);
    }
}
