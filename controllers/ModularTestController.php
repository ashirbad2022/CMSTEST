<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\SectionhousesubjectteacherSearch;
use app\modules\academics\models\ModularTestAttendance;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\HttpException;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
use kartik\grid\EditableColumnAction;
/**
 * StudentAttendanceController implements the CRUD actions for StudentAttendance model.
 */
class ModularTestController extends Controller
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

public function actionAbsentList()
{
    $list = ModularTestAttendance::find()
        ->select(['shst_batch_id', 'shst_semester'])
        ->where(['student_attendance_present_absent' => [2, 3]])   // absent + debarred
        ->groupBy(['shst_batch_id', 'shst_semester'])
        ->orderBy(['shst_batch_id' => SORT_ASC, 'shst_semester' => SORT_ASC])
        ->all();

    return $this->render('absent_list', [
        'list' => $list
    ]);
}


    public function actionAbsentSummary()
{
    $batch = Yii::$app->request->get('batch');
    $semester = Yii::$app->request->get('sem');

    // Fetch all absent records grouped by batch + semester
    $data = ModularTestAttendance::find()
        ->where(['student_attendance_present_absent' => 2])
        ->andWhere(['shst_batch_id' => $batch])
        ->andWhere(['shst_semester' => $semester])
        ->orderBy(['shst_section_house_id' => SORT_ASC])
        ->all();
        
    

    return $this->render('absent_summary', [
        'data' => $data,
        'batch' => $batch,
        'semester' => $semester,
    ]);
}


    /**
     * Lists all StudentAttendance models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SectionhousesubjectteacherSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('subjectBy')->andWhere(['teacher_type'=>'M','subject_type'=>'T']);
        $dataProvider->pagination->pageSize = 30;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionReport()
    {
        return $this->render('index_report');
    }
    
    public function actionCreate($id)
    {
        $modelx = new ModularTestAttendance();
       
        return $this->render('create', [
            'model' => $modelx,
            'did' => $id,
            ]);
    }
    
    public function actionAttendancereport($val)
    {
        return $this->render('viewattendance', [
            'val' => $val,
            ]);
    }
    
    
    public function actionSave()
    {
        $model1 = new ModularTestAttendance();
        $c=0;
        
        if ($model1->load(Yii::$app->request->post())) {
         $key = '';
    $keys = array_merge(range(0, 9), range('a', 'z'));

    for ($i = 0; $i < 50; $i++) {
        $key .= $keys[array_rand($keys)];
    }

   


        $uniqestring=$key;
        $uniqestring.=md5(time() . mt_rand(1,1000000));
        $thevaluesare=$_POST['StuMaster'];
        foreach($thevaluesare as $v)
        {
            $saveModel=new ModularTestAttendance();
            $saveModel->which_modul=$model1->which_modul;
            $saveModel->student_attendance_date=Yii::$app->formatter->asDate($model1->student_attendance_date, 'yyyy-MM-dd');
            $saveModel->student_attendance_present_absent=$v['student_marks_present_absent'];
            $saveModel->student_attendance_master_id=$v['stu_master_id'];
            $saveModel->shst_master_id=$model1->shst_master_id;
            $saveModel->shst_course_id =$model1->shst_course_id;
            $saveModel->shst_batch_id =$model1->shst_batch_id;
            $saveModel->shst_semester =$model1->shst_semester;
            $saveModel->shst_section_house_type =$model1->shst_section_house_type;
            $saveModel->shst_section_house_id =$model1->shst_section_house_id;
            $saveModel->shst_subject_id =$model1->shst_subject_id;
            $saveModel->shst_teacher_emp_user_id =$model1->shst_teacher_emp_user_id;
            $saveModel->created_at =new \yii\db\Expression('NOW()');
            $saveModel->created_by =Yii::$app->getid->getId();
            $saveModel->rand_str =$uniqestring;
            if($saveModel->save(false))
            {
                $c++;
            }
            
        }
           
        }
        
        if($c>0)
        {
            
    Yii::$app->session->setFlash('msgg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Attendance Saved.</div>'
  );
        }
       return $this->redirect(['index']);
    }

   
    protected function findModel($id)
    {
        if (($model = SectionHouseSubjectTeacher::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

   
}
