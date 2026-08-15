<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->notifications()->latest()->limit(20)->get()
        );
    }

    public function marquerLue(Request $request, string $id)
    {
        $request->user()->notifications()->where('id', $id)->first()?->markAsRead();

        return response()->json(['statut' => 'ok']);
    }

    public function marquerToutesLues(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['statut' => 'ok']);
    }
}
