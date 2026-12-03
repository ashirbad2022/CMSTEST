<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterRecheckBackup;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use \app\modules\academics\models\UniversitySubjects;
use \app\modules\academics\models\SemesterDefined;
use \app\modules\student\models\StuInfo;
use \app\modules\student\models\StuMaster;
use \aayushmhu\htmltocsv\ExportButton;
use app\modules\academics\models\StudentMarks;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Consolidated Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$tosend="";

?>

 <?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
      <div class="col-xs-3 left-padding">
	
	</div>
	<div class="col-xs-6 left-padding edusecArLangHide">
	    <?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'Autonomous Semester Marks',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
	</div>

	<div class="col-xs-1 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
  </div>
</div>

<?php
//echo "batch:".$b."/Sem".$s;
if($sec!=0)
{
     if($ty=='s')
    {
$query = new \yii\db\Query();

    		$query->select('emaster.subject_code,uni.subject_type')
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','university_subjects uni','uni.subject_code = emaster.subject_code')
                ->where(['stu.stu_master_batch_id'=>$b,'stu.stu_master_section_id'=>$sec,'emaster.semester'=>$s])
                //->andWhere(['>','uni.credit',0])
                ->groupBy('uni.subject_type,emaster.subject_code')
                ->orderBy(['uni.subject_type'=>SORT_DESC,'emaster.subject_code'=>SORT_ASC]);
$command=$query->createCommand();
$data=$command->queryAll();
if($off==0)
{
    $max_lim=26;
}
else
{
    $max_lim=25;
}

$query2 = new \yii\db\Query();
$query2->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$b,'stu.stu_master_section_id'=>$sec,'emaster.semester'=>$s])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd'=>SORT_ASC]);
$command2=$query2->createCommand();
$data2=$command2->queryAll();
$stu2array=array();
foreach($data2 as $d2s)
{
    
$stu2array[]=StuInfo::findOne(['stu_unique_id'=>$d2s['stu_regd']])->stu_info_stu_master_id;
}

 $query3 = new \yii\db\Query();
$query3->select('us.subject_code,us.credit')
                ->from('student_marks sm')
                ->join('join','subjects su','su.subject_id = sm.student_marks_shst_subject_id')
                ->join('join','university_subjects us','us.subject_code = su.subject_code')
                //->where(['sm.student_marks_shst_batch_id'=>$b,'sm.student_marks_shst_section_house_id'=>$sec,'sm.student_marks_shst_semester'=>$s,'sm.student_marks_shst_subject_type'=>'L'])
                ->where(['sm.student_marks_shst_batch_id'=>$b,'sm.student_marks_student_master_id'=>$stu2array,'sm.student_marks_shst_semester'=>$s,'sm.student_marks_shst_section_house_type'=>'S'])
                ->groupBy('us.subject_code,us.credit')
                ->orderBy(['us.credit'=>SORT_DESC]);
$command3=$query3->createCommand();
$data3=$command3->queryAll();

$arraysize=count($data);
$arraysize2=count($data3);

if(isset($data3))
{
    for ($ll=0;$ll<$arraysize2;$ll++)
    {
        $push=0;
        for ($l=0;$l<$arraysize;$l++)
        {
            if($data[$l]['subject_code']===$data3[$ll]['subject_code'])
            {
                $push++;
                
            }
        }
        if($push==0)
        {
         $data[]=$data3[$ll];   
        }
        
    }
 
} 
}
 if($ty=='h')
    {
$query = new \yii\db\Query();

    		$query->select('emaster.subject_code,uni.subject_type')
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','university_subjects uni','uni.subject_code = emaster.subject_code')
                ->where(['stu.stu_master_batch_id'=>$b,'stu.student_master_house_id'=>$sec,'emaster.semester'=>$s]);
                if($b==65 AND $s==1)
                {
                $query->andWhere(['NOT LIKE','s_info.stu_unique_id', '2201298'])->andWhere(['NOT LIKE','s_info.stu_unique_id', 'T2024']);  
                }
                
                $query->groupBy('emaster.subject_code,uni.subject_type')
                ->orderBy(['uni.subject_type'=>SORT_DESC,'emaster.subject_code'=>SORT_ASC]);
$command=$query->createCommand();
$data=$command->queryAll();
if($off==0)
{
    $max_lim=26;
}
else
{
    $max_lim=25;
}

$query2 = new \yii\db\Query();
$query2->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$b,'stu.student_master_house_id'=>$sec,'emaster.semester'=>$s]);
                if($b==65 AND $s==1)
                {
                $query2->andWhere(['NOT LIKE','s_info.stu_unique_id', '2201298']);  
                $query2->andWhere(['NOT LIKE','s_info.stu_unique_id', 'T2024']);  
                }
                $query2->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd'=>SORT_ASC]);
