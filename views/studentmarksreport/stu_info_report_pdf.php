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

$this->title = Yii::t('report', 'Student Marks Report');
$this->params['breadcrumbs'][] = $this->title;
if ($semester=='1'){
$this->title .= "/1ST";    
}
else if ($semester=='2'){
$this->title .= "/2ND";    
}
else if ($semester=='3'){
$this->title .= "/3RD";    
}
else
{
$this->title .= "/".$semester."TH";    
}

if ($sectionorhouse=='S'){$this->title .= "/".SectionDefined::findOne($sectionorhouseid)->section_name;}
else if ($sectionorhouse=='H'){$this->title .= "/".HouseDefined::findOne($sectionorhouseid)->section_name;}


if ($subjecttype=='A'){
$this->title .= "/All Subjects";    
}
else if ($subjecttype=='T'){
$this->title .= "/Theory Subjects";    
}
else if ($subjecttype=='L'){
$this->title .= "/Practical Subjects";    
}

else if ($subjecttype=='H'){
$this->title .= "/Honors Subject";    
}
else if ($subjecttype=='M'){
$this->title .= "/Minor Subject";    
}
else if ($subjecttype=='V'){
$this->title .= "/Value Added Subjects";    
}

?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
               
                if(!empty($student_data) && !empty($selected_list))
                {

                    $s_info = new StuInfo();
                    echo "<table class ='table-bordered table table-striped'>";
                    echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    foreach($selected_list as $s)
                    {
                        
                            echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                    }
                    foreach($subject_data as $u=>$sub)
                    {
                            if ($sub['student_group'] <> 'ALL')
                            {
                               echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name.'-'.$sub['student_group']; 
                            }
                            else
                            {
                                echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name;
                            }
                            
                            echo "<br>(".ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_name.")";
                            echo "<br>F.M:".ExaminationDefined::findOne($sub['subjectexam_exam_id'])->exam_fullmark;
                             echo '</th>';
                            
                        
                             
                            

                    }

//echo "<th class='text-center'>".Yii::t('report', '%ge Cummulative Attendance')."</th>";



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
                            
                               echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";
                            
                        }
                            foreach($subject_data as $u=>$sub)
                    {
                        
                           // echo "<td class='text-center'>".StuMaster::findOne($sd['stu_master_stu_info_id'])->stu_master_user_id.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->grop.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->honors.'-'.Courses::findOne($sd['stu_master_course_id'])->course_name.'-'.Batches::findOne($sd['stu_master_batch_id'])->batch_name.'-'.Section::findOne($sd['stu_master_section_id'])->section_name.'-'.Subjects::findOne($sub['shst_subject_id'])->subject_name."</td>";
                            
                            if ($sub['student_group'] == 'ALL')
                            {
                                     $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance+assignment+miniproject');

                                echo "<td class='text-center'>".$markssecured."</td>";
                                
                             }
                            
                           else if ($sub['student_group'] == 'GR1' AND $sd['grop']=='1')
                            {
                                       $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance+assignment+miniproject');

                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                           else if ($sub['student_group'] == 'GR2' AND $sd['grop']=='2')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance+assignment+miniproject');

                                echo "<td class='text-center'>".$markssecured."</td>";
                             }
                            
                            else if ($sub['student_group'] == 'HON' AND $sd['honors']=='Y')
                            {
                                        $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance+assignment+miniproject');

                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                             else if ($sub['student_group'] == 'MIN' AND $sd['minor']=='Y')
                            {
                                $markssecured = app\modules\academics\models\StudentMarks::find()->andFilterWhere(['student_marks_shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['student_marks_shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_marks_shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_marks_shst_semester' => $semester])->andFilterWhere(['student_marks_shst_section_house_type' => $sectionorhouse])->andFilterWhere(['student_marks_shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_marks_student_group' => $sub['student_group']])->andFilterWhere(['student_marks_student_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_marks_subjectexam_id' => $sub['subjectexam_id']])->andFilterWhere(['student_marks_subjectexam_exam_id' => $sub['subjectexam_exam_id']])->sum('intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+lab_attendance+assignment+miniproject');

                                echo "<td class='text-center'>".$markssecured."</td>";
                            }
                             else
                             {
                              echo "<td class='text-center'>-</td>";  
                             }
                               
                             //andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all()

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
