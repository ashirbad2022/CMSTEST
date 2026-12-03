<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\academics\models\LessonplanDocsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Lessonplan Docs');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplan-docs-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('academics', 'Create Lessonplan Docs'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'lessonplan_docs_id',
            'lessonplan_docs_details',
            'lessonplan_docs_lessonplan_detail_id',
            'lessonplan_docs_path',
            'lessonplan_docs_submited_at',
            // 'lessonplan_docs_status',
            // 'created_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
