<?php

namespace app\services;

use Throwable;
use Yii;
use app\models\Books;
use app\models\BookAuthor;
use app\models\Subscription;
use app\forms\BookForm;
use yii\db\Exception;
use yii\db\StaleObjectException;

class BookService
{
    public function create(array $data): array
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $form = new BookForm();

            if (!$form->load($data, 'BookForm') || !$form->validate()) {
                return ['success' => false, 'errors' => $form->errors];
            }

            $book = new Books();
            $book->title = $form->title;
            $book->year = $form->year;
            $book->description = $form->description;
            $book->isbn = $form->isbn;
            $book->cover_image = $form->cover_image ?: null;

            if (!$book->save()) {
                return ['success' => false, 'errors' => $book->errors];
            }

            $this->saveBookAuthors($book->id, $form->authorIds);

            $this->notifySubscribers($book, $form->authorIds);

            $transaction->commit();

            return [
                'success' => true,
                'book' => $book,
                'message' => 'Книга успешно создана'
            ];

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Ошибка создания книги: ' . $e->getMessage(), 'book-service');
            return [
                'success' => false,
                'message' => 'Ошибка создания книги: ' . $e->getMessage()
            ];
        }
    }

    public function update(int $id, array $data): array
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $book = Books::findOne($id);
            if (!$book) {
                return ['success' => false, 'message' => 'Книга не найдена'];
            }

            $form = new BookForm();
            $form->id = $id;
            if (!$form->load($data, 'BookForm') || !$form->validate()) {
                return ['success' => false, 'errors' => $form->errors];
            }

            $book->title = $form->title;
            $book->year = $form->year;
            $book->description = $form->description;
            $book->isbn = $form->isbn;
            $book->cover_image = $form->cover_image ?: null;

            if (!$book->save()) {
                return ['success' => false, 'errors' => $book->errors];
            }

            $this->saveBookAuthors($book->id, $form->authorIds);

            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Книга успешно обновлена'
            ];

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Ошибка обновления книги: ' . $e->getMessage(), 'book-service');
            return [
                'success' => false,
                'message' => 'Ошибка обновления книги: ' . $e->getMessage()
            ];
        }
    }

    /**
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function delete(int $id): array
    {
        $book = Books::findOne($id);
        if (!$book) {
            return ['success' => false, 'message' => 'Книга не найдена'];
        }

        if ($book->delete() === false) return ['success' => false, 'message' => 'Ошибка удаления книги'];

        return ['success' => true, 'message' => 'Книга удалена'];
    }

    private function saveBookAuthors(int $bookId, array $authorIds): void
    {
        BookAuthor::deleteAll(['book_id' => $bookId]);

        foreach ($authorIds as $authorId) {
            $bookAuthor = new BookAuthor([
                'book_id' => $bookId,
                'author_id' => $authorId,
            ]);
            $bookAuthor->save();
        }
    }

    private function notifySubscribers(Books $book, array $authorIds): void
    {
        foreach ($authorIds as $authorId) {
            $subscribers = Subscription::find()
                ->where(['author_id' => $authorId])
                ->all();

            if (empty($subscribers)) {
                continue;
            }

            $authorName = $subscribers[0]->author->full_name ?? 'автора';

            foreach ($subscribers as $subscriber) {
                $message = "Новая книга: \"{$book->title}\" {$authorName}. Год: {$book->year}";

                SmsPilotService::send($subscriber->phone, $message);
            }
        }
    }


}