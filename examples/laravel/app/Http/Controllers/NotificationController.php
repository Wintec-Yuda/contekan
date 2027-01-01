<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return view('notifications.index', ['notifications' => $request->user()->notifications()->paginate(20)]);
    }

    public function update(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id); // hanya miliknya sendiri
        $notification->markAsRead();

        return redirect($notification->data['url']);
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
