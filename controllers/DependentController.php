<?php
/**
 * Student dependent controller use as a ajax request for student modules
 *
 * @package EduSec.modules.student.controllers
 */

namespace app\modules\academics\controllers;

use yii\web\Controller;
use Yii;

class DependentController extends Controller
{

	// get academics batch based on course selection -------------------
	
	
	
	public function actionFetchrelatedexams($id)
	{
		
	 	
	 	$batchinfo = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('batchBy')->where(['shst_id' => $id])->one();
	 	
	 	$rows = \app\modules\academics\models\ExaminationDefined::find()->where(['exam_rel' => $batchinfo->batchBy->exam_relatin,'ex_type'=>$batchinfo->subjectBy->subject_type])->orderBy(['exam_name'=>SORT_ASC])->all();
	 	
		echo "<option value=''>".Yii::t('academics', '--- Select Examination ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->exam_id'>$row->exam_name</option>";
		    }
		}
		else{
		    echo "";
		}
		
	
 
    	}
    	
    	
	    public function actionFetchmailid($id)
	{
		$rows = \app\modules\employee\models\EmpInfo::findOne(\app\modules\employee\models\EmpMaster::findOne(['emp_master_user_id'=>$id])->emp_master_emp_info_id)->emp_email_id;
	 
		
		if(isset($rows)){
		    
		        echo "<option value='$rows'>$rows</option>";
		  
		}
		else{
		    echo "<option value=''>?</option>";
		}
 
    	}

	
		public function actionXacadsectionhouse($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		if ($con[0]=='S')
		{
		$rows = \app\modules\course\models\Section::find()->where(['section_batch_id' => $con[2], 'is_status' => 0])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select Section ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$id,$row->section_id'>$row->section_name</option>";
		    }
		}
		else{
		    echo "";
		}
		}

		if ($con[0]=='H')
		{
		$rows = \app\modules\academics\models\HouseDefined::find()->andWhere(['<>', 'house_defined.id', 1])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select House ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$id,$row->id'>$row->house_name</option>";
		    }
		}
		else{
		    echo "";
		}
		}
		
	 
 
    	}
	public function actionAcadsubjects($id)
	{
	    $con=explode(',',$id);
	    $rows_theory=\app\modules\academics\models\SubjectClass::find()->joinWith('subjectBy')->andWhere(['cs_batch_id'=>$con[2],'cs_section_house_type'=>$con[0],'cs_section_house_id'=>$con[4],'cs_semester'=>$con[3]])->andWhere(['subject_type'=>'T'])->all();
	    $rows_lab=\app\modules\academics\models\SubjectClass::find()->joinWith('subjectBy')->andWhere(['cs_batch_id'=>$con[2],'cs_section_house_type'=>$con[0],'cs_section_house_id'=>$con[4],'cs_semester'=>$con[3]])->andWhere(['subject_type'=>'L'])->all();
	    $rows_valueadded=\app\modules\academics\models\SubjectClass::find()->joinWith('subjectBy')->andWhere(['cs_batch_id'=>$con[2],'cs_section_house_type'=>$con[0],'cs_section_house_id'=>$con[4],'cs_semester'=>$con[3]])->andWhere(['subject_type'=>'V'])->all();
	    $rows_minor=\app\modules\academics\models\SubjectClass::find()->joinWith('subjectBy')->andWhere(['cs_batch_id'=>$con[2],'cs_section_house_type'=>$con[0],'cs_section_house_id'=>$con[4],'cs_semester'=>$con[3]])->andWhere(['subject_type'=>'M'])->all();
	    $rows_honors=\app\modules\academics\models\SubjectClass::find()->joinWith('subjectBy')->andWhere(['cs_batch_id'=>$con[2],'cs_section_house_type'=>$con[0],'cs_section_house_id'=>$con[4],'cs_semester'=>$con[3]])->andWhere(['subject_type'=>'H'])->all();
		
		echo "<option value=''>" .Yii::t('app', '--- Select Subject ---'). "</option>";
	    if(count($rows_theory) > 0){
		    echo "<optgroup label='THEORY'>";
		    foreach($rows_theory as $row){
		        echo "<option value='$row->cs_subject_id'>".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_name."(".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_code.")</option>";
		    }
		    echo "</optgroup>";
		}
		if(count($rows_lab) > 0){
		    echo "<optgroup label='LABORATORY'>";
		    foreach($rows_lab as $row){
		        echo "<option value='$row->cs_subject_id'>".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_name."(".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_code.")</option>";
		    }
		    echo "</optgroup>";
		}
		if(count($rows_valueadded) > 0){
		    echo "<optgroup label='VALUE ADDED'>";
		    foreach($rows_valueadded as $row){
		        echo "<option value='$row->cs_subject_id'>".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_name."(".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_code.")</option>";
		    }
		    echo "</optgroup>";
		}
		if(count($rows_minor) > 0){
		    echo "<optgroup label='MINOR'>";
		    foreach($rows_minor as $row){
		        echo "<option value='$row->cs_subject_id'>".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_name."(".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_code.")</option>";
		    }
		    echo "</optgroup>";
		}
		if(count($rows_honors) > 0){
		    echo "<optgroup label='HONORS'>";
		    foreach($rows_honors as $row){
		        echo "<option value='$row->cs_subject_id'>".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_name."(".\app\modules\course\models\Subjects::findOne($row->cs_subject_id)->subject_code.")</option>";
		    }
		    echo "</optgroup>";
		}
		
		if(count($rows_theory)==0 AND count($rows_lab)==0 AND count($rows_valueadded)==0 AND count($rows_minor)==0 AND count($rows_honors)==0){
		    echo "";
		}
 
    	}
    	
    	
    public function actionStudsection($id)
	{
		$rows = \app\modules\course\models\Section::find()->where(['section_batch_id' => $id, 'is_status' => 0])->all();
	 
		echo "<option value=''>" .Yii::t('app', '--- Select Section ---'). "</option>";
	 
		if(count($rows) > 0){
		    foreach($rows as $row){
		        echo "<option value='$row->section_id'>$row->section_name</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}

	public function actionAcadbatch($id){

		$rows = \app\modules\course\models\Batches::find()->where(['batch_course_id' => $id, 'is_status' => 0])->orderBy(['(batch_name)' => SORT_DESC])->all();
	 
		echo "<option value=''>".Yii::t('academics', ' --- Select Batch --- ')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->batch_id'>$row->batch_name</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}

    	public function actionAcadsem($id){

		$rows = \app\modules\academics\models\SemesterDefined::find()->where(['sem_batch_master_id' => $id])->andWhere(['is_status' => 0])->all();
	 
		echo "<option value=''>".Yii::t('academics', ' --- Semester --- ')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->id'>$row->id,$row->semester</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}

	// get academics section based on batch selection -------------------

	public function actionAcadsection($id){

		$rows = \app\modules\course\models\Section::find()->where(['section_batch_id' => $id, 'is_status' => 0])->all();
	 
		echo "<option value=''>".Yii::t('academics', '--- Select Section ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->section_id'>$row->section_name</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}
// get academics batch/semseter/section/house based on batch selection -------------------
    	public function actionAcadbatchsemhouse($id){

	//	$rows = \app\modules\academics\models\SemesterDefined::find()->where(['sem_course_master_id' => $id])->andWhere(['is_status' => 0])->andWhere(['is_active' => 0])->all();
	$rows = \app\modules\academics\models\SemesterDefined::find()->where(['sem_course_master_id' => $id])->andWhere(['is_status' => 0])->all();
	 
		echo "<option value=''>".Yii::t('academics', ' --- Select (Batch/Semester) --- ')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		    	$batch_row_id=$row->sem_batch_master_id;
		    	$sem_string=$row->semester;
		    	if($sem_string=='1')
		    	{
		    		$sem_string_echo="[1st Sem]";
		    	}
		    	if($sem_string=='2')
		    	{
		    		$sem_string_echo="[2nd Sem]";
		    	}
		    	if($sem_string=='3')
		    	{
		    		$sem_string_echo="[3rd Sem]";
		    	}
		    	if($sem_string=='4')
		    	{
		    		$sem_string_echo="[4th Sem]";
		    	}
		    	if($sem_string=='5')
		    	{
		    		$sem_string_echo="[5th Sem]";
		    	}
		    	if($sem_string=='6')
		    	{
		    		$sem_string_echo="[6th Sem]";
		    	}
		    	if($sem_string=='7')
		    	{
		    		$sem_string_echo="[7th Sem]";
		    	}
		    	if($sem_string=='8')
		    	{
		    		$sem_string_echo="[8th Sem]";
		    	}
		$rows1 = \app\modules\course\models\Batches::find()->where(['batch_id' => $batch_row_id])->andWhere(['is_status' => 0])->all();
		if (count($rows1)>0){
		foreach($rows1 as $row1){
			$batch_name=$row1->batch_name;

		}
		}
		        echo "<option value='$row->sem_section_house_type,$row->id,$row->sem_batch_master_id,$row->semester'>$batch_name $sem_string_echo</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}


    	// get section/house based on batch and semester selection -------------------
    public function actionAxcadsectionhouse($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		if ($con[0]=='S')
		{
		$rows = \app\modules\course\models\Section::find()->select('section_id')->distinct()->andWhere(['section_batch_id'=>$con[2]])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select Section ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$id,$row->section_id'>".\app\modules\course\models\SectionDefined::findOne($row->section_id)->section_name."</option>";
		    }
		}
		else{
		    echo "";
		}
		}

		if ($con[0]=='H')
		{
		$rows = \app\modules\academics\models\TimetablemasterOne::find()->andWhere(['tt_section_house_type'=>$con[0], 'tt_batch_id'=>$con[2]])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select House ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$id,$row->tt_section_house_id'>".\app\modules\academics\models\HouseDefined::findOne($row->tt_section_house_id)->section_name."</option>";
		    }
		}
		else{
		    echo "";
		}
		}
		
	 
 
    	}
	public function actionAcadsectionhouse($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		if ($con[0]=='S')
		{
		$rows = \app\modules\academics\models\TimetablemasterOne::find()->select('tt_section_house_id')->distinct()->andWhere(['tt_section_house_type'=>$con[0], 'tt_batch_id'=>$con[2]])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select Section ---')."</option>";
	   
		if(count($rows)>0){
		    
		    foreach($rows as $row){
		        echo "<option value='$id,$row->tt_section_house_id'>".\app\modules\course\models\SectionDefined::findOne($row->tt_section_house_id)->section_name."</option>";
		    }
		}
		else{
		    echo "";
		}
		}

		if ($con[0]=='H')
		{
		$rows = \app\modules\academics\models\TimetablemasterOne::find()->andWhere(['tt_section_house_type'=>$con[0], 'tt_batch_id'=>$con[2]])->all();
		echo "<option value=''>".Yii::t('academics', '--- Select House ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$id,$row->tt_section_house_id'>".\app\modules\academics\models\HouseDefined::findOne($row->tt_section_house_id)->section_name."</option>";
		    }
		}
		else{
		    echo "";
		}
		}
		
	 
 
    	}

//GET RELATED SUBJECTS

    	public function actionAcadsectionhousebatchsubjects($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		
		$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0], 'is_status' => 0])->all();



		echo "<option value=''>".Yii::t('academics', '--- Select Subject ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		    	$rowsc = \app\modules\course\models\Subjects::find()->where(['subject_id' => $row->shst_subject_id,'is_status' => 0])->all();
if(count($rowsc)>0){
foreach($rowsc as $rowcd){
	echo "<option value='$rowcd->subject_id'>$rowcd->subject_name</option>";
}

}

		        
		    }
		}
		else{
		    echo "";
		}
		

		
 
    	}

