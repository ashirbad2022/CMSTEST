<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\StuAdmitCard;
use app\modules\academics\models\StuAdmitCardSearch;
use app\modules\academics\models\Admitcardmaster;
use app\modules\academics\models\AdmitcardmasterSearch;
use app\modules\academics\models\Examinationsitting;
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
class AdmitcardController extends Controller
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
        $searchModel = new AdmitcardmasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Admitcardmaster();
        return $this->render('index', [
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
    
    public function actionStudents($id)
    {
       $stumodel = $this->findModel($id);
       if($stumodel->studenttable_status==0)
       {
$ex_det=Examinationsitting::find()->select(['section_name','s_type'])->andWhere(['xam_id'=>$id])->groupBy(['section_name','s_type'])->all();



if(!is_null($ex_det))
{
    foreach($ex_det as $e_d)
    {
        
        if($e_d->s_type=='S')
{
$student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$stumodel->batch_name,'stu_master_section_id'=>$e_d->section_name,'is_status'=>0,'stu_master_stu_status_id'=>0])->all();
if(!is_null($student_data))
{
    $rows = [];
foreach ($student_data as $s_d) {
    $rows[] = [
        's_id' => $s_d->stu_master_id,
        'e_id' => $id,
        'downl_status' => 1,
    ];
}

if (!empty($rows)) {
    $values = [];
foreach ($rows as $row) {
    $values[] = "(".(int)$row['s_id'].", ".(int)$row['e_id'].", ".(int)$row['downl_status'].")";
}
$valueString = implode(", ", $values);
$sql = "INSERT IGNORE INTO stu_admitcard (s_id, e_id, downl_status) VALUES $valueString";
Yii::$app->db->createCommand($sql)->execute();
}
}
}
else
{
$student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$stumodel->batch_name,'student_master_house_id'=>$e_d->section_name,'is_status'=>0,'stu_master_stu_status_id'=>0])->all();  
if(!is_null($student_data))
{
    $rows = [];
foreach ($student_data as $s_d) {
    $rows[] = [
        's_id' => $s_d->stu_master_id,
        'e_id' => $id,
        'downl_status' => 1,
    ];
}

if (!empty($rows)) {
    $values = [];
foreach ($rows as $row) {
    $values[] = "(".(int)$row['s_id'].", ".(int)$row['e_id'].", ".(int)$row['downl_status'].")";
}
$valueString = implode(", ", $values);
$sql = "INSERT IGNORE INTO stu_admitcard (s_id, e_id, downl_status) VALUES $valueString";
Yii::$app->db->createCommand($sql)->execute();
}
}
}  



        
    }
}
        $searchModel = new StuAdmitCardSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['e_id'=>$id]);
        
        
        $model= new StuAdmitCard();
        return $this->render('_students', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id,
        ]);
       }
       else
       {
        $searchModel = new StuAdmitCardSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['e_id'=>$id]);
        
        $model= new StuAdmitCard();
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
        $modelCustomer = new Admitcardmaster;
        $modelsAddress = [new Examinationsitting];
       
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $modelsAddress = Model::createMultiple(Examinationsitting::classname());
            $formDetails = Yii::$app->request->post('Examinationsitting', []);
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
     <strong>Success! </strong> Admit Card Details Saved.</div>'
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
            'modelsAddress' => (empty($modelsAddress)) ? [new Examinationsitting] : $modelsAddress,
        ]);
    }

     public function actionUpdate($id)
    {
        $modelCustomer = $this->findModel($id);
        $modelsAddress = $modelCustomer->addresses;
        
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($modelsAddress, 'id', 'id');
            $modelsAddress = Model::createMultiple(Examinationsitting::classname(), $modelsAddress);
            
            Model::loadMultiple($modelsAddress, Yii::$app->request->post());
            
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsAddress, 'id', 'id')));
            
                      // validate all models
           
            $valid = $modelCustomer->validate();
            
            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    
                    if ($flag = $modelCustomer->save(false)) {
                        if (!empty($deletedIDs)) {
                            Examinationsitting::deleteAll(['id' => $deletedIDs]);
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
            'modelsAddress' => (empty($modelsAddress)) ? [new Examinationsitting] : $modelsAddress,
            
        ]);
    }
    
    protected function findModel($id)
    {
        if (($model = Admitcardmaster::findOne($id)) !== null) {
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
               'modelClass' => StuAdmitCard::className(),                // the update model class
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
