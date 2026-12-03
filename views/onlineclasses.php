<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management')];

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    Active Semester and Section List</h3></div>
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
     <div class="timetable-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'tt_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          
            
            'tt_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'tt_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ''
          ],
         
          

          
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{view}',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
