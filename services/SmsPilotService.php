<?php

namespace app\services;

use Yii;

class SmsPilotService
{

    public static function send(string $phone, string $message): array
    {
        $apiKey = Yii::$app->params['smsApiKey'] ?? null;

        if (!$apiKey) {
            Yii::warning('SMS API ключ не настроен', 'sms');
            return [
                'success' => false,
                'message' => 'SMS API ключ не настроен'
            ];
        }

     $url = "https://smspilot.ru/api.php?send=" . urlencode($message) . "&to=" . $phone . "&apikey=" . $apiKey . "&format=json&test=1";
     $response = file_get_contents($url);
     return json_decode($response, true);

    }
}