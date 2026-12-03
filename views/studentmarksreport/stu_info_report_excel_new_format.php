<?php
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
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Student Marks Report');
$this->params['breadcrumbs'][] = $this->title;
if ($semester=='1'){
$this->params['breadcrumbs'][] = "1ST";    
}
else if ($semester=='2'){
$this->params['breadcrumbs'][] = "2ND";    
}
else if ($semester=='3'){
$this->params['breadcrumbs'][] = "3RD";    
}
else
{
$this->params['breadcrumbs'][] = $semester."TH";    
}

if ($sectionorhouse=='S'){$this->params['breadcrumbs'][] = SectionDefined::findOne($sectionorhouseid)->section_name;}
else if ($sectionorhouse=='H'){$this->params['breadcrumbs'][] = HouseDefined::findOne($sectionorhouseid)->section_name;}


if ($subjecttype=='A'){
$this->params['breadcrumbs'][] = "All Subjects";    
}
else if ($subjecttype=='T'){
$this->params['breadcrumbs'][] = "Theory Subjects";    
}
else if ($subjecttype=='L'){
$this->params['breadcrumbs'][] = "Practical Subjects";    
}

else if ($subjecttype=='H'){
$this->params['breadcrumbs'][] = "Honors Subject";    
}
else if ($subjecttype=='M'){
$this->params['breadcrumbs'][] = "Minor Subject";    
}
else if ($subjecttype=='V'){
$this->params['breadcrumbs'][] = "Value Added Subjects";    
}

?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
             
            <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
                 <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentmarksreport/stuinforeport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
                 
                  <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Student Marks',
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
               
                if(!empty($student_data) && !empty($selected_list))
                {

                    $s_info = new StuInfo();
                    echo "<table class ='table-bordered table table-striped' id='tbl'>";
                    echo "<caption>&nbsp;&nbsp;&nbsp;IA2: Mid Semester, MT: Modular Test, Q1/Q2/Q3/Q4: QUIZ, AA: Assignment, SP: Subject Specific Project</caption>";
                    echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    foreach($selected_list as $s)
                    {
                        
                            echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                    }
                    
                    
                    $property_types = array();
                    

                    foreach($subject_data as $u=>$sub)
                    {
                        
                        if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->count()>0)
                        {
                        
                       
                       if ( in_array($sub['shst_subject_id'], $property_types) ) {
        continue;
                        }
    $property_types[] = $sub['shst_subject_id'];
    
                        
                        }       
                            

                    }


