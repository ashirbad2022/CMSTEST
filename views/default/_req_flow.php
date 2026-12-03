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
use app\modules\academics\models\Examinationsitting;



/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="leaveapply-form">
    
  <?php
 
$provider = new \yii\data\ActiveDataProvider([
    'query' => Examinationsitting::find()->where(['xam_id'=>$model->id])->orderBy(['(exam_date)' => SORT_ASC]),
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
         
           
            ['label'=>'Date/Time',
          'attribute' => 'exam_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->exam_date));
                },
 
            ],
            'sitting',
          
         'xamtime',
         'paper_code',
         'paper_name',
         
          ['label'=>'Section/House',
          'attribute' => 'section_name',
          'value' => function ($model) { 
              if($model->s_type=='H')
                    return \app\modules\academics\models\HouseDefined::findOne($model->section_name)->section_name;
                    else
                    return \app\modules\course\models\SectionDefined::findOne(['sid'=>$model->section_name])->section_name;
                    
                },
 
            ],
          
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{admit-card-print}', 'buttons'=> [ 'admit-card-print'=> function($url,$model) {

				        return ((Yii::$app->user->can("/academics/default/admit-card-print")) ? Html::a('<span class="glyphicon glyphicon-print""></span>', ['admit-card-print'], ['title' => Yii::t('emp', 'Download Admitcard'), 'data' => ['confirm' => Yii::t('emp', 'Are you sure you want to download this admitcard?'),'method' => 'post', 'params'=>['sid'=>$model->id,'eid'=>$model->xam_id, 'stu'=>Yii::$app->getid->getId(),'se'=>$model->section_name,'st'=>$model->s_type]],]) : '');
				    
                    



                },],
        ],
          ],
      ]); ?>
    

       </div>
     </div>
  </div>
</div>

</div>
  </div>
</div>



