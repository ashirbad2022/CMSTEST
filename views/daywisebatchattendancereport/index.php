<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Batch Wise Daily Attendance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    
       <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
           'student_attendance_date',
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'shst_semester',

             ['label' => Yii::t('academics', 'Students Present'),
            'format' => 'raw',
            'value' => function($model) {
                
                return app\modules\academics\models\StudentAttendance::find()->select('student_attendance_master_id')->distinct()->andWhere(['student_attendance_date' => $model->student_attendance_date])->andWhere(['shst_course_id' => $model->shst_course_id])->andWhere(['shst_batch_id' => $model->shst_batch_id])->andWhere(['shst_semester' => $model->shst_semester])->andWhere(['student_attendance_present_absent' => 0])->count();
                
                
                
              },
        
          ],
            
            
            
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{view}',
         'buttons'=> [
                'view'=> function($url,$model) {
if (Yii::$app->user->can('/academics/daywisebatchattendancereport/view')) {

                    return Html::a( '<span class="glyphicon glyphicon glyphicon-th"></span>', ['view','b'=>$model->shst_batch_id,'s'=>$model->shst_semester,'d'=>$model->student_attendance_date]);

} 

                },	
		    ],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
