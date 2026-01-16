<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Books $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($model->cover_image): ?>
        <div class="text-center mb-3">
            <?= Html::img($model->cover_image, [
                'class' => 'img-thumbnail',
                'style' => 'max-height: 300px;',
                'alt' => $model->title,
            ]) ?>
        </div>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'isbn',
            [
                'attribute' => 'cover_image',
                'format' => 'url',
                'value' => $model->cover_image,
                'visible' => !empty($model->cover_image),
            ],
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function($model) {
                    $authors = [];
                    foreach ($model->authors as $author) {
                        $authors[] = Html::a(
                            Html::encode($author->full_name),
                            ['author/view', 'id' => $author->id],
                            [
                                'class' => 'author-link',
                                'style' => 'color: #337ab7; text-decoration: none;',
                                'title' => 'Перейти к автору',
                            ]
                        );
                    }
                    return implode(', ', $authors);
                },
            ],
            'description:ntext',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>
</div>