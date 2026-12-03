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

class UploadAnswerscriptController extends \yii\web\Controller
{
    
    public function actionIndex()
    {
		
        $searchModel = new EvaluatorMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['is_hide'=>'N','is_mark_entered'=>'N'])->andWhere(['>','uploaded_at','2023-08-01']);
        $dataProvider->pagination->pagesize = 50;
	    $model = new EvaluatorMaster();

        return $this->render('_index', [
			'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
			
		]);
    }
    
    public function actionView($id)
    {
		
        return $this->render('view', [
		'id' => $id,
			
		]);
    }
    
    public function actionUpload()
{
    $fileName = 'file';
    $uploadPath = Yii::getAlias('@webroot').'/data/digital_evaluation/';

    if (isset($_FILES[$fileName])) {
        $file = \yii\web\UploadedFile::getInstanceByName($fileName);

        $checkingfile=explode('-',$file->name);
        $folder=EvaluatorMaster::find()->andWhere(['is_hide'=>'N','is_mark_entered'=>'N','stu_code'=>$checkingfile[0]])->one();
        
        $foldername=$folder->subject_code."_".$folder->semester."_".$folder->bundle_name."_".$folder->exam_date;
        
        if (!file_exists($uploadPath.'/'.$foldername)) {
    mkdir($uploadPath.'/'.$foldername, 0777, true);
    $folder->is_file_available='Y';
    $folder->folder_name=$foldername;
    $folder->script_loaded_by=Yii::$app->getid->getId();;
    $folder->script_loaded_at=new \yii\db\Expression('NOW()');
    $folder->save(false);
}
if($folder->is_file_available=='N')
{
    $folder->is_file_available='Y';
    $folder->folder_name=$foldername;
    $folder->script_loaded_by=Yii::$app->getid->getId();;
    $folder->script_loaded_at=new \yii\db\Expression('NOW()');
    $folder->save(false);    
}

        if ($file->saveAs($uploadPath . '/'.$foldername.'/'. $file->name)) {
            //Now save file data to database

            echo \yii\helpers\Json::encode($file);
        }
    }

    return false;
}
    

}
