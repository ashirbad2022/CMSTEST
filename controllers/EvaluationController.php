<?php
namespace app\modules\academics\controllers;

use Yii;
use arogachev\excel\import\basic\Importer;
use yii\web\UploadedFile;
use PHPExcel;
use PHPExcel_IOFactory;
use yii\helpers\Html;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterRecheckBackup;
use app\modules\academics\models\EvaluatorMasterSearch;
use app\modules\academics\models\EvaluatorMastergroupSearch;
use app\modules\student\models\ImprovementtestCart;
use app\models\User;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;

class EvaluationController extends \yii\web\Controller
{
    
     public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    
                    'save' => ['post'],
		   
                ],
            ],
        ];
    }
	
	public function actionSave()
    {   $id=$_POST['id'];
        $pid=$_POST['pid'];
        
        $model=EvaluatorMaster::findOne($pid); 
        if (isset($model)) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
           
        $model->is_saved = 'Y';
        $model->eval_by = Yii::$app->getid->getId();
        $model->evl_at= new \yii\db\Expression('NOW()');

                
        if($model->update(false))
        {
             Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Saved! </strong> You have successfully completed evaluation of one answer script.</div>'
  );     
            return $this->redirect(['view','id' => $id]);
        }
        } else {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> An error occurred. Please try again.</div>'
  );     
            return $this->redirect(['index']);
        }
    }
    
    public function actionSaverecheck()
    {   $id=$_POST['id'];
        
        
        $model=EvaluatorMaster::findOne($id); 
        if (isset($model)) {
        $sut=\app\modules\student\models\StuInfo::find()->andWhere(['stu_unique_id'=>$model->stu_regd])->One();
        
        $newModel=ImprovementtestCart::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'r','subject_code'=>$model->subject_code,'stu_id'=>$sut->stu_info_stu_master_id,'semester'=>$model->semester])->orderBy(['id'=>SORT_DESC])->One();
        //echo $newModel->id;
        //exit;
        //echo $sut->stu_info_stu_master_id;
       
        $newModel->rechecked_entryby = Yii::$app->getid->getId();
        $newModel->rechecked_entrytime= new \yii\db\Expression('NOW()');
        $newModel->rechecked_mark=$model->mark_secured;

                
        if($newModel->update(false))
        {
             Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Saved! </strong> You have successfully completed evaluation of one answer script.</div>'
  );     
            return $this->redirect(['recheckindex']);
        }
        } else {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> An error occurred. Please try again.</div>'
  );     
            return $this->redirect(['recheckindex']);
        }
    }
    
	 public function actionIndex()
    {
        $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->count();

		if(Yii::$app->user->can('/academics/semester-evaluation/index') AND $isavailable>0) {
		    
		 $searchModel = new EvaluatorMastergroupSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['or',['<>','stu_code',''],['IS NOT','stu_code',NULL]]);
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
    
    public function actionRecheckindex()
    {
        $isavailable=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'r'])->andWhere(['rechecked_entryby'=>0])->andWhere(['locunlock'=>0])->count();

		if(Yii::$app->user->can('/academics/semester-evaluation/index') AND $isavailable>0) {
		 
		$papersavailable=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'r'])->andWhere(['rechecked_entryby'=>0])->andWhere(['locunlock'=>0])->all();
		$sl=0;
		foreach($papersavailable as $p)
	   {
	       $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$p->subject_code,'semester'=>$p->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$p->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>'SORT_DESC'])->one();
	       if(isset($thepaperuwillreevaluate))
	       {
	           $sl++;
	       }
	   }
	   if($sl>0)
	   {
		return $this->render('recheck_index', [
            'papersavailable' => $papersavailable,
           ]);
	   }
	   else
	   {
	   Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> You have no papers pending to recheck.</div>'
  );     
  return $this->render('index_temp_recheck');    
	   }
		}
		else
		{
		 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> You have no papers pending to recheck.</div>'
  );     
  return $this->render('index_temp_recheck');
		}
     
        
    }
    
    public function actionMarkEntry($id)
    {
        $model=EvaluatorMaster::findOne($id);  
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
                Yii::app()->end();
       	}
       	if ($model->load(Yii::$app->request->post())) {
        
	
       	}
     if (Yii::$app->request->isAjax) {
        $sum1=0;
        if(isset($model->q1a))
        {
        $sum1+=$model->q1a;    
        }
        if(isset($model->q1b))
        {
        $sum1+=$model->q1b;    
        }
        if(isset($model->q1c))
        {
        $sum1+=$model->q1c;    
        }
        if(isset($model->q1d))
        {
        $sum1+=$model->q1d;    
        }
        if(isset($model->q1e))
        {
        $sum1+=$model->q1e;    
        }
        if(isset($model->q1f))
        {
        $sum1+=$model->q1f;    
        }
        if(isset($model->q1g))
        {
        $sum1+=$model->q1g;    
        }
         if(isset($model->q1h))
        {
        $sum1+=$model->q1h;    
        }
         if(isset($model->q1i))
        {
        $sum1+=$model->q1i;    
        }
         if(isset($model->q1j))
        {
        $sum1+=$model->q1j;    
        }
        
        $qu2values=array();
        if($model->q_format==1){
            
        if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        if(isset($model->q2i))
        $qu2values[]=$model->q2i;
        if(isset($model->q2j))
        $qu2values[]=$model->q2j;
        if(isset($model->q2k))
        $qu2values[]=$model->q2k;
        if(isset($model->q2l))
        $qu2values[]=$model->q2l;
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<8;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }
        }
        else if($model->q_format==2){
         if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }   
            
        }
        
        
        $qu3values=array();
        if($model->q_format==1){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<2;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        else if($model->q_format==2){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
        if(isset($model->q3e))
        $qu3values[]=$model->q3e;
        if(isset($model->q3f))
        $qu3values[]=$model->q3f;
        if(isset($model->q3g))
        $qu3values[]=$model->q3g;
        if(isset($model->q3h))
        $qu3values[]=$model->q3h;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }    
            
        }
        
         $sum4=0;
        $qu4values=array();
        
        if($model->q_format==2)
        {
        if(isset($model->q4a))
        $qu4values[]=$model->q4a;
        if(isset($model->q4b))
        $qu4values[]=$model->q4b;
        if(isset($model->q4c))
        $qu4values[]=$model->q4c;
        if(isset($model->q4d))
        $qu4values[]=$model->q4d;
       
        rsort($qu4values);
       
        
        for($i=0;$i<1;$i++)
        {
            if(isset($qu4values[$i]))
            $sum4+=$qu4values[$i];
        }
        }
        
        $total=0;
        $total+=$sum1+$sum2+$sum3+$sum4;
        return $this->renderAjax('_markentry',['model'=>$model,'sum1'=>$sum1,'sum2'=>$sum2,'sum3'=>$sum3,'sum4'=>$sum4,'total'=>$total,'formt'=>$model->q_format]);
     } 
    }
    
     public function actionMarkUpdate($id)
    {
        $model=EvaluatorMaster::findOne($id);  
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
                Yii::app()->end();
       	}
       	if ($model->load(Yii::$app->request->post())) {
        
	
       	}
     if (Yii::$app->request->isAjax) {
        $sum1=0;
        if(isset($model->q1a))
        {
        $sum1+=$model->q1a;    
        }
        if(isset($model->q1b))
        {
        $sum1+=$model->q1b;    
        }
        if(isset($model->q1c))
        {
        $sum1+=$model->q1c;    
        }
        if(isset($model->q1d))
        {
        $sum1+=$model->q1d;    
        }
        if(isset($model->q1e))
        {
        $sum1+=$model->q1e;    
        }
        if(isset($model->q1f))
        {
        $sum1+=$model->q1f;    
        }
        if(isset($model->q1g))
        {
        $sum1+=$model->q1g;    
        }
         if(isset($model->q1h))
        {
        $sum1+=$model->q1h;    
        }
         if(isset($model->q1i))
        {
        $sum1+=$model->q1i;    
        }
         if(isset($model->q1j))
        {
        $sum1+=$model->q1j;    
        }
        
        $qu2values=array();
        if($model->q_format==1){
        if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        if(isset($model->q2i))
        $qu2values[]=$model->q2i;
        if(isset($model->q2j))
        $qu2values[]=$model->q2j;
        if(isset($model->q2k))
        $qu2values[]=$model->q2k;
        if(isset($model->q2l))
        $qu2values[]=$model->q2l;
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<8;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }
        }
        else if($model->q_format==2){
         if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }   
            
        }
        
        
        $qu3values=array();
        if($model->q_format==1){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<2;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        else if($model->q_format==2){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
        if(isset($model->q3e))
        $qu3values[]=$model->q3e;
        if(isset($model->q3f))
        $qu3values[]=$model->q3f;
        if(isset($model->q3g))
        $qu3values[]=$model->q3g;
        if(isset($model->q3h))
        $qu3values[]=$model->q3h;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }    
            
        }
        
         $sum4=0;
        $qu4values=array();
        
        if($model->q_format==2)
        {
        if(isset($model->q4a))
        $qu4values[]=$model->q4a;
        if(isset($model->q4b))
        $qu4values[]=$model->q4b;
        if(isset($model->q4c))
        $qu4values[]=$model->q4c;
        if(isset($model->q4d))
        $qu4values[]=$model->q4d;
       
        rsort($qu4values);
       
        
        for($i=0;$i<1;$i++)
        {
            if(isset($qu4values[$i]))
            $sum4+=$qu4values[$i];
        }
        }
        $total=0;
        $total+=$sum1+$sum2+$sum3+$sum4;
        return $this->renderAjax('_recheckmarkentry',['model'=>$model,'sum1'=>$sum1,'sum2'=>$sum2,'sum3'=>$sum3,'sum4'=>$sum4,'total'=>$total,'formt'=>$model->q_format]);
     } 
    }
    
    public function actionDownloadQuestion($sem,$sub)
    {
     return $this->renderAjax('_questionpaper',['sem'=>$sem,'sub'=>$sub]);   
    }
    
    public function actionView($id)
    {
        
        $allowedIps = [
    '192.168.4.101',
    '192.168.4.102',
    '192.168.4.103',
    '192.168.4.104',
    '192.168.4.105',
    '192.168.4.106',
    '192.168.4.107',
    '192.168.4.108',
    '192.168.4.109',
    '192.168.4.110',
    '192.168.4.111',
    '192.168.4.112',
    '192.168.4.113',
    '192.168.4.114',
    '192.168.4.115',
    '192.168.4.116',
    '192.168.4.117',
    '192.168.4.118',
    '192.168.4.119',
    '192.168.4.120',
    '192.168.4.121',
    '136.232.104.82',
    '103.217.229.183',
    '103.163.179.161',
    '103.163.179.209',
    '123.63.23.2',
    '103.163.178.195'
];


    $userIp = Yii::$app->request->userIP;
   

  //  if (!in_array($userIp, $allowedIps)) {
    //    throw new \yii\web\ForbiddenHttpException("Access denied from IP: $userIp");
        // OR: return $this->redirect(['site/error']);
    //}
    
    if (preg_match('/Mobile|Android|iPhone/i', $_SERVER['HTTP_USER_AGENT'])) {
    die("Mobile access is not allowed.");
}
       
        $temp=EvaluatorMaster::findOne($id);
        
        if(isset($temp) AND $temp->faculty_assignedto==Yii::$app->getid->getId())
        {
            
            $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0])->andWhere(['<>','stu_code',''])->count();
	
		if(Yii::$app->user->can('/academics/semester-evaluation/index') AND $isavailable>0) {
        
        $allpapercodesevaluated=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0, 'is_saved'=>'Y','is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->count();
        
        //$allpapercodesevaluated=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0, 'is_saved'=>'Y','is_file_available'=>'Y','exam_date'=>$temp->exam_date])->andWhere(['<>','stu_code',''])->count();
        
        //$noofpapers=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y','exam_date'=>$temp->exam_date])->andWhere(['<>','stu_code',''])->count();
        $noofpapers=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0,'is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->count();
        
       // $allpapercodes=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0, 'is_saved'=>'N','is_file_available'=>'Y','exam_date'=>$temp->exam_date])->andWhere(['<>','stu_code',''])->orderBy(['id' => SORT_ASC])->one();
        
        $allpapercodes=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'faculty_assignedto'=>Yii::$app->getid->getId(),'locunlock'=>0, 'is_saved'=>'N','is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->orderBy(['id' => SORT_ASC])->one();
       
        if(isset($allpapercodes))
        {
            
         $sum1=0;
        if(isset($allpapercodes->q1a))
        {
        $sum1+=$allpapercodes->q1a;    
        }
        if(isset($allpapercodes->q1b))
        {
        $sum1+=$allpapercodes->q1b;    
        }
        if(isset($allpapercodes->q1c))
        {
        $sum1+=$allpapercodes->q1c;    
        }
        if(isset($allpapercodes->q1d))
        {
        $sum1+=$allpapercodes->q1d;    
        }
        if(isset($allpapercodes->q1e))
        {
        $sum1+=$allpapercodes->q1e;    
        }
        if(isset($allpapercodes->q1f))
        {
        $sum1+=$allpapercodes->q1f;    
        }
        if(isset($allpapercodes->q1g))
        {
        $sum1+=$allpapercodes->q1g;    
        }
         if(isset($allpapercodes->q1h))
        {
        $sum1+=$allpapercodes->q1h;    
        }
         if(isset($allpapercodes->q1i))
        {
        $sum1+=$allpapercodes->q1i;    
        }
         if(isset($allpapercodes->q1j))
        {
        $sum1+=$allpapercodes->q1j;    
        }
        
        $qu2values=array();
        
        if($allpapercodes->q_format==1)
        {
         if(isset($allpapercodes->q2a))
        $qu2values[]=$allpapercodes->q2a;
        if(isset($allpapercodes->q2b))
        $qu2values[]=$allpapercodes->q2b;
        if(isset($allpapercodes->q2c))
        $qu2values[]=$allpapercodes->q2c;
        if(isset($allpapercodes->q2d))
        $qu2values[]=$allpapercodes->q2d;
        if(isset($allpapercodes->q2e))
        $qu2values[]=$allpapercodes->q2e;
        if(isset($allpapercodes->q2f))
        $qu2values[]=$allpapercodes->q2f;
        if(isset($allpapercodes->q2g))
        $qu2values[]=$allpapercodes->q2g;
        if(isset($allpapercodes->q2h))
        $qu2values[]=$allpapercodes->q2h;
        if(isset($allpapercodes->q2i))
        $qu2values[]=$allpapercodes->q2i;
        if(isset($allpapercodes->q2j))
        $qu2values[]=$allpapercodes->q2j;
        if(isset($allpapercodes->q2k))
        $qu2values[]=$allpapercodes->q2k;
        if(isset($allpapercodes->q2l))
        $qu2values[]=$allpapercodes->q2l;
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<8;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }    
        }
        
        else if($allpapercodes->q_format==2)
        {
         if(isset($allpapercodes->q2a))
        $qu2values[]=$allpapercodes->q2a;
        if(isset($allpapercodes->q2b))
        $qu2values[]=$allpapercodes->q2b;
        if(isset($allpapercodes->q2c))
        $qu2values[]=$allpapercodes->q2c;
        if(isset($allpapercodes->q2d))
        $qu2values[]=$allpapercodes->q2d;
        if(isset($allpapercodes->q2e))
        $qu2values[]=$allpapercodes->q2e;
        if(isset($allpapercodes->q2f))
        $qu2values[]=$allpapercodes->q2f;
        if(isset($allpapercodes->q2g))
        $qu2values[]=$allpapercodes->q2g;
        if(isset($allpapercodes->q2h))
        $qu2values[]=$allpapercodes->q2h;
       
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }    
        }
       
        
       
        $qu3values=array();
        
        if($allpapercodes->q_format==1)
        {
        if(isset($allpapercodes->q3a))
        $qu3values[]=$allpapercodes->q3a;
        if(isset($allpapercodes->q3b))
        $qu3values[]=$allpapercodes->q3b;
        if(isset($allpapercodes->q3c))
        $qu3values[]=$allpapercodes->q3c;
        if(isset($allpapercodes->q3d))
        $qu3values[]=$allpapercodes->q3d;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<2;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        
        else if($allpapercodes->q_format==2)
        {
        if(isset($allpapercodes->q3a))
        $qu3values[]=$allpapercodes->q3a;
        if(isset($allpapercodes->q3b))
        $qu3values[]=$allpapercodes->q3b;
        if(isset($allpapercodes->q3c))
        $qu3values[]=$allpapercodes->q3c;
        if(isset($allpapercodes->q3d))
        $qu3values[]=$allpapercodes->q3d;
        if(isset($allpapercodes->q3e))
        $qu3values[]=$allpapercodes->q3e;
        if(isset($allpapercodes->q3f))
        $qu3values[]=$allpapercodes->q3f;
        if(isset($allpapercodes->q3g))
        $qu3values[]=$allpapercodes->q3g;
        if(isset($allpapercodes->q3h))
        $qu3values[]=$allpapercodes->q3h;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        
        $sum4=0;
        $qu4values=array();
        
        if($allpapercodes->q_format==2)
        {
        if(isset($allpapercodes->q4a))
        $qu4values[]=$allpapercodes->q4a;
        if(isset($allpapercodes->q4b))
        $qu4values[]=$allpapercodes->q4b;
        if(isset($allpapercodes->q4c))
        $qu4values[]=$allpapercodes->q4c;
        if(isset($allpapercodes->q4d))
        $qu4values[]=$allpapercodes->q4d;
       
        rsort($qu4values);
       
        
        for($i=0;$i<1;$i++)
        {
            if(isset($qu4values[$i]))
            $sum4+=$qu4values[$i];
        }
        }
        
        
        $total=0;
        $total+=$sum1+$sum2+$sum3+$sum4;
        if($noofpapers==0)
        {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> There are no answer scripts available for digital evaluation.</div>'
  );     
  return $this->redirect(['index']);   
  exit;
        }
 $i=0;
 for ($f=3;$f<=38;$f++)
  {
 $pad = str_pad($f, 2, "0", STR_PAD_LEFT);   // 1 → 01

// Try both file name formats
$dir1 = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.pdf';
$dir2 = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$pad.'.pdf';
 $img = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.jpeg';
 
 if (file_exists($dir1)) {
    $dir = $dir1;
    $r=$f;
} elseif (file_exists($dir2)) {
    $dir = $dir2;
    $r=$pad;
}
 
 if(isset($dir) && file_exists($dir))
          {
              if(file_exists($img))
              {
                  //do nothing
              }
              else
              {
              $pdf = new \Spatie\PdfToImage\Pdf(Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$r.'.pdf');
              $pdf->saveImage(Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.jpeg');
              }
              $i++;
          }
  }
 
 if($i<36)
 {
     
 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Alert! </strong> One or More pages are missing from the answer script you are supposed to evaluate. You are requested to inform the Examination Section as soon as possible.</div>'
  );     
  return $this->redirect(['index']);   
  exit;    
 }
 
$log_directory = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name;

$results_array = array();

if (is_dir($log_directory))
{
        if ($handle = opendir($log_directory))
        {
                //Notice the parentheses I added:
                while(($file = readdir($handle)) !== FALSE)
                {
                        $results_array[] = $file;
                }
                closedir($handle);
        }
}


    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
 
    for ($i = 0; $i < 10; $i++) {
        $index = rand(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
    }
 
    $insert_in_file_name=$randomString;

//Output findings
foreach($results_array as $value)
{
    $pattern = "/-0?1\.pdf$/i";
    if(preg_match($pattern, $value))
    {
    $knowthefile=explode('-',$value);
    $newName=$knowthefile[0]."-".$insert_in_file_name."-1.pdf";
    rename($log_directory.'/'.$value, $log_directory.'/'.$newName);
       
    }
    
}

// For Mark Model

$model=EvaluatorMaster::findOne($allpapercodes->id);  
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
                Yii::app()->end();
       	}
       	if ($model->load(Yii::$app->request->post())) {
        
	
       	}
     if (Yii::$app->request->isAjax) {
        $sum1=0;
        if(isset($model->q1a))
        {
        $sum1+=$model->q1a;    
        }
        if(isset($model->q1b))
        {
        $sum1+=$model->q1b;    
        }
        if(isset($model->q1c))
        {
        $sum1+=$model->q1c;    
        }
        if(isset($model->q1d))
        {
        $sum1+=$model->q1d;    
        }
        if(isset($model->q1e))
        {
        $sum1+=$model->q1e;    
        }
        if(isset($model->q1f))
        {
        $sum1+=$model->q1f;    
        }
        if(isset($model->q1g))
        {
        $sum1+=$model->q1g;    
        }
         if(isset($model->q1h))
        {
        $sum1+=$model->q1h;    
        }
         if(isset($model->q1i))
        {
        $sum1+=$model->q1i;    
        }
         if(isset($model->q1j))
        {
        $sum1+=$model->q1j;    
        }
        
        $qu2values=array();
        if($model->q_format==1){
            
        if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        if(isset($model->q2i))
        $qu2values[]=$model->q2i;
        if(isset($model->q2j))
        $qu2values[]=$model->q2j;
        if(isset($model->q2k))
        $qu2values[]=$model->q2k;
        if(isset($model->q2l))
        $qu2values[]=$model->q2l;
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<8;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }
        }
        else if($model->q_format==2){
         if(isset($model->q2a))
        $qu2values[]=$model->q2a;
        if(isset($model->q2b))
        $qu2values[]=$model->q2b;
        if(isset($model->q2c))
        $qu2values[]=$model->q2c;
        if(isset($model->q2d))
        $qu2values[]=$model->q2d;
        if(isset($model->q2e))
        $qu2values[]=$model->q2e;
        if(isset($model->q2f))
        $qu2values[]=$model->q2f;
        if(isset($model->q2g))
        $qu2values[]=$model->q2g;
        if(isset($model->q2h))
        $qu2values[]=$model->q2h;
        
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }   
            
        }
        
        
        $qu3values=array();
        if($model->q_format==1){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<2;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        else if($model->q_format==2){
        if(isset($model->q3a))
        $qu3values[]=$model->q3a;
        if(isset($model->q3b))
        $qu3values[]=$model->q3b;
        if(isset($model->q3c))
        $qu3values[]=$model->q3c;
        if(isset($model->q3d))
        $qu3values[]=$model->q3d;
        if(isset($model->q3e))
        $qu3values[]=$model->q3e;
        if(isset($model->q3f))
        $qu3values[]=$model->q3f;
        if(isset($model->q3g))
        $qu3values[]=$model->q3g;
        if(isset($model->q3h))
        $qu3values[]=$model->q3h;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }    
            
        }
        
         $sum4=0;
        $qu4values=array();
        
        if($model->q_format==2)
        {
        if(isset($model->q4a))
        $qu4values[]=$model->q4a;
        if(isset($model->q4b))
        $qu4values[]=$model->q4b;
        if(isset($model->q4c))
        $qu4values[]=$model->q4c;
        if(isset($model->q4d))
        $qu4values[]=$model->q4d;
       
        rsort($qu4values);
       
        
        for($i=0;$i<1;$i++)
        {
            if(isset($qu4values[$i]))
            $sum4+=$qu4values[$i];
        }
        }
        
        $total=0;
        $total+=$sum1+$sum2+$sum3+$sum4;
    //    return $this->renderAjax('_markentry',['model'=>$model,'sum1'=>$sum1,'sum2'=>$sum2,'sum3'=>$sum3,'sum4'=>$sum4,'total'=>$total,'formt'=>$model->q_format]);
     } 

