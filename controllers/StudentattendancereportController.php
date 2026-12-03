<?php
namespace app\modules\academics\controllers;

use yii\web\Controller;
use Yii;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\SectionhousesubjectteacherSearch;
use app\modules\academics\models\SectionhousesubjectteachersubSearch;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;

class StudentattendancereportController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionStuinforeport()
    {


    	$student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
        $thebatch=explode(',',$model->report_batch_id);
        $thesectionhouse=explode(',',$model->report_section_id);
        $thetheoryorlab=explode(',',$model->theoryorlab);
        
        
        if ($model->subjectname==''){$model->subjectname="0";}

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            if ($thetheoryorlab[5] == ''){
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Type of Subjects.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }

            if ($model->student_attendance_date_from=='' or $model->student_attendance_date_to==''){
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select From and To date.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }

            


    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0,'stu.stu_master_stu_status_id' => 0])
                ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id]);
             if ($model->report_batch_id<>''){
            $query1->andFilterWhere(['stu.stu_master_batch_id' => $thebatch[2]]);
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }

            if(empty($model->report_section_id))
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }
            else
            {   
            if ($thesectionhouse[0]=='S'){
            $query1->andFilterWhere(['stu.stu_master_section_id' => $thesectionhouse[4]]);
            }
            if ($thesectionhouse[0]=='H'){
            $query1->andFilterWhere(['stu.student_master_house_id' => $thesectionhouse[4]]);
            }
            }  

            if ($thetheoryorlab[5] == 'H'){
                $query1->andFilterWhere(['stu.honors' => 'Y']);
            }
            if ($thetheoryorlab[5] == 'M'){
                $query1->andFilterWhere(['stu.minor' => 'Y']);
            }


    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            $query2 = new \yii\db\Query();

            $query2->select('shst_subject_id,student_group')->distinct()
                ->from('section_house_subject_teacher')
                ->where(['shst_course_id' => $model->stu_master_course_id])
                ->andFilterWhere(['shst_batch_id' => $thebatch[2]])
                ->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])
                ->andFilterWhere(['shst_semester' => $thesectionhouse[3]])
                ->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]]);
            if ($thetheoryorlab[5] == 'T'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'T']);
            }
            if ($thetheoryorlab[5] == 'L'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'L']);
            }
            if ($thetheoryorlab[5] == 'H'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'H']);
            }
            if ($thetheoryorlab[5] == 'M'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'M']);
            }
            if ($thetheoryorlab[5] == 'V'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'V']);
            }



            if ($model->subjectname!='0'){$query2->andFilterWhere(['subjects.subject_id' => $model->subjectname]);}


            $command2=$query2->createCommand();
            $subject_data=$command2->queryAll();


            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
            Yii::$app->session->set('data["subData"]',$subject_data);

			Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["sectionorhouseid"]',$thesectionhouse[4]);

			Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            Yii::$app->session->set('data["subjecttype"]',$thetheoryorlab[5]);

            Yii::$app->session->set('data["subjectname"]',$model->subjectname);

            Yii::$app->session->set('data["fromdate"]',$model->student_attendance_date_from);
            Yii::$app->session->set('data["todate"]',$model->student_attendance_date_to);

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuinforeport']);
    		}
    	
            if($model->filtering_choice<>'')

            {
                if($model->filter1=='' or $model->filter1<='0' or $model->filter1>'100')
                {
                  \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Attendance filtering requires desired value between 1 - 100')."</b>");
                    return $this->redirect(['stuinforeport']);  
                }
                else
                {
                  if($model->filter1>'0' AND $model->filter1<='100')
                  {
                  $firstvalue=$model->filter1; 
                  $secondvalue='0';
#

if($model->filtering_choice=='GreaterLess')
              {
                if($model->filter2=='' or $model->filter2<='0' or $model->filter2>'100')
                {
                  \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Attendance filtering requires desired value between 1 - 100')."</b>");
                    return $this->redirect(['stuinforeport']);  
                }
                else
                {
                  if($model->filter2>'0' AND $model->filter2<='100' AND $model->filter2>$model->filter1)
                  {
                    $secondvalue=$model->filter2;
                  }  
                  else
                    {
                        \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Value2 must be greater than Value1.')."</b>");
                    return $this->redirect(['stuinforeport']);  
                    }
                }
              }  

#

################??

return $this->render('stu_attendance_filter_report',[
            'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'subject_data'=>$subject_data,
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$thetheoryorlab[5],
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
            'filterchoice'=>$model->filtering_choice,
            'value1'=>$firstvalue,
            'value2'=>$secondvalue,
        ]);

################??              
                  }  
                  else
                    {
                        \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Attendance filtering requires desired value between 1 - 100')."</b>");
                    return $this->redirect(['stuinforeport']);  
                    }
                }


              
                exit;
            }

        return $this->render('stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'subject_data'=>$subject_data,
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$thetheoryorlab[5],
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				'subject_data' => Yii::$app->session->get('data["subData"]'),

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				'subjecttype' => Yii::$app->session->get('data["subjecttype"]'),
                'subjectname' => Yii::$app->session->get('data["subjectname"]'),
                'fromdate' => Yii::$app->session->get('data["fromdate"]'),
                'todate' => Yii::$app->session->get('data["todate"]'),
            ));
            $fileName = "Student_attendance_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				'subject_data' => Yii::$app->session->get('data["subData"]'),

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				'subjecttype' => Yii::$app->session->get('data["subjecttype"]'),
                'subjectname' => Yii::$app->session->get('data["subjectname"]'),
                'fromdate' => Yii::$app->session->get('data["fromdate"]'),
                'todate' => Yii::$app->session->get('data["todate"]'),
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Student Attendance Report','Student_attendance_report',$html);
        }


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
     public function actionStuabsentreport()
    {


    	$student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
       if($model->filtering_choice=='')

            {
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Please Choose a Filter.')."</b>");
                    return $this->redirect(['stuabsentreport']);  
            }
        else
        {
            
        $thebatch=explode(',',$model->report_batch_id);
        $thesectionhouse=explode(',',$model->report_section_id);
        $thetheoryorlab=explode(',',$model->theoryorlab);
        $selected_list = $_POST['s_info']; 
            
           
          
            
          if(($model->filtering_choice=='Days' or $model->filtering_choice=='Classes') AND ($model->filter1<>'' AND $model->filter1>'0' AND $model->filter1<='180'))  
          {
              if($model->filtering_choice=='Days')
              {
                  $model->student_attendance_date_to=date("d-m-Y");
                  $minusdays = new \DateTime($model->student_attendance_date_to);
                  if($model->filter1=='1')
                  {
                   $minusdays->modify("-".$model->filter1." day");   
                  }
                  else
                  {
                  $minusdays->modify("-".$model->filter1." days");     
                  }
                  $model->student_attendance_date_from= $minusdays->format("d-m-Y");

                ###
                 $absentdataProvider = \app\modules\academics\models\StudentAttendance::find()->select('student_attendance_master_id')->distinct()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_present_absent'=>1])->all();
           $counter="0"; 
           foreach ($absentdataProvider as $abs)
           {
               $ispresent=\app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_master_id'=>$abs->student_attendance_master_id])->andWhere(['student_attendance_present_absent'=>0])->count();
               
               if($ispresent==0)
               {
                $student_data[$counter++]=$abs->student_attendance_master_id;
               }
               
             
               
           }
           
           if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuabsentreport']);
    		}
           
           return $this->render('stu_absent_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'semester'=>$thesectionhouse[3],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$thetheoryorlab[5],
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
    	]);
            exit;
              }
              
               if($model->filtering_choice=='Classes')
              {
                 if ($model->subjectname=='')
                 {
                   \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Choose a Subject!!')."</b>");
    				return $this->redirect(['stuabsentreport']);
    				exit;
                 }
                  $maxdate = \app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $model->stu_master_course_id])->andWhere(['shst_batch_id' => $thebatch[2]])->andWhere(['shst_section_house_type' => $thesectionhouse[0]])->andWhere(['shst_section_house_id' => $thesectionhouse[4]])->andWhere(['shst_semester'=>$thesectionhouse[3]])->andWhere(['shst_subject_type' => $thetheoryorlab[5]])->andWhere(['shst_subject_id' => $model->subjectname])->orderBy('student_attendance_date DESC')->limit(1)->one();
                  
                  $model->student_attendance_date_to=Yii::$app->formatter->asDate($maxdate->student_attendance_date, 'dd-MM-yyyy');
                  
                  
                  $alldates = \app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date')->distinct()->andWhere(['shst_course_id' => $model->stu_master_course_id])->andWhere(['shst_batch_id' => $thebatch[2]])->andWhere(['shst_section_house_type' => $thesectionhouse[0]])->andWhere(['shst_section_house_id' => $thesectionhouse[4]])->andWhere(['shst_semester'=>$thesectionhouse[3]])->andWhere(['shst_subject_type' => $thetheoryorlab[5]])->andWhere(['shst_subject_id' => $model->subjectname])->orderBy('student_attendance_date DESC')->all();
                  $x=0;
                  foreach($alldates as $asad)
                  {
                   $x++;
                   if($x==$model->filter1)
                   {
                    $model->student_attendance_date_from=Yii::$app->formatter->asDate($asad->student_attendance_date, 'dd-MM-yyyy');   
                   }
                  }
                 
                  if($model->student_attendance_date_from=='')
                  {
                   $mindate = \app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $model->stu_master_course_id])->andWhere(['shst_batch_id' => $thebatch[2]])->andWhere(['shst_section_house_type' => $thesectionhouse[0]])->andWhere(['shst_section_house_id' => $thesectionhouse[4]])->andWhere(['shst_semester'=>$thesectionhouse[3]])->andWhere(['shst_subject_type' => $thetheoryorlab[5]])->andWhere(['shst_subject_id' => $model->subjectname])->orderBy('student_attendance_date ASC')->limit(1)->one();
                  
                  $model->student_attendance_date_from=Yii::$app->formatter->asDate($mindate->student_attendance_date, 'dd-MM-yyyy');   
                  }
                  
                  
                 $absentdataProvider = \app\modules\academics\models\StudentAttendance::find()->select('student_attendance_master_id')->distinct()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_present_absent'=>1])->all();
           $counter="0"; 
           foreach ($absentdataProvider as $abs)
           {
               $ispresent=\app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_master_id'=>$abs->student_attendance_master_id])->andWhere(['student_attendance_present_absent'=>0])->count();
               
               if($ispresent==0)
               {
                $student_data[$counter++]=$abs->student_attendance_master_id;
               }
               
             
               
           }
           
           if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuabsentreport']);
    		}
           
           return $this->render('stu_absent_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'semester'=>$thesectionhouse[3],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$thetheoryorlab[5],
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
    	]);
            exit;
              }
              
              
              
            
          }
          if($model->filtering_choice=='DateFilter' AND ($model->student_attendance_date_from<>'' AND $model->student_attendance_date_to<>''))
          {
            
            $absentdataProvider = \app\modules\academics\models\StudentAttendance::find()->select('student_attendance_master_id')->distinct()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_present_absent'=>1])->all();
           $counter="0";
           foreach ($absentdataProvider as $abs)
           {
               $ispresent=\app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $model->stu_master_course_id])->andFilterWhere(['shst_batch_id' => $thebatch[2]])->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]])->andFilterWhere(['shst_semester'=>$thesectionhouse[3]])->andFilterWhere(['shst_subject_type' => $thetheoryorlab[5]])->andFilterWhere(['shst_subject_id' => $model->subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_from, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($model->student_attendance_date_to, 'yyyy-MM-dd')])->andWhere(['student_attendance_master_id'=>$abs->student_attendance_master_id])->andWhere(['student_attendance_present_absent'=>0])->count();
               
               if($ispresent==0)
               {
                $student_data[$counter++]=$abs->student_attendance_master_id;
               }
               
             
               
           }
           
           if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuabsentreport']);
    		}
           
           return $this->render('stu_absent_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'semester'=>$thesectionhouse[3],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$thetheoryorlab[5],
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
    	]);
            exit;
          }
        }
        
        }


    	return $this->render('stu_report_absent',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    
    public function actionSubject()
    {
    	$searchModel = new SectionhousesubjectteachersubSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if(Yii::$app->user->can('/academics/studentattendancereport/subjectall'))
        {
            
        }
        else
        {
        $dataProvider->query->andWhere(['section_house_subject_teacher.shst_teacher_id' => Yii::$app->getid->getId()]);    
        }
        
        $model = new Sectionhousesubjectteacher();
        return $this->render('subject', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    
    public function actionView($id)
    {
    
    if($id<>'' AND $id<>'0')
    {
     return $this->render('view', [
            'id' => $id,
        ]);   
    }
    else
    return $this->redirect(['subject']);
    }
    #######################
    
    
    
     public function actionStuinforeportnew()
    {


    	$student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
        $thebatch=explode(',',$model->report_batch_id);
        $thesectionhouse=explode(',',$model->report_section_id);
        
        $selected_list = $_POST['s_info'];

            if ($model->student_attendance_date_from=='' or $model->student_attendance_date_to=='' or strtotime($model->student_attendance_date_from) > strtotime($model->student_attendance_date_to)){
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select From and To date.')."</b>");
                    return $this->redirect(['stuinforeportnew']);
            }

            


    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0,'stu.stu_master_stu_status_id' => 0])
                ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id]);
             if ($model->report_batch_id<>''){
            $query1->andFilterWhere(['stu.stu_master_batch_id' => $thebatch[2]]);
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }

            if(empty($model->report_section_id))
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }
            else
            {   
            if ($thesectionhouse[0]=='S'){
            $query1->andFilterWhere(['stu.stu_master_section_id' => $thesectionhouse[4]]);
            }
            if ($thesectionhouse[0]=='H'){
            $query1->andFilterWhere(['stu.student_master_house_id' => $thesectionhouse[4]]);
            }
            }  

           

    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
            Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["sectionorhouseid"]',$thesectionhouse[4]);

			Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
           
            Yii::$app->session->set('data["fromdate"]',$model->student_attendance_date_from);
            Yii::$app->session->set('data["todate"]',$model->student_attendance_date_to);

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuinforeportnew']);
    		}
    	 return $this->render('stu_info_report_new',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'subject_data'=>isset($subject_data)?$subject_data:'',
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>isset($thetheoryorlab[5])?$thetheoryorlab[5]:'',
            'subjectname'=>$model->subjectname,
            'fromdate'=>$model->student_attendance_date_from,
            'todate'=>$model->student_attendance_date_to,
    	]);

    	} 
    	
    	else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel_new', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),
				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				'fromdate' => Yii::$app->session->get('data["fromdate"]'),
                'todate' => Yii::$app->session->get('data["todate"]'),
            ));
            $fileName = "Student_attendance_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } 


    	return $this->render('stu_report_view_new',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    
  public function actionStuinforeportbatch()
{
    $student_data = $selected_list = [];
    $model = new StuMasterspecialforattendancereport();
    $info  = new StuInfo();

    if ($model->load(Yii::$app->request->post())) {

        $thebatch = explode(',', $model->report_batch_id);
        $selected_list = Yii::$app->request->post('s_info', []);

        // -------------------------------
        // DATE VALIDATION
        // -------------------------------
        if (
            $model->student_attendance_date_from == '' ||
            $model->student_attendance_date_to == '' ||
            strtotime($model->student_attendance_date_from) >
            strtotime($model->student_attendance_date_to)
        ) {
            Yii::$app->session->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>Select From and To date.</b>"
            );
            return $this->redirect(['stuinforeportbatch']);
        }

        // -------------------------------
        // COURSE & BATCH VALIDATION
        // -------------------------------
        if (empty($model->stu_master_course_id) || empty($model->report_batch_id)) {
            Yii::$app->session->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>Select Course and Batch.</b>"
            );
            return $this->redirect(['stuinforeportbatch']);
        }

        // -------------------------------
        // SAFE BATCH CHECK
        // -------------------------------
        if (!isset($thebatch[2])) {
            Yii::$app->session->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>Invalid Batch Selection.</b>"
            );
            return $this->redirect(['stuinforeportbatch']);
        }

        // -------------------------------
        // QUERY (SECTION REMOVED)
        // -------------------------------
        $query = (new \yii\db\Query())
            ->select('*')
            ->from('stu_master stu')
            ->innerJoin(
                'stu_info s_info',
                's_info.stu_info_id = stu.stu_master_stu_info_id'
            )
            ->where([
                'stu.is_status' => 0,
                'stu.stu_master_stu_status_id' => 0,
                'stu.stu_master_course_id' => $model->stu_master_course_id,
                'stu.stu_master_batch_id'  => $thebatch[2],
            ]);

        $student_data = $query->all();

        if (empty($student_data)) {
            Yii::$app->session->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>No Record Found For This Criteria.</b>"
            );
            return $this->redirect(['stuinforeportbatch']);
        }

        // -------------------------------
        // SESSION (UNCHANGED STYLE)
        // -------------------------------
        Yii::$app->session->set('data["stuData"]', $student_data);
        Yii::$app->session->set('data["selection"]', $selected_list);
        Yii::$app->session->set('data["batch"]', $thebatch[2]);
        Yii::$app->session->set('data["course"]', $model->stu_master_course_id);
        Yii::$app->session->set('data["fromdate"]', $model->student_attendance_date_from);
        Yii::$app->session->set('data["todate"]', $model->student_attendance_date_to);

        // -------------------------------
        // RENDER (CHANGED VIEW)
        // -------------------------------
        return $this->render('stu_info_report_batch', [
            'student_data' => $student_data,
            'selected_list'=> $selected_list,
            'batch'        => $thebatch[2],
            'course'       => $model->stu_master_course_id,
            'fromdate'     => $model->student_attendance_date_from,
            'todate'       => $model->student_attendance_date_to,
        ]);
    }

    // ===============================
    // EXCEL EXPORT (UNCHANGED)
    // ===============================
    if (Yii::$app->request->get('exportExcel')) {

        $file = $this->renderPartial('stu_info_report_excel_new', [
            'student_data' => Yii::$app->session->get('data["stuData"]'),
            'selected_list'=> Yii::$app->session->get('data["selection"]'),
            'batch'        => Yii::$app->session->get('data["batch"]'),
            'course'       => Yii::$app->session->get('data["course"]'),
            'fromdate'     => Yii::$app->session->get('data["fromdate"]'),
            'todate'       => Yii::$app->session->get('data["todate"]'),
        ]);

        $fileName = "Student_Attendance_Report_" . date('YmdHis') . ".xls";
        return Yii::$app->excel->exportExcel(
            $file,
            $fileName,
            ['mimeType' => 'application/vnd.ms-excel']
        );
    }

    // ===============================
    // INITIAL LOAD (CHANGED VIEW)
    // ===============================
    return $this->render('stu_report_view_batch', [
        'model' => $model,
        'info'  => $info,
        'selected_list' => $selected_list,
    ]);
}



}



