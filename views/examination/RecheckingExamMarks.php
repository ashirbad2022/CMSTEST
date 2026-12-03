<?php
use yii\helpers\Html;
use yii\grid\GridView;
?>
<div class="courses-index">
    <?php  
	$org = app\models\Organization::find()->asArray()->one();
	$model->sort = false; 
	$dispColumn = false;
	if($type == 'Excel') {
		$dispColumn = true;
		echo "<meta http-equiv=\"Content-type\" content=\"text/html;charset=utf-8\" />";
		echo "<table><tr> <th colspan='8'><h3>".$org['org_name']."</h3> </th> </tr> </table>";
	}
    ?>
    <?= GridView::widget([
        'dataProvider' => $model,
	
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            ['label'=>'Registration No.',
       'attribute'=>'stu_regd',
       'value'=>'studentBy.stu_unique_id',
           ],
            ['label'=>'Student Name',
       'attribute'=>'stu_name',
       'value'=>function($model)
       {
           return $model->studentBy->stu_first_name." ".$model->studentBy->stu_middle_name." ".$model->studentBy->stu_last_name;
           },
           ],
           'semester',
       'subject_code',
        ['label'=>'Subject Name',
       'attribute'=>'temp_subject_name',
       'value'=>'universitysubjectBy.subject_name',
           ],
         
               
               [
	'label'=>'Rechecked by',
    'attribute'=>'faculty_assignedto',
    'format' => 'raw',
    'value' => function ($model) {   
        if(!isset($model->faculty_assignedto))
        {
         return '';   
        }
        else
        return $model->facultyBy ? $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name : '<p><i class="fa fa-question-circle" style="color:#FEC2C0"></i></p>';

        },
], 

['label'=>'Original Mark',
           'value'=>function($model)
           {
               $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
               if(isset($thepaperuwillreevaluate))
               {
               $oldmark=\app\modules\academics\models\EvaluatorMasterRecheckBackup::find()->andWhere(['id'=>$thepaperuwillreevaluate->id])->One();
               
               if(isset($oldmark->mark_secured))
               {
                   return $oldmark;
               } 
               else
               return \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               else
               {
               return \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               
               
	      
           },
               ],
['label'=>'Rechecking Mark',
  'attribute'=>'rechecked_mark',
  'value'=>function($model)
  {
      if($model->rechecked_entryby!='')
      {
          return $model->rechecked_mark;
      }
      else
      {
          return '-';
      }
  }
               ], 
               
               ['label'=>'Difference',
               'value'=>function($model)
               {
                
               if($model->rechecked_entryby!='')
      {
          $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
               if(isset($thepaperuwillreevaluate))
               {
               $oldmark=\app\modules\academics\models\EvaluatorMasterRecheckBackup::findOne($thepaperuwillreevaluate->id)->mark_secured;
               if(isset($oldmark))
               {
                   
               } 
               else
               $oldmark= \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               else
               {
               $oldmark= \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               
          $change=$model->rechecked_mark - $oldmark;
          return $change;
      }
      else
      {
          return '?';
      }
               
               }
                   ]
        ],
    ]); ?>
</div>
