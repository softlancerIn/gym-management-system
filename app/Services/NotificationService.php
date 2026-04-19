<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send an in-app notification.
     */
    public function notify(User $user, $title, $message)
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
        ]);

        // Logic for SMS/Email can be added here
        $this->sendSMS($user, $message);

        return $notification;
    }

    /**
     * Mock SMS sending logic.
     */
    protected function sendSMS(User $user, $message)
    {
        Log::info("Sending SMS to {$user->phone}: {$message}");
        // Integrate with Twilio/TextLocal/etc.
    }

    /**
     * Mark notifications as read for a user.
     */
    public function markAsRead(User $user)
    {
        return $user->notifications()->update(['is_read' => true]);
    }
}
