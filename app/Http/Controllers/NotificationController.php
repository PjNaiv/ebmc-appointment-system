<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Show the notification list
     */
    public function index()
    {
        $user = auth()->user();

        return view('notifications.index', [
            'notifications' => $user->notifications()->take(50)->get(),
        ]);
    }

    /**
     * Mark ALL notifications as read (POST ONLY)
     */
    public function markAll(Request $request)
    {
        $user = auth()->user();

        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Mark ONE notification as read (POST ONLY)
     */
    public function mark($id)
    {
        $user = auth()->user();

        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
        }

        return back()->with('success', 'Notification marked as read.');
    }
}
