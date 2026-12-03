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
$tosend="";
$this->title = Yii::t('fees', 'Consolidated Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$cour=Batches::findOne($b)->batch_course_id;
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
                ->where(['stu.stu_master_batch_id'=>$b,'stu.student_master_house_id'=>$sec,'emaster.semester'=>$s])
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
                ->where(['stu.stu_master_batch_id'=>$b,'stu.student_master_house_id'=>$sec,'emaster.semester'=>$s])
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

print_r($data2);exit;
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
	             echo "<th class='text-center' colspan='8'>".$d['subject_code']."</th>";    
	              }
	          }
	          else
	  echo "<th class='text-center' colspan='10'>".$d['subject_code']."</th>";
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
	             echo "<th class='text-center' colspan='8'>THEORY</th>";    
	              }
	              
	          }
	          else
	      echo "<th class='text-center' colspan='10'>THEORY</th>";    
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
	               echo "<th class='text-center' colspan='8'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";  
	              }
	          
	          }
	          else
	  echo "<th class='text-center' colspan='10'>".UniversitySubjects::findOne(['subject_code'=>$d['subject_code']])->subject_name."</th>";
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
	               echo "<th class='text-center' colspan='6'>Internal<br>Mark</th>";  
	              }
	  
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	          }
	          else
	          {
	  echo "<th class='text-center'>ESE<br>Mark</th>";
	  echo "<th class='text-center' colspan='6'>Internal<br>Mark</th>";
	  echo "<th class='text-center'>Total<br>Mark</th>";
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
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
	                
	  echo "<th class='text-center'>Modular Test</th>";
	  echo "<th class='text-center'>SSP/ ST</th>";
	   echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	              }
	  
	  echo "<th class='text-center' colspan='2'></th>";
	  
	          }
	          else
	          {
	  echo "<th class='text-center'></th>";
	  
	 echo "<th class='text-center'>Modular Test</th>";
	  echo "<th class='text-center'>SSP/ ST</th>";
	   echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	  echo "<th class='text-center' colspan='3'></th>";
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
	  if(SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s])->result_way==1)
	  {
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	      
	  echo "<tr><th class='text-center'>".\app\modules\course\models\SectionMaster::findOne(StuMaster::findOne(StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id)->stu_master_branch_id)->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_first_name." ".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_middle_name." ".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_last_name."</th>";
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $thestuinfo=StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']]);
	   $thestumaster=StuMaster::findOne($thestuinfo->stu_info_stu_master_id);
	   $mastersection=\app\modules\course\models\SectionMaster::findOne($thestumaster->stu_master_branch_id);
	   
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
	          if(isset($ese) AND isset($esecheck) AND $ese>$esecheck){$ese=$esecheck;}
	          
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->One();
	          $internal=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          
	            $internalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          if(isset($internal) AND isset($internalcheck) AND $internal>$internalcheck){$internal=$internalcheck;}
	          
	          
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
	  
	  
	    //if($cour==1)
	    if(1==1)
	    {
	        
	      if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<180){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<45)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=45){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<45)
	      {$grade="F(CIE)"; $ci=2;}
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
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=22.5){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(CIE)"; $ci=2;}
	     }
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
	          if(isset($ese) AND isset($esecheck) AND $ese>$esecheck){$ese=$esecheck;}
	          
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
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND isset($ese)){$grade="F(ESE)"; $ci=2;}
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
	          if(isset($internal) AND isset($internalcheck) AND $internal>$internalcheck){$internal=$internalcheck;}
	          
	          if($internal!=''){$internal=round($internal);} 
	          if($internal=='' AND isset($isexist))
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
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND $total!=''){$grade="F"; $ci=2;}
	      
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
	      else if($total>=17.5 AND $total<25){$grade="D"; $ci=5;}
	      else if($total<17.5 AND $total!=''){$grade="F"; $ci=2;}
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
	          if(isset($total) AND isset($totalcheck) AND $total>$totalcheck){$total=$totalcheck;}
	          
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
	      
	  echo "<tr><th class='text-center'>".\app\modules\course\models\SectionMaster::findOne(StuMaster::findOne(StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id)->stu_master_branch_id)->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_first_name." ".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_middle_name." ".StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_last_name."</th>";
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
	      if(!isset($subcode)){echo "<font color='red'> The Subjcet Code ".$d['subject_code']." don't exist in <a href='https://cms.gift.edu.in/index.php?r=course%2Fsubjects%2Findex' target='_blank'>Subject List</a>. The Mark will be fetched after updating the Subject Code against the proper Subject in the Subject List.";exit;}
	      }
	      
	      if($papercheck->subject_type=='T' AND $papercheck->special_type=='EXT')
	      {
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,T";
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	           $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $ese>$esecheck){$ese=$esecheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->One();
	          if(isset($ese)){$ese=round($ese);} 
	          if(!isset($ese))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      $tosend.="^end_sem,".$ese;
	      if(!isset($ese)){$total=0;}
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
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND isset($ese)){$grade="F(ESE)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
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
	      $tosend.="^subject_credit,".$sub_cred;
	      echo "<td class='text-center'>".$cp."</td>";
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
	          $tosend="";
	            $above="";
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
	         ##Modular Test   
	         //if($cour==1)
	         if(1==1)
        {
            
	              $modulartest=69;
	               
	          
	              $temp1=0;
	              $temp2=0;
	              
	              
	              $ismodulartaken=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$modulartest])->One();
	              if(isset($ismodulartaken))
	              {
	                  $ax=$ismodulartaken->module1;
	                  $bx=$ismodulartaken->module2;
	                  $cx=$ismodulartaken->module3;
	                  $dx=$ismodulartaken->module4;
	                  
	                  $largest = max($ax, $bx, $cx, $dx);
	                  $numbers = [$ax, $bx, $cx, $dx];
	                  $key = array_search($largest, $numbers);
                      unset($numbers[$key]);
                      // Find the second largest
                     $second_largest = max($numbers);
                     $temp1=$temp1+$largest+$second_largest;
	              }
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$modulartest])->sum('i1mark'); 
	          
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          
	          }
	          
	          if(isset($internal1))
	          {
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	          }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^mid_sem,0";
	         }
	          
	              $temp3=0;
	              $temp4=0;
	         
	         #Subject Specific Project 
	         
	         $isssp=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->One(); 
	         
	         if(isset($isssp))
	         {
	         $temp3=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
	         $temp4=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>65])->sum('i1mark');     
	         
	         $temp3=round($temp3*0.15);
	         $temp4=round($temp4*0.15);
	         
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	         
	         }
	         
	   
	         
	          
	           if(isset($isssp) AND $temp3>0)
	           {
	         $above.="<td>".$temp3."</td>";
	         $tosend.="^subject_specific_project,".$temp3;
	         $internal1+=$temp3; 
	           }
	         else
	         {
	         $above.="<td>-</td>";
	         $tosend.="^subject_specific_project,0";
	         $internal1+=$temp3; 
	         }
	          
	          ##
	          if(isset($isssp) AND $temp3>0)
	           {
	          $quiz=array(70,71,72,73,80,81);
	          $aie=6; 
	           }
	           else
	           {
	         $quiz=array(70,71,72,73,80,81,83,84,85,86,87,88); 
	         $aie=12; 
	           }
	          $assignment=array(48,52);
	          
	          $isquiz=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$quiz])->count(); 
	         
	          $isssignment=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$assignment])->count(); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	           //if($cour==1)
	           if(1==1)
        {
        }
        else
        {
         $temp1=$temp1/2;
         $temp2=$temp2/2;   
        }
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	           $internal1+=$assignmentmark;   
	          }
	          
	           if(isset($assignmentmark))
	           {
	         $above.="<td>".$assignmentmark."</td>";
	         $tosend.="^assignment,".$assignmentmark;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	           $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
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
	            if($aie==6)
	           {
	            $quizmark=round(($quizmark/60)*10);   
	           }
	           else if($aie==12)
	           {
	            $quizmark=round(($quizmark/120)*25);   
	           }
	           $internal1+=$quizmark;    
	          }
	          
	           if(isset($quizmark))
	           {
	         $above.="<td>".$quizmark."</td>";
	         $tosend.="^quiz,".$quizmark;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^quiz,".$quizmark;
	         }
	          ##
	        
	          
	              }
	              else
	              {
	                
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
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
                                // if($cour==1)
                                if(1==1)
        {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*15,2); 
        }
        else
        {
            $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*7.5,2); 
        }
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
	          {
	              $attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==76)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==68)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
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
	          #########
	          }
	          $total=0;
	          if(!isset($internal))
	          {
	          // echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	     
	      $total+=$internal;
	      
	      if(!isset($internal) AND $attendance_marks>0){$total+=$attendance_marks;}
	       echo $above."<td class='text-center'>".$total."</td>";
	      unset($above);
	      if($total!=''){
	             $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND $total!=''){$grade="F(CIE)"; $ci=2;}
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
	      else if($total>=17.5 AND $total<25){$grade="D"; $ci=5;}
	      else if($total<17.5 AND $total!=''){$grade="F(CIE)"; $ci=2;}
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
	           unset($above);
	         $above="";
	           
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          
	           $esecheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->max('mark_secured');
	          if(isset($ese) AND isset($esecheck) AND $ese>$esecheck){$ese=$esecheck;}
	          
	          $isexist=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'N'])->andWhere(['IS NOT','stu_code',NULL])->One();
	          $internal=EvaluatorMaster::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          
	           $internalcheck=EvaluatorMasterRecheckBackup::find()->andWhere(['stu_regd'=>$d2['stu_regd'],'subject_code'=>$d['subject_code'],'semester'=>$s,'is_hide'=>'Y','mark_type'=>'T'])->max('mark_secured');
	          if(isset($internal) AND isset($internalcheck) AND $internal>$internalcheck){$internal=$internalcheck;}
	          
	          if(!isset($internal))
	          {
	          if(Batches::findOne($b)->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	               //($cour==1)
	               if(1==1)
        {       
	              $modulartest=69;
	               
	          
	               $temp1=0;
	              $temp2=0;
	            $ismodulartaken=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$modulartest])->One();
	              if(isset($ismodulartaken))
	              {
	                  $ax=$ismodulartaken->module1;
	                  $bx=$ismodulartaken->module2;
	                  $cx=$ismodulartaken->module3;
	                  $dx=$ismodulartaken->module4;
	                  
	                  $largest = max($ax, $bx, $cx, $dx);
	                  $numbers = [$ax, $bx, $cx, $dx];
	                  $key = array_search($largest, $numbers);
                      unset($numbers[$key]);
                      // Find the second largest
                     $second_largest = max($numbers);
                     $temp1=$temp1+$largest+$second_largest;
	              }
	            
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$modulartest])->sum('i1mark'); 
	          
	          
	          if($temp1>$temp2)
	          {
	            
	           $internal1+=$temp1;   
	         
	          }
	          else
	          {
	          
	           $internal1+=$temp2;   
	            
	          }
	          ##ADDED ON 29-07-2024 MODULAR TEST###
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	           ##ADDED ABOVE###
	       
        }
     
	         
	          $temp3 = 0; // Will hold final converted mark out of 15

