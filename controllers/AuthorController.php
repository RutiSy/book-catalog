<?php

namespace app\controllers;

use app\forms\AuthorForm;
use app\models\Authors;
use app\models\AuthorsSearch;
use app\services\AuthorService;
use Throwable;
use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AuthorController extends Controller
{
    private AuthorService $authorService;

    public function __construct($id, $module, AuthorService $authorService, $config = [])
    {
        $this->authorService = $authorService;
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
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new AuthorsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);

    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * @throws Exception
     */
    public function actionCreate(): \yii\web\Response|string
    {
        $form = new AuthorForm();

        if ($form->load(Yii::$app->request->post())) {
            $result = $this->authorService->create(Yii::$app->request->post());

            if ($result['success']) {
                Yii::$app->session->setFlash('success', 'Автор создан');
                return $this->redirect(['view', 'id' => $result['author']->id]);
            }

            $form->addErrors($result['errors'] ?? []);
            Yii::$app->session->setFlash('error', $result['message'] ?? 'Ошибка создания');
        }

        return $this->render('create', ['model' => $form]);
    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionUpdate(int $id): \yii\web\Response|string
    {
        $author = $this->findModel($id);
        $form = new AuthorForm();
        $form->full_name = $author->full_name;

        if ($form->load(Yii::$app->request->post())) {
            $result = $this->authorService->update($id, Yii::$app->request->post());

            if ($result['success']) {
                Yii::$app->session->setFlash('success', 'Автор обновлен');
                return $this->redirect(['view', 'id' => $id]);
            }

            $form->addErrors($result['errors'] ?? []);
            Yii::$app->session->setFlash('error', $result['message'] ?? 'Ошибка обновления');
        }

        return $this->render('update', [
            'model' => $form,
            'author' => $author,
        ]);
    }

    /**
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionDelete(int $id): \yii\web\Response
    {
        $result = $this->authorService->delete($id);

        if ($result['success']) {
            Yii::$app->session->setFlash('success', 'Автор удален');
        } else {
            Yii::$app->session->setFlash('error', $result['message'] ?? 'Ошибка удаления');
        }

        return $this->redirect(['index']);
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function findModel(int $id): Authors
    {
        $model = Authors::findOne($id);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Автор не найден');
    }


}