###
public function actionAcadsubjectname($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		if ($con[5]=='A'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0], 'is_status' => 0])->all();

		}
		if ($con[5]=='T'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0],'subjects.subject_type'=>'T', 'subjects.is_status' => 0, 'section_house_subject_teacher.is_status' => 0])->all();
			
		}
		if ($con[5]=='L'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0],'subjects.subject_type'=>'L', 'subjects.is_status' => 0, 'section_house_subject_teacher.is_status' => 0])->all();
			
		}
		if ($con[5]=='H'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0],'subjects.subject_type'=>'H', 'subjects.is_status' => 0, 'section_house_subject_teacher.is_status' => 0])->all();
			
		}
		if ($con[5]=='M'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0],'subjects.subject_type'=>'M', 'subjects.is_status' => 0, 'section_house_subject_teacher.is_status' => 0])->all();
			
		}
		if ($con[5]=='V'){
			$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0],'subjects.subject_type'=>'V', 'subjects.is_status' => 0, 'section_house_subject_teacher.is_status' => 0])->all();
			
		}
		



		echo "<option value=''>".Yii::t('academics', '--- Select Subject ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		    	$rowsc = \app\modules\course\models\Subjects::find()->where(['subject_id' => $row->shst_subject_id,'is_status' => 0])->all();
if(count($rowsc)>0){
foreach($rowsc as $rowcd){
	echo "<option value='$rowcd->subject_id'>$rowcd->subject_name</option>";
}

}

		        
		    }
		}
		else{
		    echo "";
		}
		

		
 
    	}

    	###

    	public function actionAcadsectionhousebatchsubjecttypes($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		
		$rows = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('student_group')->distinct()->where(['shst_section_house_id' => $con[4],'shst_batch_id'=>$con[2],'shst_semester'=>$con[3],'shst_section_house_type'=>$con[0], 'is_status' => 0])->all();



		echo "<option value=''>".Yii::t('academics', '--- Select Subject ---')."</option>";
	 
		if(count($rows)>0){
		    
		    	echo "<option value='$id,T'>Theory Subjects</option>";
		    	echo "<option value='$id,L'>Practical Subjects</option>";
		    	echo "<option value='$id,H'>Honors Subject</option>";
		    	echo "<option value='$id,M'>Minor Subject</option>";
		    	echo "<option value='$id,V'>Value Added Subjects</option>";
		    	echo "<option value='$id,A'>All Subjects</option>";
		    
		   
		}
		else{
		    echo "";
		}
		

		
 
    	}

    	// get academics section based on batch selection -------------------

	public function actionAcadcoursesemester($id){

		$rows = \app\modules\academics\models\CourseSemester::find()->where(['course_id' => $id])->all();
	 
		echo "<option value=''>".Yii::t('academics', '--- Semester ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->sem_int'>$row->sem_name</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}


public function actionAcadsubjecttype($id){
$rows = \app\modules\course\models\Subjects::find()->where(['subject_id' => $id, 'is_status' => 0])->all();
if(count($rows)>0){
		    foreach($rows as $row){
		    	if($row->subject_type=='T'){echo "<option value='ALL'>ALL</option>";}
		    	else if($row->subject_type=='V'){echo "<option value='SPL'>Value Added</option>";}
		    	else if($row->subject_type=='H'){echo "<option value='HON'>Honors</option>";}
		    	else if($row->subject_type=='L'){echo "<option value=''>-- Select --</option>";
		    echo "<option value='GR1'>Group-1</option>";
		echo "<option value='GR2'>Group-2</option>";
	echo "<option value='ALL'>ALL</option>";}
		        
		    }
		}
		else{
		    echo "";
		}

}




    public function actionAcadsubjectteacher($id){

		$rows = \app\modules\academics\models\Subjectteacher::find()->where(['subjectteacher_subject_id' => $id, 'is_status' => 0])->all();
	 
		echo "<option value=''>".Yii::t('academics', '--- Select Teacher ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){

		    	$xrows = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' => $row->subjectteacher_employee_id, 'is_status' => 0])->all();
		    	foreach($xrows as $xxrow){

		    		$yrows = \app\modules\employee\models\EmpInfo::find()->where(['emp_info_id' => $xxrow->emp_master_emp_info_id])->all();
				foreach($yrows as $yyrow){
		    		echo "<option value='$row->subjectteacher_employee_id'>$yyrow->emp_first_name $yyrow->emp_middle_name $yyrow->emp_last_name</option>";
		    	}
		    	}

		        
		    }
		}
		else{
		    echo "";
		}
 
    	}


    	public function actionAcadsubjectco($id){

		$rows = \app\modules\academics\models\Courseoutcome::find()->where(['co_subject_id' => $id])->all();
	 
		echo "<option value=''>".Yii::t('academics', '---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->cotype'>$row->cotype</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}


    	public function actionAcadsubjectbooks($id){

		$rows = \app\modules\academics\models\FacultyBooks::find()->where(['subject_id' => $id, 'is_status' => 0])->all();
	 
		echo "<option value=''>".Yii::t('academics', '-- Select Book --')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		        echo "<option value='$row->book_id'>$row->book_name</option>";
		    }
		}
		else{
		    echo "";
		}
 
    	}


