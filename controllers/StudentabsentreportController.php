<?php
namespace app\modules\academics\controllers;

use yii\web\Controller;
use Yii;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;

class StudentabsentreportController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
    
  public function actionTotal()
{
    $student_data = $selected_list = [];
    $attendanceData = [];

    $model = new StuMasterspecialforattendancereport();
    $info = new StuInfo();

    if ($model->load(Yii::$app->request->post())) {

        // ✅ AJAX validation
        if (Yii::$app->request->isAjax) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ActiveForm::validateMultiple([$model, $info]);
        }

        $selected_list = $_POST['s_info'] ?? [];

        // ✅ Validate Dates
        if (empty($model->student_attendance_date_from) || empty($model->student_attendance_date_to)) {
            Yii::$app->session->setFlash('studerror', "Select From & To Date.");
            return $this->redirect(['stuinforeport']);
        }

        $fromDate = date('Y-m-d', strtotime($model->student_attendance_date_from));
        $toDate   = date('Y-m-d', strtotime($model->student_attendance_date_to));

        // ✅ Validate Batch
        if (empty($model->report_batch_id)) {
            Yii::$app->session->setFlash('studerror', "Select Course and Batch.");
            return $this->redirect(['stuinforeport']);
        }

        $thebatch = explode(',', $model->report_batch_id);
        $batchId = $thebatch[2];

        // =========================
        // ✅ STEP 1: GET STUDENTS
        // =========================
        $student_data = (new \yii\db\Query())
            ->select(['stu.*', 's_info.*'])
            ->from('stu_master stu')
            ->innerJoin('stu_info s_info', 's_info.stu_info_id = stu.stu_master_stu_info_id')
            ->where(['stu.is_status' => 0])
            ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id])
            ->andFilterWhere(['stu.stu_master_batch_id' => $batchId])
            ->andWhere(['<>', 's_info.stu_thumb', '0']) // only students with thumb
            ->all();

        if (empty($student_data)) {
            Yii::$app->session->setFlash('studerror', "No students found.");
            return $this->redirect(['stuinforeport']);
        }

        // =========================
        // ✅ STEP 2: GET BIOMETRIC ATTENDANCE
        // =========================
        $thumbIds = array_column($student_data, 'stu_thumb');

        $attendance = (new \yii\db\Query())
            ->select([
                'your_thumb',
                'DATE(fp_time) as att_date',
                'MIN(fp_time) as first_in',
                'MAX(fp_time) as last_out'
            ])
            ->from('biometric')
            ->where(['in', 'your_thumb', $thumbIds])
            ->andWhere(['between', 'DATE(fp_time)', $fromDate, $toDate])
            ->groupBy(['your_thumb', 'DATE(fp_time)'])
            ->all();

        // =========================
        // ✅ STEP 3: MAP thumb → student
        // =========================
        $thumbMap = [];
        foreach ($student_data as $stu) {
            $thumbMap[$stu['stu_thumb']] = $stu['stu_master_user_id'];
        }

        foreach ($attendance as $att) {
            if (isset($thumbMap[$att['your_thumb']])) {
                $uid = $thumbMap[$att['your_thumb']];

                $attendanceData[$uid][$att['att_date']] = [
                    'in' => $att['first_in'],
                    'out' => $att['last_out'],
                ];
            }
        }

        // =========================
        // ✅ RENDER REPORT
        // =========================
        return $this->render('stu_info_report_total', [
            'student_data' => $student_data,
            'attendanceData' => $attendanceData,
            'fromdate' => $fromDate,
            'todate' => $toDate,
        ]);
    }

    // =========================
    // DEFAULT VIEW
    // =========================
    return $this->render('stu_report_view_total', [
        'model' => $model,
        'info' => $info,
        'selected_list' => $selected_list,
    ]);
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
        
        

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            

            if ($model->student_attendance_date_from==''){
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Date to Generate Report.')."</b>");
                    return $this->redirect(['stuinforeport']);
            }

            


    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0])
                ->andWhere(['<>','s_info.stu_thumb','0'])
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


            $query2 = new \yii\db\Query();

            $query2->select('shst_subject_id,student_group')->distinct()
                ->from('section_house_subject_teacher')
                ->where(['shst_course_id' => $model->stu_master_course_id])
                ->andFilterWhere(['shst_batch_id' => $thebatch[2]])
                ->andFilterWhere(['shst_section_house_type' => $thesectionhouse[0]])
                ->andFilterWhere(['shst_semester' => $thesectionhouse[3]])
                ->andFilterWhere(['shst_section_house_id' => $thesectionhouse[4]]);
            



            
            $command2=$query2->createCommand();
            


            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
           
			Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["sectionorhouseid"]',$thesectionhouse[4]);

			Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            
           
            Yii::$app->session->set('data["fromdate"]',$model->student_attendance_date_from);
          

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuinforeport']);
    		}
    	return $this->render('stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            
            'fromdate'=>$model->student_attendance_date_from,
            
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				
				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                'fromdate' => Yii::$app->session->get('data["fromdate"]'),
                
            ));
            $fileName = "Student_absent_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                'fromdate' => Yii::$app->session->get('data["fromdate"]'),
                
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Student Absent Report','Student_absent_report',$html);
        }


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
}
