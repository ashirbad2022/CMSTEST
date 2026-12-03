<?php
namespace app\modules\academics\controllers;

use Yii;
use arogachev\excel\import\basic\Importer;
use yii\web\UploadedFile;
use PHPExcel;
use PHPExcel_IOFactory;
use yii\helpers\Html;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\academics\models\EvaluationQuestionpaper;
use app\modules\academics\models\EvaluationQuestionpaperSearch;
use app\modules\academics\models\EvaluatorMastergroupquestionSearch;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterSearch;
use app\modules\academics\models\EvaluatorMastergroupSearch;
use app\modules\academics\models\UniversitySubjects;
use app\models\User;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
class EvaluatorExamController extends \yii\web\Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'docs-download' => ['post'],
                ],
            ],
        ];
    }
     public function actionDocsDownload( $doc_id )
    {
	$path = Yii::getAlias('@webroot') . '/data/questionpaper_notedocs/';
	$model = EvaluationQuestionpaper::find()->where(['ex_id' => $doc_id])->one();
	$file = $path.$model->questionpaper_path;
	$ext = substr(strrchr($model->questionpaper_path,'.'),1);

	if(!empty($model) && file_exists($file)) {
		return Yii::$app->response->sendFile($file, date('Y-m-dHis').".".$ext);
	}
	else
		throw new NotFoundHttpException('The requested page does not exist.');

    }
    public function actionAssign()
    {
       $searchModel = new EvaluatorMastergroupSearch();
       $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       $dataProvider->query->andWhere(['is_hide'=>'N']);
        $dataProvider->pagination->pagesize = 50;
	   $model = new EvaluatorMaster();

      
        
        if ($model->load(Yii::$app->request->post())) {
 
        $sl=0;
       $selection=Yii::$app->request->post('user');//typecasting
       //echo $selection;
       //exit;
       $telecaller=$_POST['EvaluatorMaster']['faculty_assignedto'];
       $semster=$_POST['EvaluatorMaster']['hidden1'];
       $pepcode=$_POST['EvaluatorMaster']['hidden2'];
       $soname=UniversitySubjects::findOne(['subject_code'=>$pepcode])->subject_name;
       
       
       if(isset($selection) AND $selection!='' AND $telecaller<>'')
       {
           $selctionexploded=explode(',',$selection);
        foreach($selctionexploded as $id){
        $modelUpdate=EvaluatorMaster::findOne($id);
        $modelUpdate->faculty_assignedto=$telecaller;
        if($modelUpdate->update())
        {
            $sl++;
        }
        
      } 
      if($sl>0)
        {
        $content="Sir/madam,<br><br><strong>".$sl. "</strong> no. of Answer scripts of subject namely <b>".$soname."</b> was assigned to you for e-valuation on today i.e ".date('d-M-Y')."<br><br>You are requested to evaluate minimum 10 numbers or 10% answer scripts per day (whichever is higher) out of the total answer scripts alloted to you.<br><br><i>(Note: This is an auto generated email from GIFT Autonomous, Bhubaneswar's Examinations and Evaluation Management system, kindly refrain from responding to it.)</i>";
        $e=EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$telecaller])->emp_master_id]);  
        if(isset($e->emp_email_id))
        {
          $dat= date('d-M-Y');
            
             $mail = new PHPMailer;

$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Host = "smtp-relay.gmail.com";
$mail->Port = 587;
$mail->Username="cms@gift.edu.in";
$mail->Password = 'snhf lwym gpnb fuwu';

$mail->From         = 'cms@gift.edu.in';
$mail->FromName     = '';
$mail->AddAddress($e->emp_email_id);  // Add a recipient
$mail->AddCc('osd@gift.edu.in');
$mail->AddCc('coe@gift.edu.in');
$mail->AddCc('deanexams@gift.edu.in');
$mail->AddCc('priyabrata@gift.edu.in');
$mail->IsHTML(true);

$mail->Subject = $sl. ' no. of Answer scripts of subject namely '.$soname.' assigned to you for e-valuation on today i.e '.$dat;
$mail->WordWrap = 50;  
$mail->Body = "$content";

$mail->IsHTML (true);
//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
$mail->SMTPSecure = 'tls';


 $mail->Send();
 
   
        }
        }
      Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Evaluator Assigned to Selected Papers.</div>'
  ); 
       }
       else
       {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> No Paper Selected or No Evaluator Selected.</div>'
  );   
       }
       
    
        }

         return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
        ]);
    }
    
     public function actionQupload()
    {
       
       $searchModel = new EvaluatorMastergroupquestionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       
        
        $model = new EvaluatorMaster();
        return $this->render('q_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);    
       
      }
    
    public function actionIndex()
    {
		$model = new EvaluatorMaster();		
		$model->scenario = 'import-stu';
		$importResults = [];

		if ($model->load(Yii::$app->request->post())) {			
			$model->importFile = UploadedFile::getInstance($model, 'importFile');
			if($model->saveImportFile()) {
				$importResults = $this->importStuData($model);
				//print_r($importResults); exit;
			}			
		}
    
        return $this->render('index', [
			'model' => $model,
			'importResults' => $importResults,
			
		]);
    }
    
    public function actionViewall()
    {
		
        $searchModel = new EvaluatorMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['is_hide'=>'N']);
        $dataProvider->pagination = false;
	    $model = new EvaluatorMaster();

        return $this->render('_index', [
			'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
			
		]);
    }
    
