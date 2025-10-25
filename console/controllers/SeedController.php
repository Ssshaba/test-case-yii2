<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\Book;
use common\models\Author;
use Faker\Factory;

class SeedController extends Controller
{
    public function actionRun()
    {
        $faker = Factory::create('ru_RU');

        for ($i = 0; $i < 10; $i++) {
            $author = new Author();
            $author->full_name = $faker->name();
            $author->save(false);
        }

        $authors = Author::find()->all();

        for ($i = 0; $i < 20; $i++) {
            $book = new Book();
            $book->title = $faker->sentence(3);
            $book->year = $faker->year();
            $book->isbn = $faker->isbn13();
            $book->description = $faker->paragraph();
            $book->cover_image = '/uploads/covers/book.jpg';
            $book->save(false);

            foreach ($faker->randomElements($authors, rand(1, 3)) as $author) {
                $book->link('authors', $author);
            }
        }

        echo "Тестовые данные успешно созданы.\n";
    }
}
