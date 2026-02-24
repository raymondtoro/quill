<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead()
    {
        $user = auth()->user();

        $user->unreadNotifications()
             ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
    public function markAdminNotifications()
{
    auth()->user()
        ->unreadNotifications()
        ->update(['read_at' => now()]);

    return response()->json(['success' => true]);
}
}