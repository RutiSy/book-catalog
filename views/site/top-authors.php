<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $authors */
/** @var int $year */

$this->title = 'ТОП-10 авторов за ' . $year . ' год';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-top-authors">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row mb-3">
        <div class="col-md-4">
            <?= Html::beginForm([''], 'get', ['class' => 'form-inline']) ?>
            <div class="form-group">
                <label for="year">Выберите год:</label>
                <?= Html::input('number', 'year', $year, [
                    'class' => 'form-control ml-2 mr-2',
                    'min' => 1000,
                    'max' => date('Y'),
                    'style' => 'width: 100px;'
                ]) ?>
                <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <?php if (empty($authors)): ?>
        <div class="alert alert-info">
            За <?= $year ?> год не найдено книг.
        </div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>#</th>
                <th>Автор</th>
                <th>Количество книг</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($authors as $index => $author): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= Html::a(
                            Html::encode($author->full_name),
                            ['author/view', 'id' => $author->id],
                            [
                                'class' => 'author-link',
                                'title' => 'Перейти к автору'
                            ]
                        ) ?>
                    </td>
                    <td>
                        <span>
                            <?= $author->book_count ?? 0 ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?= Html::a('На главную', ['site/index'], ['class' => 'btn btn-primary']) ?>
</div>