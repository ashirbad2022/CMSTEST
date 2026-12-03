<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Receipt */
/* @var $modelDetail app\models\ReceiptDetail */

$this->title = 'Create Lessonplan';
$this->params['breadcrumbs'][] = ['label' => 'Lessonplans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplan-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelDetails' => $modelDetails
    ]) ?>

</div>
