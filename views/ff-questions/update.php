<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfQuestions $model */

$this->title = 'Update Form Questions';
$this->params['breadcrumbs'][] = ['label' => 'Ff Questions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->question_id, 'url' => ['view', 'question_id' => $model->question_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ff-questions-update">


    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
