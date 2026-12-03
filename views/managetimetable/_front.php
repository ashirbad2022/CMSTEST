<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Active Batch and Semesters (Online Classes Timetable)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="semesterdefined-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
       
        ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'sem_course_master_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
        ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'sem_batch_master_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
            ],
        ['label' => Yii::t('academics', 'Semester'),
          'attribute' => 'semester',
          'value' => 'semester'],
         
        
        
        [
         'class' => 'app\components\CustomActionColumn', 'template' => '{_view}','buttons' => [
				'_view' => function ($url, $model) {
				        return ((Yii::$app->user->can("/academics/timetable/homefront")) ? Html::a('<i class="fa fa-calendar"></i> '.Yii::t('stu', 'Manage'), ['manage', 'id' => $model->id], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => 'blank']) : '');
				    },
				
			],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>