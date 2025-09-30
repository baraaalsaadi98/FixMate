<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NotificationService
{
    
    public function send(User $user, string $title, string $message, string $type = 'system'): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'sent_at' => now(),
        ]);

       
        $this->sendWhatsApp($user->phone, $message);

        return $notification;
    }

   
    private function sendWhatsApp(string $phone, string $message): void
    {
        try {
            
            $response = Http::withBasicAuth(
                config('services.twilio.sid'),
                config('services.twilio.token')
            )->post("https://api.twilio.com/2010-04-01/Accounts/" . config('services.twilio.sid') . "/Messages.json", [
                'From' => 'whatsapp:' . config('services.twilio.whatsapp_from'), // رقم الواتساب المعتمد من Twilio
                'To'   => 'whatsapp:' . $phone,
                'Body' => $message,
            ]);

            if (!$response->successful()) {
                Log::error('WhatsApp send failed', ['phone' => $phone, 'response' => $response->body()]);
            }
        } catch (\Throwable $e) {
            Log::error('WhatsApp Exception', ['error' => $e->getMessage()]);
        }
    }
}
