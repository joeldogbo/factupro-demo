<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(25);
        return view('notifications.index', compact('notifications'));
    }

    public function click(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if ($notification->data['facture_id'] ?? false) {
            return redirect()->route('factures.show', $notification->data['facture_id']);
        }

        return back();
    }

    public function markRead(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if (request()->has('redirect') && ($notification->data['facture_id'] ?? false)) {
            return redirect()->route('factures.show', $notification->data['facture_id']);
        }

        return back();
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
