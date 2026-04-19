<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationTemplate;

class NotificationTemplateSeeder extends Seeder
{
    public function run()
    {
        $templates = [
            [
                'name' => 'Birthday Greeting',
                'title' => 'Happy Birthday {name}! 🎂',
                'message' => 'Dear {name}, Wishing you a fantastic birthday! May your year be filled with strength, health, and progress. Enjoy your special day!'
            ],
            [
                'name' => 'Plan Expired',
                'title' => 'Your Subscription has Expired',
                'message' => 'Hey {name}, your {plan} has expired. Don\'t let your fitness journey stop here! Visit the front desk to renew and keep crushing those goals.'
            ],
            [
                'name' => 'Near Expiry Alert',
                'title' => 'Subscription Expiring Soon',
                'message' => 'Hi {name}, your {plan} will expire on {expiry}. Renew today to ensure uninterrupted access to the gym!'
            ],
            [
                'name' => 'Gym Motivation',
                'title' => 'We Miss You, {name}!',
                'message' => 'It\'s been a while since we saw you at the gym. Remember why you started! Come back today for a great session.'
            ],
            [
                'name' => 'Welcome Message',
                'title' => 'Welcome to the Family!',
                'message' => 'Hi {name}, welcome to Zym! We are excited to have you on board. Let us know if you need any help getting started.'
            ]
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template
            );
        }
    }
}