public function actionLessonplanfecth($id){
		
		$con=explode('-',$id);


		//$semester_id=$content[2];
		//$master_type=$content[3];
		if ($con[0]!='' AND  $con[7]!='')
		{
		$rows = \app\modules\academics\models\Subjectteacher::find()->where(['subjectteacher_subject_id' => $con[7], 'subjectteacher_employee_id' => $con[0], 'is_status' => 0])->all();

		if(count($rows)>0){

		foreach($rows as $row_new){
		if($row_new->lessonplan_exempted=='1'){echo "<option value='0'>Lessonplan and Topic selection was Exempted for this subject. You can enter attendance.</option><option value='-1'>".Yii::t('academics', '--- All student absent ---')."</option><option value='-2'>".Yii::t('academics', '--- Internal Examination ---')."</option><option value='-2'>".Yii::t('academics', '--- Semester Examination ---')."</option><option value='-3'>".Yii::t('academics', '--- Attending Invited Guest Lecture ---')."</option><option value='-4'>".Yii::t('academics', '--- Participating in Events ---')."</option>";
		     $hyp="0";}
		else if($row_new->lessonplan_exempted=='0'){echo "<option value=''>".Yii::t('academics', '--- Select Topic ---')."</option>
		<option value='-1'>".Yii::t('academics', '--- All student absent ---')."</option><option value='-2'>".Yii::t('academics', '--- Internal Examination ---')."</option><option value='-2'>".Yii::t('academics', '--- Semester Examination ---')."</option><option value='-3'>".Yii::t('academics', '--- Attending Invited Guest Lecture ---')."</option><option value='-4'>".Yii::t('academics', '--- Participating in Events ---')."</option>";
		     $hyp="1";}
		   }

			
if ($hyp=="1"){
		    foreach($rows as $row){
		$rowsx = \app\modules\academics\models\Lessonplan::find()->where(['title' =>$row->subjectteacher_id])->all();
		   }
		   if(count($rowsx)>0){
		    foreach($rowsx as $xrow){
		    	$rowsxyz = \app\modules\academics\models\Lessonplans::find()->where(['lessonplan_id' =>$xrow->id,'lplan_status'=>0])->all();
		    	$var= count($rowsxyz);
		    	if($var>0)
		    	{
		    		foreach($rowsxyz as $myrow){
		    			$yes="0";
		    			$whethertaughtthetopic = \app\modules\academics\models\StudentAttendance::find()->where(['student_attendance_lessonplan_id' =>$myrow->id, 'shst_master_id'=>$con[1], 'shst_teacher_user_id'=>\Yii::$app->user->identity->id])->all();
		    			$yes=count($whethertaughtthetopic);
		    			if ($yes=='0'){echo "<option value='$myrow->id'>$myrow->item_name</option>";}
		    			if ($yes>'0'){echo "<option value='' style='color: #cccccc'>$myrow->item_name</option>";}
		    	
		    		}
		    	}
		    

		    }
		}
	}
//////////////////////////////
		}
		else{
		    echo "";
		}
		}

		 
    	}

