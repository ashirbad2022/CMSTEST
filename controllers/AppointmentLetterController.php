<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\AppointmentMaster;
use app\modules\academics\models\AppointmentMasterSearch;
use app\modules\academics\models\AppointmentChild;
use app\modules\employee\models\EmpMaster;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use yii\web\Response;
use app\models\Model;
use Mpdf\Mpdf;
/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class AppointmentLetterController extends Controller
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
        $searchModel = new AppointmentMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new AppointmentMaster();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionView($id)
    {
       $model=new EmpMaster();
       $modelChild = AppointmentChild::findOne($id);
       $modelMaster = $this->findModel($modelChild->xam_id);
        if($model->load(Yii::$app->request->post()))
         {
              $html = $this->renderPartial('_appointment_letter_pdf', array(
                'exam_session' => $_POST['EmpMaster']['exam_session'],
                'app_order_no' => $_POST['EmpMaster']['app_order_no'],
                'the_course' => $_POST['EmpMaster']['the_course'],
                'the_sem' => $_POST['EmpMaster']['the_sem'],
                'the_subject' => $_POST['EmpMaster']['the_subject'],
                'the_subject_name' => $_POST['EmpMaster']['the_subject_name'],
                'emp_names' => $_POST['EmpMaster']['emp_names'],
            ));
            //ob_clean();
            return Yii::$app->pdf->exportData('Gandhi Institute for Technology (GIFT)','Appointment_Letter',$html);
         }
       return $this->render('view',['model'=>$model,'modelChild'=>$modelChild,'modelMaster'=>$modelMaster]);
    }
    
  
     public function actionCreate()
    {
        $modelCustomer = new AppointmentMaster;
        $modelsAddress = [new AppointmentChild];
       
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $modelsAddress = Model::createMultiple(AppointmentChild::classname());
            $formDetails = Yii::$app->request->post('AppointmentChild', []);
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
     <strong>Success! </strong> Evaluation Appointment Details Saved.</div>'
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
            'modelsAddress' => (empty($modelsAddress)) ? [new AppointmentChild] : $modelsAddress,
        ]);
    }

     public function actionUpdate($id)
    {
        $modelCustomer = $this->findModel($id);
        $modelsAddress = $modelCustomer->addresses;
        
        if ($modelCustomer->load(Yii::$app->request->post())) {

            $oldIDs = ArrayHelper::map($modelsAddress, 'id', 'id');
            $modelsAddress = Model::createMultiple(AppointmentChild::classname(), $modelsAddress);
            
            Model::loadMultiple($modelsAddress, Yii::$app->request->post());
            
            $deletedIDs = array_diff($oldIDs, array_filter(ArrayHelper::map($modelsAddress, 'id', 'id')));
            
                      // validate all models
           
            $valid = $modelCustomer->validate();
            
            if ($valid) {
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    
                    if ($flag = $modelCustomer->save(false)) {
                        if (!empty($deletedIDs)) {
                            AppointmentChild::deleteAll(['id' => $deletedIDs]);
                        }
                        
                        foreach ($modelsAddress as $modelAddress) {
                            $modelAddress->xam_id = $modelCustomer->id;
                             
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
     <strong>Success! </strong> Evaluation Appointment Details Updated.</div>'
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
            'modelsAddress' => (empty($modelsAddress)) ? [new AppointmentChild] : $modelsAddress,
            
        ]);
    }
    
    protected function findModel($id)
    {
        if (($model = AppointmentMaster::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
