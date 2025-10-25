<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use common\models\Subscription;
use common\models\Author;
class SubscriptionController extends Controller
{
    public function actionCreate($authorId)
    {
        $author = Author::findOne($authorId);
        if (!$author) {
            throw new \yii\web\NotFoundHttpException('Автор не найден');
        }

        $model = new Subscription();
        $model->author_id = $authorId;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Отправка тестового SMS через эмулятор
            $this->sendSms($model->phone, "Вы подписались на автора: {$author->full_name}");

            Yii::$app->session->setFlash('success', 'Вы успешно подписаны!');
            return $this->redirect(['author/view', 'id' => $authorId]);
        }

        return $this->render('create', [
            'model' => $model,
            'author' => $author,
        ]);
    }

    private function sendSms($phone, $message)
    {
        $apiKey = 'EMULATOR'; // смс-пилот эмулятор
        $url = 'https://smspilot.ru/api.php';
        $params = [
            'send' => 1,
            'to' => $phone,
            'text' => $message,
            'apikey' => $apiKey,
        ];

        // Используем file_get_contents (можно через cURL)
        $query = http_build_query($params);
        file_get_contents("{$url}?{$query}");
    }
}