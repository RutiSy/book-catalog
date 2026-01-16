<?php

namespace app\forms;

use Yii;
use yii\base\Model;
use app\models\Books;

class BookForm extends Model
{
    public $id;
    public $title;
    public $year;
    public $description;
    public $isbn;
    public $cover_image;
    public $authorIds = [];

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['title', 'year', 'isbn', 'authorIds'], 'required'],
            [['year'], 'integer', 'min' => 0, 'max' => date('Y')],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 20],
            [['cover_image'], 'string', 'max' => 500],
            [['cover_image'], 'url', 'defaultScheme' => 'https', 'skipOnEmpty' => true],
            [['authorIds'], 'each', 'rule' => ['integer']],
            [['authorIds'], 'validateAuthors'],
            ['isbn', 'validateIsbn'],
        ];
    }

    public function validateIsbn($attribute, $params): void
    {
        $query = Books::find()->where(['isbn' => $this->$attribute]);

        if (isset($this->id) && $this->id !== '') {
            $query->andWhere(['not', ['id' => $this->id]]);
        }

        if ($query->exists()) {
            $this->addError($attribute, 'Книга с таким ISBN уже существует');
        }
    }

    public function validateAuthors($attribute, $params): void
    {
        if (empty($this->authorIds)) {
            $this->addError($attribute, 'Выберите хотя бы одного автора');
        }
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Название книги',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Ссылка на обложку',
            'authorIds' => 'Авторы',
        ];
    }
}