$studentMasterId = StuInfo::findOne(['stu_unique_id' => $d2['stu_regd']])->stu_info_stu_master_id;

// Subject Specific Project from exam ID 65 (out of 100)
$markFrom65_a = StudentMarks::find()
    ->joinWith('examfromExamdefined')
    ->andWhere([
        'student_marks_student_master_id' => $studentMasterId,
        'student_marks_shst_batch_id' => $b,
        'student_marks_shst_semester' => $s,
        'student_marks_shst_subject_id' => $subcode->subject_id,
        'examination_defined.exam_rel' => 'AUTONOMOUS',
        'student_marks_subjectexam_exam_id' => 65
    ])
    ->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans + int_1 + int_2 + int_3 + int_4 + int_5 + int_6 + int_7 + int_8 + int_9 + int_10 + int_11 + int_12 + int_13 + int_14 + int_15 + int_16 + int_17 + int_18 + int_19 + int_20 + int_21 + int_22 + int_23 + int_24 + int_25 + int_26 + int_27 + int_28 + int_29 + int_30 + ent_1 + ent_2 + ent_3 + ent_4 + ent_5 + ent_6 + ent_7 + ent_8 + ent_9 + ent_10 + ent_11 + ent_12 + lab_exam_marks + assignment + miniproject + module1 + module2 + module3');

