<?php

use common\models\Book;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Добавить Книгу', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'title',
                'header' => 'Название',
            ],
            [
                'attribute' => 'year',
                'header' => 'Год выпуска',
            ],
            [
                'attribute' => 'description',
                'format' => 'ntext',
                'header' => 'Описание',
            ],
            [
                'attribute' => 'isbn',
                'header' => 'ISBN',
            ],
            [
                'attribute' => 'cover_image',
                'format' => 'raw',
                'header' => 'Обложка',
                'value' => function(Book $model) {
                    return $model->cover_image
                        ? Html::img($model->cover_image, [
                            'width' => 80,
                            'style' => 'border-radius:5px; border:1px solid #ccc;'
                        ])
                        : Html::tag('span', 'Нет фото', ['class' => 'text-muted']);
                }
            ],
            [
                'header' => 'Авторы',
                'value' => function ($model) {
                    return implode(', ', $model->getAuthors()->select('full_name')->column());
                },
            ],

            [
                'class' => ActionColumn::class,
                'header' => 'Действия',
                'template' => '{view} {update} {delete}',
                'urlCreator' => function ($action, $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },

                'visibleButtons' => [
                    'update' => !Yii::$app->user->isGuest,
                    'delete' => !Yii::$app->user->isGuest,
                    'view'   => true, // всем показываем
                ],
            ],
        ],
    ]); ?>

</div>
