<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbackAnswers $model */

$this->title = 'Update Ff Feedback Answers: ' . $model->answer_id;
$this->params['breadcrumbs'][] = ['label' => 'Ff Feedback Answers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->answer_id, 'url' => ['view', 'answer_id' => $model->answer_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ff-feedback-answers-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
