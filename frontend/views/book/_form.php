<?php

use common\models\Author;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Book $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="mb-3">
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'year')->textInput() ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'coverFile')->fileInput()->label('Обложка книги') ?>
        <?php if ($model->cover_image): ?>
            <div class="mt-2">
                <strong>Текущая обложка:</strong><br>
                <?= Html::img($model->cover_image, ['style' => 'max-width:150px; max-height:200px; border-radius:4px; border:1px solid #ccc;']) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'authorIds')->listBox(
            ArrayHelper::map(Author::find()->all(), 'id', 'full_name'),
            ['multiple' => true, 'size' => 6, 'class' => 'form-select']
        )->label('Авторы') ?>
    </div>

    <div class="form-group mt-4">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
