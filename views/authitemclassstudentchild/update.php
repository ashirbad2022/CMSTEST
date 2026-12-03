<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\AuthItemClassstudentChild */

$this->title = Yii::t('academics', 'Update {modelClass}: ', [
    'modelClass' => 'Auth Item Classstudent Child',
]) . ' ' . $model->parent;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Auth Item Classstudent Children'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->parent, 'url' => ['view', 'parent' => $model->parent, 'child' => $model->child]];
$this->params['breadcrumbs'][] = Yii::t('academics', 'Update');
?>
<div class="auth-item-classstudent-child-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
