<?php

use app\modules\academics\models\EodImprovementCart;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCartSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Eod Improvement Carts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="eod-improvement-cart-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Eod Improvement Cart', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'student_id',
            'stu_regno',
            'stu_semester',
            'paper_code',
            //'paper_name',
            //'grade',
            //'component',
            //'fee_amount',
            //'payment_status',
            //'application_status',
            //'created_by',
            //'updated_by',
            //'created_at',
            //'updated_at',
            //'is_status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, EodImprovementCart $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
