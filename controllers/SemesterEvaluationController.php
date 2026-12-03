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
 * StuMasterController implements the CRUD actions for StuMaster model.
 *
 * @package EduSec.modules.student.controllers
 */

namespace app\modules\academics\controllers;

use Yii;
use arogachev\excel\import\basic\Importer;
use yii\web\UploadedFile;
use PHPExcel;
use PHPExcel_IOFactory;
use yii\helpers\Html;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterSearch;
use app\modules\academics\models\EvaluatorMastergroupSearch;
use app\models\User;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;

class SemesterEvaluationController extends \yii\web\Controller
{
    
    
	
	 public function actionIndex()
    {
        $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0])->count();
	
		if(Yii::$app->user->can('/academics/semester-evaluation/index') AND $isavailable>0) {
		    
		 $searchModel = new EvaluatorMastergroupSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0]);
	$model = new EvaluatorMaster();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
        ]);
        
		}
		else
		{
		 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> You have no papers to evaluate.</div>'
  );     
  return $this->render('index_temp');
		}
        
    }
    
    public function actionView($id)
    {
       
        $temp=EvaluatorMaster::findOne($id);
        
        if(isset($temp) && $temp->faculty_assignedto==Yii::$app->getid->getId())
        {
            $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0])->count();
	
		if(Yii::$app->user->can('/academics/semester-evaluation/index') AND $isavailable>0) {
        
        $searchModel = new EvaluatorMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0]);
        $dataProvider->pagination = false;
	$model = new EvaluatorMaster();

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
	    't'=>$temp,
        ]);
    }
    else
    {
    Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> This access is forbidden.</div>'
  );     
  return $this->redirect(['index']);    
    }
		}
		
		else
		{
	Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> This access is forbidden.</div>'
  );     
  return $this->redirect(['index']);   
		}
		
		
    }
    
    public function actions()
   {
    
	    
       return ArrayHelper::merge(parent::actions(), [
           'markupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => EvaluatorMaster::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'mark_secured') {           // selective validation by attribute
                     
                    return $value;
                       }
                    else
                    {return '<font color="red"><b>???</b></font>'; }
                    
                     //elseif ($attribute === 'publish_date') {   // selective validation by attribute
                       // return $fmt->asDate($value, 'php:Y-m-d');// return formatted value if desired
                    //}
                    return '';                                   // empty is same as $value
               },
               'outputMessage' => function($model, $attribute, $key, $index) {
                     return '';                                  // any custom error after model save
               },
               // 'showModelErrors' => true,                     // show model errors after save
               // 'errorOptions' => ['header' => '']             // error summary HTML options
               // 'postOnly' => true,
               // 'ajaxOnly' => true,
               // 'findModel' => function($id, $action) {},
               // 'checkAccess' => function($action, $model) {}
           ],
           
           
       ]);
   }
    
}
