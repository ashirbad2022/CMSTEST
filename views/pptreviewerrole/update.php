<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\mentor\models\Mentorallotment */

$this->title = Yii::t('mentor', 'Update {modelClass}: ', [
    'modelClass' => 'Mentorallotment',
]) . ' ' . $model->stu_master_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Mentorallotments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->stu_master_id, 'url' => ['view', 'id' => $model->stu_master_id]];
$this->params['breadcrumbs'][] = Yii::t('mentor', 'Update');
?>
<div class="mentorallotment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
