<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\employee\models\EmpMaster;
use app\modules\academics\models\EmpMasterAcademicPerformanceSearch;
use app\modules\academics\models\Tablesheetfloormanager;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class AcademicperformancereportController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Sectionhousesubjectteacher models.
     * @return mixed
     */
     
    public function actionExportExcel($fromdate,$todate,$student_batch,$branch_of_study)
    {
       
    	$model = new EmpMaster();
    	 $from=Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd');
  $to=Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd');
  
             
            $searchModel = new EmpMasterAcademicPerformanceSearch();
            
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

         if(Yii::$app->user->can('/academics/academicperformancereportall/index'))
        {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $consider_emps= Tablesheetfloormanager::find()->select('faculty_present')->distinct()->andWhere(['class_cancelled'=>'0'])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->asArray();
            
             
            
            if(!is_null($consider_emps))
            {
              
              
                $dataProvider->query->andWhere(['emp_master.emp_master_user_id'=>$consider_emps]);
            }
           
            
        }
        else {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $consider_emps= Tablesheetfloormanager::find()->andWhere(['class_cancelled'=>'0'])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->andWhere(['faculty_present'=>Yii::$app->getid->getId()])->all();
             if(!is_null($consider_emps))
            {
            $dataProvider->query->andWhere(['emp_master.emp_master_user_id' => Yii::$app->getid->getId()]);
            }
           
        }
            
    		$file = $this->renderPartial('EmpMasterPerformanceExportPdfExcel', array( 'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'fromdate' => $fromdate,
            'todate' => $todate,
            'student_batch' => $student_batch,
            'branch_of_study' => $branch_of_study,));
            $fileName = "excel_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];

            return Yii::$app->excel->exportExcel($file, $fileName, $options);

       
}

    public function actionIndex()
    {
       
         $model = new EmpMaster();
        if($model->load(Yii::$app->request->post()))
        {
            
$datefrom='';
$dateto='';

$batchfilter='';
$branchfilter='';


if (isset($_POST['EmpMaster']['fm_date'])){$datefrom= $_POST['EmpMaster']['fm_date'];}

if (isset($_POST['EmpMaster']['to_date'])){$dateto= $_POST['EmpMaster']['to_date'];}

if(empty($datefrom) OR empty($dateto)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Please choose correct dates.')."</b>");
    				return $this->redirect(['index']);
    		}
    		
    		
if(strtotime($datefrom) > strtotime($dateto)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Please choose correct dates.')."</b>");
    				return $this->redirect(['index']);
    		}    		

            $from=Yii::$app->formatter->asDate($datefrom, 'yyyy-MM-dd');
  $to=Yii::$app->formatter->asDate($dateto, 'yyyy-MM-dd');
  
             
            $searchModel = new EmpMasterAcademicPerformanceSearch();
        
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

         if(Yii::$app->user->can('/academics/academicperformancereportall/index'))
        {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $consider_emps= Tablesheetfloormanager::find()->select('faculty_present')->distinct()->andWhere(['class_cancelled'=>'0'])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->asArray();
            
             
            
            if(!is_null($consider_emps))
            {
              
                $dataProvider->query->andWhere(['emp_master.emp_master_user_id'=>$consider_emps]);
            }
            else
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No class were held for selected options.')."</b>");
    				return $this->redirect(['index']);   
            }
           
            
        }
        else {
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $consider_emps= Tablesheetfloormanager::find()->andWhere(['class_cancelled'=>'0'])->andWhere(['>=','today_date',$from])->andWhere(['<=','today_date',$to])->andWhere(['faculty_present'=>Yii::$app->getid->getId()])->all();
             if(!is_null($consider_emps))
            {
            $dataProvider->query->andWhere(['emp_master.emp_master_user_id' => Yii::$app->getid->getId()]);
            }
            else
            {
            \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No class were taken by you for selected options.')."</b>");
    				return $this->redirect(['index']);    
            }
        }



if (isset($_POST['EmpMaster']['student_batch'])){$batchfilter= $_POST['EmpMaster']['student_batch'];}
if (isset($_POST['EmpMaster']['branch_of_study'])){$branchfilter= $_POST['EmpMaster']['branch_of_study'];}

      
        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'fromdate' => $datefrom,
            'todate' => $dateto,
            'student_batch' => $batchfilter,
            'branch_of_study' => $branchfilter,
        ]);
           
        }
       else
       {
        return $this->render('index', [
            'model' => $model,
                    ]);   
       }
       
        
    }

    /**
     * Displays a single Sectionhousesubjectteacher model.
     * @param integer $id
     * @return mixed
     */
   
       /**
     * Finds the Sectionhousesubjectteacher model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Sectionhousesubjectteacher the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = EmpMaster::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