$markFrom65_b = StudentMarks::find()
    ->joinWith('examfromExamdefined')
    ->andWhere([
        'student_marks_student_master_id' => $studentMasterId,
        'student_marks_shst_batch_id' => $b,
        'student_marks_shst_semester' => $s,
        'student_marks_shst_subject_id' => $subcode->subject_id,
        'examination_defined.exam_rel' => 'AUTONOMOUS',
        'student_marks_subjectexam_exam_id' => 65
    ])
    ->sum('i1mark');

$convertedFrom65 = max($markFrom65_a, $markFrom65_b); // pick higher of the two
$convertedFrom65 = round(($convertedFrom65 / 100) * 15); // Convert to 15

// Now calculate combined mark from 47 and 51 (each out of 5, total 10)
$markFrom47 = StudentMarks::find()
    ->joinWith('examfromExamdefined')
    ->andWhere([
        'student_marks_student_master_id' => $studentMasterId,
        'student_marks_shst_batch_id' => $b,
        'student_marks_shst_semester' => $s,
        'student_marks_shst_subject_id' => $subcode->subject_id,
        'examination_defined.exam_rel' => 'AUTONOMOUS',
        'student_marks_subjectexam_exam_id' => 47
    ])
   ->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans + int_1 + int_2 + int_3 + int_4 + int_5 + int_6 + int_7 + int_8 + int_9 + int_10 + int_11 + int_12 + int_13 + int_14 + int_15 + int_16 + int_17 + int_18 + int_19 + int_20 + int_21 + int_22 + int_23 + int_24 + int_25 + int_26 + int_27 + int_28 + int_29 + int_30 + ent_1 + ent_2 + ent_3 + ent_4 + ent_5 + ent_6 + ent_7 + ent_8 + ent_9 + ent_10 + ent_11 + ent_12 + lab_exam_marks + assignment + miniproject + module1 + module2 + module3');
    
    