$command2=$query2->createCommand();
$data2=$command2->queryAll();


 $query3 = new \yii\db\Query();
$query3->select('us.subject_code,us.credit')
                ->from('student_marks sm')
                ->join('join','subjects su','su.subject_id = sm.student_marks_shst_subject_id')
                ->join('join','university_subjects us','us.subject_code = su.subject_code')
                //->where(['sm.student_marks_shst_batch_id'=>$b,'sm.student_marks_shst_section_house_id'=>$sec,'sm.student_marks_shst_semester'=>$s,'sm.student_marks_shst_subject_type'=>'L'])
                ->where(['sm.student_marks_shst_batch_id'=>$b,'sm.student_marks_shst_section_house_id'=>$sec,'sm.student_marks_shst_semester'=>$s,'sm.student_marks_shst_section_house_type'=>'H'])
                ->groupBy('us.subject_code,us.credit')
                ->orderBy(['us.credit'=>SORT_DESC]);
$command3=$query3->createCommand();
$data3=$command3->queryAll();

$arraysize=count($data);
$arraysize2=count($data3);

if(isset($data3))
{
    for ($ll=0;$ll<$arraysize2;$ll++)
    {
        $push=0;
        for ($l=0;$l<$arraysize;$l++)
        {
            if($data[$l]['subject_code']===$data3[$ll]['subject_code'])
            {
                $push++;
                
            }
        }
        if($push==0)
        {
         $data[]=$data3[$ll];   
        }
    }
    
} 
}
}
else
{
$query = new \yii\db\Query();

    		$query->select('emaster.subject_code,uni.subject_type')
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','university_subjects uni','uni.subject_code = emaster.subject_code')
                ->where(['stu.stu_master_batch_id'=>$b,'emaster.semester'=>$s])
                ->groupBy('emaster.subject_code,uni.subject_type')
                ->orderBy(['uni.subject_type'=>SORT_DESC,'emaster.subject_code'=>SORT_ASC]);
$command=$query->createCommand();
$data=$command->queryAll();
if($off==0)
{
    $max_lim=26;
}
else
{
    $max_lim=25;
}

$query2 = new \yii\db\Query();
$query2->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$b,'emaster.semester'=>$s])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd'=>SORT_ASC]);
$command2=$query2->createCommand();
$data2=$command2->queryAll();


 $query3 = new \yii\db\Query();
$query3->select('us.subject_code,us.credit')
                ->from('student_marks sm')
                ->join('join','subjects su','su.subject_id = sm.student_marks_shst_subject_id')
                ->join('join','university_subjects us','us.subject_code = su.subject_code')
                ->where(['sm.student_marks_shst_batch_id'=>$b,'sm.student_marks_shst_semester'=>$s,'sm.student_marks_shst_subject_type'=>'L'])
                ->groupBy('us.subject_code,us.credit')
                ->orderBy(['us.credit'=>SORT_DESC]);
$command3=$query3->createCommand();
$data3=$command3->queryAll();

$arraysize=count($data);
$arraysize2=count($data3);

if(isset($data3))
{
    for ($ll=0;$ll<$arraysize2;$ll++)
    {
        $push=0;
        for ($l=0;$l<$arraysize;$l++)
        {
            if($data[$l]['subject_code']===$data3[$ll]['subject_code'])
            {
                $push++;
                
            }
        }
        if($push==0)
        {
         $data[]=$data3[$ll];   
        }
    }
    
}     
}
            
