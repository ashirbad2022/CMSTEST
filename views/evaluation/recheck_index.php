<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'End Semester Papers for Re-Evaluation');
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
	    <div class="box-body table-responsive no-padding">
	   <?php
	   if(isset($papersavailable) AND count($papersavailable)>0)
	   {
	   	echo "<table class ='table-bordered table table-striped'><tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Subject Code')."</th><th class='text-center'>".Yii::t('report', 'Subject Name')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th></tr>";  
	   	$sl=0;
	   	 foreach($papersavailable as $p)
	   {
	       $sl++;
	       $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$p->subject_code,'semester'=>$p->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$p->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
	       if(isset($thepaperuwillreevaluate))
	       {
	       echo "<tr><th class='text-center'>".$sl."</th><td class='text-center'>".Yii::t('report', $p->subject_code)."</td><td class='text-center'>".Yii::t('report', $p->universitysubjectBy->subject_name)."</td><td class='text-center'>".Yii::t('report', $p->semester)."</td><td class='text-center'>".Html::a('<span class="glyphicon glyphicon-file"></span>', ['recheck','id'=>$thepaperuwillreevaluate->id], ['title' => Yii::t('stu', 'Recheck')])."</td></tr>"; 
	       }
	       
	   }
	   	echo "</table>";
	   }
	   
	  
	   ?>
	   </div>
        </div>
     </div>
   </div>
</div>
