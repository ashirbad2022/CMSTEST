<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversityMarksSearch;
use app\modules\academics\models\UniversitySubjects;
use app\modules\academics\models\UniversitySubjectsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class ImportUniversityMarksController extends Controller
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
     * Lists all Courseoutcome models.
     * @return mixed
     */
    public function actionCreate()
    {
       
        $model = new UniversitySubjects();
       $searchModel = new UniversitySubjectsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

	if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}
        if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['UniversitySubjects'];
		$model->created_by = Yii::$app->getid->getId();
		$model->created_at= new \yii\db\Expression('NOW()');
		if($model->special_mark==''){$model->special_mark=NULL;}
		if($model->special_type==''){$model->special_type=NULL;}
		if($model->save())
			return $this->redirect(['subjectindex']);

            }
	    return $this->render('subjectindex', ['model' => $model, 'searchModel' => $searchModel,'dataProvider' => $dataProvider,]);
    }
    
    public function actionSubjectUpdate($id)
    {
        $model = UniversitySubjects::findOne($id);
	$searchModel = new UniversitySubjectsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

	if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}

        if ($model->load(Yii::$app->request->post())) {
		$model->attributes = $_POST['UniversitySubjects'];
		$model->updated_by = Yii::$app->getid->getId();
		$model->updated_at= new \yii\db\Expression('NOW()');
		if($model->special_mark==''){$model->special_mark=NULL;}
		if($model->special_type==''){$model->special_type=NULL;}
		if($model->save())
           		return $this->redirect(['subjectindex']);
        }
	return $this->render('subjectindex', ['model' => $model, 'searchModel' => $searchModel,'dataProvider' => $dataProvider,]);
    }
    
    public function actionIndex()
    {
        $searchModel = new UniversityMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new UniversityMarks();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }


 public function actionSubjectindex()
    {
        $searchModel = new UniversitySubjectsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->orderBy(['subject_name'=>SORT_DESC]);
        $model = new UniversitySubjects();
        return $this->render('subjectindex', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Displays a single Courseoutcome model.
     * @param integer $id
     * @return mixed
     */
    public function actionView()
    {
        $searchModel = new UniversityMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new UniversityMarks();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
       
    }

    /**
     * Creates a new Courseoutcome model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionImport(){
        $model = new UniversityMarks();
        //$model->addRule(['markfile'],'required');
        //$model->addRule(['markfile'],'file',['extensions'=>'ods,xls,xlsx'],['maxSize'=>1024*1024]);
 
        if(Yii::$app->request->post()){
            $model->markfile = \yii\web\UploadedFile::getInstance($model,'markfile');
            
            if(isset($model->markfile) AND $model->markfile<>''){
                
                $inputFileType = \PHPExcel_IOFactory::identify($model->markfile->tempName);
                $objReader = \PHPExcel_IOFactory::createReader($inputFileType);
                $objPHPExcel = $objReader->load($model->markfile->tempName);
                $sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
                $highestColumm = $objPHPExcel->setActiveSheetIndex(0)->getHighestColumn();
                $highestRow = $objPHPExcel->setActiveSheetIndex(0)->getHighestRow();

                //$baseRow = 3;
                if($sheetData[1]['B']==''){$sheetData[1]['B']="-";}
                if($sheetData[1]['C']==''){$sheetData[1]['C']="-";}
                if($sheetData[1]['D']==''){$sheetData[1]['D']="-";}

                if(!empty($sheetData[2]['D'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                    $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['D'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['D'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['E'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['E'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['E'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['F'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['F'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['F'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['G'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['G'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['G'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['H'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['H'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['H'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['I'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['I'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['I'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['J'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['J'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['J'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['K'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['K'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['K'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['L'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['L'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['L'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['M'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['M'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['M'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['N'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['N'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['N'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['O'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['O'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['O'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['P'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['P'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['P'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['Q'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['Q'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['Q'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['R'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['R'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['R'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['S'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['S'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['S'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['T'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['T'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['T'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['U'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['U'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['U'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['V'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['V'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['V'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['W'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['W'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['W'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['X'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['X'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['X'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['Y'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['Y'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['Y'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                if(!empty($sheetData[2]['Z'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['Z'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['Z'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                
                if(!empty($sheetData[2]['AA'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AA'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AA'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                if(!empty($sheetData[2]['AB'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AB'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AB'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                if(!empty($sheetData[2]['AC'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AC'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AC'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                if(!empty($sheetData[2]['AD'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AD'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AD'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                 if(!empty($sheetData[2]['AE'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AE'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AE'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                if(!empty($sheetData[2]['AF'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AF'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AF'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                if(!empty($sheetData[2]['AG'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AG'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AG'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                 if(!empty($sheetData[2]['AH'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AH'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AH'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }
                
                 if(!empty($sheetData[2]['AI'])){

                for ($baseRow=3; $baseRow <= $highestRow; $baseRow++) { 
                    $modelUniversity = new UniversityMarks;
                    $modelUniversity->stu_regno = $sheetData[$baseRow]['B'];
                    $modelUniversity->stu_semester = $sheetData[1]['A'];
                     $modelUniversity->exam_name = $sheetData[1]['B'];
                    $modelUniversity->sess = $sheetData[1]['C'];
                    $modelUniversity->result_pub = $sheetData[1]['D'];
                    $modelUniversity->paper_code = (string)$sheetData[2]['AI'];
                    $modelUniversity->grade = (string)$sheetData[$baseRow]['AI'];
                    if($modelUniversity->grade!='')
                    $modelUniversity->save(false);
                                    }
                }

                
                if($baseRow>3)
                {
                    Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Data imported.</div>'
  );
                }
                else
                {
                  Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Something went wrong. Please try again with properly formatted excel sheet.</div>'
  );  
                }
            }else{
                Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Error in Excel Sheet.</div>'
  );
            }
        }
 
        return $this->redirect(['index']);
    }

    /**
     * Updates an existing Courseoutcome model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
   public function actionUpdate($id)
    {
        $model = $this->findModel($id);
    $searchModel = new UniversityMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['UniversityMarks'];
        

                
        if($model->save())
        {   
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Student\'s Grade/SGPA Updated.</div>'
  );
            return $this->redirect(['index']);
        }
        else
        {

            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> Student\'s Grade/SGPA Updation Failed.</div>'
  );

            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                ]);
        }
            
        } else {
            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            ]);
        }
    }

    /**
     * Deletes an existing Courseoutcome model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
    $model = UniversityMarks::findOne($id);
    
    if(isset($model))
    {
      $models = UniversityMarks::find()->andWhere(['stu_regno'=>$model->stu_regno, 'paper_code'=>$model->paper_code, 'stu_semester'=>$model->stu_semester, 'grade'=>$model->grade])->all();  
    }
    if(isset($models))
    {
        foreach($models as $m)
        {
            $m->delete();
        }
    }
    

        return $this->redirect(['index']);
    }

    /**
     * Finds the Courseoutcome model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Courseoutcome the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UniversityMarks::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