//
        return $this->render('view', [
            'the' => $allpapercodes,
            't'=>$temp,
            'id'=>$allpapercodes->id,
            'q1ma'=>$sum1,
            'q2ma'=>$sum2,
            'q3ma'=>$sum3,
            'q4ma'=>$sum4,
            'qtma'=>$total,
            'alreadyevaluated'=>$allpapercodesevaluated,
            'available'=>$noofpapers,
            'formt'=>$allpapercodes->q_format,
            'model'=>$model,
            'sum1'=>$sum1,
            'sum2'=>$sum2,
            'sum3'=>$sum3,
            'sum4'=>$sum4,
            'total'=>$total
        
        ]);
        }
        else
        {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> There are no answer scripts pending for evaluation.</div>'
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
	    
###############

 public function actionRecheck($id)
    {
    
    $allowedIps = [
    '192.168.4.101',
    '192.168.4.102',
    '192.168.4.103',
    '192.168.4.104',
    '192.168.4.105',
    '192.168.4.106',
    '192.168.4.107',
    '192.168.4.108',
    '192.168.4.109',
    '192.168.4.110',
    '192.168.4.111',
    '192.168.4.112',
    '192.168.4.113',
    '192.168.4.114',
    '192.168.4.115',
    '192.168.4.116',
    '192.168.4.117',
    '192.168.4.118',
    '192.168.4.119',
    '192.168.4.120',
    '192.168.4.121',
    '136.232.104.82',
    '103.163.179.161',
    '103.163.179.209',
    '123.63.23.2',
    '103.163.178.195'
];


    $userIp = Yii::$app->request->userIP;
   

  //  if (!in_array($userIp, $allowedIps)) {
      //  throw new \yii\web\ForbiddenHttpException("Access denied from IP: $userIp");
        // OR: return $this->redirect(['site/error']);
   // }
    
    if (preg_match('/Mobile|Android|iPhone/i', $_SERVER['HTTP_USER_AGENT'])) {
    die("Mobile access is not allowed.");
}
    
     $temp=EvaluatorMaster::findOne($id);
     
     if(isset($temp) AND $temp->copied_for_recheck=='N')
     {
         $model=new EvaluatorMasterRecheckBackup();
         $data = $temp->attributes;
         $model->setAttributes($data);
         $model->save();
         $temp->copied_for_recheck='Y';
         $temp->update();
     }
     //
     //$allpapercodes=EvaluatorMaster::find()->andWhere(['semester'=>$temp->semester,'subject_code'=>$temp->subject_code,'bundle_name'=>$temp->bundle_name,'locunlock'=>0, 'is_saved'=>'Y','is_file_available'=>'Y'])->andWhere(['<>','stu_code',''])->orderBy(['id' => SORT_ASC])->one();
    $allpapercodes=EvaluatorMaster::findOne(['id'=>$id,'is_file_available'=>'Y']);
     if(isset($allpapercodes))
        {
            
         $sum1=0;
        if(isset($allpapercodes->q1a))
        {
        $sum1+=$allpapercodes->q1a;    
        }
        if(isset($allpapercodes->q1b))
        {
        $sum1+=$allpapercodes->q1b;    
        }
        if(isset($allpapercodes->q1c))
        {
        $sum1+=$allpapercodes->q1c;    
        }
        if(isset($allpapercodes->q1d))
        {
        $sum1+=$allpapercodes->q1d;    
        }
        if(isset($allpapercodes->q1e))
        {
        $sum1+=$allpapercodes->q1e;    
        }
        if(isset($allpapercodes->q1f))
        {
        $sum1+=$allpapercodes->q1f;    
        }
        if(isset($allpapercodes->q1g))
        {
        $sum1+=$allpapercodes->q1g;    
        }
         if(isset($allpapercodes->q1h))
        {
        $sum1+=$allpapercodes->q1h;    
        }
         if(isset($allpapercodes->q1i))
        {
        $sum1+=$allpapercodes->q1i;    
        }
         if(isset($allpapercodes->q1j))
        {
        $sum1+=$allpapercodes->q1j;    
        }
        
        $qu2values=array();
        
        if($allpapercodes->q_format==1)
        {
        if(isset($allpapercodes->q2a))
        $qu2values[]=$allpapercodes->q2a;
        if(isset($allpapercodes->q2b))
        $qu2values[]=$allpapercodes->q2b;
        if(isset($allpapercodes->q2c))
        $qu2values[]=$allpapercodes->q2c;
        if(isset($allpapercodes->q2d))
        $qu2values[]=$allpapercodes->q2d;
        if(isset($allpapercodes->q2e))
        $qu2values[]=$allpapercodes->q2e;
        if(isset($allpapercodes->q2f))
        $qu2values[]=$allpapercodes->q2f;
        if(isset($allpapercodes->q2g))
        $qu2values[]=$allpapercodes->q2g;
        if(isset($allpapercodes->q2h))
        $qu2values[]=$allpapercodes->q2h;
        if(isset($allpapercodes->q2i))
        $qu2values[]=$allpapercodes->q2i;
        if(isset($allpapercodes->q2j))
        $qu2values[]=$allpapercodes->q2j;
        if(isset($allpapercodes->q2k))
        $qu2values[]=$allpapercodes->q2k;
        if(isset($allpapercodes->q2l))
        $qu2values[]=$allpapercodes->q2l;
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<8;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }
        }
        
        else if($allpapercodes->q_format==2)
        {
        if(isset($allpapercodes->q2a))
        $qu2values[]=$allpapercodes->q2a;
        if(isset($allpapercodes->q2b))
        $qu2values[]=$allpapercodes->q2b;
        if(isset($allpapercodes->q2c))
        $qu2values[]=$allpapercodes->q2c;
        if(isset($allpapercodes->q2d))
        $qu2values[]=$allpapercodes->q2d;
        if(isset($allpapercodes->q2e))
        $qu2values[]=$allpapercodes->q2e;
        if(isset($allpapercodes->q2f))
        $qu2values[]=$allpapercodes->q2f;
        if(isset($allpapercodes->q2g))
        $qu2values[]=$allpapercodes->q2g;
        if(isset($allpapercodes->q2h))
        $qu2values[]=$allpapercodes->q2h;
       
        rsort($qu2values);
       
        $sum2=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu2values[$i]))
            $sum2+=$qu2values[$i];
        }
        }
        
        $qu3values=array();
        
        if($allpapercodes->q_format==1)
        {
        if(isset($allpapercodes->q3a))
        $qu3values[]=$allpapercodes->q3a;
        if(isset($allpapercodes->q3b))
        $qu3values[]=$allpapercodes->q3b;
        if(isset($allpapercodes->q3c))
        $qu3values[]=$allpapercodes->q3c;
        if(isset($allpapercodes->q3d))
        $qu3values[]=$allpapercodes->q3d;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<2;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        
        else if($allpapercodes->q_format==2)
        {
        if(isset($allpapercodes->q3a))
        $qu3values[]=$allpapercodes->q3a;
        if(isset($allpapercodes->q3b))
        $qu3values[]=$allpapercodes->q3b;
        if(isset($allpapercodes->q3c))
        $qu3values[]=$allpapercodes->q3c;
        if(isset($allpapercodes->q3d))
        $qu3values[]=$allpapercodes->q3d;
        if(isset($allpapercodes->q3e))
        $qu3values[]=$allpapercodes->q3e;
        if(isset($allpapercodes->q3f))
        $qu3values[]=$allpapercodes->q3f;
        if(isset($allpapercodes->q3g))
        $qu3values[]=$allpapercodes->q3g;
        if(isset($allpapercodes->q3h))
        $qu3values[]=$allpapercodes->q3h;
       
        rsort($qu3values);
       
        $sum3=0;
        for($i=0;$i<5;$i++)
        {
            if(isset($qu3values[$i]))
            $sum3+=$qu3values[$i];
        }
        }
        
        $sum4=0;
        $qu4values=array();
        
        if($allpapercodes->q_format==2)
        {
        if(isset($allpapercodes->q4a))
        $qu4values[]=$allpapercodes->q4a;
        if(isset($allpapercodes->q4b))
        $qu4values[]=$allpapercodes->q4b;
        if(isset($allpapercodes->q4c))
        $qu4values[]=$allpapercodes->q4c;
        if(isset($allpapercodes->q4d))
        $qu4values[]=$allpapercodes->q4d;
       
        rsort($qu4values);
       
        
        for($i=0;$i<1;$i++)
        {
            if(isset($qu4values[$i]))
            $sum4+=$qu4values[$i];
        }
        }
        
        $total=0;
        $total+=$sum1+$sum2+$sum3+$sum4;
        
        
        for ($f=3;$f<=38;$f++)
  {
 $dir = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.pdf';
 $img = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.jpeg';

 if(file_exists($dir))
          {
              if(file_exists($img))
              {
                  //do nothing
              }
              else
              {
              $pdf = new \Spatie\PdfToImage\Pdf(Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.pdf');
              $pdf->saveImage(Yii::getAlias('@webroot').'/data/digital_evaluation/'.$allpapercodes->folder_name.'/'.$allpapercodes->stu_code.'-'.$f.'.jpeg');
              }
              
          }
  }
        
    return $this->render('review', [
            'the' => $allpapercodes,
            't'=>$temp,
            'id'=>$id,
            'q1ma'=>$sum1,
            'q2ma'=>$sum2,
            'q3ma'=>$sum3,
            'q4ma'=>$sum4,
            'qtma'=>$total,
            'total'=>$total,
            'formt'=>$allpapercodes->q_format,
            'sum1'=>$sum1,
            'sum2'=>$sum2,
            'sum3'=>$sum3,
            'sum4'=>$sum4,
            'model'=>$allpapercodes
        
        ]);
        
        }   
	}
	    
    }
    ?>