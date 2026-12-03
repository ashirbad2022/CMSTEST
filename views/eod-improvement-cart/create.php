<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCart $model */

$this->title = 'Create Eod Improvement Cart';
$this->params['breadcrumbs'][] = ['label' => 'Eod Improvement Carts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="eod-improvement-cart-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
