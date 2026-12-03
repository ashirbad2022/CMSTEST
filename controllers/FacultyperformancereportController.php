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
use app\modules\mentor\models\Studentcounsellingspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;

class FacultyperformancereportController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionPerformanceinforeport()
    {
        $model = new Studentcounsellingspecialforattendancereport();
        if($model->load(Yii::$app->request->post()))
        {
            $POST_VARIABLE=Yii::$app->request->post('Studentcounsellingspecialforattendancereport');
            
            $criteria=$POST_VARIABLE['criteria'];
            $from_date=$POST_VARIABLE['from_date'];
            $to_date=$POST_VARIABLE['to_date'];
            if ($criteria =='')
            {

                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select a criteria for performance evaluation.')."</b>");
                    return $this->redirect(['performanceinforeport']);
            }
            if ($from_date =='' or $to_date=='')
            {

                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select both From and To date.')."</b>");
                    return $this->redirect(['performanceinforeport']);
            }
            


            $model->from_date=Yii::$app->formatter->asDate($from_date, 'yyyy-MM-dd');
            $model->to_date=Yii::$app->formatter->asDate($to_date, 'yyyy-MM-dd');
       
            $noofdays=strtotime($model->to_date) - strtotime($model->from_date);
            
            if ($noofdays < '0')
            {

                \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select valid From and To date. Seems like the From date you have entered is greater than To Date')."</b>");
                    return $this->redirect(['performanceinforeport']);
            }

            if ($noofdays >= '0' AND $criteria!='')
            {

                if ($criteria == 'MS'){

                    $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
                }
                ###########################################
                    if ($criteria == 'MP'){
                $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
            }
                    ###########################################
                        if ($criteria == 'MB'){
                $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
            }
                        ###########################################
                            if ($criteria == 'AE'){
                $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
            }
                            ###########################################
                                if ($criteria == 'ME'){
                $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
            }
                                ###########################################
                                    if ($criteria == 'AL'){
                $query1 = new \yii\db\Query();
                    $query1->select('*')
                ->from('emp_master emp')
                ->join('join','emp_info e_info','e_info.emp_info_id = emp.emp_master_emp_info_id')
                ->join('join','emp_department e_dept','e_dept.emp_department_id = emp.emp_master_department_id')
                ->where(['emp.is_status' => 0])
                ->andFilterWhere(['emp.emp_master_category_id' => 1]);
                $command=$query1->createCommand();
                $emp_data=$command->queryAll();
                Yii::$app->session->set('data["empData"]',$emp_data);
                return $this->render('performance_info_report',[
                'emp_data'=>$emp_data,
                'from_date'=>$model->from_date,
                'to_date'=>$model->to_date,
                'criteria'=>$criteria,
                    ]);
            }
                                    ###########################################
                //echo $noofdays;
            }
        
        
        }

    	return $this->render('performance_report_view',[
            'model'=>$model,
            
    	]);
    }
}
