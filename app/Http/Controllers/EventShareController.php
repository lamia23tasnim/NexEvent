<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventShare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventShareController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $share = EventShare::create([
            'event_id' => $event->id,
            'user_id' => Auth::check() ? Auth::id() : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return response()->json([
            'success' => true,
            'count' => $event->shares()->count(),
        ]);
    }
}
