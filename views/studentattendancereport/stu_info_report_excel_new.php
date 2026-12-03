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
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuGuardians;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;


if ($todate!='' AND $fromdate==''){
    $fromdate=$todate;
}
if ($todate=='' AND $fromdate!=''){
    $todate=$fromdate;
}

if ($sectionorhouse=='S'){
    
    $xyz_n=SectionDefined::findOne($sectionorhouseid)->section_name;
}
else if ($sectionorhouse=='H'){
   
   $xyz_n=HouseDefined::findOne($sectionorhouseid)->section_name; 
    
}
?>

          

            
                <?php
               echo "<table class ='table-bordered table table-striped'>";
                if(!empty($student_data))
                {
                    echo "<tr><th class='text-left'>Sl</th><th class='text-left'>Branch</th><th class='text-left'>Registration No.</th><th class='text-left'>Student Name</th><th class='text-left'>Group</th><th class='text-left'>Student Contact</th><th class='text-left'>e-Mail ID</th><th class='text-left'>Father's No.</th><th class='text-left'>Mentor</th><th class='text-left'>Total Classes Held</th><th class='text-left'>Attended</th><th class='text-left'>%ge</th></tr>";
                    $sl=0;
                    foreach($student_data as $t=>$sd)
                    {
                        
                        $guard=StuGuardians::findOne(['guardia_stu_master_id'=>$sd['stu_master_id'],'guardian_relation'=>'Father'])->guardian_mobile_no;
                        
                        $sl++;
                        echo "<tr>";
                        echo "<td class='text-left'>".$sl."</td><td class='text-left'>".$xyz_n."</td><td class='text-left'>".$sd['stu_unique_id']."</td><td class='text-left'>".$sd['stu_first_name']." ".$sd['stu_middle_name']." ".$sd['stu_last_name']."</td><td class='text-left'>GR-".$sd['grop']."</td><td class='text-left'>".$sd['stu_mobile_no']."</td><td class='text-left'>".$sd['stu_domain_email_id']."</td><td class='text-left'>".$guard."</td><td class='text-left'>".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_first_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_middle_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_last_name."</td>";
                        
                        $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['student_attendance_user_id'=>$sd['stu_master_user_id']])->andWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd 00:00:01')])->andWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd 23:59:59')])->count();
                        
                        echo "<td class='text-left'>".$totalclassesheld."</td>";
                        
                        $totalclassesheld_attended = app\modules\academics\models\StudentAttendance::find()->andWhere(['student_attendance_user_id'=>$sd['stu_master_user_id']])->andWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd 00:00:01')])->andWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd 23:59:59')])->andWhere(['student_attendance_present_absent'=>0])->count();
                        echo "<td class='text-left'>".$totalclassesheld_attended."</td>";
                        if($totalclassesheld>0)
                        {
                        echo "<td class='text-left'>".round(($totalclassesheld_attended/$totalclassesheld)*100)."%</td>";
                        }
                        else
                        {
                        echo "<td class='text-left'>-</td>";    
                        }
                        echo "</tr>";
                    }

                }
                echo "</table>";
                ?>
 
 
