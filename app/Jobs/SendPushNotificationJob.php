<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $deviceTokens;
    protected $title;
    protected $body;

    public function __construct(array $deviceTokens, string $title, string $body)
    {
        $this->deviceTokens = $deviceTokens;
        $this->title = $title;
        $this->body = $body;
    }

    public function handle(): void
    {
        $serviceAccountFile = public_path('firebase-service-account.json'); // Ensure file exists
        $fcm_token = getAccessToken($serviceAccountFile); // Define this helper globally

        $data = [
            'message' => [
                'tokens' => $this->deviceTokens,
                'notification' => [
                    'title' => $this->title,
                    'body' => $this->body,
                ]
            ]
        ];

        $url = 'https://fcm.googleapis.com/v1/projects/aamdeal-5dbc9/messages:send';
        $jsonString = json_encode($data);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $jsonString,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $fcm_token,
                'Content-Type: application/json'
            ],
        ]);
        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            \Log::error('FCM Send Error: ' . curl_error($curl));
        }

        curl_close($curl);
    }
}