$markFrom51 = StudentMarks::find()
    ->joinWith('examfromExamdefined')
    ->andWhere([
        'student_marks_student_master_id' => $studentMasterId,
        'student_marks_shst_batch_id' => $b,
        'student_marks_shst_semester' => $s,
        'student_marks_shst_subject_id' => $subcode->subject_id,
        'examination_defined.exam_rel' => 'AUTONOMOUS',
        'student_marks_subjectexam_exam_id' => 51
    ])
    ->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans + int_1 + int_2 + int_3 + int_4 + int_5 + int_6 + int_7 + int_8 + int_9 + int_10 + int_11 + int_12 + int_13 + int_14 + int_15 + int_16 + int_17 + int_18 + int_19 + int_20 + int_21 + int_22 + int_23 + int_24 + int_25 + int_26 + int_27 + int_28 + int_29 + int_30 + ent_1 + ent_2 + ent_3 + ent_4 + ent_5 + ent_6 + ent_7 + ent_8 + ent_9 + ent_10 + ent_11 + ent_12 + lab_exam_marks + assignment + miniproject + module1 + module2 + module3');

$combinedMark_47_51 = $markFrom47 + $markFrom51;
$convertedFrom47_51 = round(($combinedMark_47_51 / 10) * 15); // Convert to 15

