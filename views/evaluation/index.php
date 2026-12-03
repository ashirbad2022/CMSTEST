<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'End Semester Papers for Evaluation');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

 <?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-2 left-padding edusecArLangHide">
	    
	</div>
	<div class="col-xs-4 left-padding edusecArLangHide">
	   
	    
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
  </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	    <?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'summary' => '',
		'columns' => [
		    ['class' => 'yii\grid\SerialColumn'],
		    'semester',
		     'subject_code',
		     ['label'=>'Paper Name',
		     'value'=>'paperBy.subject_name',
		         ],
		    
		    ['label'=>'Control Bundle No',
		    'attribute'=>'bundle_name',
		        ],
		    ['label'=>'Quantity',
		    'value'=>function($model)
		    {
		        //return app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'exam_date'=>$model->exam_date,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y', 'is_saved'=>'Y'])->andWhere(['<>','stu_code',''])->count()."/".app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'exam_date'=>$model->exam_date,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->count();
		        $max=app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['or',['<>','stu_code',''],['IS NOT','stu_code',NULL]])->max('exam_date');
		        
		        return app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y', 'is_saved'=>'Y','exam_date'=>$max])->andWhere(['or',['<>','stu_code',''],['IS NOT','stu_code',NULL]])->count()."/".
		        app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y','exam_date'=>$max])->andWhere(['or',['<>','stu_code',''],['IS NOT','stu_code',NULL]])->count();
		    
		        //return $model->semester.'/'.$model->semester.'/'.$model->bundle_name.'/'.Yii::$app->getid->getId().'/'.$max;
		    },
		        ],
		    
		   
		    ['class' => 'app\components\CustomActionColumn', 'template' => '{view}',
		  
		    'buttons' => [
				'view' => function ($url, $model) {
				    
				    $firstpaper=app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['or',['<>','stu_code',''],['IS NOT','stu_code',NULL]])->andWhere(['<>','is_saved','Y'])->one();
				        if(isset($firstpaper))
				        return ((Yii::$app->user->can("/academics/evaluation/view")) ? Html::a('<span class="glyphicon glyphicon-level-up"></span>', ['view','id'=>$firstpaper->id], ['title' => Yii::t('stu', 'View')]) : '');
				    }
			],
		    ],
		],
	    ]); ?>
        </div>
     </div>
   </div>
</div>
