<?php

namespace app\services;

use Yii;
use app\models\Subscription;
use app\forms\SubscriptionForm;

class SubscriptionService
{
    public function create(array $data): array
    {
        $form = new SubscriptionForm();

        if (!$form->load($data, 'SubscriptionForm') || !$form->validate()) {
            return ['success' => false, 'errors' => $form->errors];
        }

        $subscription = new Subscription();
        $subscription->author_id = $form->author_id;
        $subscription->phone = $form->phone;

        if (!$subscription->save()) {
            return ['success' => false, 'errors' => $subscription->errors];
        }

        return [
            'success' => true,
            'subscription' => $subscription,
            'message' => 'Вы успешно подписались на уведомления о новых книгах автора'
        ];
    }
}