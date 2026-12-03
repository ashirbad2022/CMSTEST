<?php
ini_set('max_execution_time', 0);

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\City;
use app\models\State;
use app\models\Country;
use yii\web\Controller;
use app\modules\student\models\StuInfo;
use app\modules\student\models\ImprovementtestCart;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversitySubjects;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Summary of Backlogs');
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = Batches::findOne($batch)->batch_name;
if ($semester=='1'){
$this->params['breadcrumbs'][] = "1st Semester"; 
$sm="1ST";
}
else if ($semester=='2'){
$this->params['breadcrumbs'][] = "2nd Semester";  
$sm="2ND";
}
else if ($semester=='3'){
$this->params['breadcrumbs'][] = "3rd Semester";    
$sm="3RD";
}
else
{
$this->params['breadcrumbs'][] = $semester."th Semester";    
$sm=$semester."TH";
}






?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title."/ ".Batches::findOne($batch)->batch_name."/ ".$sm." Semester" ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['bulk-trsheet-download/summary-index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Summary of Backlogs',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
        
        <?php
        $temp="0";
        $column_temp="0";
        if($sectionorhouse=='S')
        $mysections=StuMaster::find()->select('stu_master_section_id,stu_master_branch_id')->distinct()->Where(['stu_master_batch_id'=>$batch])->orderBy(['stu_master_branch_id'=>SORT_ASC])->all();
        if(!is_null($mysections))
        {
            foreach($mysections as $s)
            {
             //  echo $s->stu_master_section_id."<br>";
             $column_temp=UniversityMarks::find()->joinWith('studentdetailBy')->select('paper_code')->distinct()->andWhere(['stu_master_batch_id'=>$batch,'stu_master_section_id'=>$s->stu_master_section_id,'stu_semester'=>$semester])->andWhere(['<>','paper_code','SGPA'])->count();
             if($column_temp>$temp){$temp=$column_temp;}
            }
        }
       
        else if($sectionorhouse=='H')
        $mysections=StuMaster::find()->select('student_master_house_id')->distinct()->Where(['stu_master_batch_id'=>$batch])->orderBy(['student_master_house_id'=>SORT_ASC])->all();
        if(!is_null($mysections))
        {
            foreach($mysections as $s)
            {
              //  echo $s->student_master_house_id."<br>";
              $column_temp=UniversityMarks::find()->joinWith('studentdetailBy')->select('paper_code')->distinct()->andWhere(['stu_master_batch_id'=>$batch,'student_master_house_id'=>$s->student_master_house_id,'stu_semester'=>$semester])->andWhere(['<>','paper_code','SGPA'])->count();
             if($column_temp>$temp){$temp=$column_temp;}
            }
        }
         
        if($temp>0)
        {
            
            	echo "<table class ='table-bordered table table-striped' id='tbl'>";
            	
            	
            	if($sectionorhouse=='S'){
        $mysections=StuMaster::find()->select('stu_master_section_id,stu_master_branch_id')->distinct()->Where(['stu_master_batch_id'=>$batch])->andWhere(['is_status'=>0,'stu_master_stu_status_id'=>0])->orderBy(['stu_master_branch_id'=>SORT_ASC])->all();
        if(!is_null($mysections))
        {
            foreach($mysections as $s)
            {
                unset($array1);
                unset($array2);
                $array1=array();
                $array2=array();
            echo "<tr><th class='text-center'>".SectionDefined::findOne($s->stu_master_section_id)->section_name."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Details')."</th>";
             $codes=UniversityMarks::find()->joinWith('studentdetailBy')->select('paper_code')->distinct()->andWhere(['stu_master_batch_id'=>$batch,'stu_master_section_id'=>$s->stu_master_section_id,'stu_semester'=>$semester])->andWhere(['<>','paper_code','SGPA'])->orderBy(['paper_code'=>SORT_ASC])->all();
             if(!is_null($codes))
             {
                 $j=0;
            foreach($codes as $c)
            {$j++;
             echo "<th class='text-center'>".Yii::t('report', $c->paper_code)."</th>";   
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
             echo "</tr>";
             ###
             echo "<tr><th class='text-center'></th>";
                	echo "<td class='text-center'>".Yii::t('report', 'Backlog')."</td>";
               if(!is_null($codes))
             {
                 $j=0;
            foreach($codes as $c)
            {$j++;
            
            $fails=UniversityMarks::find()->joinWith('studentdetailBy')->select('stu_regno')->distinct()->andWhere(['stu_master_batch_id'=>$batch,'stu_master_section_id'=>$s->stu_master_section_id,'stu_semester'=>$semester])->andWhere(['paper_code'=>$c->paper_code])->andWhere(['LIKE','grade','F'])->count();
            
             echo "<td class='text-center'>".Yii::t('report', $fails)."</td>";   
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
             echo "</tr>";
             ###
              ###
             echo "<tr><th class='text-center'></th>";
                	echo "<td class='text-center'>".Yii::t('report', 'Applied')."</td>";
               if(!is_null($codes))
             {
                 $j=0;
            foreach($codes as $c)
            {$j++;
            
            $applied=ImprovementtestCart::find()->joinWith('studentextraBy')->andWhere(['stu_master_batch_id'=>$batch,'stu_master_section_id'=>$s->stu_master_section_id,'semester'=>$semester])->andWhere(['subject_code'=>$c->paper_code])->andWhere(['exam_name'=>'ese','appl_type'=>'im'])->count();
            
            $array1[$j]=$applied;
            
             echo "<td class='text-center'>".Yii::t('report', $applied)."</td>";   
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
             echo "</tr>";
             ###
              ###
             echo "<tr><th class='text-center'></th>";
                	echo "<td class='text-center'>".Yii::t('report', 'Applied against Backlog')."</td>";
               if(!is_null($codes))
             {
                 $j=0;
            foreach($codes as $c)
            {$j++;
            
            $appliedforbacklog=UniversityMarks::find()->select('stu_regno')->distinct()->joinWith('applieddetailsBy')->andWhere(['stu_master_batch_id'=>$batch,'stu_master_section_id'=>$s->stu_master_section_id,'semester'=>$semester])->andWhere(['subject_code'=>$c->paper_code])->andWhere(['improvementtest_cart.exam_name'=>'ese','appl_type'=>'im'])->andWhere(['LIKE','grade','F'])->count();
            $array2[$j]=$appliedforbacklog;
             echo "<td class='text-center'>".Yii::t('report', $appliedforbacklog)."</td>";   
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
             echo "</tr>";
             ###
             
              ###
             echo "<tr><th class='text-center'></th>";
                	echo "<td class='text-center'>".Yii::t('report', 'Applied for Improvement')."</td>";
               if(!is_null($codes))
             {
                 $j=0;
                 
            foreach($codes as $c)
            {$j++;
            
            
            $appliedforbacklogrev=$array1[$j]-$array2[$j];
             echo "<td class='text-center'>".Yii::t('report', $appliedforbacklogrev)."</td>";   
             
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
             echo "</tr>";
             ###
            	
            }
            
        }
            	}
       
        else if($sectionorhouse=='H'){
        $mysections=StuMaster::find()->select('student_master_house_id')->distinct()->Where(['stu_master_batch_id'=>$batch])->orderBy(['student_master_house_id'=>SORT_ASC])->all();
        if(!is_null($mysections))
        {
            foreach($mysections as $s)
            {
              echo "<tr><th class='text-center'>".HouseDefined::findOne($s->student_master_house_id)->section_name."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Details')."</th>";
              $codes=UniversityMarks::find()->joinWith('studentdetailBy')->select('paper_code')->distinct()->andWhere(['stu_master_batch_id'=>$batch,'student_master_house_id'=>$s->student_master_house_id,'stu_semester'=>$semester])->andWhere(['<>','paper_code','SGPA'])->orderBy(['paper_code'=>SORT_ASC])->all();
              if(!is_null($codes))
             {
                 $j=0;
            foreach($codes as $c)
            {$j++;
             echo "<th class='text-center'>".Yii::t('report', $c->paper_code)."</th>";   
            }
            if($j<$temp)
            {
             for($i=$j;$i<$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }    
            }
             }
             else
             for($i=1;$i<=$temp;$i++)
             {
                 echo "<th class='text-center'></th>";
             }
            echo "</tr>";
            }
        }
            	
        }
            	
            	
            	
            	
                	
                
                	
                
                	
                	echo "</table>";
        }
        ?>
            
            </div>
        </div>
    </div> <!---./end box-body--->
</div>


