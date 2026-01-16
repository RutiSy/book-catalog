<?php

namespace app\services;

use Yii;
use app\models\Authors;
use app\forms\AuthorForm;
use yii\db\Exception;
use yii\db\StaleObjectException;

class AuthorService
{
    /**
     * @throws Exception
     */
    public function create(array $data): array
    {
        $form = new AuthorForm();

        if(!$form->load($data) || !$form->validate()){
            return ['success' => false, 'errors' => $form->errors];
        }

        $author = new Authors();
        $author->full_name = $form->full_name;

        if(!$author->save()){
            return ['success' => false, 'errors' => $author->errors];
        }

        return ['success' => true, 'author' => $author];
    }

    /**
     * @throws Exception
     */
    public function update(int $id, array $data): array
    {
        $author = Authors::findOne($id);

        if(!$author){
            return ['success' => false, 'errors' => 'Автор не найден'];
        }

        $form = new AuthorForm();

        if(!$form->load($data) || !$form->validate()){
            return ['success' => false, 'errors' => $form->errors];
        }

        $author->full_name = $form->full_name;

        if(!$author->save()){
            return ['success' => false, 'errors' => $author->errors];
        }

        return ['success' => true, 'author' => $author];
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function delete(int $id): array
    {
        $author = Authors::findOne($id);

        if(!$author){
            return ['success' => false, 'errors' => 'Автор не найден'];
        }

        if($author->getBooks()->exists()){
            return ['success' => false, 'errors' => 'Нельзя удалить автора у которого есть книги'];
        }

        if(!$author->delete() === false){
            return ['success' => false, 'errors' => 'Ошибка удаления'];
        }

        return ['success' => true];
    }


    /**
     * @param int $year
     * @param int $limit
     * @return array
     */
    public function getTopByYear(int $year, int $limit = 10): array
    {
        return Authors::find()
            ->select(['authors.*', 'COUNT(books.id) as book_count'])
            ->joinWith('books')
            ->where(['books.year' => $year])
            ->groupBy('authors.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

}