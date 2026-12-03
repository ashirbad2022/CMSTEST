<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Lesson Plans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplan-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <!--
    <p>
        <?= Html::a('Create Lessonplan', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
-->
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
          'label' => Yii::t('academics', 'Lesson Plans'),
          'attribute' => 'title',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->all(), 'subject_id', 'subject_name')
              ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
