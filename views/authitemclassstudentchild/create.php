<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\AuthItemClassstudentChild */

$this->title = Yii::t('academics', 'Create Auth Item Classstudent Child');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Auth Item Classstudent Children'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="auth-item-classstudent-child-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
