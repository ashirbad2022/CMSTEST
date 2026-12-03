<?php
ini_set('max_execution_time', 0);
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use app\modules\academics\models\LessonplanDetail;


$this->title = Yii::t('fees', 'Lesson Plan');
$this->params['breadcrumbs'][]= Yii::t('report', 'Lesson Plan');


$all=LessonplanDetail::find()->andWhere(['lessonplan_id'=>$lid])->all();

?>

<div class="row">
   
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['lessonplanstatus/viewall'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php echo Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Excel"),['excel','id'=>$lid],array('title'=>'Export to Excel','target'=>'_blank','class'=>'btn btn-info', 'style'=>'color:#fff'));?>
	             
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
               
               
                	echo "<fieldset><table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'Class No.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Related CO.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Topic to be Covered.')."</th>";
                	                    echo "</tr>";
                	$i = 0;
                
                	foreach($all as $ad)
                	{
                	    $i++;
       
                	     echo "<tr><td>".$i."</td><td class='text-left'>".$ad->lesson_co."</td><td class='text-left'>".$ad->item_name."</td></tr>";
                	} 

                    

                    echo "</div>";
                    echo "</table></fieldset>";
                
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>