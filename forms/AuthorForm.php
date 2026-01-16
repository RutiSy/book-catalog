<?php

namespace app\forms;

use Yii;
use yii\base\Model;

class AuthorForm extends Model
{
    public $full_name;

    public function rules(): array
    {
        return [
            [['full_name'], 'required'],
            [['full_name'], 'string', 'max' => 255],
            [['full_name'], 'filter', 'filter' => 'trim'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'full_name' => 'ФИО Автора',
        ];
    }
}