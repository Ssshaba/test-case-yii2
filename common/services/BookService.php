<?php

namespace common\services;

use common\interfaces\BookRepositoryInterface;
use common\models\Book;
use common\models\Author;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class BookService
{
    private BookRepositoryInterface $repository;

    public function __construct(BookRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function findById(int $id): Book
    {
        $book = $this->repository->findById($id);
        if (!$book) {
            throw new NotFoundHttpException("Книга с ID $id не найдена");
        }
        return $book;
    }

    public function save(Book $book, array $postData = [], ?UploadedFile $coverFile = null): Book
    {
        // Заполняем атрибуты модели из POST
        if ($postData) {
            $book->title = trim($postData['title'] ?? $book->title);
            $book->year = (int)($postData['year'] ?? $book->year);
            $book->isbn = trim($postData['isbn'] ?? $book->isbn);
            $book->description = trim($postData['description'] ?? $book->description);
        }

        // Работа с файлом
        if ($coverFile instanceof UploadedFile) {
            $filename = '/uploads/covers/' . uniqid() . '.' . $coverFile->extension;
            $coverFile->saveAs(\Yii::getAlias('@frontend/web') . $filename);
            $book->cover_image = $filename;
        }

        // Сохраняем модель
        $this->repository->save($book);

        // Обновляем связи с авторами, если они переданы
        if (!empty($postData['authorIds']) && is_array($postData['authorIds'])) {
            $book->unlinkAll('authors', true);
            foreach ($postData['authorIds'] as $authorId) {
                if ($author = Author::findOne($authorId)) {
                    $book->link('authors', $author);
                }
            }
        }

        return $book;
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
