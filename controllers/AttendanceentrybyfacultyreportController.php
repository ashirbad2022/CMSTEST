<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Attendanceentrybyfacultyreport;
use app\modules\academics\models\AttendanceentrybyfacultyreportSearch;
use app\modules\academics\models\AttendanceentrybyfacultyreportfilterbydateSearch;
use app\modules\academics\models\StudentattendancespecialSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\HttpException;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;

/**
 * StudentAttendanceController implements the CRUD actions for StudentAttendance model.
 */
class AttendanceentrybyfacultyreportController extends Controller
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
     * Lists all StudentAttendance models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AttendanceentrybyfacultyreportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Attendanceentrybyfacultyreport();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
  public function actionUpdateDate($code)
    {   $model=new \app\modules\academics\models\StudentAttendance;
        if ($model->load(Yii::$app->request->post()))
        {
          
           if( \Yii::$app->db->createCommand("UPDATE student_attendance SET student_attendance_date=:column1 WHERE rand_str=:id")
->bindValue(':id', $code)
->bindValue(':column1', Yii::$app->formatter->asDate($model->student_attendance_date, 'yyyy-MM-dd'))
->execute())
{
     Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Attendance Date Updated.</div>'
  );
}
return $this->redirect(['index']);
    exit;
        }
        
         $model = \app\modules\academics\models\StudentAttendance::findOne(['rand_str'=>$code]);
         return $this->renderAjax('_ingredients', [
            'model' => $model,
            'code' => $code,]);
            
    }
    /**
     * Displays a single StudentAttendance model.
     * @param string $id
     * @return mixed
     */
    public function actionView()
    {
$datefrom='';
$dateto='';
if (isset($_GET['fromdate'])){$datefrom= $_GET['fromdate'];}
if (isset($_GET['todate'])){$dateto= $_GET['todate'];}
if (isset($_POST['Attendanceentrybyfacultyreport']['fm_date'])){$datefrom= $_POST['Attendanceentrybyfacultyreport']['fm_date'];}
if (isset($_POST['Attendanceentrybyfacultyreport']['to_date'])){$dateto= $_POST['Attendanceentrybyfacultyreport']['to_date'];}




      if ($datefrom!='' AND $dateto!='')
      {
      $searchModel = new AttendanceentrybyfacultyreportfilterbydateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['>=','student_attendance_date',Yii::$app->formatter->asDate($datefrom, 'yyyy-MM-dd')])->andWhere(['<=','student_attendance_date',Yii::$app->formatter->asDate($dateto, 'yyyy-MM-dd')]);
        
      }
      else if ($datefrom!='' AND $dateto=='')
      {
      $searchModel = new AttendanceentrybyfacultyreportfilterbydateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['>=','student_attendance_date',Yii::$app->formatter->asDate($datefrom, 'yyyy-MM-dd')]);
       
      }
      else if ($datefrom=='' AND $dateto!='')
      {
      $searchModel = new AttendanceentrybyfacultyreportfilterbydateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['<=','student_attendance_date',Yii::$app->formatter->asDate($dateto, 'yyyy-MM-dd')]);
      

      }
      else if ($datefrom=='' AND $dateto=='')
      {
      $searchModel = new AttendanceentrybyfacultyreportfilterbydateSearch();
      $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> All data showing as no from date and to date given.</div>'
  );
       }
        $model = new Attendanceentrybyfacultyreport();
        return $this->render('view',[
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'fromdate' => $datefrom,
            'todate' => $dateto,
            
        ]);
    }

    /**
     * Creates a new StudentAttendance model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new StudentAttendance();

        if ($model->load(Yii::$app->request->post()))
        {
            if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
                    }
           //echo $model->shst_master_id;
        $d1 = strtotime($model->student_attendance_classstarttime);
  $d2 = strtotime($model->student_attendance_classendtime);
   $diff = $d2-$d1;

if ($diff <= '0')
  {

    Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Class Start time and Class End time are invalid.</div>'
  );
    return $this->redirect(['index']);
    exit;
  }


       

        $aft_explode=explode('-',$model->shst_master_id);
        
        $subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $aft_explode[7], 'is_status' => 0])->all();

        if(count($subjectrow)>0)
        {
          foreach ($subjectrow as $subjectkey) {
              $subject= $subjectkey->subject_type;
              }
        }
       

       ////////////////////FETCH ALL STUDENT DATA///////////////
       
 if($subject=='T'){

if ($aft_explode[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

if ($aft_explode[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}
}




if($subject=='V'){

if ($aft_explode[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'vcourse1'=>$con[7], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

if ($aft_explode[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'vcourse1'=>$con[7], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}
}



if($subject=='H'){

if ($aft_explode[5]=='S'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'honors'=>'Y', 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

if ($aft_explode[5]=='H'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'honors'=>'Y', 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}
}



if($subject=='L'){

if ($aft_explode[5]=='S' AND $con[8]=='GR1'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'grop'=>1, 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}


if ($aft_explode[5]=='S' AND $con[8]=='GR2'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'grop'=>2, 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}


if ($aft_explode[5]=='S' AND $con[8]=='ALL'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'stu_master_section_id'=>$aft_explode[6], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}



if ($aft_explode[5]=='H' AND $con[8]=='GR1'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'grop'=>1, 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

if ($aft_explode[5]=='H' AND $con[8]=='GR2'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'grop'=>2, 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

if ($aft_explode[5]=='H' AND $con[8]=='ALL'){
$studentrows = \app\modules\student\models\StuMaster::find()->where(['stu_master_course_id' => $aft_explode[2], 'stu_master_batch_id' => $aft_explode[3], 'student_master_house_id'=>$aft_explode[6], 'is_status' => 0])->all();
if(count($studentrows)>0){

foreach ($studentrows as $thesearethestudents) {

    $studentinforows = \app\modules\student\models\StuInfo::find()->where(['stu_info_stu_master_id' => $thesearethestudents->stu_master_id])->all();
if(count($studentinforows)>0)
{
    foreach ($studentinforows as $keystudents) {
      $allstudents[]=$keystudents->stu_info_id.','.$thesearethestudents->stu_master_id.','.$thesearethestudents->stu_master_user_id;
    }

}   
}
}
}

}

//echo $subject;
//echo(count($allstudents));

foreach ($allstudents as $allstudentsx) {

    $thehuge_explode=explode(',',$allstudentsx);
    $modelx = new StudentAttendance();
    $modelx->load(Yii::$app->request->post());
    $modelx->created_by = Yii::$app->getid->getId();
    $modelx->created_at= new \yii\db\Expression('NOW()');
    $modelx->is_status = 0;

    $modelx->student_attendance_student_id=$thehuge_explode[0];
    $modelx->student_attendance_master_id=$thehuge_explode[1];
    $modelx->student_attendance_user_id=$thehuge_explode[2];

    $modelx->shst_teacher_user_id= $aft_explode[0];
        $modelx->shst_teacher_emp_info_id= $aft_explode[0];
        $modelx->shst_teacher_emp_master_id= $aft_explode[0];

        $modelx->shst_master_id= $aft_explode[1];
        $modelx->shst_course_id= $aft_explode[2];
        $modelx->shst_batch_id= $aft_explode[3];
        $modelx->shst_semester= $aft_explode[4];
        $modelx->shst_section_house_type= $aft_explode[5];
        $modelx->shst_section_house_id= $aft_explode[6];
        $modelx->shst_subject_id= $aft_explode[7];
        $modelx->student_group= $aft_explode[8];
        $modelx->shst_subject_type= $subject;
$modelx->student_attendance_date=Yii::$app->formatter->asDate($modelx->student_attendance_date, 'yyyy-MM-dd');
        //echo $modelx->student_attendance_date;
        //exit;
            

    //echo $thehuge_explode[0];
    //echo"<br>";
   //$value = ArrayHelper::getValue($model->student_attendance_student_id, $thehuge_explode[0]);
   //echo"$value";

 if (is_array($model->student_attendance_student_id)){

foreach ($model->student_attendance_student_id as $key => $value){


if($thehuge_explode[0] == $model->student_attendance_student_id[$key]){
$modelx->student_attendance_present_absent=0;
break;
}
else
{
$modelx->student_attendance_present_absent=1;
}
}
}

else {
Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> You can\'t take attendance without a single student present in your class.</div>'
  );
return $this->redirect(['index']);
exit;
}

//echo $modelx->student_attendance_classstarttime;
//exit;
 






  if ($modelx->save()){ Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Attendance taken.</div>'
  );} 
  else { Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Attendance already taken or You are trying to take attendance of multiple classes at the same time of the day.</div>'
  );}  

}







        //////////////////END STUDENT FETCH/////////////////////

            
        //foreach ($model->student_attendance_student_id as $key => $value) {
            
            //$modelx->load(Yii::$app->request->post());
            //$modelx->student_attendance_student_id=$model->student_attendance_student_id[$key];
            

        
        //}
        return $this->redirect(['index']);
        }
        
        else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing StudentAttendance model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->student_attendance_id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing StudentAttendance model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the StudentAttendance model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return StudentAttendance the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StudentAttendance::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actions() 
    {
      return [
    'toggle' => [
        'class' => ToggleAction::className(),
        'modelClass' => 'app\modules\academics\models\StudentAttendance',
        'attribute' => 'student_attendance_present_absent',
        // Uncomment to enable flash messages
        'setFlash' => true,
    ],
      ];
    } 
}
