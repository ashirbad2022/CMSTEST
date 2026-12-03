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
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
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
<?php 
if($batchexamtype=='AUTONOMOUS')
{
echo "&nbsp;&nbsp;".Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Autonomous(Old)"),['stuinforeport','exportExcel'=>'excel'],array('title'=>'Export to Excel','target'=>'_blank','class'=>'btn btn-info', 'style'=>'color:#fff'));

echo "&nbsp;&nbsp;".Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Autonomous(New)"),['stuinforeport','exportExcelnew'=>'excel'],array('title'=>'Export to Excel','target'=>'_blank','class'=>'btn btn-info', 'style'=>'color:#fff'));
}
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
                     echo "<th class='text-center'>".Yii::t('report', 'Attendance Serial No.')."</th>";
                    foreach($selected_list as $s)
                    {
                        
                            echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                    }
                    foreach($subject_data as $u=>$sub)
                    {
                        
                        $z=StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->One();
                        if(isset($z))
                        {
                        
                        if(isset($z) AND $z->student_marks_subjectexam_exam_id ==90)
                        {
                            $colspan=13;
                        }
                        else
                        $colspan=1;
                        
                            if ($sub['student_group'] <> 'ALL')
                            {
                               echo "<th class='text-center' colspan='$colspan'>".Subjects::findOne($sub['shst_subject_id'])->subject_name.'-'.$sub['student_group']; 
                            }
                            else
                            {
                                echo "<th class='text-center' colspan='$colspan'>".Subjects::findOne($sub['shst_subject_id'])->subject_name;
                            }
                            
                            $teacher=EmpInfo::find()->andWhere(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$z->created_by])->emp_master_id])->one();
                            
                            echo"<br>(".ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_name.")";
                            echo "<br>F.M:".ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_fullmark;
                            echo "<br><font color='blue'>".$teacher->emp_title." ".$teacher->emp_first_name." ".$teacher->emp_middle_name." ".$teacher->emp_last_name;
                             echo '</font></th>';
                            
                        
                        }       
                            

                    }

//echo "<th class='text-center'>".Yii::t('report', '%ge Cummulative Attendance')."</th>";



                    echo "</tr>";
                    
                    
                    ###################
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                   
                    
                    #################ADDITIONAl ROW#########
                    
                     echo "<tr><th class='text-center'></th>";
                     echo "<th class='text-center'></th>";
                    foreach($selected_list as $s)
                    {
                        
                            echo "<th class='text-center'></th>";

                    }
                    foreach($subject_data as $u=>$sub)
                    {
                        
                        $z=StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->One();
                        if(isset($z) AND $z->student_marks_subjectexam_exam_id ==90)
                        {
                        
                            
                               echo "
                               <th class='text-center'>Title of the Project</th>
                               <th class='text-center'>Faculty Member with detail designation as External Examiner</th>
                               <th class='text-center'>Faculty Member assigned as Internal Examiner</th>
                               <th class='text-center'>Continuous Internal Assessment+Attendance (40)</th>
                               <th class='text-center'>Understanding the relevance (20)</th>
                               <th class='text-center'>Relation to literature / application (20)</th>
                               <th class='text-center'>Methodology (20)</th>
                               <th class='text-center'>Quality of Analysis and Results (20)</th>
                               <th class='text-center'>Conclusions or Prototype/ Model (40)</th>
                               <th class='text-center'>Power point Presentation (80)</th>
                               <th class='text-center'>Project Report (60)</th>
                               <th class='text-center'>Via-Voce (100)</th>
                               <th class='text-center'>Total (400)</th>";
                            
                        
                        }       
                            

                    }

