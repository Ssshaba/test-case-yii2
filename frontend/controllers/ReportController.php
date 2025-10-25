<?php

namespace frontend\controllers;

use yii\web\Controller;
use yii\data\ArrayDataProvider;

use yii\db\Query;
class ReportController extends Controller
{
    public function actionTopAuthors($year = null)
    {
        $query = (new Query())
            ->select([
                'a.id',
                'a.full_name',
                'book_count' => 'COUNT(ba.book_id)',
            ])
            ->from(['a' => 'author'])
            ->leftJoin(['ba' => 'book_author'], 'a.id = ba.author_id')
            ->leftJoin(['b' => 'book'], 'b.id = ba.book_id');

        if ($year) {
            $query->andWhere(['b.year' => $year]);
        }

        $query->groupBy(['a.id'])
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);

        $data = $query->all();

        $provider = new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['full_name', 'book_count'],
            ],
        ]);

        return $this->render('top-authors', [
            'provider' => $provider,
            'year' => $year,
        ]);
    }
}
