<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Lessonplans */

$this->title = Yii::t('academics', 'Update {modelClass}: ', [
    'modelClass' => 'Lessonplans',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplans'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('academics', 'Update');
?>
<div class="lessonplans-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