//echo "<th class='text-center'>".Yii::t('report', '%ge Cummulative Attendance')."</th>";



                    echo "</tr>";
                    
                    ######################
                    
                    
                    
                    $i = 1;
                    foreach($student_data as $t=>$sd)
                    {
                        $totalcummulativeclassesheld="0";
                        $totalcummulativeclassesattended="0";
                        echo "<tr>";
                        echo "<td class='text-center'>".$i."</td>";
                        echo "<td class='text-center'>".$sd['att_serial']."</td>";

                        foreach($selected_list as $s)
                        {
                            
                            if($s=='stu_first_name')
                            {
                            echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td>";    
                            }
                            else
                               echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";
                            
                        }
                            foreach($subject_data as $u=>$sub)
                    {
                        
                        if(StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$sub['subjectexam_id']])->count()>0)
                        {
                           // echo "<td class='text-center'>".StuMaster::findOne($sd['stu_master_stu_info_id'])->stu_master_user_id.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->grop.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->honors.'-'.Courses::findOne($sd['stu_master_course_id'])->course_name.'-'.Batches::findOne($sd['stu_master_batch_id'])->batch_name.'-'.Section::findOne($sd['stu_master_section_id'])->section_name.'-'.Subjects::findOne($sub['shst_subject_id'])->subject_name."</td>";
                            
                            if ($sub['student_group'] == 'ALL')
                            {
                                     $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva');
                                if($sub['subjectexam_exam_id']==90)
                                {
                                $m_d = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                echo "<td class='text-center'>".$m_d->projectname."</td>";
                                echo "<td class='text-center'>".$m_d->externalname."</td>";
                                echo "<td class='text-center'>".$m_d->internalname."</td>";
                                echo "<td class='text-center'>".$m_d->intqonea."</td>";
                                echo "<td class='text-center'>".$m_d->intqoneb."</td>";
                                echo "<td class='text-center'>".$m_d->intqonec."</td>";
                                echo "<td class='text-center'>".$m_d->intqoned."</td>";
                                echo "<td class='text-center'>".$m_d->intqonee."</td>";
                                echo "<td class='text-center'>".$m_d->intqonef."</td>";
                                echo "<td class='text-center'>".$m_d->intqtwoa."</td>";
                                echo "<td class='text-center'>".$m_d->intqtwob."</td>";
                                echo "<td class='text-center'>".$m_d->intqthreea."</td>";
                                }
                                if($markssecured==0)
                                {
                                   $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                if(isset($markssecured) AND $markssecured->student_marks_present_absent==1)
                                {
                                echo "<td class='text-center'>0.0</td>";    
                                }
                                else
                                echo "<td class='text-center' style='color:red;'>ABS</td>"; 
                                }
                                else
                                echo "<td class='text-center'>".$markssecured."</td>";
                                
                             }
                            
                           else if ($sub['student_group'] == 'GR1' AND $sd['grop']=='1')
                            {
                                       $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4');

                                 if($markssecured==0)
                                {
                                   $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                if(isset($markssecured) AND $markssecured->student_marks_present_absent==1)
                                {
                                echo "<td class='text-center'>0.0</td>";    
                                }
                                else
                                echo "<td class='text-center' style='color:red;'>ABS</td>"; 
                                }
                                else
                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                           else if ($sub['student_group'] == 'GR2' AND $sd['grop']=='2')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4');

                                 if($markssecured==0)
                                {
                                   $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                if(isset($markssecured) AND $markssecured->student_marks_present_absent==1)
                                {
                                echo "<td class='text-center'>0.0</td>";    
                                }
                                else
                                echo "<td class='text-center' style='color:red;'>ABS</td>"; 
                                }
                                else
                                echo "<td class='text-center'>".$markssecured."</td>";
                             }
                            
                            else if ($sub['student_group'] == 'HON' AND $sd['honors']=='Y')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4');

                                if($markssecured==0)
                                {
                                   $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                if(isset($markssecured) AND $markssecured->student_marks_present_absent==1)
                                {
                                echo "<td class='text-center'>0.0</td>";    
                                }
                                else
                                echo "<td class='text-center' style='color:red;'>ABS</td>"; 
                                }
                                else
                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                             else if ($sub['student_group'] == 'MIN' AND $sd['minor']=='Y')
                            {
                                $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4');

                                 if($markssecured==0)
                                {
                                   $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->One(); 
                                if(isset($markssecured) AND $markssecured->student_marks_present_absent==1)
                                {
                                echo "<td class='text-center'>0.0</td>";    
                                }
                                else
                                echo "<td class='text-center' style='color:red;'>ABS</td>"; 
                                }
                                else
                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                             else
                             {
                              echo "<td class='text-center'>-</td>";  
                             }
                               
                             //andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all()

                    }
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
