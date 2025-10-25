<?php

namespace common\interfaces;

use common\models\Book;

interface BookRepositoryInterface
{
    /** @return Book[] */
    public function getAll(): array;

    public function findById(int $id): ?Book;

    public function save(Book $book): bool;

    public function delete(int $id): bool;
}