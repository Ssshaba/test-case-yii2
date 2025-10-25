<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Subscription $model */
/** @var common\models\Author $author */

$this->title = "Подписка на автора: {$author->full_name}";
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'phone')->textInput(['placeholder' => '+79991234567']) ?>

<div class="form-group">
    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
