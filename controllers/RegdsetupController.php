<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\StuRegd;
use app\modules\academics\models\StuRegdSearch;
use app\modules\academics\models\Sturegdmaster;
use app\modules\academics\models\SturegdmasterSearch;
use app\modules\academics\models\RegdSection;
use app\modules\student\models\StuMaster;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use yii\web\Response;
use app\models\Model;
use Mpdf\Mpdf;
use kartik\grid\EditableColumnAction;
/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class RegdsetupController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'docs-download' => ['post'],
                ],
            ],
        ];
    }

public function actionRegistrationIndex($id)  
{
   $searchModel = new StuRegdSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['submit_status'=>0,'e_id'=>$id]);
        $dataProvider->pagination = false;
        $model = new StuRegd();
        return $this->render('index_already_registered', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);  
}
    
public function actionPdfgenerate()
    {
        if(!is_null($_POST['dem_id']))
        {
        $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => $_POST['dem_id'],
                'batch'=>$_POST['_batch'],
                's_type'=>$_POST['_stype'],
                'sect'=>$_POST['_section'],
                'xam'=>$_POST['_exam'],
                
            ));
            //ob_clean();
            return Yii::$app->pdf->exportData('Gandhi Institute for Technology (GIFT)','Admit_Card',$html);
        }

    }
            
 public function actionIndex()
    {
        $searchModel = new SturegdmasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Sturegdmaster();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionStudent()
    {
          $nodel=new StuRegd();
          if($nodel->load(Yii::$app->request->post()))
          {
              $mnodel=StuRegd::findOne($nodel->a_id);
              $mnodel->at_timre=new \yii\db\Expression('NOW()');
              $mnodel->submit_status=0;
              $mnodel->save();
          }
        if(Yii::$app->user->can('/academics/regdsetup/student')) {
            $isstu=\app\modules\student\models\StuMaster::find()->andWhere(['stu_master_user_id'=>Yii::$app->getid->getId()])->One();
            if(isset($isstu))
            {
	    $counterhereis=\app\modules\academics\models\Sturegdmaster::find()->joinWith('addresses')->andWhere(['batch_name'=>$isstu->stu_master_batch_id])->andWhere(['OR',['s_type'=>'S','section_name'=>$isstu->stu_master_section_id],['s_type'=>'H','section_name'=>$isstu->student_master_house_id]])->andWhere(['>=','exam_date',date('Y-m-d')])->orderBy(['sem_regd.id'=>SORT_DESC])->one();
	  
	    if(isset($counterhereis))
	    {
	        $model=new StuRegd();
	    return $this->render('_stuform', [
            'counterhereis' => $counterhereis,
            'model'=>$model,
            'house'=>$isstu->student_master_house_id,
            'secsu'=>$isstu->stu_master_section_id,
        ]);
		 
	}
            }
        }
        
        
    }
    
    public function actionView($id)
    {
       
        return $this->render('view', [
            'id' => $id,
        ]);
    }
    
    public function actionStudents($id)
    {
       $stumodel = RegdSection::findOne($id);
       
       if(!isset($stumodel->studenttable_status))
       {
           $mainmodel= Sturegdmaster::findOne($stumodel->xam_id);
         

  if($stumodel->s_type=='S')
  {
  $student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$mainmodel->batch_name,'stu_master_section_id'=>$stumodel->section_name,'is_status'=>0])->all();
  }
  else if($stumodel->s_type=='H')
  {
  $student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$mainmodel->batch_name,'student_master_house_id'=>$stumodel->section_name,'is_status'=>0])->all();      
  }
      
