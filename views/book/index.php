<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\BooksSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'year',
            'isbn',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function($model) {
                    $authors = [];
                    foreach ($model->authors as $author) {
                        $authors[] = Html::a(
                            Html::encode($author->full_name),
                            ['author/view', 'id' => $author->id],
                            ['class' => 'author-link']
                        );
                    }
                    return implode(', ', $authors);
                },
                'filter' => false,
            ],
            'created_at:datetime',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => function($model, $key, $index) {
                        return !Yii::$app->user->isGuest;
                    },
                    'delete' => function($model, $key, $index) {
                        return !Yii::$app->user->isGuest;
                    },
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>
</div>