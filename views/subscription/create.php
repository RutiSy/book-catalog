<?php
// views/subscription/subscribe.php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\forms\SubscriptionForm $model */
/** @var app\models\Authors $author */

$this->title = 'Подписка на уведомления';
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['author/index']];
$this->params['breadcrumbs'][] = ['label' => $author->full_name, 'url' => ['author/view', 'id' => $author->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

    <div class="subscription-subscribe">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-bell me-2"></i>
                            <?= Html::encode($this->title) ?>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="author-info mb-3">
                                <div class="author-avatar mb-2">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                         style="width: 80px; height: 80px;">
                                        <i class="fas fa-user-edit fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <h4 class="author-name"><?= Html::encode($author->full_name) ?></h4>
                                <p class="text-muted">Вы подписываетесь на уведомления о новых книгах этого автора</p>
                            </div>
                        </div>

                        <?php $form = ActiveForm::begin([
                            'id' => 'subscription-form',
                            'fieldConfig' => [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label'],
                                'inputOptions' => ['class' => 'form-control'],
                                'errorOptions' => ['class' => 'invalid-feedback'],
                            ],
                        ]); ?>

                        <div class="mb-3">
                            <?= $form->field($model, 'phone')->textInput([
                                'placeholder' => '+7 (999) 123-45-67',
                                'autofocus' => true,
                                'class' => 'form-control form-control-lg'
                            ]) ?>
                            <small class="form-text text-muted">
                                Мы отправим SMS на этот номер при выходе новых книг
                            </small>
                        </div>

                        <?= $form->field($model, 'author_id')->hiddenInput(['value' => $author->id])->label(false) ?>

                        <div class="d-grid gap-2">
                            <?= Html::submitButton('Подписаться', [
                                'class' => 'btn btn-success btn-lg',
                                'name' => 'subscribe-button'
                            ]) ?>

                            <?= Html::a('Отмена', ['author/view', 'id' => $author->id], [
                                'class' => 'btn btn-outline-secondary btn-lg'
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
