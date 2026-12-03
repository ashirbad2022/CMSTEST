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
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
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
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Student Marks Report (For Sending to University)');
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
                 <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentmarksforsendingreport/stuinforeport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
                  <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Student Marks Report for Sending to University',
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
                    echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    foreach($selected_list as $s)
                    {
                            if($s=='stu_first_name')
                            {
                            echo "<th class='text-center'>Student Name</th>";    
                            }
                            else
                            echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                    }
                    echo "<th class='text-center'>".Yii::t('report', 'Section')."</th>";
                    foreach($subject_distinctexam_data as $u=>$sub)
                    {
                        
                        $empMaster = EmpMaster::findOne(['emp_master_user_id' => $sub['cby']]);

$teacher = null;

if ($empMaster) {
    $teacher = EmpInfo::find()
        ->where(['emp_info_emp_master_id' => $empMaster->emp_master_id])
        ->one();
}
                       $teach=""; 
                        if(isset($teacher))
                        {
                            $title="";
                            if($teacher->emp_title=='Dr.')
                            $title="Dr. ";
                            $teach=$title."".$teacher->emp_first_name." ".$teacher->emp_middle_name." ".$teacher->emp_last_name;
                        }
                        
                            if ($sub['student_group'] <> 'ALL')
                            {
                               echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name.'-'.$sub['student_group']."<br><font color='blue'>".$teach."</font>"; 
                            }
                            else
                            {
                                echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name."<br><font color='blue'>".$teach."</font>";
                            }
                            
                            if($sub['exam_alias']=='IN')
                            echo "<br>(INTERNAL)";
                            if($sub['exam_alias']=='IA')
                            echo "<br>(MID SEMESTER)";
                            if($sub['exam_alias']=='LA')
                            echo "<br>(LAB AUTONOMOUS)";
                            if($sub['exam_alias']=='IO')
                            echo "<br>(INTERNAL)";
                            if($sub['exam_alias']=='AS')
                            echo "<br>(ASSIGNMENT)";
                            if($sub['exam_alias']=='QZ')
                            echo "<br>(QUIZ)";
                            if($sub['exam_alias']=='ST')
                            echo "<br>(SURPRISE TEST)";
                            if($sub['exam_alias']=='EX')
                            echo "<br>(EXPERIMENT/LAB)";
                            if($sub['exam_alias']=='BS')
                            echo "<br>(BS EXPERIMENT)";
                            if($sub['exam_alias']=='FE')
                            echo "<br>(FINAL EXP/VIVA)";
                            if($sub['exam_alias']=='EN')
                            echo "<br>(ENTREPRENEURSHIP PROJECT)";
                            if($sub['exam_alias']=='MPI')
                            echo "<br>(MAJOR PROJECT)";
                            if($sub['exam_alias']=='SM' OR $sub['exam_alias']=='SD')
                            echo "<br>(SEMINAR)";
                            if($sub['exam_alias']=='PR')
                            echo "<br>(PROJECT)";
                            if($sub['exam_alias']=='DI')
                            echo "<br>(INTERNAL)";
                            if($sub['exam_alias']=='PD')
                            echo "<br>(PRACTICAL)";
                            echo '</th>';
                            
                        
                             
                            

                    }

//echo "<th class='text-center'>".Yii::t('report', '%ge Cummulative Attendance')."</th>";



                    echo "<th class='text-center'>Theory Total</th></tr>";
                    $i = 1;
                    foreach($student_data as $t=>$sd)
                    {
                        $totalcummulativeclassesheld="0";
                        $totalcummulativeclassesattended="0";
                        $tottheory="0";
                        echo "<tr>";
                        echo "<td class='text-center'>".$i."</td>";
                    

                        foreach($selected_list as $s)
                        {
                            
                               if($s=='stu_first_name')
                            {
                            echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td>";    
                            }
                             else
                             echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";

                            
                        }

                        echo "<td class='text-center'>".SectionDefined::findOne($sd['stu_master_section_id'])->section_name."</td>";
                         foreach($subject_distinctexam_data as $u1=>$sub1)
                    {
                      $totalmark="0";
                      $markssecured="0";
                      $countme="0";
                            foreach($subject_data as $u=>$sub)
                    {
                        if ($sub['shst_subject_id'] == $sub1['shst_subject_id'])
                            {
                            $isitexist = app\modules\academics\models\ExaminationDefined::find()->andWhere(['exam_alias' => $sub1['exam_alias']])->all();

                            if (count($isitexist)>0)
                            {
                              foreach ($isitexist as $ke => $va) {
                                # code...
                              
                               if ($sub['subjectexam_exam_id'] == $va['exam_id'])
                            {

                            if ($sub['student_group'] == 'ALL')
                            {
                                     $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance');

                                     $totalmark=$totalmark+$markssecured;
                                     $countme++;
                                
                                
                             }
                            
                           else if ($sub['student_group'] == 'GR1' AND $sd['grop']=='1')
                            {
                                       $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance');

                               $totalmark=$totalmark+$markssecured;
                               $countme++;
                            }
                           else if ($sub['student_group'] == 'GR2' AND $sd['grop']=='2')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance');

                                $totalmark=$totalmark+$markssecured;
                                $countme++;
                             }
                            
                            else if ($sub['student_group'] == 'HON' AND $sd['honors']=='Y')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance');

                               $totalmark=$totalmark+$markssecured;
                               $countme++;
                            }
                             else if ($sub['student_group'] == 'MIN' AND $sd['minor']=='Y')
                            {
                                $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance');

                              $totalmark=$totalmark+$markssecured;
                              $countme++;
                            }
                             else
                             {
                              $markssecured="0";
                              $totalmark=$totalmark+$markssecured;
                             }
                               
                              }
                            }
                             }

                            }

                           
                             //andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all()

                    }
                       if ($sub1['exam_alias']=='IA' OR $sub1['exam_alias']=='LA'){
                      if ($countme>0){
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                    
                    if ($sub1['exam_alias']=='IN'){
                      if ($countme>0){$mymark=round(($totalmark/2),2);
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='IO'){
                      if ($countme>0){$mymark=round(($totalmark/2),2);
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='AS'){
                      if ($countme>0){$mymark=round(($totalmark/20),2);
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='QZ'){
                      if ($countme>0){$mymark=round(($totalmark/4),2);
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                     if ($sub1['exam_alias']=='ST'){
                      if ($countme>0){$mymark=round(($totalmark/4),2);
                          
                          $tottheory=$tottheory+$mymark;
                      }
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='EX' or $sub1['exam_alias']=='FE'){
                      if ($countme>0){$mymark=round((($totalmark/($countme*25))*100),2);}
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='BS'){
                      if ($countme>0){$mymark=round((($totalmark/($countme*25))*100),2);}
                      else {$mymark='-';}
                      
                    }
                    if ($sub1['exam_alias']=='EN' or $sub1['exam_alias']=='SM' or $sub1['exam_alias']=='PR' or $sub1['exam_alias']=='MPI'){
                      if ($countme>0){$mymark=$totalmark;}
                      else {$mymark='-';}
                      
                    }
                    echo "<td class='text-center'>".$mymark."</td>";
                  }
                        $i++;
                        
                        
                        echo "<td class='text-center'>".$tottheory."</td></tr>";

                    }
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
