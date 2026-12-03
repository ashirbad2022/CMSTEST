<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbacks $model */

$this->title = 'Update Ff Feedbacks: ' . $model->feedback_id;
$this->params['breadcrumbs'][] = ['label' => 'Ff Feedbacks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->feedback_id, 'url' => ['view', 'feedback_id' => $model->feedback_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ff-feedbacks-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
