<?php
/*****************************************************************************************
 * EduSec  Open Source Edition is a School / College management system developed by
 * RUDRA SOFTECH. Copyright (C) 2010-2015 RUDRA SOFTECH.

 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.

 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.

 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see http://www.gnu.org/licenses.

 * You can contact RUDRA SOFTECH, 1st floor Geeta Ceramics,
 * Opp. Thakkarnagar BRTS station, Ahmedbad - 382350, India or
 * at email address info@rudrasoftech.com.
 *
 * The interactive user interfaces in modified source and object code versions
 * of this program must display Appropriate Legal Notices, as required under
 * Section 5 of the GNU Affero General Public License version 3.

 * In accordance with Section 7(b) of the GNU Affero General Public License version 3,
 * these Appropriate Legal Notices must retain the display of the "Powered by
 * RUDRA SOFTECH" logo. If the display of the logo is not reasonably feasible for
 * technical reasons, the Appropriate Legal Notices must display the words
 * "Powered by RUDRA SOFTECH".
 *****************************************************************************************/
/**
 * Student controller its content student related details
 *
 * @package EduSec.modules.report.controllers
 */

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

class StudentmarksforsendingreportController extends Controller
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
        

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            if ($model->theoryorlab == ''){
                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Type of Subjects.')."</b>");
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

            if ($model->theoryorlab == 'H'){
                $query1->andFilterWhere(['stu.honors' => 'Y']);
            }
            if ($model->theoryorlab == 'M'){
                $query1->andFilterWhere(['stu.minor' => 'Y']);
            }


    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            $query2 = new \yii\db\Query();

            $query2->select('subjectexam_id,subjectexam_exam_id,shst_subject_id,student_group')->distinct()
                ->from('examination')
                ->join('join','section_house_subject_teacher','section_house_subject_teacher.shst_id = examination.subjectexam_shst_id')
                ->where(['section_house_subject_teacher.shst_course_id' => $model->stu_master_course_id])
                ->andFilterWhere(['section_house_subject_teacher.shst_batch_id' => $thebatch[2]])
                ->andFilterWhere(['section_house_subject_teacher.shst_section_house_type' => $thesectionhouse[0]])
                ->andFilterWhere(['section_house_subject_teacher.shst_semester' => $thesectionhouse[3]])
                ->andFilterWhere(['section_house_subject_teacher.shst_section_house_id' => $thesectionhouse[4]]);
            if ($model->theoryorlab == 'T'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'T']);
            }
            if ($model->theoryorlab == 'L'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'L']);
            }
            if ($model->theoryorlab == 'H'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'H']);
            }
            if ($model->theoryorlab == 'M'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'M']);
            }
            if ($model->theoryorlab == 'V'){
                $query2->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query2->andFilterWhere(['subjects.subject_type' => 'V']);
            }

            $command2=$query2->createCommand();
            $subject_data=$command2->queryAll();


            $query3 = new \yii\db\Query();

            $query3->select('shst_subject_id,student_group,exam_alias,examination.created_by as cby')->distinct()
                ->from('examination')
                ->join('join','section_house_subject_teacher','section_house_subject_teacher.shst_id = examination.subjectexam_shst_id')
                ->join('join','examination_defined','examination_defined.exam_id = examination.subjectexam_exam_id')
                ->where(['section_house_subject_teacher.shst_course_id' => $model->stu_master_course_id])
                ->andFilterWhere(['section_house_subject_teacher.shst_batch_id' => $thebatch[2]])
                ->andFilterWhere(['section_house_subject_teacher.shst_section_house_type' => $thesectionhouse[0]])
                ->andFilterWhere(['section_house_subject_teacher.shst_semester' => $thesectionhouse[3]])
                ->andFilterWhere(['section_house_subject_teacher.shst_section_house_id' => $thesectionhouse[4]]);
            if ($model->theoryorlab == 'T'){
                $query3->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query3->andFilterWhere(['subjects.subject_type' => 'T']);
            }
            if ($model->theoryorlab == 'L'){
                $query3->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query3->andFilterWhere(['subjects.subject_type' => 'L']);
            }
            if ($model->theoryorlab == 'H'){
                $query3->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query3->andFilterWhere(['subjects.subject_type' => 'H']);
            }
            if ($model->theoryorlab == 'M'){
                $query3->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query3->andFilterWhere(['subjects.subject_type' => 'M']);
            }
            if ($model->theoryorlab == 'V'){
                $query3->join('join','subjects','subjects.subject_id = section_house_subject_teacher.shst_subject_id');
                $query3->andFilterWhere(['subjects.subject_type' => 'V']);
            }

            $command3=$query3->createCommand();
            $subject_distinctexam_data=$command3->queryAll();


            Yii::$app->session->set('data["student_data"]',$student_data);
            Yii::$app->session->set('data["selected_list"]',$selected_list);
            Yii::$app->session->set('data["subject_data"]',$subject_data);
            Yii::$app->session->set('data["subject_distinctexam_data"]',$subject_distinctexam_data);
            
            Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            Yii::$app->session->set('data["subjecttype"]',$model->theoryorlab);

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['stuinforeport']);
    		}
    	return $this->render('stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'subject_data'=>$subject_data,
            'subject_distinctexam_data'=>$subject_distinctexam_data,
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            'subjecttype'=>$model->theoryorlab,
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["student_data"]'),
                'selected_list' => Yii::$app->session->get('data["selected_list"]'),
                'subject_data'=>Yii::$app->session->get('data["subject_data"]'),
            'subject_distinctexam_data'=>Yii::$app->session->get('data["subject_distinctexam_data"]'),
            'semester'=>Yii::$app->session->get('data["semester"]'),
            'sectionorhouse'=>Yii::$app->session->get('data["sectionorhouse"]'),
            'sectionorhouseid'=>Yii::$app->session->get('data["sectionorhouseid"]'),
            'batch'=>Yii::$app->session->get('data["batch"]'),
            'course'=>Yii::$app->session->get('data["course"]'),
            'subjecttype'=>Yii::$app->session->get('data["subjecttype"]'),
            ));
            $fileName = "Student_Marks_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Employee Info Report','Employee_info_report',$html);
        }


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
}
