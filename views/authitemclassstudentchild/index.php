<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\academics\models\AuthItemClassstudentChildSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Enrolled Students');
$this->params['breadcrumbs'][] = $this->title;
$success = Yii::$app->request->get('parent');
?>
<div class="auth-item-classstudent-child-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <h1><?php echo"$success"; ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('academics', 'Enroll More Students'), ['create','parent' => Yii::$app->request->get('parent')], ['class' => 'btn btn-success']) ?>
    </p>
    
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'child',
           
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