$combinationofcolumns=array();
$combinationofcolumnsnext=array();
$combinationofcolumnsnextnext=array();
foreach($property_types as $p)
{
    
    $cols=0;
    $thecols=array();
    $examstobeconsidered=array();
    $examstobeconsidered=[69,48,52,65,74,75,70,71,72,73,45,53,54,55,56,57,58,59,60,61,62];
    foreach($subject_data as $u=>$sub)
                    {
                        
                        if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->andWhere(['student_marks_subjectexam_exam_id'=>$examstobeconsidered])->count()>0)
                        {
                        
                         if($sub['shst_subject_id']==$p)
                         {
                             if ( in_array(ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_alias, $thecols) ) {
        continue;
                        }
    $thecols[] = ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_alias;
    $cols++;
                         }
                            
                        
                        }       
                            

                    }
                $cols=$cols+2;    
    echo "<th class='text-center' colspan=".$cols.">".$p."/".Subjects::findOne($p)->subject_name."</th>";  
    unset($cols);
    $combinationofcolumnsnext[]=count($thecols);
    $combinationofcolumnsnextnext=array_merge($combinationofcolumnsnextnext,$thecols);
    if(Subjects::findOne($p)->subject_type=='L')
    {
    $thecols[]="&nbsp;Attendance";
    $thecols[]="&nbsp;Total";
    }
    else
    {
    $thecols[]="Attendance&nbsp;"; 
    $thecols[]="Total&nbsp;";
    }
    
    $combinationofcolumns=array_merge($combinationofcolumns,$thecols);
    
    unset($thecols);
}

                    echo "</tr>";
                   // foreach($combinationofcolumnsnext as $vn)
                //    {
                  //      echo $vn."<br>";
                    //}
      echo "<tr><th colspan='3'></th>";
      foreach($combinationofcolumns as $com)
      {
          if($com=='&nbsp;Attendance'){$fm="10";}
          else if($com=='Attendance&nbsp;'){
               if($course==1)
              {
              $fm="15";
              }
              else
              {
            $fm="7.5";      
              }
          }
          else if($com=='&nbsp;Total'){$fm="100";}
          else if($com=='Total&nbsp;'){
               if($course==1)
              {
              $fm="100";
              }
              else
              {
            $fm="50";      
              }
          }
          else
          {$fm=ExaminationDefined::findOne(['exam_alias'=>$com])->exam_fullmark;}
          
          if($com=='IA2'){$dis="Mid Semester";
              echo "<th class='text-left'>".$dis."(".$fm.")</th>";
          }
          else if($com=='LA'){$dis="Lab Exam";
              echo "<th class='text-left'>".$dis."(".$fm.")</th>";
          }
          else if($com=='Q1' OR $com=='Q2' OR $com=='Q3' OR $com=='Q4'){$dis="Quiz";
              
              if($course==1)
              {
              echo "<th class='text-left'>".$dis."(2.5)</th>";
              }
              else
              {
            echo "<th class='text-left'>".$dis."(1.25)</th>";      
              }
          }
          else if($com=='MT'){$dis="Modular Test";
              echo "<th class='text-left'>".$dis."(50)</th>";
          }
          else if($com=='AA'){$dis="Assignment";
              if($course==1)
              {
              echo "<th class='text-left'>".$dis."(10)</th>";
              }
              else
              {
            echo "<th class='text-left'>".$dis."(5)</th>";      
              }
          }
          else if($com=='SP'){$dis="Subject Specific Project";
              if($course==1)
              {
              echo "<th class='text-left'>".$dis."(15)</th>";
              }
              else
              {
            echo "<th class='text-left'>".$dis."(7.5)</th>";      
              }
          }
          else if($com=='EA'){$dis="Experiment";
              echo "<th class='text-left'>".$dis."(".$fm.")</th>";
          }
          else
          {$dis=$com;
              echo "<th class='text-left'>".$dis."(".$fm.")</th>";
          }
          
      }
      echo "</tr>";                
                    
                    
                    
                    
                    $i = 1;
                    foreach($student_data as $t=>$sd)
                    {
                        $totalcummulativeclassesheld="0";
                        $totalcummulativeclassesattended="0";
                        echo "<tr>";
                        echo "<td class='text-center'>".$i."</td>";
                    

                        foreach($selected_list as $s)
                        {
                            if($s=='stu_first_name')
                            {
                            echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td>";    
                            }
                            else
                               echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";
                            
                        }
                        
                        $vn=0;
                        $temp=0;
                        foreach($property_types as $p)
{
    $totalmarks=0;
    $ram=0;
    for ($x=$temp;$x<($combinationofcolumnsnext[$vn]+$temp);$x++)
    {
        
        ####
        
        
        $howmanysubjectsdifferent=array();
        $howmanysubjectsdifferentgroup=array();
        $howmanysubjectsshst_subject_id=array();
        $howmanysubjectsdifferentexam_exam_id=array();
        foreach($subject_data as $u=>$sub)
                    {
                         if($sub['shst_subject_id']==$p AND ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_alias==$combinationofcolumnsnextnext[$x])
                           
                            {
                                
                                
                                
                        if ( in_array($sub['subjectexam_id'], $howmanysubjectsdifferent) ) {
                     continue;
                        }
                        else
                        {
                            $howmanysubjectsdifferent[]=$sub['subjectexam_id'];
                            $howmanysubjectsdifferentgroup[]=$sub['student_group'];
                             $howmanysubjectsshst_subject_id[]=$sub['shst_subject_id'];
        $howmanysubjectsdifferentexam_exam_id[]=$sub['subjectexam_exam_id'];
                        }       
                                
                          
                            }
                    }
        
        ####
        
                
        
        
                            foreach($subject_data as $u=>$sub)
                    {
                         if($sub['shst_subject_id']==$p AND ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_alias==$combinationofcolumnsnextnext[$x])
                           
                            {
                        
                        if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->count()>0)
                        {
                            $ram++;
                            if($ram==1)
                            {
                            $sty=Subjects::findOne($sub['shst_subject_id'])->subject_type;
                           
                                ##
                               if($combinationofcolumnsnextnext[$x]=='PA' OR $combinationofcolumnsnextnext[$x]=='PR')
                               {
                               $attendance_marks='-';    
                               }
                               else
                               {
                                $cur_subtotal = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $sd['stu_master_course_id']])->andWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andWhere(['shst_semester' => $semester])->andWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andWhere(['shst_subject_id'=>$sub['shst_subject_id']])->andWhere(['shst_subject_type'=>$sty])->count();

    $cur_subtotalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $sd['stu_master_course_id']])->andWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andWhere(['shst_semester' => $semester])->andWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andWhere(['shst_subject_id'=>$sub['shst_subject_id']])->andWhere(['shst_subject_type'=>$sty])->andWhere(['student_attendance_present_absent' => 0])->count();
                                ##
                                 if($sty=='L')
                            {
                                if($cur_subtotal==0)
                                {
                                $attendance_marks=0;    
                                }
                                else
                                {
                                $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*10,2);
                                }
                            }
                            else
                            {
                             if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                                 if($course==1)
              {
             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*15,2);  
              }
              else
              {
           $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*7.5,2);     
              }
              
                              
                             }
                            }    
                               }
                            
                            }
                            
                            
                        }
                        }
                        
                    }
                    
                    $index=0;
                    $matchwithoccurance=0;
        $matchwithoccurance1=0;
        $matchwithoccurance2=0;
        $totalmarkssecured=0;
        $totalmarkssecured1=0;
        $totalmarkssecured2=0;
        $present=0;
           foreach($howmanysubjectsdifferent as $he)
           {
            if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$he])->count()>0)
                        {
            
            if ($howmanysubjectsdifferentgroup[$index] == 'ALL')
                            {
                                
                              
                                     $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                     
                                     $markssecured1 = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('i1mark');
                               if($markssecured1>$markssecured){$markssecured=$markssecured1;}      
                                     $howmany = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->andFilterWhere(['student_marks_present_absent' => 1])->count();  
                                
                                $present=$present+$howmany;
                                $matchwithoccurance++;
                                $totalmarkssecured=$totalmarkssecured+$markssecured;
                                
                             }
                            
                           else if ($howmanysubjectsdifferentgroup[$index] == 'GR1' AND $sd['grop']=='1')
                            {
                                       $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                       
                                       $markssecured1 = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('i1mark');
                               if($markssecured1>$markssecured){$markssecured=$markssecured1;}  
                               
                                       $howmany = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->andFilterWhere(['student_marks_present_absent' => 1])->count();  
                                
                                $present=$present+$howmany;

                               $matchwithoccurance1++;
                                $totalmarkssecured1=$totalmarkssecured1+$markssecured;
                            }
                           else if ($howmanysubjectsdifferentgroup[$index] == 'GR2' AND $sd['grop']=='2')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                        $markssecured1 = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('i1mark');
                               if($markssecured1>$markssecured){$markssecured=$markssecured1;}  
                               
                                        $howmany = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->andFilterWhere(['student_marks_present_absent' => 1])->count();  
                                
                                $present=$present+$howmany;

                               $matchwithoccurance2++;
                                $totalmarkssecured2=$totalmarkssecured2+$markssecured;
                             }
                            
                            else if ($howmanysubjectsdifferentgroup[$index] == 'HON' AND $sd['honors']=='Y')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                        $markssecured1 = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('i1mark');
                               if($markssecured1>$markssecured){$markssecured=$markssecured1;}  
                               
                                         $howmany = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->andFilterWhere(['student_marks_present_absent' => 1])->count();  
                                
                                $present=$present+$howmany;

                                $matchwithoccurance++;
                                $totalmarkssecured=$totalmarkssecured+$markssecured;
                            }
                             else if ($howmanysubjectsdifferentgroup[$index] == 'MIN' AND $sd['minor']=='Y')
                            {
                                $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                $markssecured1 = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->sum('i1mark');
                               if($markssecured1>$markssecured){$markssecured=$markssecured1;}  
                                 $howmany = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $howmanysubjectsshst_subject_id[$index]])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $howmanysubjectsdifferentgroup[$index]])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $he])->andFilterWhere(['student_marks_subjectexam_exam_id' => $howmanysubjectsdifferentexam_exam_id[$index]])->andFilterWhere(['student_marks_present_absent' => 1])->count();  
                                
                                $present=$present+$howmany;

                                $matchwithoccurance++;
                                $totalmarkssecured=$totalmarkssecured+$markssecured;
                            }
                        } 
                     $tou=$howmanysubjectsdifferentexam_exam_id[$index];        
            $index++;
           }
                    
                        if($matchwithoccurance>0 or $matchwithoccurance1>0 or $matchwithoccurance2>0)
                            {
                                $sat=0; 
                                if($matchwithoccurance>0){
                                    
                                     if($present<$matchwithoccurance){
                                    if($matchwithoccurance-$present==$matchwithoccurance)
                                    {
                                    $print='<font color="red">ABS</font>';
                                    if($totalmarkssecured>0){$print.="(".$totalmarkssecured.")";}
                                    $sat=1;
                                    }
                                    else
                                    {
                                    $a=$matchwithoccurance-$present;
                                    $print='<br><font color="maroon">ABS('.$a.' exam)</font>';
                                    }
                                }
                                else{$print='';} 
                                    
                                    
                                    if($tou=='48' or $tou=='52')
                                    {
                                        if($course==1)
              {
                   if( $sat==0)
                                    echo "<td class='text-center'>".$totalmarkssecured."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
             
                                    $totalmarks=$totalmarks+$totalmarkssecured;
              }
              else
              {
                  if( $sat==0)
                                    echo "<td class='text-center'>".round(($totalmarkssecured/$matchwithoccurance),2)."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
            
                                    $totalmarks=$totalmarks+round(($totalmarkssecured/$matchwithoccurance),2);     
              }
          }
          
          else if($tou=='65')
                                    {
                                        if($course==1)
              {
             $marks_=round(($totalmarkssecured/100)*15,2);  
              if( $sat==0)
                                    echo "<td class='text-center'>".$marks_."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
              
                                    $totalmarks=$totalmarks+$marks_;
            unset($marks_);
              }
              else
              {
            $marks_=round(($totalmarkssecured/100)*7.5,2);  
            if( $sat==0)
                                    echo "<td class='text-center'>".$marks_."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
              
                                    $totalmarks=$totalmarks+$marks_;
            unset($marks_);   
              }
          }
          
           else if($tou=='69')
                                    {
                                      
            $marks_=$totalmarkssecured/2;  
             if( $sat==0)
                                    echo "<td class='text-center'>".$marks_."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
              
                                    $totalmarks=$totalmarks+$marks_;
            unset($marks_);   
              
          }
          
           else if($tou=='74')
                                    {
                                      
            if( $sat==0)
                                    echo "<td class='text-center'>".$totalmarkssecured."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
              
                                    $totalmarks=$totalmarks+$totalmarkssecured;
            
              
          }
          
           else if($tou=='70' || $tou=='71' || $tou=='72' || $tou=='73')
                                    {
                                        if($course==1)
              {
             $marks_=round(($totalmarkssecured/4),2);  
              if( $sat==0)
                                    echo "<td class='text-center'>".$marks_."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
              
                                    $totalmarks=$totalmarks+$marks_;
            unset($marks_);
              }
              else
              {
            $marks_=round(($totalmarkssecured/8),2);  
             if( $sat==0)
                                    echo "<td class='text-center'>".$marks_."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    $totalmarks=$totalmarks+$marks_;
            unset($marks_);   
              }
          }
                                   else
                                {
                                     if( $sat==0)
                                    echo "<td class='text-center'>".round(($totalmarkssecured/$matchwithoccurance),2)."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
                                   
                                    $totalmarks=$totalmarks+round(($totalmarkssecured/$matchwithoccurance),2);
                                }
                                }
                                else if($matchwithoccurance1>0){
                                    if($present<$matchwithoccurance1){
                                     if($matchwithoccurance1-$present==$matchwithoccurance1)
                                     {
                                    $print='<font color="red">ABS</font>';
                                    if($totalmarkssecured>0){$print.="(".$totalmarkssecured.")";}
                                     $sat=1;
                                     }
                                    else
                                    {
                                    $a=$matchwithoccurance1-$present;
                                    $print='<br><font color="maroon">ABS('.$a.' exam)</font>';
                                    }
                                }
                                else{$print='';}
                                
                                if( $sat==0)
                                    echo "<td class='text-center'>".round(($totalmarkssecured1/$matchwithoccurance1),2)."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
                                   
                                    $totalmarks=$totalmarks+round(($totalmarkssecured1/$matchwithoccurance1),2);
                                    
                                }
                                else if($matchwithoccurance2>0){
                                    
                                    
                                    if($present<$matchwithoccurance2){
                                    if($matchwithoccurance2-$present==$matchwithoccurance2)
                                    {
                                    $print='<font color="red">ABS</font>';
                                    if($totalmarkssecured>0){$print.="(".$totalmarkssecured.")";}
                                     $sat=1;
                                        }
                                    else
                                    {
                                    $a=$matchwithoccurance2-$present;
                                    $print='<br><font color="maroon">ABS('.$a.' exam)</font>';
                                    }}
                                else{$print='';}
                                if( $sat==0)
                                    echo "<td class='text-center'>".round(($totalmarkssecured2/$matchwithoccurance2),2)."".$print."</td>";
                                else
                                
                                    echo "<td class='text-center'>".$print."</td>";
                                    
                                    
                                    $totalmarks=$totalmarks+round(($totalmarkssecured2/$matchwithoccurance2),2);
                                }
                             unset($matchwithoccurance);
                             unset($matchwithoccurance1);
                             unset($matchwithoccurance2);
                             unset($totalmarkssecured);
                             unset($totalmarkssecured1);
                             unset($totalmarkssecured2);
                             
                            }
                            else
                            {
                                echo "<td class='text-center'>0</td>";
                                $totalmarks=$totalmarks;
                               
                            }
                            
                              
                             //andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all()
                       
                    
                     
    }
    
     
    if(isset($he) AND app\modules\academics\models\Examination::findOne($he)->subjectexam_exam_id==64)
    {
    $attendance_marks="-";
    echo "<td class='text-center'>-</td>";    
    }
    else
    {
        if(isset($attendance_marks))
    echo "<td class='text-center'>".$attendance_marks."</td>";      
    else
    echo "<td class='text-center'></td>";      
    }
    
    if(isset($attendance_marks) AND $attendance_marks=='-')
    {
    echo "<th class='text-center'>".round($totalmarks,2)."</th>";    
    }
    else
    {
        if(isset($attendance_marks))
        echo "<th class='text-center'>".round(($totalmarks+$attendance_marks),2)."</th>";
        else
        echo "<th class='text-center'>".round(($totalmarks),2)."</th>";
    }
    
    unset($attendance_marks);
    unset($totalmarks);
                    $temp=$temp+$combinationofcolumnsnext[$vn];
                    $vn++;
                    }
                        $i++;
                        
                        
                        echo "</tr>";

                    }
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
