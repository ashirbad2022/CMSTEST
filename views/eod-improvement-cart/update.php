<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCart $model */

$this->title = 'Update Eod Improvement Cart: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Eod Improvement Carts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="eod-improvement-cart-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
