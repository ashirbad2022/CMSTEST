<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCart $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Eod Improvement Carts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="eod-improvement-cart-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'student_id',
            'stu_regno',
            'stu_semester',
            'paper_code',
            'paper_name',
            'grade',
            'component',
            'fee_amount',
            'payment_status',
            'application_status',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
            'is_status',
        ],
    ]) ?>

</div>