//student fetch
public function actionStudentfecth($id){
		
		$con=explode('-',$id);
		$c="0";

		
if($con[7]!='')
{


$subjectrows = \app\modules\course\models\Subjects::find()->where(['subject_id' => $con[7], 'is_status' => 0])->all();
if (count($subjectrows)>0)
{
foreach($subjectrows as $rowsubject){

if($rowsubject->subject_type=='T'){

if ($con[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
	$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:20px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}


}
}	
}
}
}
if ($con[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}


}
//lab

if($rowsubject->subject_type=='L'){

if ($con[5]=='S' AND $con[8]=='GR1'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'grop'=>1, 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

if ($con[5]=='S' AND $con[8]=='GR2'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'grop'=>2, 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

if ($con[5]=='S' AND $con[8]=='ALL'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

if ($con[5]=='H' AND $con[8]=='GR1'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'grop'=>'1', 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

if ($con[5]=='H' AND $con[8]=='GR2'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'grop'=>'2', 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

if ($con[5]=='H' AND $con[8]=='ALL'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}

}
//HONORS
if($rowsubject->subject_type=='H'){

if ($con[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'honors'=>'Y', 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}
if ($con[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'honors'=>'Y', 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}


}

//VC
if($rowsubject->subject_type=='V'){

if ($con[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'stu_master_section_id'=>$con[6], 'vcourse1'=>$con[7], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}
if ($con[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->joinWith('stuMasterStuInfo')->where(['stu_master_course_id' => $con[2], 'stu_master_batch_id' => $con[3], 'student_master_house_id'=>$con[6], 'vcourse1'=>$con[7], 'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_master.att_serial' => SORT_ASC])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

	$studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
foreach ($studentinforows as $keystudent) {
$c++;
	if ($c == '1'){
echo"
<tr><th style=\"width:60px\"><i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>&nbsp;P&nbsp;<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>&nbsp;A</i></th><th style=\"width:50px\">Sl. No</th><th style=\"width:120px\">Regd.&nbsp;Number</th><th style=\"width:400px\">Student Name</th></tr>
<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
if ($c > '1'){
echo"<tr><td><div class=\"form-group field-student_attendance_student_id\"><label><input type='checkbox' class='cbx-loading' name='StudentAttendance[student_attendance_student_id][]' id='$keystudent->stu_info_id' value='$thesearethestudents->stu_master_id' data-krajee-checkboxX=\"checkboxX_cd0872c9\"/></label>
</div>
</td><td style=\"width:50px\">$thesearethestudents->att_serial</td><td style=\"width:120px\">$keystudent->stu_unique_id</td><td style=\"width:400px\">$keystudent->stu_first_name $keystudent->stu_middle_name $keystudent->stu_last_name</td></tr>";}
}
}	
}
}
}


}

//
}
}
else{echo "";}
}



 
 
    	}


//THE TIMETABLE


    	public function actionThetimetable($id){
		
		echo "hi hello";
		
 
    	}
    	
    	public function actionExamdetails($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		
		$rows = \app\modules\academics\models\Examination::find()->joinWith('allotmentDetails')->where(['section_house_subject_teacher.shst_batch_id'=>$con[2],'section_house_subject_teacher.shst_semester'=>$con[3],'section_house_subject_teacher.shst_section_house_type'=>$con[0]])->groupBy(['shst_subject_id','subjectexam_exam_id'])->all();



		echo "<option value=''>".Yii::t('academics', '--- Select Examination ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		    
	echo "<option value='".$row->subjectexam_exam_id.",".$row->allotmentDetails->shst_subject_id.",".$con[2].",".$con[3].",".$con[0]."'>".$row->subjectDetails->subject_name." (".$row->examfromExamdefined->exam_name.")</option>";




		        
		    }
		}
		else{
		    echo "";
		}
		

		
 
    	}
    	
    		public function actionExamstudentdetails($id){
		
		$con=explode(',',$id);
		//$semester_id=$content[2];
		//$master_type=$content[3];
		
		$rows = \app\modules\academics\models\StudentMarks::find()->joinWith('stuInfos')->where(['student_marks_subjectexam_exam_id'=>$con[0],'student_marks_shst_subject_id'=>$con[1],'student_marks_shst_batch_id'=>$con[2],'student_marks_shst_semester'=>$con[3],'student_marks_shst_section_house_type'=>$con[4]])->all();



		echo "<option value=''>".Yii::t('academics', '--- Select Student(s) ---')."</option>";
	 
		if(count($rows)>0){
		    foreach($rows as $row){
		    
		echo "<option value='".$row->student_marks_id."'>".$row->stuInfos->stu_first_name." ".$row->stuInfos->stu_middle_name." ".$row->stuInfos->stu_last_name." (".$row->stuInfos->stu_unique_id.")</option>";




		        
		    }
		}
		else{
		    echo "";
		}
		

		
 
    	}
}