public function actionDownloadFile($id)
    {
    	$path = null;
		
		
    	if($id=='SSF') {
    			$path = Yii::getAlias('@webroot').'/data/import_files/sample_files/Coding_Decoding_Sample.xlsx';
    	}
    
		if(file_exists($path)) {
			return \Yii::$app->response->sendFile($path);
		}
		else
			throw new NotFoundHttpException('The requested file does not exist.');	
    }
    
public function importStuData($model)
	{
	    if(isset($timeuploaded))
	    {
	   
	    }
	    else
	    {
	     $timeuploaded=new \yii\db\Expression('NOW()');    
	    }
	    $personuploaded=Yii::$app->getid->getId();
	    
		$dispResults = []; 
		$totalSuccess = 0;
		$inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($model->importFilePath.$model->importFile);
		$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
		$spreadsheet = $reader->load($model->importFilePath.$model->importFile);
		$schdeules = $spreadsheet->getActiveSheet()->toArray();
	$sl=0;
		foreach( $schdeules as $single_schedule )
{  
    if(!array_filter($single_schedule))
				continue;
					$sl++;
				if($sl>1){
    $stuInfo = new EvaluatorMaster();     
    $stuInfo->semester = $single_schedule[0];
    $stuInfo->subject_code = $single_schedule[1];
    $stuInfo->stu_regd = $single_schedule[2];
    $stuInfo->bundle_name = $single_schedule[3];
    $stuInfo->stu_code = $single_schedule[4];
    
    if($stuInfo->stu_code == 'ABS')
			{
			  $stuInfo->stu_code=NULL;  
			}
		
			$stuInfo->uploaded_at=$timeuploaded;
			$stuInfo->uploaded_by=$personuploaded;
			$stuInfo->date_loaded=date('Y-m-d');

	if($stuInfo->validate())
			{
			    
			    
				$transaction = Yii::$app->db->beginTransaction();
				try{
				
						
						if($stuInfo->save()){
							
						
							
								$transaction->commit();
								$totalSuccess+=1;
								$dispResults[] = array_merge($single_schedule, ['type' => 'S','message' => 'Success']);
							
						}else{
							$dispResults[] = array_merge($single_schedule, ['type' => 'E','message' => Html::errorSummary($stuInfo)]);							
						}
					
					$transaction->rollback();
				}
				catch(\Exception $e){
					$transaction->rollBack();
					$dispResults[] = array_merge($single_schedule, ['type' => 'E','message' => $e->getMessage()]);
				}					
			}else{
				$dispResults[] = array_merge($single_schedule, ['type' => 'E', 
						'message' => Html::errorSummary([$stuInfo]),
					]);
			} 
			
}
}
		
	
		return ['dispResults' => $dispResults, 'totalSuccess' => $totalSuccess];
	}
	
	 public function actionView()
    {
        $searchModel = new EvaluatorMastergroupSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['is_hide'=>'N']);
        $dataProvider->pagination->pagesize = 10;
	$model = new EvaluatorMaster();

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
        ]);
    }
    
    public function actionUpload($sem,$ex,$sub)
    {
    
        
       $model = new EvaluationQuestionpaper();
       if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['EvaluationQuestionpaper'];
		
		$model->exuploaded_by = Yii::$app->getid->getId();
		$model->exuploaded_at= new \yii\db\Expression('NOW()');
		$model->questionpaper_path = UploadedFile::getInstance($model,'questionpaper_path');   
        if ($model->questionpaper_path<>'')
        {
        $ext= substr(strrchr($model->questionpaper_path, '.'), 1);
        $file=mt_rand(1, time()).'-'.$ex.'-'.$sub.'-'.$sem.'.'.$ext;
        $model->questionpaper_path->saveAs(Yii::getAlias('@webroot').'/data/questionpaper_notedocs/'.$file);
        $model->questionpaper_path=$file;
        }
        if($model->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Question Paper Uploaded.</div>'
  );
            return $this->redirect(['qupload']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Uploading Failed.</div>'
  );
            return $this->redirect(['qupload']);    
           }
        }
        
        if (Yii::$app->request->isAjax) {
        return $this->renderAjax('note_info',['noteModel'=>new EvaluationQuestionpaper(),'sem'=>$sem,'ex'=>$ex,'sub'=>$sub]);
    } else {
        return $this->render('note_info',['noteModel'=>new EvaluationQuestionpaper(),'sem'=>$sem,'ex'=>$ex,'sub'=>$sub]);
    }
    }
    
    public function actionUpdate($id)
    {
        $temp=EvaluatorMaster::findOne($id);
        if(isset($temp->exam_date))
        {
        $searchModel = new EvaluatorMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'is_hide'=>'N','date_loaded'=>$temp->date_loaded]);
        $dataProvider->pagination = false;
	$model = new EvaluatorMaster();

        return $this->render('ind_view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
	    'mister'=>$temp->semester,
	    'su_code'=>$temp->subject_code
        ]);
        }
        else
        return $this->redirect(['view']);
    }
  
     public function actionExamDate($id)
    {
        
        $model = new EvaluatorMaster();
        if ($model->load(Yii::$app->request->post()))
        {
            if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
           
            $exam_date=Yii::$app->formatter->asDate($model->exam_date, 'yyyy-MM-dd');
            
            $modeltocheck=EvaluatorMaster::findOne($id);
            $modelstoupdate=EvaluatorMaster::find()->andWhere(['semester'=>$modeltocheck->semester,'subject_code'=>$modeltocheck->subject_code,'bundle_name'=>$modeltocheck->bundle_name,'date_loaded'=>$modeltocheck->date_loaded])->all();
            $c=0;
            foreach($modelstoupdate as $m)
            {
                $m->exam_date=$exam_date;
                if($m->save(false)){$c++;}
            }
            
            
            if($c>0)
            {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Examination date updated for <b>'.$c.'</b> rows.</div>'
  );
            return $this->redirect(['view']);  
            }
            if($c>0)
            {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Failed to update Examination date.</div>'
  );
            return $this->redirect(['view']);  
            }
        }
        return $this->renderAjax('_exam_date', [
            'model' => EvaluatorMaster::findOne($id),
            'id' => $id,
            ]);
    }
    
    
    public function actionChangeStatus($id)
    {
        
        $model = new EvaluatorMaster();
        if ($model->load(Yii::$app->request->post()))
        {
            if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
           
           
            $displaystatus=$model->locunlock;
            
            $modeltocheck=EvaluatorMaster::findOne($id);
            $modelstoupdate=EvaluatorMaster::find()->andWhere(['semester'=>$modeltocheck->semester,'subject_code'=>$modeltocheck->subject_code,'bundle_name'=>$modeltocheck->bundle_name,'date_loaded'=>$modeltocheck->date_loaded])->all();
            $c=0;
            foreach($modelstoupdate as $m)
            {
                $m->locunlock=$displaystatus;
                if($m->save(false)){$c++;}
            }
            
            
            if($c>0)
            {
                if($displaystatus==0)
                {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> <b>'.$c.'</b> no. of answer scripts were made visible to Evaluator.</div>'
  );}
  else
                {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> <b>'.$c.'</b> no. of answer scripts were disabled from Evaluator.</div>'
  );}
            return $this->redirect(['view']);  
            }
            if($c>0)
            {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Failed to update Status.</div>'
  );
            return $this->redirect(['view']);  
            }
        }
        return $this->renderAjax('_view_status', [
            'model' => EvaluatorMaster::findOne($id),
            'id' => $id,
            ]);
    }
    

