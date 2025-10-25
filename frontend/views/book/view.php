<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Обновить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'ТЫ точно хочешь удалить?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'description:ntext',
            'isbn',
            [
                'attribute' => 'cover_image',
                'format' => 'raw',
                'value' => function($model) {
                    return $model->cover_image
                        ? Html::img($model->cover_image, ['width' => 150, 'style' => 'border-radius:5px; border:1px solid #ccc;'])
                        : Html::tag('span', 'Нет фото', ['class' => 'text-muted']);
                },
            ],
            [
                'label' => 'Авторы',
                'value' => function($model) {
                    return implode(', ', $model->getAuthors()->select('full_name')->column());
                }
            ],
        ],
    ]) ?>

</div>
