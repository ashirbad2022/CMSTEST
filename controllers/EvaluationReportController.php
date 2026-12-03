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
 * Employee controller its content employee related details
 *
 * @package EduSec.modules.report.controllers
 */

namespace app\modules\academics\controllers;

use yii\web\Controller;
use Yii;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\payroll\models\EmployeeAttendance;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;

class EvaluationReportController extends Controller
{
    
    public function actionIndex()
    {   
        $model=new EmployeeAttendance();
        if ($model->load(Yii::$app->request->post())) 
        {   
            if (empty($_POST['EmployeeAttendance']['date_from']))
            {
                \Yii::$app->getSession()->setFlash('emperror',"<i class='fa fa-exclamation-triangle'></i> <b>".Yii::t('report', 'From Date Required!')."</b>");
                return $this->redirect(['index']);
            }
            else
            {
                if (empty($_POST['EmployeeAttendance']['date_to']))
            {
                $todate=$_POST['EmployeeAttendance']['date_from'];
                $fromdate=$_POST['EmployeeAttendance']['date_from'];
            }
            else
            {
                $todate=$_POST['EmployeeAttendance']['date_to'];
                $fromdate=$_POST['EmployeeAttendance']['date_from'];
            }

            }

            if(strtotime($fromdate)>strtotime($todate))
            {
             \Yii::$app->getSession()->setFlash('emperror',"<i class='fa fa-exclamation-triangle'></i> <b>".Yii::t('report', '"From Date" must be Less than from or Equal with "To Date"!')."</b>");
                return $this->redirect(['index']);  
            }

           
            return $this->render('emp_info_report',[
            	'fromdate'=>$fromdate,'todate'=>$todate,'mode'=>$_POST['FeesPaymentTransaction']['fees_pay_tran_mode']
            ]);
        } 
        return $this->render('emp_report_view',['model'=>$model]);
    }

    
}
