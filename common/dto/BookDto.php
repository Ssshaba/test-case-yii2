<?php

namespace common\dto;

use yii\web\UploadedFile;

class BookDto
{
    public string $title;
    public int $year;
    public string $isbn;
    public string $description;
    public ?UploadedFile $coverFile = null;
    public array $authorIds = [];

    public static function fromPost(array $data, ?UploadedFile $coverFile = null): self
    {
        $dto = new self();
        $dto->title = trim($data['title'] ?? '');
        $dto->year = (int)($data['year'] ?? 0);
        $dto->isbn = trim($data['isbn'] ?? '');
        $dto->description = trim($data['description'] ?? '');
        $dto->coverFile = $coverFile;
        $dto->authorIds = $data['authorIds'] ?? [];
        return $dto;
    }
}