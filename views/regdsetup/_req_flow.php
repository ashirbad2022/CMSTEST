<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\employee\models\EmpDesignation;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\academics\models\RegdSection;



/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="leaveapply-form">
    
  <?php
 
$provider = new \yii\data\ActiveDataProvider([
    'query' => RegdSection::find()->where(['xam_id'=>$model->id])->orderBy(['(exam_date)' => SORT_ASC]),
    'pagination' => [
        'pageSize' => 0,
    ],
]);


?>
   
<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">
       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="facultybooks-index">
      
<?= GridView::widget([
          'dataProvider' => $provider,
          //'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
         
           
            ['label'=>'Last Date',
          'attribute' => 'exam_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->exam_date));
                },
 
            ],
            'amountrestriction',
          
         'paper_code',
         
         
          ['label'=>'Section/House',
          'attribute' => 'section_name',
          'value' => function ($model) { 
              if($model->s_type=='H')
              {
               $s=\app\modules\academics\models\HouseDefined::findOne($model->section_name);   
              }
              else if($model->s_type=='S')
              {
               $s=\app\modules\course\models\SectionDefined::find()->andWhere(['sid'=>$model->section_name])->One();   
              }
              if(isset($s))
                    return $s->section_name;
                    else
                    return '';
                    
                },
 
            ],
          
         ['class' => 'yii\grid\ActionColumn','template'=>'{students} {registration-index}',
            'buttons'=> [
                'students'=> function($url,$model) {
if (Yii::$app->user->can('/academics/regdsetup/students')) {

                    return Html::a( '<span class="glyphicon glyphicon-user"></span>', $url);

} 

                },	
                 'registration-index'=> function($url,$model) {
if (Yii::$app->user->can('/academics/regdsetup/registration-index')) {

                    return Html::a( '<span class="glyphicon glyphicon-sunglasses"></span>', $url);

} 

                },	
		    ],],
        ],
        ]); ?>
    

       </div>
     </div>
  </div>
</div>

</div>
  </div>
</div>