public function actionChangeFormat($id)
    {
        
        $model = new EvaluatorMaster();
        if ($model->load(Yii::$app->request->post()))
        {
            if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
           
           
            $displaystatus=$model->q_format;
            
            $modeltocheck=EvaluatorMaster::findOne($id);
            $modelstoupdate=EvaluatorMaster::find()->andWhere(['semester'=>$modeltocheck->semester,'subject_code'=>$modeltocheck->subject_code,'bundle_name'=>$modeltocheck->bundle_name,'date_loaded'=>$modeltocheck->date_loaded])->all();
            $c=0;
            foreach($modelstoupdate as $m)
            {
                $m->q_format=$displaystatus;
                if($m->save(false)){$c++;}
            }
            
            
            if($c>0)
            {
                if($displaystatus==1){$display="Old Format";}
                else if($displaystatus==2){$display="New Format";}
               
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> <b>'.$c.'</b> no. of answer scripts were set to '.$display.'.</div>'
  );
 
            return $this->redirect(['view']);  
            }
            if($c>0)
            {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Failed to update Status.</div>'
  );
            return $this->redirect(['view']);  
            }
        }
        return $this->renderAjax('_view_question_format', [
            'model' => EvaluatorMaster::findOne($id),
            'id' => $id,
            ]);
    }
    
    
 public function actions()
   {
    
	    
       return ArrayHelper::merge(parent::actions(), [
           'evaluatorupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => EvaluatorMaster::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'faculty_assignedto') {
                      $temp=EvaluatorMaster::findOne($model->id); 
                      $temp->assigned_on=new \yii\db\Expression('NOW()');
                      $temp->update(false);
                        // selective validation by attribute
                     $rows = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' => $value])->andWhere(['is_status' => 0])->one();
                    if (isset($rows->emp_master_emp_info_id)){
                        $rowsemployeeinfo = \app\modules\employee\models\EmpInfo::find()->where(['emp_info_id' => $rows->emp_master_emp_info_id])->one();
                       }
                    else
                    {return '<font color="red"><b>???</b></font>'; }
                    if (isset($rowsemployeeinfo->emp_info_id)){
                        return $rowsemployeeinfo->emp_first_name.' '.$rowsemployeeinfo->emp_middle_name.' '.$rowsemployeeinfo->emp_last_name;
                    }
                    else
                    {return '<font color="red"><b>???</b></font>'; }        // return formatted value if desired
                    }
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
