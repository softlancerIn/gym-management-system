<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{
    public function index()
    {
        $templates = NotificationTemplate::all();
        return view('admin.notifications.index', compact('templates'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target' => 'required|in:all,active,expired,birthday,near_expiry',
        ]);

        $query = User::where('role', 'Member');
        
        switch ($request->target) {
            case 'active':
                $query->where('status', 'Active');
                break;
            case 'expired':
                $query->where('status', 'Expired');
                break;
            case 'birthday':
                $today = now()->format('m-d');
                $query->whereRaw("DATE_FORMAT(dob, '%m-%d') = ?", [$today]);
                break;
            case 'near_expiry':
                $query->whereHas('subscriptions', function($q) {
                    $q->where('status', 'Active')
                      ->whereDate('end_date', '>=', now())
                      ->whereDate('end_date', '<=', now()->addDays(3));
                });
                break;
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            return back()->with('error', 'No members found targeting the selected filters.');
        }

        $fcmTokens = [];

        foreach ($users as $user) {
            $parsedTitle = $this->parseMessage($user, $request->title);
            $parsedMessage = $this->parseMessage($user, $request->message);

            Notification::create([
                'user_id' => $user->id,
                'title' => $parsedTitle,
                'message' => $parsedMessage,
                'is_read' => false
            ]);

            if ($user->fcm_token) {
                $fcmTokens[] = [
                    'token' => $user->fcm_token,
                    'title' => $parsedTitle,
                    'message' => $parsedMessage
                ];
            }
        }

        // Send FCM notifications if tokens exist
        // Note: For personalized messages, we send them individually or in chunks if using a bulk service
        foreach ($fcmTokens as $fcm) {
            $this->sendFcmNotification([$fcm['token']], $fcm['title'], $fcm['message']);
        }

        return back()->with('success', "Notification broadcasted successfully to " . $users->count() . " members.");
    }

    /**
     * Parses a message string and replaces placeholders with user data.
     */
    protected function parseMessage($user, $message)
    {
        $activeSub = $user->activeSubscription();
        
        $variables = [
            '{name}' => $user->name,
            '{plan}' => $activeSub ? $activeSub->plan->name : 'N/A',
            '{expiry}' => $activeSub ? \Carbon\Carbon::parse($activeSub->end_date)->format('d M, Y') : 'N/A',
        ];

        return str_replace(array_keys($variables), array_values($variables), $message);
    }

    protected function sendFcmNotification($tokens, $title, $message)
    {
        // This is a simple implementation of FCM legacy/V1 broadcast
        // In a real production app, you'd use a service like 'kreait/firebase-php'
        
        $serverKey = \App\Models\Setting::get('fcm_server_key');
        
        if (!$serverKey) {
            // Log local notification even if FCM fails for demo
            foreach ($tokens as $token) {
                // Mock send
            }
            return count($tokens);
        }

        $url = 'https://fcm.googleapis.com/fcm/send';
        $fields = [
            'registration_ids' => $tokens,
            'notification' => [
                'title' => $title,
                'body' => $message,
                'sound' => 'default'
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'key=' . $serverKey,
            'Content-Type' => 'application/json'
        ])->post($url, $fields);

        return count($tokens); // Simplified success count
    }
}
