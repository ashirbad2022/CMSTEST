<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Lesson Plan');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
       
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="lessonplans-index">
      
 <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

             [
          'label' => Yii::t('academics', 'Subject'),
          'attribute' => 'lessonplan_id',
          'value' => 'lessonplan_id',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->all(), 'subject_id', 'subject_name')
              ],
            'item_name:ntext',
            'lesson_co:ntext',
            'lesson_book:ntext',
            'book_page:ntext',
            'ppt_url:ntext',
            'video_url:ntext',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