?>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	  <?php
	  if(count($data)>0)
	  {
	   echo "<table class ='table-bordered table table-striped' id='tblx'>
	   <form action='/index.php?r=academics%2Fautonomous-markview%2Fautonomouspublish' method='post'>
	   <tr><th class='text-center'>SL</th><th class='text-center'>REGISTRATION NO.</th><th class='text-center'>STUDENT NAME</th>";
	   
	  foreach($data as $d)
	  {
	      if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='T')
	      {
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type!='')
	          {
	           
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".$d['subject_code']."</th>";   
	              }
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='INT')
	              {
	             echo "<th class='text-center' colspan='9'>".$d['subject_code']."</th>";    
	              }
	          }
	          else
	          {
	              if($b==69 OR $b==74)
	              {
	               echo "<th class='text-center' colspan='5'>".$d['subject_code']."</th>";
	              }
	              else
	              {
	          echo "<th class='text-center' colspan='11'>".$d['subject_code']."</th>";        
	              }
	          }
	  
	      }
	      else
	      {
	          echo "<th class='text-center' colspan='3'>".$d['subject_code']."</th>";
	      }
	      
	  }
	  echo "<th class='text-center'>SGPA</th></tr>";
	  }
	  else
	  {
	      echo "No data found!";
	  }
	  
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='T')
	      {
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type!='')
	          {
	          
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>THEORY</th>";   
	              }
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='INT')
	              {
	             echo "<th class='text-center' colspan='9'>THEORY</th>";    
	              }
	              
	          }
	          else
	          {
	           if($b==69 OR $b==74)
	              {
	                 echo "<th class='text-center' colspan='5'>THEORY</th>"; 
	              }
	              else
	              {
	      echo "<th class='text-center' colspan='11'>THEORY</th>"; 
	              }
	          }
	      }
	      else
	      {
	  echo "<th class='text-center' colspan='3'>LAB</th>";
	      }
	  }
	  echo "</tr>";
	  }
	  
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='T')
	      {
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type!='')
	          {
	              if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";   
	              }
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='INT')
	              {
	               echo "<th class='text-center' colspan='9'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";  
	              }
	          
	          }
	          else
	          {
	          if($b==69 OR $b==74)
	              {
	                  echo "<th class='text-center' colspan='5'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";
	              }
	              else
	              {
	  echo "<th class='text-center' colspan='11'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";
	              }
	          }
	      }
	      else
	      {
	    echo "<th class='text-center' colspan='3'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";      
	      }
	  }
	  echo "</tr>";
	  }
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='T')
	      {
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type!='')
	          {
	              if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='EXT')
	              {
	               echo "<th class='text-center'>ESE<br>Mark</th>";   
	              }
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='INT')
	              {
	               echo "<th class='text-center' colspan='7'>Internal<br>Mark</th>";  
	              }
	  
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	          }
	          else
	          {
	              if($b==69 OR $b==74)
	              {
	              echo "<th class='text-center'>ESE<br>Mark</th>";
	  echo "<th class='text-center'>Internal<br>Mark</th>";
	  echo "<th class='text-center'>Total<br>Mark</th>";
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	              }
	              else
	              {
	  echo "<th class='text-center'>ESE<br>Mark</th>";
	  echo "<th class='text-center' colspan='7'>Internal<br>Mark</th>";
	  echo "<th class='text-center'>Total<br>Mark</th>";
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	              }
	          }
	      }
	      else
	      {
	    echo "<th class='text-center'>Practical<br>Mark</th>";
	    echo "<th class='text-center'>GRADE</th>";
	    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	      }
	  }
	  echo "</tr>";
	  }
	  
	  
	   if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  { 
	      
	      if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='T')
	      {
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type!='')
	          {
	              if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='EXT')
	              {
	               echo "<th class='text-center'></th>";   
	              }
	          if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->special_type=='INT')
	              {
	                echo "<th class='text-center'>Mid-Sem</th>";
	  echo "<th class='text-center'>Mini project/ Subject Specific Project</th>";
	  echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Surprise Test</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	              }
	  
	  echo "<th class='text-center' colspan='2'></th>";
	  
	          }
	          else
	          {
	              if($b==69 OR $b==74)
	              {
	             echo "<th class='text-center'></th>";
	  echo "<th class='text-center'>Modular Test</th>";
	  echo "<th class='text-center' colspan='3'></th>";     
	              }
	              else
	              {
	  echo "<th class='text-center'></th>";
	  echo "<th class='text-center'>Mid-Sem</th>";
	  echo "<th class='text-center'>Mini project/ Subject Specific Project</th>";
	  echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Surprise Test</th>";
	   echo "<th class='text-center'>Quiz</th>";
	   echo "<th class='text-center'>Attendance</th>";
	  echo "<th class='text-center'>Total</th>";
	  echo "<th class='text-center' colspan='3'></th>";
	              }
	          }
	      }
	      else
	      {
	    echo "<th class='text-center'>Practical<br>Mark</th>";
	    echo "<th class='text-center'>GRADE</th>";
	    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	      }
	  }
	  echo "</tr>";
	  }
	 
	  
	  if(count($data)>0)
	  {
	      $sl=0;
	      $resway=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
	  if(isset($resway) AND $resway->result_way==1)
	  {
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	   $thestuinfo=StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']]);
	   $thestumaster=StuMaster::findOne($thestuinfo->stu_info_stu_master_id);
	   $mastersection=\app\modules\course\models\SectionMaster::findOne($thestumaster->stu_master_branch_id);
	      
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  
	 
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $subcode=Subjects::findOne(['subject_code'=>$d['subject_code']]);
	      
	      $papercheck=UniversitySubjects::find()->andWhere(['subject_code'=>$d['subject_code']])->one();
	      
	      if($papercheck->subject_type=='T' AND $papercheck->special_type=='')
	      {
	          unset($total);
	          unset($ese);
	          unset($internal);
	          unset($isexist);
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          
	            $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $esecheck>$ese){$ese=$esecheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->One();
	          $internal=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          
	           $internalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          if(isset($internal) AND isset($internalcheck) AND $internalcheck>$internal){$internal=$internalcheck;}
	          
	          if(isset($ese)){$ese=round($ese);}    
	      if($internal!=''){$internal=round($internal);}    
	          
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      echo "<td class='text-center'>".$total."</td>";
	      if(isset($isexist)){
	          $subjectcount++;
	  
	  
	  
	  
	      if($total>=135){$grade="O"; $ci=10;}
	      else if($total>=120 AND $total<135){$grade="E"; $ci=9;}
	      else if($total>=105 AND $total<120){$grade="A"; $ci=8;}
	      else if($total>=90 AND $total<105){$grade="B"; $ci=7;}
	      else if($total>=75 AND $total<90){$grade="C"; $ci=6;}
	      else if($total>=60 AND $total<75){$grade="D"; $ci=5;}
	      else if($total<60 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<25)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=25){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<25)
	      {$grade="F(INT)"; $ci=2;}
	     }
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      ##############
	       else if($papercheck->subject_type=='T' AND $papercheck->special_type=='EXT')
	      {
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          
	          $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $esecheck>$ese){$ese=$esecheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->One();
	          if(isset($ese)){$ese=round($ese);} 
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      
	      if(!isset($ese)){$total="";}
	      else if(isset($ese)){$total="$ese";}
	      if(isset($isexist)){
	          $subjectcount++;
	         
	         if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=40 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<40 AND isset($ese)){$grade="F(EXT)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      
	      ##############
	      #######&&&####
	else if($papercheck->subject_type=='T' AND $papercheck->special_type=='INT')
	      {
	          unset($total);
	          unset($internal);
	          unset($isexist);
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->One();
	          $internal=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          
	          $internalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          if(isset($internal) AND isset($internalcheck) AND $internalcheck>$internal){$internal=$internalcheck;}
	          
	          if(isset($internal)){$internal=round($internal);} 
	          if(!isset($internal) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      if($internal==''){$total="";}
	      else if($internal!=''){$total="$internal";}
	      
	      
	      if(isset($isexist)){
	          $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	   else if($papercheck->special_mark==50)
	         {
	      if($total>=45){$grade="O"; $ci=10;}
	      else if($total>=40 AND $total<45){$grade="E"; $ci=9;}
	      else if($total>=35 AND $total<40){$grade="A"; $ci=8;}
	      else if($total>=30 AND $total<35){$grade="B"; $ci=7;}
	      else if($total>=25 AND $total<30){$grade="C"; $ci=6;}
	      else if($total<25 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }      
	      
	      ####&&###
	      else
	      {
	          unset($total);
	           unset($isexist);
	          $total=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->max('mark_secured');
	          $totalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->max('mark_secured');
	          if(isset($total) AND isset($totalcheck) AND $totalcheck>$total){$total=$totalcheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->One();
	          
	          if($total!=''){$total=round($total);} 
	          
	  echo "<td class='text-center'>".$total."</td>";
	  
	  if(isset($isexist)){$subjectcount++;
	  
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";    
	  echo "<td class='text-center'></td>"; 
	  }
	      }
	  }
	  
	  if($totalcredits==0)
	  {
	  echo "<th class='text-center'>-</th></tr>";     
	  }
	  else
	  {
	       if($totalgradepoint==''){$totalgradepoint=0;}
	  $gradeobtained=round(($totalgradepoint/$totalcredits),2);
	  echo "<th class='text-center'>".$gradeobtained."</th></tr>"; 
	  }
	  
	  }
	  }
	  
	  else
	  {
	      
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	      
	  $thestuinfo=StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']]);
	   $thestumaster=StuMaster::findOne($thestuinfo->stu_info_stu_master_id);
	   $mastersection=\app\modules\course\models\SectionMaster::findOne($thestumaster->stu_master_branch_id);
	      
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  $sl++;
	  
	   
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  { 
	     
	      $subcode=Subjects::findOne(['subject_code'=>$d['subject_code']]);
	      $papercheck=UniversitySubjects::find()->andWhere(['subject_code'=>$d['subject_code']])->one();
	      if($papercheck->special_type!='EXT')
	      {
	      if(!isset($subcode)){echo $d['subject_code'];exit;}
	      }
	      
	      
	      if($papercheck->subject_type=='T' AND $papercheck->special_type=='EXT')
	      {
	          unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,T";
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          
	          $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $esecheck>$ese){$ese=$esecheck;}
	          
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->One();
	          if(isset($ese)){$ese=round($ese);} 
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      $tosend.="^end_sem,".$ese;
	      if(!isset($ese)){$total="";}
	      else if(isset($ese)){$total="$ese";}
	      if(isset($isexist)){
	          $subjectcount++;
	         
	         if($papercheck->special_mark==100)
	         {
	             if($b==63)
	             {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total<60){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	             }
	              else
	             {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=40 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<40 AND isset($ese)){$grade="F(EXT)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	             }
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	       $tosend.="^subject_credit,".$sub_cred;
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      
	############################# BELOW INTERNAL ONLY###########
	
	else if($papercheck->subject_type=='T' AND $papercheck->special_type=='INT')
	      {
	          
	          $above=""; 
	          $tosend="";
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          
	          unset($internal);
	          if(!isset($internal))
	          {
	          if(Batches::findOne($b)->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	                  
	              // $int1=array(43,49);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>43])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>43])->sum('i1mark'); 
	          
	          if(isset($temp1) AND $temp1>$temp2)
	          {
	           $internal1+=$temp1;
	         $above.="<td>".$temp1."</td>";
	         $tosend.="^mid_sem,".$temp1;
	          }
	          else if(isset($temp1) AND $temp1<$temp2)
	          {
	          $internal1+=$temp2;  
	          $above.="<td>".$temp2."</td>";
	         $tosend.="^mid_sem,".$temp2;
	          }
	          else
	          {
	          $above.="<td>0</td>";
	         $tosend.="^mid_sem,0";   
	          }
	          
	          
	          
	          
	          $temp1=0;
	              $temp2=0;
	              $temp3=0;
	              $temp4=0;
	          $temp1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>49])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>49])->sum('i1mark'); 
	          
	          if(isset($temp1) AND $temp1>$temp2)
	          {
	           $temp1=$temp1;  
	            $above.="<td>".$temp1."</td>";
	         $tosend.="^mini_project,".$temp1;
	          }
	          else if(isset($temp1) AND $temp1<$temp2)
	          {
	          $temp1=$temp2;  
	           $above.="<td>".$temp1."</td>";
	         $tosend.="^mini_project,".$temp1;
	          }
	          
	           $temp3=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp4=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('i1mark'); 
	          $temp3=$temp3/10;
	          $temp4=$temp4/10;
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	          
	           if($temp1>$temp3)
	          {
	           $temp1=$temp1;  
	            $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	          }
	          else
	          {
	          $temp1=$temp3;  
	          $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	          }
	          
	          $internal1+=$temp1; 
	          
	          ##
	          $quiz=array(46,50);
	          $surprise=array(47,51);
	          $assignment=array(48,52);
	          $isquiz=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$quiz])->count(); 
	          $issurprise=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$surprise])->count(); 
	          $isssignment=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$assignment])->count(); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	           $internal1+=$assignmentmark/$isssignment; 
	            $above.="<td>".$assignmentmark/$isssignment."</td>";
	         $tosend.="^assignment,".$assignmentmark/$isssignment;
	          }
	          else
	          {
	               $above.="<td>0</td>";
	          }
	          
	          ###
	          if($issurprise>0)
	          {
	              $surprisemark=0;
	              foreach($surprise as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $surprisemark+=$temp1;  
	          }
	          else
	          {
	          $surprisemark+=$temp2;    
	          }
	               }
	           $internal1+=$surprisemark/$issurprise;  
	            $above.="<td>".$surprisemark/$issurprise."</td>";
	         $tosend.="^surprise_test,".$surprisemark/$issurprise;
	          }
	          else
	          {
	           $above.="<td>0</td>";   
	          }
	          ###
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	           $internal1+=$quizmark/$isquiz;   
	            $above.="<td>".$quizmark/$isquiz."</td>";
	         $tosend.="^quiz,".$quizmark/$isquiz;
	          }
	          else
	          {
	           $above.="<td>0</td>";   
	          }
	          ##
	          
	          
	              }
	              else
	              {
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark'); 
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	              }
	          
	          
	          
	          $cur_subtotal = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->count();

    $cur_subtotalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->andWhere(['student_attendance_present_absent' => 0])->count();
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;   
                              $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*5,2);   
                              $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
                             }
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {
	               if(isset($internal))
	           $internal=$internal+5;   
	          }
	          else if($b==61)
	          {
	               if(isset($internal))
	           $internal=$internal+4;   
	          }
	          #########
	          }
	          $total='';
	          if(isset($internal1))
	          $total=$internal1;
	          else
	          {
	           if(!isset($internal))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else   
	          $total=$internal;
	          }
	          
	          
	          
	          
	            
	      if($attendance_marks>0 AND !isset($total)){$total=$attendance_marks;}
	      else if($attendance_marks>0 AND isset($total)){$total+=$attendance_marks;}
	      
	       echo $above."<td class='text-center'>".$total."</td>";
	       
	      if(isset($total)){
	             $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	  else if($papercheck->special_mark==50)
	         {
	      if($total>=45){$grade="O"; $ci=10;}
	      else if($total>=40 AND $total<45){$grade="E"; $ci=9;}
	      else if($total>=35 AND $total<40){$grade="A"; $ci=8;}
	      else if($total>=30 AND $total<35){$grade="B"; $ci=7;}
	      else if($total>=25 AND $total<30){$grade="C"; $ci=6;}
	      else if($total<25 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      echo "<td class='text-center'>".$grade."</td>";
	      $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";  
	  echo "<td class='text-center'></td>"; 
	  }
	  
	  
	      }
	
	
	
	
	################## ABOVE INTERNAL ONLY ###############
	      
	      else if($papercheck->subject_type=='T' AND $papercheck->special_type=='')
	      { 
	           unset($tosend);
	      $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,T";
	          
	           $above="";
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          
	           $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $esecheck>$ese){$ese=$esecheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->andWhere(['IS NOT','stu_code',NULL])->One();
	          $internal=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          
	           $internalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          if(isset($internal) AND isset($internalcheck) AND $internalcheck>$internal){$internal=$internalcheck;}
	          
	          
	          if(!isset($internal))
	          {
	          if(Batches::findOne($b)->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	                  
	              // $int1=array(43,49);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              if($b==61 AND $s==2)
	              {
	               $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>74])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>74])->sum('i1mark');    
	              }
	              else
	              {
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>43])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>43])->sum('i1mark'); 
	              }
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          
	          ##ADDED ON 29-07-2024 MID SEM(20)###
	         if($b!=69 AND $b!=74)
	         {
	         if(isset($internal1))
	         {
	         $above.="<td>x".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	         }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^mid_sem,0";
	         }
	         }
	          
	           ##ADDED ABOVE###
	          
	          
	          $temp1=0;
	              $temp2=0;
	              $temp3=0;
	              $temp4=0;
	          $temp1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>49])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>49])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $temp1=$temp1;  
	          }
	          else
	          {
	          $temp1=$temp2;    
	          }
	          
	          ##ADDED ON 29-07-2024 MINI PROJECT(10)###
	          //echo "<td>MINIP".$temp1."</td>";
	           ##ADDED ABOVE###
	          
	           $temp3=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp4=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('i1mark'); 
	          $temp3=$temp3/10;
	          $temp4=$temp4/10;
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	          
	           if($temp1>$temp3)
	          {
	           $temp1=$temp1;  
	          }
	          else
	          {
	          $temp1=$temp3;    
	          }
	          
	          ##ADDED ON 29-07-2024 MINI PROJECT/SUBJECT SPECIFIC PROJECT(10)###
	          if($b!=69 AND $b!=74)
	         {
	         if(isset($temp1))
	         {
	         $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	         }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^subject_specific_project,0";
	         }
	         }
	           ##ADDED ABOVE###
	          
	          $internal1+=$temp1; 
	          ##
	          $quiz=array(46,50);
	          $surprise=array(47,51);
	          $assignment=array(48,52);
	          $isquiz=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$quiz])->count(); 
	          $issurprise=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$surprise])->count(); 
	          $isssignment=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$assignment])->count(); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	            
	           $internal1+=$assignmentmark/$isssignment;   
	          }
	             ##ADDED ON 29-07-2024 ASSIGNMENT(10)###
	                if($b!=69 AND $b!=74)
	         {
	         if($isssignment>0)
	         {
	             unset($assignmentmarknew);
	             $assignmentmarknew=$assignmentmark/$isssignment;
	         $above.="<td>".$assignmentmarknew."</td>";
	         $tosend.="^assignment,".$assignmentmarknew;
	         unset($assignmentmarknew);
	         }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ###
	          if($issurprise>0)
	          {
	              $surprisemark=0;
	              foreach($surprise as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $surprisemark+=$temp1;  
	          }
	          else
	          {
	          $surprisemark+=$temp2;    
	          }
	               }
	             
	           $internal1+=$surprisemark/$issurprise;   
	          }
	            ##ADDED ON 29-07-2024 SURPRISE TEST(10)###
	             if($b!=69 AND $b!=74)
	         {
	                if($issurprise>0)
	                {
	                    unset($surprisemarknew);
	                    $surprisemarknew=$surprisemark/$issurprise;
	         $above.="<td>".$surprisemarknew."</td>";
	         $tosend.="^surprise_test,".$surprisemarknew;
	         unset($surprisemarknew);
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^surprise_test,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ###
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	               
	       
	          
	           $internal1+=$quizmark/$isquiz;   
	          }
	                   ##ADDED ON 29-07-2024 QUIZ(10)###
	                    if($b!=69 AND $b!=74)
	         {
	                 if($isquiz>0)
	                 {
	                     unset($quiza);
	                     $quiza=$quizmark/$isquiz;
	         $above.="<td>".$quiza."</td>";
	         $tosend.="^quiz,".$quiza;
	         unset($quiza);
	                 }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^quiz,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ##
	          
	          
	              }
	              else
	              {
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark'); 
	              }
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	          
	          
	          $cur_subtotal = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->count();

    $cur_subtotalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->andWhere(['student_attendance_present_absent' => 0])->count();
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*5,2);   
                             }
    
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {$attendance_marks=5;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==61)
	          {$attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	   ##ADDED ON 29-07-2024 QUIZ(10)###
	    if($b!=69 AND $b!=74)
	         {
	     if(isset($attendance_marks))
	     {
	         $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
	     }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^attendance,0";
	         }
	         }
	          ##ADDED ABOVE###
	          #########
	          }
	          
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>".$above;   
	          }
	          else
	          {
	      echo "<td class='text-center'>".$ese."</td>".$above;
	      $tosend.="^end_sem,".$ese;
	          }
	      unset($above);
	      if(Batches::findOne($b)->batch_course_id=='8' OR Batches::findOne($b)->batch_course_id=='10'){
	          
	          $intexamsmodular=array(69,75);
	          $isgivenintmodular=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$intexamsmodular])->count();  
	          if($isgivenintmodular>0)
	          {
	                 
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>69])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	          
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>75])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	          if($internal1>$internal2){$internal=$internal1;}
	          else {$internal=$internal2;}
	          
	          }
	      }
	      if(isset($internal))
	      {
	      echo "<td class='text-center'>".$internal."</td>";
	      $tosend.="^mid_sem,".$internal;
	      }
	      else
	      {
	      echo "<td class='text-center'>0</td>";
	       $tosend.="^mid_sem,0";
	      }
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      if($total!='')
	      echo "<td class='text-center'>".$total."</td>";
	      else
	      echo "<td class='text-center'>0</td>";
	      
	      if(isset($total)){$subjectcount++;
	    if(Batches::findOne($b)->batch_course_id=='8' OR Batches::findOne($b)->batch_course_id=='10'){
	        if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<185){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      
	      if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<50)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=50){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<50)
	      {$grade="F(INT)"; $ci=2;}
	     }
	     
	    }
	    else
	    {
	     if($total>=135){$grade="O"; $ci=10;}
	      else if($total>=120 AND $total<135){$grade="E"; $ci=9;}
	      else if($total>=105 AND $total<120){$grade="A"; $ci=8;}
	      else if($total>=90 AND $total<105){$grade="B"; $ci=7;}
	      else if($total>=75 AND $total<90){$grade="C"; $ci=6;}
	      else if($total>=60 AND $total<75){$grade="D"; $ci=5;}
	      else if($total<60 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      
	      if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<25)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=25){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<25)
	      {$grade="F(INT)"; $ci=2;}
	     }
	     
	    }
	      
	      
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<25)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=25){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<25)
	      {$grade="F(INT)"; $ci=2;}
	     }
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	      $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $tosend.="^subject_credit,".$sub_cred;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";  
	  echo "<td class='text-center'></td>"; 
	  }
	  
	     
	      }
	     else if(UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_type=='L')
	      {
	          unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,L";
	          unset($total);
	           unset($isexist);
	          $total=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->max('mark_secured');
	          
	           $totalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->max('mark_secured');
	          if(isset($total) AND isset($totalcheck) AND $totalcheck>$total){$total=$totalcheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'L'])->One();
	          
	          if(isset($total)){$total=round($total);} 
	          
	  
	  
	  if(!isset($isexist))
	  {
	      unset($checkdirectlyfromintmarkentry);
	      $checkdirectlyfromintmarkentry=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->one();
	  }
	  
	  if(isset($isexist)){$subjectcount++;
	      echo "<td class='text-center'>".$total."</td>";
	       $tosend.="^end_sem,".$total;
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND isset($total)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^subject_credit,".$sub_cred;
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	  }
	  else if(isset($checkdirectlyfromintmarkentry))
	  {
	      unset($total);
	           
	          if(Batches::findOne($b)->exam_relatin=='AUTONOMOUS')
	              {
	             
	          $exp=array(53,54,55,56,57,58,59,60,61,62);
	          $isanexperiment=0;
	          $isanexperiment+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$exp])->count(); 
	          
	          if($isanexperiment>0)
	          {
	              $marktobe=0;
	              $gi=0;
	              foreach($exp as $e)
	              {
	                  $internalwo=0;
	                  $internalwi=0;
	               $internalwo+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['student_marks_subjectexam_exam_id'=>$e])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $internalwi+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['student_marks_subjectexam_exam_id'=>$e])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark'); 
	          
	          if($internalwi>$internalwo)
	          {
	              $gi++;
	              $marktobe+=$internalwi;
	              $tosend.="^exp".$gi.",".$internalwi;
	          }
	          else
	          {
	              $gi++;
	             $marktobe+=$internalwo; 
	             $tosend.="^exp".$gi.",".$internalwo;
	          }
	          
	              }
	          $internal2=0;
	          $internal1=0;
	          $internal1+=round($marktobe/$isanexperiment);
	          if($isanexperiment>0){$tosend.="^exptotal,".$isanexperiment;}
	          $labexammark1=0;
	          $labexammark2=0;
	          
	          $labexammark1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['student_marks_subjectexam_exam_id'=>'45'])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->max('lab_exam_marks'); 
	            
	          $labexammark2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['student_marks_subjectexam_exam_id'=>'45'])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->max('i1mark'); 
	          
	          if($labexammark2>$labexammark1)
	          {
	           $internal1+=$labexammark2;
	           $tosend.="^labexam,".$labexammark2;
	          }
	          else
	          {
	           $internal1+=$labexammark1; 
	           $tosend.="^labexam,".$labexammark1;
	          }
	          
	              
	          }
	          else
	          {
	              
	               $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	           //
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark');  
	          
	          
	          if($d['subject_code']=='MT-CC-P-PS-303')
	          {
	              $markforstoringautonomous=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->one();
	              unset($presentationsend);
	              $presentationsend=$markforstoringautonomous->entreprenurshipmaterial+$markforstoringautonomous->entreprenurshippresentation+$markforstoringautonomous->entreprenurshipqueans;
	              
	              $tosend.="^presentation,".$presentationsend;
	              $tosend.="^projectreport,".$markforstoringautonomous->seminarmaterial;
	              $tosend.="^viva,".$markforstoringautonomous->seminarpresentation;
	              unset($presentationsend);
	             
	          }
	          }
	           
	          
	              }
	              else
	              {
	                  
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark'); 
	              }
	          if($internal1>$internal2){$total=$internal1;}
	          else if($internal1<$internal2){$total=$internal2;}
	          
	      if($d['subject_code']!='MC-P-SC-307' AND $d['subject_code']!='MB-P-SIP-304' AND $d['subject_code']!='BTSC-P-SC-301' AND $d['subject_code']!='BTPS-P-PS-301')
	      {
	          //
	           $cur_subtotal = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->count();

    $cur_subtotalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $b])->andWhere(['student_attendance_master_id' => StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['shst_semester' => $s])->andWhere(['shst_subject_id'=>$subcode->subject_id])->andWhere(['student_attendance_present_absent' => 0])->count();
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*10,2);   
                             }
    if(isset($total)){$total=$total+$attendance_marks;}
    
    //
	      }
    if(isset($total)){
        if($d['subject_code']=='MT-P-PS-401')
	          {
	              
	          $total=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('mtechp_assessment+mtechp_report'); 
	           
	           $markforstoringautonomous=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->one();
	           
	           $tosend.="^presentation,".$markforstoringautonomous->mtechp_assessment;
	           $tosend.="^projectreport,".$markforstoringautonomous->mtechp_report;
	             
	          }
	          if($d['subject_code']=='MT-P-PS-402')
	          {
	              
	          $total=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('mtechp_viva'); 
	          $markforstoringautonomous=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->one();
	           $tosend.="^viva,".$markforstoringautonomous->mtechp_viva;
	           
	          }
        
        $total=round($total);} 
	          if(isset($total)){$total=round($total);echo "<td class='text-center'>".$total."</td>";
	              
	              $tosend.="^end_sem,".$total;
	          } 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          $subjectcount++;
	          if(isset($total))
	          {
	          if($d['subject_code']=='MT-P-PS-401')
	          {
	          $total=$total/4;    
	          }
	          
	  if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50){$grade="F"; $ci=2;}
	          }
	      else 
	      {$grade="S"; $ci=0;}
	      if($d['subject_code']=='MT-P-PS-401')
	          {
	          if($grade=="F")
	          {
	          $grade="S"; $ci=0;    
	          }
	          }
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;   
	      echo "<td class='text-center'>".$cp."</td>";
	       $tosend.="^subject_credit,".$sub_cred;
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";
	  echo "<td class='text-center'></td>";    
	  echo "<td class='text-center'></td>"; 
	  }
	      }  
	      else
	      {
	    echo "<td class='text-center'>NA</td>"; 
	    
	      }
	  }
	  
	  if($totalcredits==0)
	  {
	  echo "<th class='text-center'>-</th></tr>";     
	  }
	  else
	  {
	      if($totalgradepoint==''){$totalgradepoint=0;}
	  $gradeobtained=round(($totalgradepoint/$totalcredits),2);
	  echo "<th class='text-center'>".$gradeobtained."</th></tr>"; 
	   unset($tosend);
	   $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^sgpa,".$gradeobtained;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	   unset($tosend);   
	  }
	  echo "</tr>"; 
	  
	  }    
	  }
	    
	  
	  
	  }
	  
	  
	  if(count($data)>0)
	  {
	  echo "<tr><th>
	  <input type=\"hidden\" name=\"_csrf\" value=".Yii::$app->request->getCsrfToken()."><input type=\"submit\" name=\"autono\" value=\"Store/Update Result\"></th></tr>";

                    echo "</div></form>";
	  echo "</table>";
	  }
	  ?>
        </div>
     </div>
   </div>
</div>
