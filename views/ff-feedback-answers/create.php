<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbackAnswers $model */

$this->title = 'Create Ff Feedback Answers';
$this->params['breadcrumbs'][] = ['label' => 'Ff Feedback Answers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ff-feedback-answers-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
