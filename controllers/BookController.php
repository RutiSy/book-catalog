<?php

namespace app\controllers;

use Yii;
use yii\db\StaleObjectException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\forms\BookForm;
use app\services\BookService;
use app\models\Books;
use app\models\BooksSearch;
use app\models\Authors;

class BookController extends Controller
{
    private BookService $bookService;

    public function __construct($id, $module, BookService $bookService, $config = [])
    {
        $this->bookService = $bookService;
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

    public function actionIndex(): \yii\web\Response|string
    {
        $searchModel = new BooksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): \yii\web\Response|string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate(): \yii\web\Response|string
    {
        $form = new BookForm();
        $authors = $this->getAuthorsList();

        if ($form->load(Yii::$app->request->post())) {
            $result = $this->bookService->create(Yii::$app->request->post());

            if ($result['success']) {
                Yii::$app->session->setFlash('success', $result['message']);
                return $this->redirect(['view', 'id' => $result['book']->id]);
            }

            $form->addErrors($result['errors'] ?? []);
            Yii::$app->session->setFlash('error', $result['message'] ?? 'Ошибка создания книги');
        }

        return $this->render('create', [
            'model' => $form,
            'authors' => $authors,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionUpdate(int $id): \yii\web\Response|string
    {
        $book = $this->findModel($id);
        $authors = $this->getAuthorsList();

        $form = new BookForm();
        $form->attributes = $book->attributes;
        $form->authorIds = $book->getAuthors()->select('id')->column();
        $form->id = $book->id;

        if ($form->load(Yii::$app->request->post())) {
            $result = $this->bookService->update($id, Yii::$app->request->post());

            if ($result['success']) {
                Yii::$app->session->setFlash('success', $result['message']);
                return $this->redirect(['view', 'id' => $id]);
            }

            $form->addErrors($result['errors'] ?? []);
            Yii::$app->session->setFlash('error', $result['message'] ?? 'Ошибка обновления книги');
        }

        return $this->render('update', [
            'model' => $form,
            'book' => $book,
            'authors' => $authors,
        ]);
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function actionDelete(int $id): \yii\web\Response
    {
        $result = $this->bookService->delete($id);

        if ($result['success']) {
            Yii::$app->session->setFlash('success', $result['message']);
        } else {
            Yii::$app->session->setFlash('error', $result['message']);
        }

        return $this->redirect(['index']);
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function findModel(int $id): Books
    {
        $model = Books::find()
            ->with(['authors'])
            ->where(['id' => $id])
            ->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Книга не найдена');
    }

    protected function getAuthorsList(): array
    {
        return Authors::find()
            ->select(['full_name'])
            ->indexBy('id')
            ->orderBy(['full_name' => SORT_ASC])
            ->column();
    }
}