// Now pick the best of the two
$temp3 = max($convertedFrom65, $convertedFrom47_51);

// Now $temp3 contains the final mark out of 15 based on the best scoring method.

	          
	    
	          
	           ##ADDED ON 29-07-2024 SUBJECT SPECIFIC PROJECT###
	           if($temp3>0)
	           {
	         $above.="<td>".$temp3."</td>";
	          $tosend.="^subject_specific_project,".$temp3;
	          $internal1+=$temp3; 
	           }
	         else
	         {
	         $above.="<td>-</td>";
	          $tosend.="^subject_specific_project,0";
	          $internal1+=$temp3; 
	         }
	           ##ADDED ABOVE###
	          
	          
	          
	          ##
	         
	          $assignment=array(48,52);
	          
	          
	         
	          $isssignment=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['in','student_marks_subjectexam_exam_id',$assignment])->count(); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
	          $temp2+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->andWhere(['student_marks_subjectexam_exam_id'=>$in])->sum('i1mark'); 
	          
	        //  if($cour==1)
	        if(1==1)
        {
        }
        else
        {
         $temp1=$temp1/2;
         $temp2=$temp2/2;   
        }
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	               
	           
	           $internal1+=$assignmentmark;  
	           
	          }
	           ##ADDED ON 29-07-2024 ASSIGNMENT###
	                if(isset($assignmentmark))
	                {
	         $above.="<td>".$assignmentmark."</td>";
	         $tosend.="^assignment,".$assignmentmark;
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	           ##ADDED ABOVE###
	            
	          
	        $quiz = array(70,71,72,73,80,81,83,84,85,86,87,88);

$studentMasterId = StuInfo::findOne(['stu_unique_id' => $d2['stu_regd']])->stu_info_stu_master_id;

$quizMarksArray = [];

foreach ($quiz as $quizId) {
    $mark1 = StudentMarks::find()
        ->joinWith('examfromExamdefined')
        ->andWhere([
            'student_marks_student_master_id' => $studentMasterId,
            'student_marks_shst_batch_id' => $b,
            'student_marks_shst_semester' => $s,
            'student_marks_shst_subject_id' => $subcode->subject_id,
            'examination_defined.exam_rel' => 'AUTONOMOUS',
            'student_marks_subjectexam_exam_id' => $quizId
        ])
        ->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3');

    $mark2 = StudentMarks::find()
        ->joinWith('examfromExamdefined')
        ->andWhere([
            'student_marks_student_master_id' => $studentMasterId,
            'student_marks_shst_batch_id' => $b,
            'student_marks_shst_semester' => $s,
            'student_marks_shst_subject_id' => $subcode->subject_id,
            'examination_defined.exam_rel' => 'AUTONOMOUS',
            'student_marks_subjectexam_exam_id' => $quizId
        ])
        ->sum('i1mark');

    $finalMark = max($mark1, $mark2); // Take higher of the two
    if ($finalMark !== null) {
        $quizMarksArray[] = $finalMark;
    }
}

// Sort descending to get highest marks first
rsort($quizMarksArray);

// Take top 6 marks
$topSix = array_slice($quizMarksArray, 0, 6);

// If less than 6 marks, fill with 0
while (count($topSix) < 6) {
    $topSix[] = 0;
}

// Total and scale to 10
$totalQuizMark = array_sum($topSix);
$quizmark = round(($totalQuizMark / 60) * 10);

// Add to internal1
$internal1 += $quizmark;

	           ##ADDED ON 29-07-2024 QUIZ###
	                if(isset($quizmark))
	                {
	         $above.="<td>".$quizmark."</td>";
	         $tosend.="^quiz,".$quizmark;
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^quiz,0";
	         }
	           ##ADDED ABOVE###
	          ##
	          
	          
	              }
	              else
	              {
	                  
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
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
                            // if($cour==1)
                            if(1==1)
        {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*15,2);   
        }
        else
        {
            $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*7.5,2); 
        }  
                             }
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {
	              $attendance_marks=5;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==61)
	          {
	              $attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==76)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==68)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           ##ADDED ON 29-07-2024 ATTENDANCE###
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
	           ##ADDED ABOVE###
	          
	          #########
	          }
	          unset($p);
	          $p='';
	          if(!isset($ese) AND isset($isexist))
	          {
	           
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>".$above; 
	           $p="S";
	          }
	          else
	          {
	      echo "<td class='text-center'>".$ese."</td>".$above;
	      $tosend.="^end_sem,".$ese;
	          }
	      
	 
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      echo "<td class='text-center'>".$total."</td>";
	      
	      if(isset($isexist)){$subjectcount++;

	   
	    //if($cour==1)
	    if(1==1)
	    {
	        
	      if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<180){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      if($p=='S'){$grade="S"; $ci=0;}
	      unset($p);
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<45)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=45){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<45)
	      {$grade="F(CIE)"; $ci=2;}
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
	      if($p=='S'){$grade="S"; $ci=0;}
	      unset($p);
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=22.5){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(CIE)"; $ci=2;}
	     }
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
	          if(isset($total) AND isset($totalcheck) AND $total>$totalcheck){$total=$totalcheck;}
	          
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
	       $tosend.="^subject_credit,".$sub_cred;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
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
	               $internalwo+=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['student_marks_subjectexam_exam_id'=>$e])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3'); 
	            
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
	              
	               $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+mtechp_assessment+mtechp_report+mtechp_viva'); 
	           //
	          $internal2=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('i1mark');  
	          }
	           
	          
	              }
	              else
	              {
	          $internal1=StudentMarks::find()->joinWith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>StuInfo::findOne(['stu_unique_id'=>$d2['stu_regd']])->stu_info_stu_master_id])->andWhere(['student_marks_shst_batch_id' => $b])->andWhere(['student_marks_shst_semester' => $s])->andWhere(['student_marks_shst_subject_id' => $subcode->subject_id])->andWhere(['examination_defined.exam_rel'=>'AUTONOMOUS'])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+mtechp_assessment+mtechp_report+mtechp_viva'); 
	            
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
    if(isset($total)){
        if($d['subject_code']<>'BTCS-P-PS-401' AND $d['subject_code']<>'BTPS-P-PS-401' AND $d['subject_code']<>'BTCE-P-PS-401' AND $d['subject_code']<>'BTCS-P-PS-601' AND $d['subject_code']<>'BTCI-P-PS-601' AND $d['subject_code']<>'BTEE-P-PC-602' AND $d['subject_code']<>'BTPS-P-PS-601' AND $d['subject_code']<>'MC-P-PS-207')
        $total=$total+$attendance_marks;
        
    }
    
    //
	      }
    if(isset($total)){
        
        if($total>=100){$total=$total-$attendance_marks;}
        $total=round($total);echo "<td class='text-center'>".$total."</td>";$tosend.="^end_sem,".$total;} 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          
	          $subjectcount++;
	          if(($d['subject_code']=='MT-CC-P-PS-303' OR $d['subject_code']=='MC-P-PJ-404' OR $d['subject_code']=='MT-P-PS-401') AND isset($total)){$total=$total/5;}
	  if(isset($total) AND $total>=90){$grade="O"; $ci=10;}
	      else if(isset($total) AND $total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if(isset($total) AND $total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if(isset($total) AND $total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if(isset($total) AND $total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if(isset($total) AND $total<50){$grade="F"; $ci=2;}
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