if(isset($student_data))
{
    foreach($student_data as $s_d)
    {
     $newModel=new StuRegd();
     $newModel->s_id=$s_d->stu_master_id;
     $newModel->e_id=$id;
     $newModel->downl_status=1;
     $newModel->save();
    }
}
 $stumodel->studenttable_status=0;
 $stumodel->save();
 $searchModel = new StuRegdSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['e_id'=>$id]);
        $dataProvider->pagination->pageSize = 0;
        
        $model= new StuRegd();
        return $this->render('_students', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id,
        ]);
}
       
       
       else
       {
           
        $searchModel = new StuRegdSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['e_id'=>$id]);
        $dataProvider->pagination->pageSize = 0;
        $model= new StuRegd();
        return $this->render('_students', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id,
        ]);
       }
        
    }
    
  
     public function actionCreate()
    {
        $modelCustomer = new Sturegdmaster;
        $modelsAddress = [new RegdSection];
       
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $modelsAddress = Model::createMultiple(RegdSection::classname());
            $formDetails = Yii::$app->request->post('RegdSection', []);
            Model::loadMultiple($modelsAddress, Yii::$app->request->post());
            
          
            // ajax validation
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ArrayHelper::merge(
                    ActiveForm::validateMultiple($modelsAddress),
                    ActiveForm::validate($modelCustomer)
                );
            }

            
            // validate all models
            $modelCustomer->created_by = Yii::$app->getid->getId();
		    $modelCustomer->created_at= new \yii\db\Expression('NOW()');
		    
		  
		
		   
            $valid = $modelCustomer->validate();
            
           

            if ($valid) {
               
                $transaction = \Yii::$app->db->beginTransaction();

                try {
                    
                    if ($flag = $modelCustomer->save(false)) {
                        foreach ($modelsAddress as $modelAddress) {
                            $modelAddress->xam_id = $modelCustomer->id;
                            $modelAddress->exam_date=Yii::$app->dateformatter->getDateFormat($modelAddress->exam_date);
                            $modelAddress->s_type=substr($modelAddress->section_name, 0, 1);
                            $modelAddress->section_name=substr($modelAddress->section_name, 1);
                            if (! ($flag = $modelAddress->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                  
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Registration Setup Details Saved.</div>'
  );
                        return $this->redirect(['index']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
        }

        return $this->render('create', [
            'modelCustomer' => $modelCustomer,
            'modelsAddress' => (empty($modelsAddress)) ? [new RegdSection] : $modelsAddress,
        ]);
    }

     public function actionUpdate($id)
    {
        $modelCustomer = $this->findModel($id);
        $modelsAddress = $modelCustomer->addressesx;
        
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($modelsAddress, 'id', 'id');
            $modelsAddress = Model::createMultiple(RegdSection::classname(), $modelsAddress);
            
            Model::loadMultiple($modelsAddress, Yii::$app->request->post());
            
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsAddress, 'id', 'id')));
            
                      // validate all models
           
            $valid = $modelCustomer->validate();
            
            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    
                    if ($flag = $modelCustomer->save(false)) {
                        if (!empty($deletedIDs)) {
                            RegdSection::deleteAll(['id' => $deletedIDs]);
                        }
                        
                        foreach ($modelsAddress as $modelAddress) {
                            $modelAddress->xam_id = $modelCustomer->id;
                             
                            $modelAddress->exam_date=Yii::$app->dateformatter->getDateFormat($modelAddress->exam_date);
                            $is_it=substr($modelAddress->section_name, 0, 1);
                            if($is_it=='S' or $is_it=='H')
                            {
                            $modelAddress->s_type=$is_it;   
                            $modelAddress->section_name=substr($modelAddress->section_name, 1);
                            }
                            
                            
                            if (! ($flag = $modelAddress->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                
                                       }
                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Admit Card Details Updated.</div>'
  );
                        return $this->redirect(['index']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            }
        }

        return $this->render('update', [
            'modelCustomer' => $modelCustomer,
            'modelsAddress' => (empty($modelsAddress)) ? [new RegdSection] : $modelsAddress,
            
        ]);
    }
    
    protected function findModel($id)
    {
        if (($model = Sturegdmaster::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
    
    public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'downloadupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StuRegd::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'downl_status') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
