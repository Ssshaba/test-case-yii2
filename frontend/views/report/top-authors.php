<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var yii\data\ArrayDataProvider $provider */
/** @var int|string|null $year */

$this->title = $year ? "ТОП 10 авторов за {$year} год" : "ТОП 10 авторов за всё время";
?>

<h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

<div class="card mb-4 p-3 shadow-sm">
    <h5 class="mb-3">Фильтр по году</h5>

    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['report/top-authors']]); ?>
    <div class="row g-2 align-items-center">
        <div class="col-auto">
            <label for="year" class="col-form-label">Выберите год:</label>
        </div>
        <div class="col-auto">
            <input
                    type="number"
                    id="year"
                    name="year"
                    class="form-control"
                    value="<?= Html::encode($year) ?>"
                    min="1900"
                    max="<?= date('Y') ?>"
            >
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Показать</button>
            <a href="<?= \yii\helpers\Url::to(['report/top-authors']) ?>" class="btn btn-secondary">Сбросить</a>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<?= GridView::widget([
    'dataProvider' => $provider,
    'summary' => 'Показано {count} авторов',
    'emptyText' => 'Нет данных для отображения.',
    'columns' => [
        [
            'class' => 'yii\grid\SerialColumn',
            'header' => '№',
        ],
        [
            'attribute' => 'full_name',
            'header' => 'Имя автора',
        ],
        [
            'attribute' => 'book_count',
            'header' => 'Количество книг',
        ],
    ],
]); ?>
