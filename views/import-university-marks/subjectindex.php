<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use kartik\widgets\Select2;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('subjects', 'Manage Examination Subjects and Credits');
$this->params['breadcrumbs'][] = ['label' => Yii::t('subjects', 'Subject Credit Management'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?php if($model->isNewRecord) 
	echo $this->render('subjectcreate', ['model' => $model]); 	
   else
	echo $this->render('subjectupdate', ['model' => $model]); 	
 ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('subjects', 'Manage Examination Subjects and Credits') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
     <?php if(Yii::$app->user->can("/course/subjects/create")) { ?>
             <?= Html::a(Yii::t('course', 'ADD'), ['create'], ['class' => 'btn btn-block btn-success']) ?>
     <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-to-pdf")) { ?>
        <?= Html::a(Yii::t('course', 'PDF'), ['/export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-excel")) { ?>
        <?= Html::a(Yii::t('course', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
  </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="subjects-index">

        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            ['label'=>'Subject Type',
            'attribute'=>'subject_type',
            'filter'=>['T'=>'Theory','L'=>'Lab','H'=>'Honors','M'=>'Minor','V'=>'Value Added'],
            ],
            'subject_name',
            'subject_code',
            'credit',
           
          
            
            //[
            //'class' => '\pheme\grid\ToggleColumn',
            //'contentOptions' => ['class' => 'text-center'],
            //'attribute'=>'is_status',
            //'enableAjax' => false,
            //'filter'=>['0'=>'Active', '1'=>'Inactive']
            //],
            [
            'class' => 'app\components\CustomActionColumn','template'=>'{subject-update}', 'buttons'=> [
                'subject-update'=> function($url,$model) {
if (Yii::$app->user->can('/academics/import-university-marks/subject-update')) {

                    return Html::a( '<span class="glyphicon glyphicon-pencil"></span>', $url);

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
