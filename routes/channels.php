<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


Broadcast::channel('public-chat', function ($user) {
    // هنا تقدر تعمل شرط: Admin/Agent بس
    return in_array($user->role->value, ['admin', 'agent']);
});
