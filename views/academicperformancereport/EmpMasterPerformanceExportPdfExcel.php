<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\Floormanager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Academic Load/Performance Report');

?>
<?php

if ($fromdate!='' AND $todate!='')
{
  $displaydate="(".$fromdate.' to '.$todate.")";
  $from=Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd');
  $to=Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd');
}



if ($student_batch=='')
{
  $displaybatch="";
}
else
{
  $displaybatch="(";
  $counter1="0";
  foreach ($student_batch as $sb) {
    $counter1++;
    if($counter1=='1')
    {
    $displaybatch.=\app\modules\course\models\Batches::findOne($sb)->batch_name;  
    }
    else
    {
    $displaybatch.=",".\app\modules\course\models\Batches::findOne($sb)->batch_name;
    }
    
  }
  $displaybatch.=")";
}
if ($branch_of_study=='')
{
  $displaybranch="";
}
else
{
  $displaybranch="(";
  $counter2="0";
  foreach ($branch_of_study as $bs) {
    $counter2++;
    if($counter2=='1')
    {
    $displaybranch.=\app\modules\course\models\SectionDefined::findOne($bs)->section_name;  
    }
    else
    {
    $displaybranch.=",".\app\modules\course\models\SectionDefined::findOne($bs)->section_name;  
    }
  }
  $displaybranch.=")";
}

echo $this->title." ".$displaydate." ".$displaybatch." ".$displaybranch;
 ?>
 
   



      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
           

           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'emp_master_user_id',
          
          'value' => function ($model) {                      
        return $model->empMasterEmpInfo->emp_first_name.' '.$model->empMasterEmpInfo->emp_middle_name.' '.$model->empMasterEmpInfo->emp_last_name;
    },
          'filter' => '',
          ],

          ['label' => Yii::t('academics', 'Hours of Theory Classes Taken'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){   
        
        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'T'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
       
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },


          ],

          ['label' => Yii::t('academics', 'Hours of Honors Classes Taken'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){
         
        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'H'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
      
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },
          ],

          ['label' => Yii::t('academics', 'Hours of Minor Classes Taken'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){
         
        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'M'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
      
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },
          ],

          ['label' => Yii::t('academics', 'Hours of Value Added Classes Taken'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){  
         
        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'V'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
      
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },
          ],

         ['label' => Yii::t('academics', 'Hours of Laboratory Classes Taken'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){         
          
        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'L'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
      
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },
          ],

          ['label' => Yii::t('academics', 'Total Hours Taught'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){  
          
        $minutes= (Tablesheetfloormanager::find()->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
      
        $hours = floor($minutes / 60).':'.($minutes -   floor($minutes / 60) * 60);
        return $hours;
    },
          ],

          ['label' => Yii::t('academics', 'Total Hours Taught (Equivalent Theory Class)'),
          'value' => function ($model) use ($to,$from,$student_batch,$branch_of_study){             
        $labminutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['subjects.subject_type'=>'L'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
        $labminutes=$labminutes/2;

        $minutes= (Tablesheetfloormanager::find()->joinWith('subjectxBy')->andWhere(['faculty_present'=>$model->emp_master_user_id])->andWhere(['<>','subjects.subject_type','L'])->andWhere(['class_cancelled'=>'0'])->andFilterWhere(['in','batch_tt',$student_batch])->andFilterWhere(['in','sectionhousename_tt',$branch_of_study])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->count())*30;
        $totalminutes=$labminutes+$minutes;
      
        $labhours = floor($totalminutes / 60).':'.($totalminutes -   floor($totalminutes / 60) * 60);
        return $labhours;
      
    },
          ],

          
            
  
            

           
           
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
     
