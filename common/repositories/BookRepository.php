<?php

namespace common\repositories;

use common\interfaces\BookRepositoryInterface;
use common\models\Book;

class BookRepository implements BookRepositoryInterface
{
    /** @return Book[] */
    public function getAll(): array
    {
        return Book::find()->all();
    }

    public function findById(int $id): ?Book
    {
        return Book::findOne($id);
    }

    public function save(Book $book): bool
    {
        return $book->save();
    }

    public function delete(int $id): bool
    {
        return Book::deleteAll(['id' => $id]) > 0;
    }
}
