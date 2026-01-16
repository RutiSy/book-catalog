<?php

use yii\helpers\Html;
use yii\web\YiiAsset;
use yii\widgets\DetailView;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\Authors $model */

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php if (Yii::$app->user->isGuest): ?>
        <div class="subscription-section">
            <div class="row align-items-center">

                <div class="col-md-12 text-md-end">
                    <?= Html::a(
                        '<i class="fas fa-bell me-2"></i> Подписаться на уведомления',
                        ['subscription/create', 'author_id' => $model->id],
                        ['class' => 'btn btn-subscribe']
                    ) ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
            'created_at:datetime',
            'updated_at:datetime',
            [
                'label' => 'Количество книг',
                'value' => function($model) {
                    return $model->getBooks()->count();
                },
            ],
        ],
    ]) ?>

    <h3>Книги автора:</h3>

    <?= GridView::widget([
        'dataProvider' => new \yii\data\ActiveDataProvider([
            'query' => $model->getBooks(),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]),
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title',
            'year',
            'isbn',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'book',
                'template' => '{view}',
                'buttons' => [
                    'view' => function($url, $model, $key) {
                        return Html::a(
                            '<span class="glyphicon glyphicon-eye-open"></span>',
                            $url,
                            ['title' => 'Просмотр книги', 'data-pjax' => '0']
                        );
                    },
                ],
            ],
        ],
    ]) ?>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

</div>