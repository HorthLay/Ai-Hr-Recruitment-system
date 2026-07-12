<?php

namespace App\Livewire;

use Livewire\Component;

class NotificationBell extends Component
{
    public $unreadCount = 0;
    public $notifications = [];

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $this->unreadCount = $user->unreadNotifications->count();
            // In Livewire 3, it's often better to avoid binding complex Eloquent models to public properties
            // if we are going to mutate them or if they contain closures. We can just use computed properties,
            // or pass arrays. For simplicity we will bind an array of the necessary data.
            $this->notifications = $user->notifications()->take(10)->get()->map(function($notif) {
                return [
                    'id' => $notif->id,
                    'message' => $notif->data['message'] ?? $notif->message ?? 'New notification',
                    'read_at' => $notif->read_at,
                    'created_at' => $notif->created_at->diffForHumans()
                ];
            })->toArray();
        }
    }

    public function markAsRead($notificationId)
    {
        if (auth()->check()) {
            $notification = auth()->user()->notifications()->find($notificationId);
            if ($notification && is_null($notification->read_at)) {
                $notification->markAsRead();
                $this->loadNotifications();
            }
        }
    }

    public function markAllAsRead()
    {
        if (auth()->check()) {
            auth()->user()->unreadNotifications->markAsRead();
            $this->loadNotifications();
        }
    }

    public function render()
    {
        return view('livewire.notification-bell');
    }
}
