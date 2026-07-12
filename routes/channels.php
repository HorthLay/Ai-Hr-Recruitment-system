<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin.notifications', function (User $user) {
    \Illuminate\Support\Facades\Log::info("Channel auth for user {$user->id}, role: " . ($user->role ? $user->role->slug : 'none'));
    return $user->role && $user->role->slug === 'admin';
});
