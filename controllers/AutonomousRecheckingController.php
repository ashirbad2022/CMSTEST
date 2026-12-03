<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\academics\models\Examination;
use app\modules\academics\models\ExaminationSearch;
use app\modules\academics\models\ExaminationAllSearch;
use app\modules\academics\models\ExaminationactiveSearch;
use app\modules\academics\models\ImprovementMasterSearch;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\StudentMarksSearch;
use app\modules\academics\models\ImprovementapplyDate;
use app\modules\academics\models\ImprovementapplyreqDate;
use app\modules\academics\models\ImprovementapplyDateSearch;
use app\modules\academics\models\ImprovementapplyreqDateSearch;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterSearch;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversityMarksSearch;
use app\modules\academics\models\ImprovementMaster;
use app\modules\fees\models\StudentDemandEntry;
use app\modules\student\models\ImprovementtestCart;
use app\modules\student\models\ImprovementtestCartSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;


/**
 * ExaminationController implements the CRUD actions for Examination model.
 */
class AutonomousRecheckingController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'batchinforeportexcel' => ['post'],
                    
                ],
            ],
        ];
    }

    /**
     * Lists all Examination models.
     * @return mixed
     */
     
     
    
    public function actionIndex()
    {
        $searchModel = new ImprovementapplyDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['application_type'=>'Rechecking'])->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementapplyDate();
        return $this->render('_applicant_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
       
    }
    
public function actionApplicantList($id)
    {
        
       if(isset($id))
       {
        $the=ImprovementapplyDate::findOne($id);   
        if((strtotime(date('Y-m-d'))>=strtotime($the->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($the->end_date)))
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['index']);
    exit;       
        } 
        else
        {
        $searchModel = new ImprovementtestCartSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['appl_id'=>$id]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementtestCart();
        return $this->render('_applicant_list', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id
        ]);
        }
        
       }
       else
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['applicant']);
    exit;       
       }
       
    }
   
    protected function findModel($id)
    {
        if (($model = ImprovementtestCart::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    } 
   
   public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'recheckupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementtestCart::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'rechecked_mark') { 
                        $newModelorg=ImprovementtestCart::findOne($model->id);
                       if(isset($newModelorg))
                       {
                         
                       $newModelorg->rechecked_entryby=Yii::$app->getid->getId();
                       $newModelorg->rechecked_entrytime=new \yii\db\Expression('NOW()');
                       $newModelorg->update(false);
                       }
                        // selective validation by attribute
                     if(isset($value) AND $value!='')
                     {
                       $newModel=EvaluatorMaster::findOne(['recheck_cartid'=>$model->id]);
                       if(isset($newModel))
                       {
                       $newModel->mark_secured=$value;
                       $newModel->update(false);
                       }
                       else
                       {
                       $anewModel=new EvaluatorMaster();
                       $anewModel->mark_secured=$value;
                       $anewModel->is_recheck='Y';
                       $anewModel->recheck_cartid=$model->id;
                       $anewModel->subject_code=$model->subject_code;
                       $anewModel->semester=$model->semester;
                       $anewModel->stu_regd=$model->studentBy->stu_unique_id;
                       $anewModel->semester=$model->semester;
                       $anewModel->save(false);
                       }
                       return $value;
                     }
                     else
                     {
                       $bnewModel=EvaluatorMaster::findOne(['recheck_cartid'=>$model->id]);
                       if(isset($bnewModel))
                       {
                       $bnewModel->delete();
                       }
                      
                     return $value;
                     }
                           // return formatted value if desired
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
