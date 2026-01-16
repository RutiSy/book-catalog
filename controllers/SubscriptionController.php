<?php

namespace app\controllers;

use Yii;
use yii\helpers\Html;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\forms\SubscriptionForm;
use app\services\SubscriptionService;
use app\models\Authors;
use yii\web\NotFoundHttpException;

class SubscriptionController extends Controller
{
    private SubscriptionService $subscriptionService;

    public function __construct($id, $module, SubscriptionService $subscriptionService, $config = [])
    {
        $this->subscriptionService = $subscriptionService;
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['?'],
                    ],
                ],
                'denyCallback' => function($rule, $action) {
                    return $this->redirect(['site/index']);
                }
            ],
        ];
    }

    /**
     * @throws NotFoundHttpException
     */
    /**
     * @throws NotFoundHttpException
     */
    public function actionCreate($author_id): \yii\web\Response|string
    {
        $author = $this->findAuthor($author_id);
        $form = new SubscriptionForm();
        $form->author_id = $author_id;

        if ($form->load(Yii::$app->request->post())) {
            $result = $this->subscriptionService->create([
                'SubscriptionForm' => Yii::$app->request->post('SubscriptionForm')
            ]);

            if ($result['success']) {
                Yii::$app->session->setFlash('success',
                    'Подписка оформлена! Вы будете получать SMS о новых книгах ' .
                    Html::encode($author->full_name)
                );
                return $this->redirect(['author/view', 'id' => $author_id]);
            } else {
                if (isset($result['errors'])) {
                    $form->addErrors($result['errors']);
                }
                Yii::$app->session->setFlash('error',
                    $result['message'] ?? 'Ошибка оформления подписки'
                );
            }
        }

        return $this->render('create', [
            'model' => $form,
            'author' => $author,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function findAuthor($id): Authors
    {
        $model = Authors::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Автор не найден');
        }
        return $model;
    }
}