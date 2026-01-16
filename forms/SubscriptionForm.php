<?php

namespace app\forms;

use Yii;
use yii\base\Model;
use app\models\Authors;
use app\models\Subscription;

class SubscriptionForm extends Model
{
    public $author_id;
    public $phone;

    public function rules(): array
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id'], 'integer'],
            [['author_id'], 'exist', 'targetClass' => Authors::class, 'targetAttribute' => ['author_id' => 'id']],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^\+?[0-9\s\-\(\)]+$/', 'message' => 'Некорректный номер телефона'],
            [['phone'], 'validateUniqueSubscription'],
        ];
    }

    public function validateUniqueSubscription($attribute, $params): void
    {
        $exists = Subscription::find()
            ->where([
                'author_id' => $this->author_id,
                'phone' => $this->phone,
            ])
            ->exists();

        if ($exists) {
            $this->addError($attribute, 'Вы уже подписаны на этого автора с данным номером телефона');
        }
    }

    public function attributeLabels(): array
    {
        return [
            'author_id' => 'Автор',
            'phone' => 'Номер телефона для SMS',
        ];
    }
}