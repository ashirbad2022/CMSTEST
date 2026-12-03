<?php
namespace app\modules\academics\controllers;

use Yii;
use arogachev\excel\import\basic\Importer;
use yii\web\UploadedFile;
use PHPExcel;
use PHPExcel_IOFactory;
use yii\helpers\Html;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterSearch;
use app\modules\academics\models\EvaluatorMastergroupSearch;
use app\modules\academics\models\AutonomousStudentBatchSemesterSearch;
use app\modules\academics\models\AutonomousStudentBatchSemesternSearch;
use \app\modules\academics\models\SemesterDefined;
use app\models\User;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;

class AutonomousMarkviewController extends \yii\web\Controller
{
    
     public function actionAutonomouspublish()
    {
      if(isset($_POST['_dda']))
      {
        foreach($_POST['_dda'] as $_d)
            {
                $model=new AutonomousMarks;
                unset($stutocheck);
                $par=explode('^',$_d);
                foreach($par as $p)
                {
                $p2= explode(',',$p);
               
                if($p2[0]=='stu_id') 
                $model->stu_id=$p2[1];
                else if($p2[0]=='stu_regd') 
                $model->stu_regd=$p2[1];
                else if($p2[0]=='course') 
                $model->course=$p2[1];
                else if($p2[0]=='batch') 
                $model->batch=$p2[1];
                else if($p2[0]=='branch') 
                $model->branch=$p2[1];
                else if($p2[0]=='semester') 
                $model->semester=$p2[1];
                else if($p2[0]=='subject_type') 
                $model->subject_type=$p2[1];
                else if($p2[0]=='subject_code') 
                $model->subject_code=$p2[1];
                else if($p2[0]=='subject_name') 
                $model->subject_name=$p2[1];
                else if($p2[0]=='full_mark') 
                $model->full_mark=$p2[1];
                else if($p2[0]=='internal_fullmark') 
                $model->internal_fullmark=$p2[1];
                else if($p2[0]=='subject_credit') 
                $model->subject_credit=$p2[1];
                else if($p2[0]=='credit_index') 
                $model->credit_index=$p2[1];
                else if($p2[0]=='end_sem') 
                $model->end_sem=$p2[1];
                else if($p2[0]=='external') 
                $model->external=$p2[1];

                else if($p2[0]=='internal') 
                $model->internal=$p2[1];
                else if($p2[0]=='mid_semfullmark') 
                $model->mid_semfullmark=$p2[1];
                else if($p2[0]=='mid_sem') 
                $model->mid_sem=$p2[1];
                else if($p2[0]=='eod_mid_sem') 
$model->eod_mid_sem=$p2[1];
else if($p2[0]=='eod_cie') 
$model->eod_cie=$p2[1];
                else if($p2[0]=='sps_fullmark') 
                $model->sps_fullmark=$p2[1];
                else if($p2[0]=='subject_specific_project') 
                $model->subject_specific_project=$p2[1];
                else if($p2[0]=='minip_fullmark') 
                $model->minip_fullmark=$p2[1];
                else if($p2[0]=='mini_project') 
                $model->mini_project=$p2[1];
                else if($p2[0]=='assignment_fullmark') 
                $model->assignment_fullmark=$p2[1];
                else if($p2[0]=='assignment') 
                $model->assignment=$p2[1];
                else if($p2[0]=='sptest_fullmark') 
                $model->sptest_fullmark=$p2[1];
                else if($p2[0]=='surprise_test') 
                $model->surprise_test=$p2[1];
                else if($p2[0]=='quiz_fullmark') 
                $model->quiz_fullmark=$p2[1];
                else if($p2[0]=='quiz') 
                $model->quiz=$p2[1];
                else if($p2[0]=='attendance_fullmark') 
                $model->attendance_fullmark=$p2[1];
                else if($p2[0]=='attendance') 
                $model->attendance=$p2[1];
                else if($p2[0]=='grade') 
                $model->grade=$p2[1];
                else if($p2[0]=='sgpa') 
                $model->sgpa=$p2[1];
                else if($p2[0]=='exp1') 
                $model->exp1=$p2[1];
                else if($p2[0]=='exp2') 
                $model->exp2=$p2[1];
                else if($p2[0]=='exp3') 
                $model->exp3=$p2[1];
                else if($p2[0]=='exp4') 
                $model->exp4=$p2[1];
                else if($p2[0]=='exp5') 
                $model->exp5=$p2[1];
                else if($p2[0]=='exp6') 
                $model->exp6=$p2[1];
                else if($p2[0]=='exp7') 
                $model->exp7=$p2[1];
                else if($p2[0]=='exp8') 
                $model->exp8=$p2[1];
                else if($p2[0]=='exp9') 
                $model->exp9=$p2[1];
                else if($p2[0]=='exp10') 
                $model->exp10=$p2[1];
                else if($p2[0]=='exptotal') 
                $model->exptotal=$p2[1];
                else if($p2[0]=='labexam') 
                $model->labexam=$p2[1];
                
                else if($p2[0]=='presentation') 
                $model->presentation=$p2[1];
                else if($p2[0]=='projectreport') 
                $model->projectreport=$p2[1];
                else if($p2[0]=='viva') 
                $model->viva=$p2[1];
                if($p2[0]=='stu_id'){$stutocheck=$p2[1];}
                
                if($p2[0]=='semester'){$semtofetch=$p2[1];}
                
                if($p2[0]=='subject_code'){$codetocheck=$p2[1];
                    $what="subject";
                }
                
                if($p2[0]=='sgpa'){$sgpatocheck=$p2[1];
                    $what="sgpa";
                }

                }
                if($what=='subject' AND isset($stutocheck))
                { 
                $checkmodel=AutonomousMarks::find()->andWhere(['stu_id'=>$stutocheck,'semester'=>$semtofetch,'subject_code'=>$codetocheck])->one();
                }
                if($what=='sgpa' AND isset($stutocheck))
                {
                $checkmodel=AutonomousMarks::find()->andWhere(['stu_id'=>$stutocheck,'semester'=>$semtofetch])->andWhere(['IS NOT','sgpa',NULL])->one();
                }
                if(isset($checkmodel))
                {
                   
              foreach($par as $p)
                {
                $p3= explode(',',$p);
                if($p3[0]=='stu_id') 
                $checkmodel->stu_id=$p3[1];
                else if($p3[0]=='stu_regd') 
                $checkmodel->stu_regd=$p3[1];
                else if($p3[0]=='course') 
                $checkmodel->course=$p3[1];
                else if($p3[0]=='batch') 
                $checkmodel->batch=$p3[1];
                else if($p3[0]=='branch') 
                $checkmodel->branch=$p3[1];
                else if($p3[0]=='semester') 
                $checkmodel->semester=$p3[1];
                else if($p3[0]=='subject_type') 
                $checkmodel->subject_type=$p3[1];
                else if($p3[0]=='subject_code') 
                $checkmodel->subject_code=$p3[1];
                else if($p3[0]=='subject_name') 
                $checkmodel->subject_name=$p3[1];
                else if($p3[0]=='full_mark') 
                $checkmodel->full_mark=$p3[1];
                else if($p3[0]=='internal_fullmark') 
                $checkmodel->internal_fullmark=$p3[1];
                else if($p3[0]=='subject_credit') 
                $checkmodel->subject_credit=$p3[1];
                else if($p3[0]=='credit_index') 
                $checkmodel->credit_index=$p3[1];
                else if($p3[0]=='end_sem') 
                $checkmodel->end_sem=$p3[1];
                else if($p3[0]=='external') 
                $checkmodel->external=$p3[1];
                else if($p3[0]=='internal') 
                $checkmodel->internal=$p3[1];
                else if($p3[0]=='mid_semfullmark') 
                $checkmodel->mid_semfullmark=$p3[1];
                else if($p3[0]=='mid_sem') 
                $checkmodel->mid_sem=$p3[1];
                else if($p3[0]=='eod_mid_sem') 
$checkmodel->eod_mid_sem=$p3[1];
else if($p3[0]=='eod_cie') 
$checkmodel->eod_cie=$p3[1];
                else if($p3[0]=='sps_fullmark') 
                $checkmodel->sps_fullmark=$p3[1];
                else if($p3[0]=='subject_specific_project') 
                $checkmodel->subject_specific_project=$p3[1];
                else if($p3[0]=='minip_fullmark') 
                $checkmodel->minip_fullmark=$p3[1];
                else if($p3[0]=='mini_project') 
                $checkmodel->mini_project=$p3[1];
                else if($p3[0]=='assignment_fullmark') 
                $checkmodel->assignment_fullmark=$p3[1];
                else if($p3[0]=='assignment') 
                $checkmodel->assignment=$p3[1];
                else if($p3[0]=='sptest_fullmark') 
                $checkmodel->sptest_fullmark=$p3[1];
                else if($p3[0]=='surprise_test') 
                $checkmodel->surprise_test=$p3[1];
                else if($p3[0]=='quiz_fullmark') 
                $checkmodel->quiz_fullmark=$p3[1];
                else if($p3[0]=='quiz') 
                $checkmodel->quiz=$p3[1];
                else if($p3[0]=='attendance_fullmark') 
                $checkmodel->attendance_fullmark=$p3[1];
                else if($p3[0]=='attendance') 
                $checkmodel->attendance=$p3[1];
                else if($p3[0]=='grade') 
                $checkmodel->grade=$p3[1];
                else if($p3[0]=='sgpa') 
                $checkmodel->sgpa=$p3[1];
                else if($p3[0]=='exp1') 
                $checkmodel->exp1=$p3[1];
                else if($p3[0]=='exp2') 
                $checkmodel->exp2=$p3[1];
                else if($p3[0]=='exp3') 
                $checkmodel->exp3=$p3[1];
                else if($p3[0]=='exp4') 
                $checkmodel->exp4=$p3[1];
                else if($p3[0]=='exp5') 
                $checkmodel->exp5=$p3[1];
                else if($p3[0]=='exp6') 
                $checkmodel->exp6=$p3[1];
                else if($p3[0]=='exp7') 
                $checkmodel->exp7=$p3[1];
                else if($p3[0]=='exp8') 
                $checkmodel->exp8=$p3[1];
                else if($p3[0]=='exp9') 
                $checkmodel->exp9=$p3[1];
                else if($p3[0]=='exp10') 
                $checkmodel->exp10=$p3[1];
                else if($p3[0]=='exptotal') 
                $checkmodel->exptotal=$p3[1];
                else if($p3[0]=='labexam') 
                $checkmodel->labexam=$p3[1];
                
                else if($p3[0]=='presentation') 
                $checkmodel->presentation=$p3[1];
                else if($p3[0]=='projectreport') 
                $checkmodel->projectreport=$p3[1];
                else if($p3[0]=='viva') 
                $checkmodel->viva=$p3[1];
                
                }
                $checkmodel->update();
                }
                else
                {
                $model->save();
                }
            }
      }
    }
    
   
public function actionIndex()
{
    $searchModel = new AutonomousStudentBatchSemesternSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    $dataProvider->pagination->pageSize = Yii::$app->request->get('per-page', 20);

    $linkMap = [];

    foreach ($dataProvider->models as $d) {
        $batchId         = $d->batch_id;
        $semester        = $d->semester;
        $courseId        = $d->course_id;
        $sectionOrHouseId = $d->section_or_house_id;

        // ==== Get actual student count ====
        $countQuery = (new \yii\db\Query())
            ->from('stu_master sm')
            ->innerJoin('stu_info si', 'sm.stu_master_stu_info_id = si.stu_info_id')
            ->innerJoin('evaluator_master em', 'si.stu_unique_id = em.stu_regd')
            ->where(['sm.stu_master_batch_id' => $batchId])
            ->andWhere(['em.semester' => $semester]);

        if ($courseId == 1 && in_array((int)$semester, [1, 2])) {
            $countQuery->andWhere(['sm.student_master_house_id' => $sectionOrHouseId]);
        } else {
            $countQuery->andWhere(['sm.stu_master_section_id' => $sectionOrHouseId]);
        }

        $studentCount = (int)$countQuery->count('DISTINCT em.stu_regd');

        // ==== Generate key ====
        if ($courseId == 1 && in_array((int)$semester, [1, 2])) {
            $key = "{$batchId}-{$semester}-house-{$sectionOrHouseId}";
        } else {
            $key = "{$batchId}-{$semester}-sec-{$sectionOrHouseId}";
        }

        // ==== Store buttons ====
        $linkMap[$key] = $this->generateSheetLinks(
            $batchId,
            $semester,
            $studentCount,
            $sectionOrHouseId,
            $courseId == 1 && in_array((int)$semester, [1, 2]) ? 'h' : 's'
        );
    }

    return $this->render('view', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'linkMap' => $linkMap
    ]);
}

/**
 * Generate HTML links for Calc and Grade sheets.
 */
private function generateSheetLinks($batchId, $semester, $count, $secOrHouse, $typeKey)
{
    $linksCalc = [];
    $linksGrade = [];
    $totalSheets = ceil($count / 25);
    $offset = 1;

    for ($i = 1; $i <= $totalSheets; $i++) {
        $onset = min($offset + 24, $count);
        $label = '[' . $offset . '-' . $onset . ']';
        $oVal = $offset === 1 ? 0 : $offset;

        $linksCalc[] = Html::a(
            "<i class='fa fa-user'></i>&nbsp;$label",
            ['display', 'b' => $batchId, 's' => $semester, 'offset' => $oVal, 'sec' => $secOrHouse, 'ty' => $typeKey],
            ['class' => 'btn-sm btn btn-warning', 'target' => '_blank']
        );

        $linksGrade[] = Html::a(
            "<i class='fa fa-user'></i>&nbsp;$label",
            ['finalmark', 'b' => $batchId, 's' => $semester, 'offset' => $oVal, 'sec' => $secOrHouse, 'ty' => $typeKey],
            ['class' => 'btn-sm btn btn-info', 'target' => '_blank']
        );

        $offset += 25;
    }

    return [
        'calc' => implode('&nbsp;', $linksCalc),
        'grade' => implode('&nbsp;', $linksGrade)
    ];
}







    public function actionResultpublish()
    {
        $success=0;
        $failure=0;
        $count=0;
        if(isset($_POST['dem_id']))
    {
        $thedate=date('d/m/Y');
        if($_POST['dem_id'][0]<>'')
        {
            foreach($_POST['dem_id'] as $d)
            {
            $info=explode('^',$d);
            
            for($i=4;$i<count($info);$i++)
            {
                $png=explode('*',$info[$i]);
                $model=new UniversityMarks();
                $model->stu_regno=$info[0];
                $model->stu_semester=$info[1];
                $model->exam_name=$info[2];
                $model->sess=$info[3];
                $model->result_pub=$thedate;
                
                $model->paper_code=$png[0];
                $model->grade=$png[1];
                
                if($model->save())
                {
                    $success++;
                    $count++;
                }
                else
                {
                    $failure++;
                    $count++;
                }
                
            }
            
            }
            
        }
    }
    
        if($count>0)
        {
             if($success>0)
        {
             Yii::$app->session->setFlash('msgsuccess', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Published </strong> for '.count($_POST['dem_id']).' no. of Students and <strong>'.$success.'<strong> no. of rows stored.</div>'
  );    
        }
         if($failure>0)
        {
             Yii::$app->session->setFlash('msgfailure', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Couldn\'t be Stored</strong> for <strong>'.$failure.'<strong> no. of rows.</div>'
  );    
        }
       
        }
        else
        {
             Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Couldn\'t be Stored!</strong> Invalid action.</div>'
  );    
        }
   return $this->redirect(['index']);  
    }

    /**
     * Preload everything required by the OLD/default (f1) autonomous calculation.
     *
     * IMPORTANT:
     * - Calculation rules are NOT changed.
     * - Grading rules are NOT changed.
     * - EOD / recheck / attendance rules are NOT changed.
     * - This only removes thousands of repeated SQL queries from inside the view loops.
     */
    private function prepareF1DisplayData($b, $s, $off, $sec, $ty, $semesterDefinedModel = null)
    {
        $max_lim = ($off == 0) ? 26 : 25;
        $stu2array = [];

        // ============================================================
        // 1. SUBJECT LIST + STUDENT LIST
        //    Same queries/conditions as the existing _display view.
        // ============================================================
        if ($sec != 0) {
            $query = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ]);

            if ($ty === 's') {
                $query->andWhere(['stu.stu_master_section_id' => $sec])
                    ->groupBy(['uni.subject_type', 'emaster.subject_code'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ]);

                $query2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC]);

                $data = $query->createCommand()->queryAll();
                $data2 = $query2->createCommand()->queryAll();

                $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
                if (!empty($studentRegList)) {
                    $stu2array = \app\modules\student\models\StuInfo::find()
                        ->select('stu_info_stu_master_id')
                        ->where(['stu_unique_id' => $studentRegList])
                        ->column();
                }

                $query3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_student_master_id' => $stu2array,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'S'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC]);

                $data3 = $query3->createCommand()->queryAll();

            } elseif ($ty === 'h') {
                $query->andWhere(['stu.student_master_house_id' => $sec]);

                if ($b == 65 && $s == 1) {
                    $query->andWhere(['NOT LIKE', 's_info.stu_unique_id', '2201298'])
                        ->andWhere(['NOT LIKE', 's_info.stu_unique_id', 'T2024']);
                }

                $query->groupBy(['emaster.subject_code', 'uni.subject_type'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ]);

                $data = $query->createCommand()->queryAll();

                $query2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ]);

                if ($b == 65 && $s == 1) {
                    $query2->andWhere(['NOT LIKE', 's_info.stu_unique_id', '2201298'])
                        ->andWhere(['NOT LIKE', 's_info.stu_unique_id', 'T2024']);
                }

                $query2->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC]);

                $data2 = $query2->createCommand()->queryAll();

                $query3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_shst_section_house_id' => $sec,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'H'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC]);

                $data3 = $query3->createCommand()->queryAll();
            } else {
                $data = [];
                $data2 = [];
                $data3 = [];
            }

        } else {
            $query = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                ->orderBy([
                    'uni.subject_type' => SORT_DESC,
                    'emaster.subject_code' => SORT_ASC
                ]);

            $data = $query->createCommand()->queryAll();

            $query2 = (new \yii\db\Query())
                ->select('stu_regd')
                ->distinct()
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd' => SORT_ASC]);

            $data2 = $query2->createCommand()->queryAll();

            $query3 = (new \yii\db\Query())
                ->select(['us.subject_code', 'us.credit'])
                ->from('student_marks sm')
                ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                ->where([
                    'sm.student_marks_shst_batch_id' => $b,
                    'sm.student_marks_shst_semester' => $s,
                    'sm.student_marks_shst_subject_type' => 'L'
                ])
                ->groupBy(['us.subject_code', 'us.credit'])
                ->orderBy(['us.credit' => SORT_DESC]);

            $data3 = $query3->createCommand()->queryAll();
        }

        if (empty($stu2array) && !empty($data2)) {
            $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
            if (!empty($studentRegList)) {
                $stu2array = \app\modules\student\models\StuInfo::find()
                    ->select('stu_info_stu_master_id')
                    ->where(['stu_unique_id' => $studentRegList])
                    ->column();
            }
        }

        // Same merge logic as original view.
        $existingSubjectCodes = array_column($data, null, 'subject_code');
        foreach ($data3 as $subject) {
            if (!isset($existingSubjectCodes[$subject['subject_code']])) {
                $data[] = $subject;
            }
        }

        // ============================================================
        // 2. MASTER DATA PRELOAD
        // ============================================================
        $batchModel = \app\modules\course\models\Batches::findOne($b);
        $resway = $semesterDefinedModel ?: SemesterDefined::findOne([
            'sem_batch_master_id' => $b,
            'semester' => $s
        ]);

        $subjectCodes = !empty($data)
            ? array_values(array_unique(array_filter(array_column($data, 'subject_code'))))
            : [];

        $subjectMap = [];
        $universitySubjectMap = [];

        if (!empty($subjectCodes)) {
            $subjectMap = \app\modules\course\models\Subjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();

            $universitySubjectMap = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();
        }

        $studentRegs = !empty($data2)
            ? array_values(array_unique(array_filter(array_column($data2, 'stu_regd'))))
            : [];

        $stuInfoMap = [];
        $stuMasterMap = [];
        $sectionMasterMap = [];
        $studentMasterIds = [];

        if (!empty($studentRegs)) {
            $stuInfoMap = \app\modules\student\models\StuInfo::find()
                ->where(['stu_unique_id' => $studentRegs])
                ->indexBy('stu_unique_id')
                ->all();

            foreach ($stuInfoMap as $infoRow) {
                if (!empty($infoRow->stu_info_stu_master_id)) {
                    $studentMasterIds[] = (int)$infoRow->stu_info_stu_master_id;
                }
            }

            $studentMasterIds = array_values(array_unique($studentMasterIds));

            if (!empty($studentMasterIds)) {
                $stuMasterMap = \app\modules\student\models\StuMaster::find()
                    ->where(['stu_master_id' => $studentMasterIds])
                    ->indexBy('stu_master_id')
                    ->all();

                $branchIds = [];
                foreach ($stuMasterMap as $stuMasterRow) {
                    if (!empty($stuMasterRow->stu_master_branch_id)) {
                        $branchIds[] = (int)$stuMasterRow->stu_master_branch_id;
                    }
                }

                $branchIds = array_values(array_unique($branchIds));

                if (!empty($branchIds)) {
                    $sectionMasterMap = \app\modules\course\models\SectionMaster::find()
                        ->where(['section_master_id' => $branchIds])
                        ->indexBy('section_master_id')
                        ->all();
                }
            }
        }

        $subjectIds = [];
        foreach ($subjectMap as $subjectRow) {
            if (!empty($subjectRow->subject_id)) {
                $subjectIds[] = (int)$subjectRow->subject_id;
            }
        }
        $subjectIds = array_values(array_unique($subjectIds));

        // ============================================================
        // 3. ATTENDANCE - ONE QUERY FOR THE WHOLE PAGE
        // ============================================================
        $attendanceMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $attendanceRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_attendance_master_id',
                    'subject_id' => 'shst_subject_id',
                    'total_count' => new \yii\db\Expression('COUNT(*)'),
                    'present_count' => new \yii\db\Expression(
                        'SUM(CASE WHEN student_attendance_present_absent = 0 THEN 1 ELSE 0 END)'
                    ),
                ])
                ->from('student_attendance')
                ->where([
                    'shst_batch_id' => $b,
                    'shst_semester' => $s,
                    'student_attendance_master_id' => $studentMasterIds,
                    'shst_subject_id' => $subjectIds,
                ])
                ->groupBy(['student_attendance_master_id', 'shst_subject_id'])
                ->all();

            foreach ($attendanceRows as $attendanceRow) {
                $attendanceMap[$attendanceRow['student_id'].'|'.$attendanceRow['subject_id']] = [
                    'total' => (int)$attendanceRow['total_count'],
                    'present' => (int)$attendanceRow['present_count'],
                ];
            }
        }

        // ============================================================
        // 4. EOD - ONE QUERY FOR THE WHOLE PAGE
        //    Logic copied exactly from the existing view.
        // ============================================================
        $eodMaxMarkFloatMap = [];
        $eodLabSumMap = [];
        $eodStorageMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $eodRows = \app\modules\academics\models\EodImprovementCart::find()
                ->select([
                    'id',
                    'stu_regno',
                    'stu_semester',
                    'paper_code',
                    'mark_float',
                    'lab_mark',
                    'mid_sem',
                    'cie'
                ])
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->asArray()
                ->all();

            foreach ($eodRows as $eodRow) {
                $key = $eodRow['stu_regno'].'|'.$eodRow['paper_code'];

                if (!array_key_exists($key, $eodLabSumMap)) {
                    $eodLabSumMap[$key] = 0;
                }

                $markFloat = ($eodRow['mark_float'] !== null && $eodRow['mark_float'] !== '')
                    ? (float)$eodRow['mark_float']
                    : null;

                $labMark = ($eodRow['lab_mark'] !== null && $eodRow['lab_mark'] !== '')
                    ? (float)$eodRow['lab_mark']
                    : 0;

                $eodLabSumMap[$key] += ($markFloat ?? 0) + $labMark;

                if ($markFloat !== null) {
                    if (!isset($eodMaxMarkFloatMap[$key]) || $markFloat > $eodMaxMarkFloatMap[$key]) {
                        $eodMaxMarkFloatMap[$key] = $markFloat;
                    }
                }

                $current = $eodStorageMap[$key] ?? null;
                $currentMark = ($current !== null && $current['mark_float'] !== null && $current['mark_float'] !== '')
                    ? (float)$current['mark_float']
                    : null;

                $replaceStorage = false;

                if ($current === null) {
                    $replaceStorage = true;
                } elseif ($markFloat !== null && $currentMark === null) {
                    $replaceStorage = true;
                } elseif ($markFloat !== null && $currentMark !== null && $markFloat > $currentMark) {
                    $replaceStorage = true;
                } elseif ($markFloat === $currentMark && (int)$eodRow['id'] > (int)$current['id']) {
                    $replaceStorage = true;
                }

                if ($replaceStorage) {
                    $eodStorageMap[$key] = $eodRow;
                }
            }
        }

        // ============================================================
        // 5. EVALUATOR + RECHECK - TWO QUERIES TOTAL
        // ============================================================
        $evalMainMap = [];
        $evalBackupMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $evalMainRows = EvaluatorMaster::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalMainRows as $row) {
                $evalMainMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }

            $evalBackupRows = \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalBackupRows as $row) {
                $evalBackupMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }
        }

        $getEvalRecords = static function ($source, $regd, $subjectCode, array $filters = [])
            use (&$evalMainMap, &$evalBackupMap)
        {
            $map = ($source === 'backup') ? $evalBackupMap : $evalMainMap;
            $rows = $map[$regd.'|'.$subjectCode] ?? [];

            if (empty($filters)) {
                return $rows;
            }

            $result = [];
            foreach ($rows as $row) {
                $ok = true;
                foreach ($filters as $field => $value) {
                    if ($field === '__stu_code_not_null') {
                        if ($value && $row->stu_code === null) {
                            $ok = false;
                            break;
                        }
                        continue;
                    }

                    if ($row->$field != $value) {
                        $ok = false;
                        break;
                    }
                }

                if ($ok) {
                    $result[] = $row;
                }
            }

            return $result;
        };

        $getEvalMax = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            $max = null;

            foreach ($rows as $row) {
                if ($row->mark_secured === null) {
                    continue;
                }

                if ($max === null || $row->mark_secured > $max) {
                    $max = $row->mark_secured;
                }
            }

            return $max;
        };

        $getEvalOne = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            return !empty($rows) ? reset($rows) : null;
        };

        $getEvalExists = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            return !empty($getEvalRecords($source, $regd, $subjectCode, $filters));
        };

        // ============================================================
        // 6. STUDENT MARKS - ONE GROUPED QUERY INSTEAD OF HUNDREDS
        // ============================================================
        $studentMarkAggMap = [];
        $studentMarksExistsMap = [];
        $studentMarksFirstMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            // Existing SQL expression copied exactly from the view.
            $bigExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva';

            $aggregateRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'exam_id' => 'student_marks_subjectexam_exam_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'big_sum' => new \yii\db\Expression("SUM($bigExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                    'mtech_assess_report_sum' => new \yii\db\Expression('SUM(mtechp_assessment+mtechp_report)'),
                    'mtech_viva_sum' => new \yii\db\Expression('SUM(mtechp_viva)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id',
                    'student_marks_subjectexam_exam_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                $examKey = (string)$row['exam_id'];

                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = [
                        'exam' => [],
                        'all' => [
                            'count' => 0,
                            'big_sum' => null,
                            'i1_sum' => null,
                            'lab_exam_max' => null,
                            'i1_max' => null,
                            'mtech_assess_report_sum' => null,
                            'mtech_viva_sum' => null,
                        ]
                    ];
                }

                $studentMarkAggMap[$baseKey]['exam'][$examKey] = [
                    'count' => (int)$row['row_count'],
                    'big_sum' => ($row['big_sum'] === null ? null : (float)$row['big_sum']),
                    'i1_sum' => ($row['i1_sum'] === null ? null : (float)$row['i1_sum']),
                    'lab_exam_max' => ($row['lab_exam_max'] === null ? null : (float)$row['lab_exam_max']),
                    'i1_max' => ($row['i1_max'] === null ? null : (float)$row['i1_max']),
                    'mtech_assess_report_sum' => ($row['mtech_assess_report_sum'] === null ? null : (float)$row['mtech_assess_report_sum']),
                    'mtech_viva_sum' => ($row['mtech_viva_sum'] === null ? null : (float)$row['mtech_viva_sum']),
                ];
            }

            /*
             * Exact no-exam aggregate.
             * The old view executes SUM()/MAX() over all AUTONOMOUS rows.
             * We keep that in SQL (instead of re-adding per-exam sums in PHP)
             * so decimal/null behaviour remains the same.
             */
            $aggregateAllRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'big_sum' => new \yii\db\Expression("SUM($bigExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                    'mtech_assess_report_sum' => new \yii\db\Expression('SUM(mtechp_assessment+mtechp_report)'),
                    'mtech_viva_sum' => new \yii\db\Expression('SUM(mtechp_viva)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateAllRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];

                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = [
                        'exam' => [],
                        'all' => []
                    ];
                }

                $studentMarkAggMap[$baseKey]['all'] = [
                    'count' => (int)$row['row_count'],
                    'big_sum' => ($row['big_sum'] === null ? null : (float)$row['big_sum']),
                    'i1_sum' => ($row['i1_sum'] === null ? null : (float)$row['i1_sum']),
                    'lab_exam_max' => ($row['lab_exam_max'] === null ? null : (float)$row['lab_exam_max']),
                    'i1_max' => ($row['i1_max'] === null ? null : (float)$row['i1_max']),
                    'mtech_assess_report_sum' => ($row['mtech_assess_report_sum'] === null ? null : (float)$row['mtech_assess_report_sum']),
                    'mtech_viva_sum' => ($row['mtech_viva_sum'] === null ? null : (float)$row['mtech_viva_sum']),
                ];
            }

            // Direct StudentMarks existence is used by the LAB fallback logic.
            $existRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)')
                ])
                ->from('student_marks')
                ->where([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->all();

            foreach ($existRows as $row) {
                $studentMarksExistsMap[$row['student_id'].'|'.$row['subject_id']] = ((int)$row['row_count'] > 0);
            }

            // Only these papers read individual StudentMarks fields for storage.
            $specialStoreCodes = ['MT-CC-P-PS-303', 'MT-P-PS-401', 'MT-P-PS-402'];
            $specialSubjectIds = [];

            foreach ($specialStoreCodes as $specialCode) {
                if (isset($subjectMap[$specialCode])) {
                    $specialSubjectIds[] = (int)$subjectMap[$specialCode]->subject_id;
                }
            }

            $specialSubjectIds = array_values(array_unique($specialSubjectIds));

            if (!empty($specialSubjectIds)) {
                $specialRows = \app\modules\academics\models\StudentMarks::find()
                    ->where([
                        'student_marks_student_master_id' => $studentMasterIds,
                        'student_marks_shst_batch_id' => $b,
                        'student_marks_shst_semester' => $s,
                        'student_marks_shst_subject_id' => $specialSubjectIds,
                    ])
                    ->all();

                foreach ($specialRows as $row) {
                    $key = $row->student_marks_student_master_id.'|'.$row->student_marks_shst_subject_id;
                    if (!isset($studentMarksFirstMap[$key])) {
                        $studentMarksFirstMap[$key] = $row;
                    }
                }
            }
        }

        $smCount = static function ($studentId, $subjectId, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return 0;
            }

            if ($examIds === null) {
                return (int)$studentMarkAggMap[$baseKey]['all']['count'];
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $count = 0;

            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    $count += (int)$studentMarkAggMap[$baseKey]['exam'][$examKey]['count'];
                }
            }

            return $count;
        };

        $smSum = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $sum = null;

            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }

                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null) {
                    if ($sum === null) {
                        $sum = 0;
                    }
                    $sum += $value;
                }
            }

            return $sum;
        };

        $smMax = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $max = null;

            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }

                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null && ($max === null || $value > $max)) {
                    $max = $value;
                }
            }

            return $max;
        };

        return [
            'b' => $b,
            's' => $s,
            'off' => $off,
            'sec' => $sec,
            'ty' => $ty,

            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'stu2array' => $stu2array,

            'batchModel' => $batchModel,
            'resway' => $resway,

            'subjectMap' => $subjectMap,
            'universitySubjectMap' => $universitySubjectMap,
            'stuInfoMap' => $stuInfoMap,
            'stuMasterMap' => $stuMasterMap,
            'sectionMasterMap' => $sectionMasterMap,
            'studentMasterIds' => $studentMasterIds,

            'attendanceMap' => $attendanceMap,
            'eodMaxMarkFloatMap' => $eodMaxMarkFloatMap,
            'eodLabSumMap' => $eodLabSumMap,
            'eodStorageMap' => $eodStorageMap,

            'evalMainMap' => $evalMainMap,
            'evalBackupMap' => $evalBackupMap,
            'getEvalRecords' => $getEvalRecords,
            'getEvalMax' => $getEvalMax,
            'getEvalOne' => $getEvalOne,
            'getEvalExists' => $getEvalExists,

            'studentMarkAggMap' => $studentMarkAggMap,
            'studentMarksExistsMap' => $studentMarksExistsMap,
            'studentMarksFirstMap' => $studentMarksFirstMap,
            'smCount' => $smCount,
            'smSum' => $smSum,
            'smMax' => $smMax,
        ];
    }


    /**
     * Preload everything required by formula f2.
     *
     * IMPORTANT:
     * - f2 calculation/grading rules are NOT changed.
     * - Recheck, EOD, attendance, lab and SGPA rules are NOT changed.
     * - Only repeated database access is moved out of the view loops.
     */
    private function prepareF2DisplayData($b, $s, $off, $sec, $ty, $semesterDefinedModel = null)
    {
        $max_lim = ($off == 0) ? 26 : 25;
        $stu2array = [];

        // ============================================================
        // 1. SUBJECT LIST + STUDENT LIST
        //    Conditions copied from the existing _display_f2 view.
        // ============================================================
        if ($sec != 0) {
            if ($ty === 's') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['uni.subject_type', 'emaster.subject_code'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
                if (!empty($studentRegList)) {
                    $stu2array = \app\modules\student\models\StuInfo::find()
                        ->select('stu_info_stu_master_id')
                        ->where(['stu_unique_id' => $studentRegList])
                        ->column();
                }

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_student_master_id' => $stu2array,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'S'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();

            } elseif ($ty === 'h') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_shst_section_house_id' => $sec,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'H'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();
            } else {
                $data = [];
                $data2 = [];
                $data3 = [];
            }
        } else {
            $data = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                ->orderBy([
                    'uni.subject_type' => SORT_DESC,
                    'emaster.subject_code' => SORT_ASC
                ])
                ->all();

            $data2 = (new \yii\db\Query())
                ->select('stu_regd')
                ->distinct()
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd' => SORT_ASC])
                ->all();

            $data3 = (new \yii\db\Query())
                ->select(['us.subject_code', 'us.credit'])
                ->from('student_marks sm')
                ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                ->where([
                    'sm.student_marks_shst_batch_id' => $b,
                    'sm.student_marks_shst_semester' => $s,
                    'sm.student_marks_shst_subject_type' => 'L'
                ])
                ->groupBy(['us.subject_code', 'us.credit'])
                ->orderBy(['us.credit' => SORT_DESC])
                ->all();
        }

        if (empty($stu2array) && !empty($data2)) {
            $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
            if (!empty($studentRegList)) {
                $stu2array = \app\modules\student\models\StuInfo::find()
                    ->select('stu_info_stu_master_id')
                    ->where(['stu_unique_id' => $studentRegList])
                    ->column();
            }
        }

        // Same append-only duplicate check as the original view.
        $existingSubjectCodes = array_column($data, null, 'subject_code');
        foreach ($data3 as $subject) {
            if (!isset($existingSubjectCodes[$subject['subject_code']])) {
                $data[] = $subject;
            }
        }

        // ============================================================
        // 2. MASTER DATA
        // ============================================================
        $batchModel = \app\modules\course\models\Batches::findOne($b);
        $cour = $batchModel ? $batchModel->batch_course_id : null;
        $resway = $semesterDefinedModel ?: SemesterDefined::findOne([
            'sem_batch_master_id' => $b,
            'semester' => $s
        ]);

        $subjectCodes = !empty($data)
            ? array_values(array_unique(array_filter(array_column($data, 'subject_code'))))
            : [];

        $subjectMap = [];
        $universitySubjectMap = [];
        if (!empty($subjectCodes)) {
            $subjectMap = \app\modules\course\models\Subjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();

            $universitySubjectMap = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();
        }

        $studentRegs = !empty($data2)
            ? array_values(array_unique(array_filter(array_column($data2, 'stu_regd'))))
            : [];

        $stuInfoMap = [];
        $stuMasterMap = [];
        $sectionMasterMap = [];
        $studentMasterIds = [];

        if (!empty($studentRegs)) {
            $stuInfoMap = \app\modules\student\models\StuInfo::find()
                ->where(['stu_unique_id' => $studentRegs])
                ->indexBy('stu_unique_id')
                ->all();

            foreach ($stuInfoMap as $infoRow) {
                if (!empty($infoRow->stu_info_stu_master_id)) {
                    $studentMasterIds[] = (int)$infoRow->stu_info_stu_master_id;
                }
            }
            $studentMasterIds = array_values(array_unique($studentMasterIds));

            if (!empty($studentMasterIds)) {
                $stuMasterMap = \app\modules\student\models\StuMaster::find()
                    ->where(['stu_master_id' => $studentMasterIds])
                    ->indexBy('stu_master_id')
                    ->all();

                $branchIds = [];
                foreach ($stuMasterMap as $stuMasterRow) {
                    if (!empty($stuMasterRow->stu_master_branch_id)) {
                        $branchIds[] = (int)$stuMasterRow->stu_master_branch_id;
                    }
                }
                $branchIds = array_values(array_unique($branchIds));

                if (!empty($branchIds)) {
                    $sectionMasterMap = \app\modules\course\models\SectionMaster::find()
                        ->where(['section_master_id' => $branchIds])
                        ->indexBy('section_master_id')
                        ->all();
                }
            }
        }

        $subjectIds = [];
        foreach ($subjectMap as $subjectRow) {
            if (!empty($subjectRow->subject_id)) {
                $subjectIds[] = (int)$subjectRow->subject_id;
            }
        }
        $subjectIds = array_values(array_unique($subjectIds));

        // ============================================================
        // 3. ATTENDANCE
        // ============================================================
        $attendanceMap = [];
        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $attendanceRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_attendance_master_id',
                    'subject_id' => 'shst_subject_id',
                    'total_count' => new \yii\db\Expression('COUNT(*)'),
                    'present_count' => new \yii\db\Expression(
                        'SUM(CASE WHEN student_attendance_present_absent = 0 THEN 1 ELSE 0 END)'
                    ),
                ])
                ->from('student_attendance')
                ->where([
                    'shst_batch_id' => $b,
                    'shst_semester' => $s,
                    'student_attendance_master_id' => $studentMasterIds,
                    'shst_subject_id' => $subjectIds,
                ])
                ->groupBy(['student_attendance_master_id', 'shst_subject_id'])
                ->all();

            foreach ($attendanceRows as $attendanceRow) {
                $attendanceMap[$attendanceRow['student_id'].'|'.$attendanceRow['subject_id']] = [
                    'total' => (int)$attendanceRow['total_count'],
                    'present' => (int)$attendanceRow['present_count'],
                ];
            }
        }

        // ============================================================
        // 4. EOD
        //    Keep MAX/SUM in SQL so NULL/decimal behavior is identical
        //    to the original f2 queries.
        // ============================================================
        $eodMaxMarkFloatMap = [];
        $eodLabSumMap = [];
        $eodStorageMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $eodAggregateRows = (new \yii\db\Query())
                ->select([
                    'stu_regno',
                    'paper_code',
                    'max_mark_float' => new \yii\db\Expression('MAX(mark_float)'),
                    'lab_sum' => new \yii\db\Expression(
                        'SUM(IFNULL(mark_float,0) + IFNULL(lab_mark,0))'
                    ),
                ])
                ->from('eod_improvement_cart')
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->groupBy(['stu_regno', 'paper_code'])
                ->all();

            foreach ($eodAggregateRows as $row) {
                $key = $row['stu_regno'].'|'.$row['paper_code'];
                $eodMaxMarkFloatMap[$key] = $row['max_mark_float'];
                $eodLabSumMap[$key] = $row['lab_sum'];
            }

            // Exact Batch 58 storage-row ordering:
            // mark_float DESC, then id DESC, with mark_float IS NOT NULL.
            $eodStorageRows = \app\modules\academics\models\EodImprovementCart::find()
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->andWhere(['IS NOT', 'mark_float', null])
                ->orderBy([
                    'mark_float' => SORT_DESC,
                    'id' => SORT_DESC,
                ])
                ->all();

            foreach ($eodStorageRows as $row) {
                $key = $row->stu_regno.'|'.$row->paper_code;
                if (!isset($eodStorageMap[$key])) {
                    $eodStorageMap[$key] = $row;
                }
            }
        }

        // 5. EVALUATOR + RECHECK
        // ============================================================
        $evalMainMap = [];
        $evalBackupMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $evalMainRows = EvaluatorMaster::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalMainRows as $row) {
                $evalMainMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }

            $evalBackupRows = \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalBackupRows as $row) {
                $evalBackupMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }
        }

        $getEvalRecords = static function ($source, $regd, $subjectCode, array $filters = [])
            use (&$evalMainMap, &$evalBackupMap)
        {
            $map = ($source === 'backup') ? $evalBackupMap : $evalMainMap;
            $rows = $map[$regd.'|'.$subjectCode] ?? [];

            if (empty($filters)) {
                return $rows;
            }

            $result = [];
            foreach ($rows as $row) {
                $ok = true;
                foreach ($filters as $field => $value) {
                    if ($field === '__stu_code_not_null') {
                        if ($value && $row->stu_code === null) {
                            $ok = false;
                            break;
                        }
                        continue;
                    }

                    if ($row->$field != $value) {
                        $ok = false;
                        break;
                    }
                }
                if ($ok) {
                    $result[] = $row;
                }
            }
            return $result;
        };

        $getEvalMax = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            $max = null;
            foreach ($rows as $row) {
                if ($row->mark_secured === null) {
                    continue;
                }
                if ($max === null || $row->mark_secured > $max) {
                    $max = $row->mark_secured;
                }
            }
            return $max;
        };

        $getEvalOne = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            return !empty($rows) ? reset($rows) : null;
        };

        // ============================================================
        // 6. STUDENT MARK AGGREGATES
        //    Both f2 expressions are retained separately.
        // ============================================================
        $studentMarkAggMap = [];
        $studentMarksFirstMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $baseExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4';
            $fullExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+module4+mtechp_assessment+mtechp_report+mtechp_viva';

            $aggregateRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'exam_id' => 'student_marks_subjectexam_exam_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id',
                    'student_marks_subjectexam_exam_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                $examKey = (string)$row['exam_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['exam'][$examKey] = [
                    'count' => (int)$row['row_count'],
                    'base_sum' => ($row['base_sum'] === null ? null : (float)$row['base_sum']),
                    'full_sum' => ($row['full_sum'] === null ? null : (float)$row['full_sum']),
                    'i1_sum' => ($row['i1_sum'] === null ? null : (float)$row['i1_sum']),
                    'lab_exam_max' => ($row['lab_exam_max'] === null ? null : (float)$row['lab_exam_max']),
                    'i1_max' => ($row['i1_max'] === null ? null : (float)$row['i1_max']),
                ];
            }

            // Exact aggregate across all AUTONOMOUS exam rows.
            $aggregateAllRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateAllRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['all'] = [
                    'count' => (int)$row['row_count'],
                    'base_sum' => ($row['base_sum'] === null ? null : (float)$row['base_sum']),
                    'full_sum' => ($row['full_sum'] === null ? null : (float)$row['full_sum']),
                    'i1_sum' => ($row['i1_sum'] === null ? null : (float)$row['i1_sum']),
                    'lab_exam_max' => ($row['lab_exam_max'] === null ? null : (float)$row['lab_exam_max']),
                    'i1_max' => ($row['i1_max'] === null ? null : (float)$row['i1_max']),
                ];
            }

            // f2 LAB fallback calls StudentMarks::find()->...->one() without exam_rel.
            // Preload the same batch/semester/student/subject rows once.
            $directRows = \app\modules\academics\models\StudentMarks::find()
                ->where([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                ])
                ->all();

            foreach ($directRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.$row->student_marks_shst_subject_id;
                if (!isset($studentMarksFirstMap[$key])) {
                    $studentMarksFirstMap[$key] = $row;
                }
            }
        }

        $smCount = static function ($studentId, $subjectId, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return 0;
            }

            if ($examIds === null) {
                return (int)($studentMarkAggMap[$baseKey]['all']['count'] ?? 0);
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $count = 0;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    $count += (int)$studentMarkAggMap[$baseKey]['exam'][$examKey]['count'];
                }
            }
            return $count;
        };

        $smSum = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $sum = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null) {
                    if ($sum === null) {
                        $sum = 0;
                    }
                    $sum += $value;
                }
            }
            return $sum;
        };

        $smMax = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $max = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null && ($max === null || $value > $max)) {
                    $max = $value;
                }
            }
            return $max;
        };

        return [
            'b' => $b,
            's' => $s,
            'off' => $off,
            'sec' => $sec,
            'ty' => $ty,
            'cour' => $cour,

            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'stu2array' => $stu2array,

            'batchModel' => $batchModel,
            'resway' => $resway,
            'subjectMap' => $subjectMap,
            'universitySubjectMap' => $universitySubjectMap,
            'stuInfoMap' => $stuInfoMap,
            'stuMasterMap' => $stuMasterMap,
            'sectionMasterMap' => $sectionMasterMap,

            'attendanceMap' => $attendanceMap,
            'eodMaxMarkFloatMap' => $eodMaxMarkFloatMap,
            'eodLabSumMap' => $eodLabSumMap,
            'eodStorageMap' => $eodStorageMap,

            'getEvalRecords' => $getEvalRecords,
            'getEvalMax' => $getEvalMax,
            'getEvalOne' => $getEvalOne,

            'studentMarkAggMap' => $studentMarkAggMap,
            'studentMarksFirstMap' => $studentMarksFirstMap,
            'smCount' => $smCount,
            'smSum' => $smSum,
            'smMax' => $smMax,
        ];
    }

public function actionDisplay($b, $s, $offset, $sec, $ty)
{
    $model = SemesterDefined::findOne([
        'sem_batch_master_id' => $b,
        'semester' => $s
    ]);

    $formula = $model->markcalcformulae ?? '';

    /*
     * ============================================================
     * SELECT DISPLAY VIEW BASED ON FORMULA
     * ============================================================
     */
    switch ($formula) {

        case 'f2':
            $view = '_display_f2';
            break;

        case 'f3':
            $view = '_display_f3';
            break;

        case 'f4':
            $view = '_display_f4';
            break;

        case 'f5':
            $view = '_display_f5';
            break;

        default:
            $view = '_display';
            break;
    }


    /*
     * ============================================================
     * F1 / OLD DEFAULT FORMULA
     * ============================================================
     */
    if ($view === '_display') {
        return $this->render(
            $view,
            $this->prepareF1DisplayData(
                $b,
                $s,
                $offset,
                $sec,
                $ty,
                $model
            )
        );
    }


    /*
     * ============================================================
     * F2
     * ============================================================
     */
    if ($view === '_display_f2') {
        return $this->render(
            $view,
            $this->prepareF2DisplayData(
                $b,
                $s,
                $offset,
                $sec,
                $ty,
                $model
            )
        );
    }


    /*
     * ============================================================
     * F3
     * ============================================================
     */
    if ($view === '_display_f3') {
        return $this->render(
            $view,
            $this->prepareF3DisplayData(
                $b,
                $s,
                $offset,
                $sec,
                $ty,
                $model
            )
        );
    }


    /*
     * ============================================================
     * F4
     * ============================================================
     */
    if ($view === '_display_f4') {
        return $this->render(
            $view,
            $this->prepareF4DisplayData(
                $b,
                $s,
                $offset,
                $sec,
                $ty,
                $model
            )
        );
    }


    /*
     * ============================================================
     * F5
     * ============================================================
     */
    if ($view === '_display_f5') {
        return $this->render(
            $view,
            $this->prepareF5DisplayData(
                $b,
                $s,
                $offset,
                $sec,
                $ty,
                $model
            )
        );
    }


    /*
     * ============================================================
     * FALLBACK
     * Normally this should never be reached.
     * ============================================================
     */
    return $this->render($view, [
        'b' => $b,
        's' => $s,
        'off' => $offset,
        'sec' => $sec,
        'ty' => $ty,
    ]);
}

    public function actionFinalmark($b,$s,$offset,$sec,$ty)
    {
       
        $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
        $formula = $model->markcalcformulae ?? '';
       switch ($formula) {
    case 'f2':
        $view = '_markdisplay_f2';
        break;

    case 'f3':
        $view = '_markdisplay_f3';
        break;

    case 'f4':
        $view = '_markdisplay_f4';
        break;

    case 'f5':
        $view = '_markdisplay_f5';
        break;

    default:
        $view = '_markdisplay';
}
            
             return $this->render($view, [
        'b' => $b,
        's' => $s,
        'off' => $offset,
        'sec' => $sec,
        'ty' => $ty,
    ]);
    
      
    

    } 
    
    
    public function actionFormulaechange($b,$s,$d_status)
    {
       
       $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
       
     
        if($d_status=='f1')
       {
       $model->markcalcformulae=''; 
       }
       else if($d_status=='f2')
       {
       $model->markcalcformulae='f2'; 
       }
        else if($d_status=='f3')
       {
       $model->markcalcformulae='f3'; 
       }
        else if($d_status=='f4')
       {
       $model->markcalcformulae='f4'; 
       }
       else if($d_status=='f5')
       {
       $model->markcalcformulae='f5'; 
       }
       
       if($model->update())
       {
            if($d_status=='f1')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in Old Format.</div>'
  );
       }
       else if($d_status=='f2')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format.</div>'
  );
       }
        else if($d_status=='f3')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format (3 Modular + 6 Quiz).</div>'
  );
       }
       
        else if($d_status=='f4')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format (2Module + 6Quiz/SSP).</div>'
  );
       }
       
       }
  
          
 
     
        return $this->redirect(['index']);
    }
    
    public function actionPublish($b,$s,$d_status)
    {
       
       $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
       
     
        if($d_status=='PUBLISHED')
       {
       $model->publish_result=1; 
       }
       else if($d_status=='REVOKE')
       {
       $model->publish_result=0; 
       $model->reimprovement_open='N'; 
       }
        else if($d_status=='IMP')
       {
       $model->publish_result=1; 
       $model->reimprovement_open='Y'; 
       }
       else if($d_status=='IMPREVOKE')
       {
       $model->publish_result=1; 
       $model->reimprovement_open='N'; 
       }
       
       if($model->update())
       {
            if($d_status=='PUBLISHED')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status Changed to Published. e-Valuation Report Stopped for the Same.</div>'
  );
       }
       else if($d_status=='REVOKE')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Un Published. e-Valuation Report Will Generate for the Same.</div>'
  );
       }
        else if($d_status=='IMP')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Improvement Open. e-Valuation Report Will Generate for the Same.</div>'
  );
       }
       else if($d_status=='IMPREVOKE')
       {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Improvement Closed. e-Valuation Report Stopped for the Same.</div>'
  );   
       }
       }
  
          
 
     
        return $this->redirect(['index']);
    }
    
       private function prepareF5DisplayData($b, $s, $off, $sec, $ty, $semesterDefinedModel = null)
    {
        $max_lim = ($off == 0) ? 26 : 25;
        $stu2array = [];

        // ============================================================
        // 1. SUBJECT LIST + STUDENT LIST
        //    Conditions copied from the existing _display_f5 view.
        // ============================================================
        if ($sec != 0) {
            if ($ty === 's') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['uni.subject_type', 'emaster.subject_code'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
                if (!empty($studentRegList)) {
                    $stu2array = \app\modules\student\models\StuInfo::find()
                        ->select('stu_info_stu_master_id')
                        ->where(['stu_unique_id' => $studentRegList])
                        ->column();
                }

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_student_master_id' => $stu2array,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'S'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();

            } elseif ($ty === 'h') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_shst_section_house_id' => $sec,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'H'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();
            } else {
                $data = [];
                $data2 = [];
                $data3 = [];
            }
        } else {
            $data = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                ->orderBy([
                    'uni.subject_type' => SORT_DESC,
                    'emaster.subject_code' => SORT_ASC
                ])
                ->all();

            $data2 = (new \yii\db\Query())
                ->select('stu_regd')
                ->distinct()
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd' => SORT_ASC])
                ->all();

            $data3 = (new \yii\db\Query())
                ->select(['us.subject_code', 'us.credit'])
                ->from('student_marks sm')
                ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                ->where([
                    'sm.student_marks_shst_batch_id' => $b,
                    'sm.student_marks_shst_semester' => $s,
                    'sm.student_marks_shst_subject_type' => 'L'
                ])
                ->groupBy(['us.subject_code', 'us.credit'])
                ->orderBy(['us.credit' => SORT_DESC])
                ->all();
        }

        if (empty($stu2array) && !empty($data2)) {
            $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
            if (!empty($studentRegList)) {
                $stu2array = \app\modules\student\models\StuInfo::find()
                    ->select('stu_info_stu_master_id')
                    ->where(['stu_unique_id' => $studentRegList])
                    ->column();
            }
        }

        // Same append-only duplicate check as the original view.
        $arraysize = count($data);
        $arraysize2 = count($data3);
        if (isset($data3)) {
            for ($ll = 0; $ll < $arraysize2; $ll++) {
                $push = 0;
                for ($l = 0; $l < $arraysize; $l++) {
                    if ($data[$l]['subject_code'] === $data3[$ll]['subject_code']) {
                        $push++;
                    }
                }
                if ($push == 0) {
                    $data[] = $data3[$ll];
                }
            }
        }

        // ============================================================
        // DISPLAY 5 ONLY: internship subject appended exactly like
        // the original _display_f5.php.
        // ============================================================
        $internshipSubjectMark = \app\modules\ims\models\ImsFinalMark::find()
            ->where([
                'stu_semestar' => $s,
                'course_batch_id' => $b,
                'section_id' => $sec,
                'is_status' => 0,
            ])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($internshipSubjectMark) {
            $internshipSubject = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $internshipSubjectMark->sub_code])
                ->one();

            if ($internshipSubject) {
                $existingCodes = array_column($data, 'subject_code');
                if (!in_array($internshipSubject->subject_code, $existingCodes)) {
                    $data[] = [
                        'subject_code' => $internshipSubject->subject_code,
                        'credit' => $internshipSubject->credit ?? 0,
                        'subject_type' => $internshipSubject->subject_type ?? 'L',
                    ];
                }
            }
        }

        // ============================================================
        // 2. MASTER DATA
        // ============================================================
        $batchModel = \app\modules\course\models\Batches::findOne($b);
        $cour = $batchModel ? $batchModel->batch_course_id : null;
        $resway = $semesterDefinedModel ?: SemesterDefined::findOne([
            'sem_batch_master_id' => $b,
            'semester' => $s
        ]);

        $subjectCodes = !empty($data)
            ? array_values(array_unique(array_filter(array_column($data, 'subject_code'))))
            : [];

        $subjectMap = [];
        $universitySubjectMap = [];
        if (!empty($subjectCodes)) {
            $subjectMap = \app\modules\course\models\Subjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();

            $universitySubjectMap = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->indexBy('subject_code')
                ->all();
        }

        $studentRegs = !empty($data2)
            ? array_values(array_unique(array_filter(array_column($data2, 'stu_regd'))))
            : [];

        $stuInfoMap = [];
        $stuMasterMap = [];
        $sectionMasterMap = [];
        $studentMasterIds = [];

        if (!empty($studentRegs)) {
            $stuInfoMap = \app\modules\student\models\StuInfo::find()
                ->where(['stu_unique_id' => $studentRegs])
                ->indexBy('stu_unique_id')
                ->all();

            foreach ($stuInfoMap as $infoRow) {
                if (!empty($infoRow->stu_info_stu_master_id)) {
                    $studentMasterIds[] = (int)$infoRow->stu_info_stu_master_id;
                }
            }
            $studentMasterIds = array_values(array_unique($studentMasterIds));

            if (!empty($studentMasterIds)) {
                $stuMasterMap = \app\modules\student\models\StuMaster::find()
                    ->where(['stu_master_id' => $studentMasterIds])
                    ->indexBy('stu_master_id')
                    ->all();

                $branchIds = [];
                foreach ($stuMasterMap as $stuMasterRow) {
                    if (!empty($stuMasterRow->stu_master_branch_id)) {
                        $branchIds[] = (int)$stuMasterRow->stu_master_branch_id;
                    }
                }
                $branchIds = array_values(array_unique($branchIds));

                if (!empty($branchIds)) {
                    $sectionMasterMap = \app\modules\course\models\SectionMaster::find()
                        ->where(['section_master_id' => $branchIds])
                        ->indexBy('section_master_id')
                        ->all();
                }
            }
        }

        $subjectIds = [];
        foreach ($subjectMap as $subjectRow) {
            if (!empty($subjectRow->subject_id)) {
                $subjectIds[] = (int)$subjectRow->subject_id;
            }
        }
        $subjectIds = array_values(array_unique($subjectIds));

        // ============================================================
        // 3. ATTENDANCE
        // ============================================================
        $attendanceMap = [];
        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $attendanceRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_attendance_master_id',
                    'subject_id' => 'shst_subject_id',
                    'total_count' => new \yii\db\Expression('COUNT(*)'),
                    'present_count' => new \yii\db\Expression(
                        'SUM(CASE WHEN student_attendance_present_absent = 0 THEN 1 ELSE 0 END)'
                    ),
                ])
                ->from('student_attendance')
                ->where([
                    'shst_batch_id' => $b,
                    'shst_semester' => $s,
                    'student_attendance_master_id' => $studentMasterIds,
                    'shst_subject_id' => $subjectIds,
                ])
                ->groupBy(['student_attendance_master_id', 'shst_subject_id'])
                ->all();

            foreach ($attendanceRows as $attendanceRow) {
                $attendanceMap[$attendanceRow['student_id'].'|'.$attendanceRow['subject_id']] = [
                    'total' => (int)$attendanceRow['total_count'],
                    'present' => (int)$attendanceRow['present_count'],
                ];
            }
        }

        // ============================================================
        // 4. EOD
        //    Keep MAX/SUM in SQL so NULL/decimal behavior is identical
        //    to the original f5 queries.
        // ============================================================
        $eodMaxMarkFloatMap = [];
        $eodLabSumMap = [];
        $eodStorageMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $eodAggregateRows = (new \yii\db\Query())
                ->select([
                    'stu_regno',
                    'paper_code',
                    'max_mark_float' => new \yii\db\Expression('MAX(mark_float)'),
                    'lab_sum' => new \yii\db\Expression(
                        'SUM(IFNULL(mark_float,0) + IFNULL(lab_mark,0))'
                    ),
                ])
                ->from('eod_improvement_cart')
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->groupBy(['stu_regno', 'paper_code'])
                ->all();

            foreach ($eodAggregateRows as $row) {
                $key = $row['stu_regno'].'|'.$row['paper_code'];
                $eodMaxMarkFloatMap[$key] = $row['max_mark_float'];
                $eodLabSumMap[$key] = $row['lab_sum'];
            }

            // Exact Batch 58 storage-row ordering:
            // mark_float DESC, then id DESC, with mark_float IS NOT NULL.
            $eodStorageRows = \app\modules\academics\models\EodImprovementCart::find()
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->andWhere(['IS NOT', 'mark_float', null])
                ->orderBy([
                    'mark_float' => SORT_DESC,
                    'id' => SORT_DESC,
                ])
                ->all();

            foreach ($eodStorageRows as $row) {
                $key = $row->stu_regno.'|'.$row->paper_code;
                if (!isset($eodStorageMap[$key])) {
                    $eodStorageMap[$key] = $row;
                }
            }
        }

        // 5. EVALUATOR + RECHECK
        // ============================================================
        $evalMainMap = [];
        $evalBackupMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $evalMainRows = EvaluatorMaster::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalMainRows as $row) {
                $evalMainMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }

            $evalBackupRows = \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalBackupRows as $row) {
                $evalBackupMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }
        }

        $getEvalRecords = static function ($source, $regd, $subjectCode, array $filters = [])
            use (&$evalMainMap, &$evalBackupMap)
        {
            $map = ($source === 'backup') ? $evalBackupMap : $evalMainMap;
            $rows = $map[$regd.'|'.$subjectCode] ?? [];

            if (empty($filters)) {
                return $rows;
            }

            $result = [];
            foreach ($rows as $row) {
                $ok = true;
                foreach ($filters as $field => $value) {
                    if ($field === '__stu_code_not_null') {
                        if ($value && $row->stu_code === null) {
                            $ok = false;
                            break;
                        }
                        continue;
                    }

                    if ($row->$field != $value) {
                        $ok = false;
                        break;
                    }
                }
                if ($ok) {
                    $result[] = $row;
                }
            }
            return $result;
        };

        $getEvalMax = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            $max = null;
            foreach ($rows as $row) {
                if ($row->mark_secured === null) {
                    continue;
                }
                if ($max === null || $row->mark_secured > $max) {
                    $max = $row->mark_secured;
                }
            }
            return $max;
        };

        $getEvalOne = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            return !empty($rows) ? reset($rows) : null;
        };

        // ============================================================
        // DISPLAY 5 ONLY: IMS internship marks
        // Original query orders by full_mark DESC, id DESC for each
        // student/subject and uses the first row.
        // ============================================================
        $imsFinalMarkMap = [];
        if (!empty($studentMasterIds) && !empty($subjectCodes)) {
            $imsRows = \app\modules\ims\models\ImsFinalMark::find()
                ->where([
                    'stu_semestar' => $s,
                    'sub_code' => $subjectCodes,
                    'ims_smi' => $studentMasterIds,
                    'is_status' => 0,
                ])
                ->orderBy([
                    'full_mark' => SORT_DESC,
                    'id' => SORT_DESC,
                ])
                ->all();

            foreach ($imsRows as $row) {
                $key = $row->ims_smi.'|'.$row->sub_code;
                if (!isset($imsFinalMarkMap[$key])) {
                    $imsFinalMarkMap[$key] = $row;
                }
            }
        }

        // ============================================================
        // DISPLAY 5 ONLY: Online quiz fallback
        // Same SUM(score) + COUNT(*) used in the view, grouped once.
        // ============================================================
        $quizCandidateMap = [];
        $userIds = [];
        foreach ($stuMasterMap as $stuMasterRow) {
            if (!empty($stuMasterRow->stu_master_user_id)) {
                $userIds[] = (int)$stuMasterRow->stu_master_user_id;
            }
        }
        $userIds = array_values(array_unique($userIds));

        if (!empty($userIds) && !empty($subjectCodes)) {
            $quizRows = \app\modules\onlineexam\models\QuizCandidateEnrollment::find()
                ->alias('e')
                ->select([
                    'user_id' => 'e.user_id',
                    'sub_code' => 'q.sub_code',
                    'score_sum' => new \yii\db\Expression('SUM(e.score)'),
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                ])
                ->joinWith(['quiz q'], false)
                ->andWhere([
                    'e.user_id' => $userIds,
                    'e.is_finished' => 1,
                    'q.sub_code' => $subjectCodes,
                ])
                ->groupBy(['e.user_id', 'q.sub_code'])
                ->asArray()
                ->all();

            foreach ($quizRows as $row) {
                $quizCandidateMap[$row['user_id'].'|'.$row['sub_code']] = [
                    'sum' => $row['score_sum'],
                    'count' => (int)$row['row_count'],
                ];
            }
        }

        // ============================================================
        // 6. STUDENT MARK AGGREGATES
        //    Both f5 expressions are retained separately.
        // ============================================================
        $studentMarkAggMap = [];
        $studentMarksFirstMap = [];
        $studentMarksFirstByExamMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $baseExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3';
            $fullExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+mtechp_assessment+mtechp_report+mtechp_viva';

            $aggregateRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'exam_id' => 'student_marks_subjectexam_exam_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id',
                    'student_marks_subjectexam_exam_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                $examKey = (string)$row['exam_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['exam'][$examKey] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // Exact aggregate across all AUTONOMOUS exam rows.
            $aggregateAllRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateAllRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['all'] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // f5 LAB fallback calls StudentMarks::find()->...->one() without exam_rel.
            // Preload the same batch/semester/student/subject rows once.
            $directRows = \app\modules\academics\models\StudentMarks::find()
                ->where([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                ])
                ->all();

            foreach ($directRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.$row->student_marks_shst_subject_id;
                if (!isset($studentMarksFirstMap[$key])) {
                    $studentMarksFirstMap[$key] = $row;
                }
            }

            // Display 5 uses ->one() for specific AUTONOMOUS exam rows
            // (for example modular exam 69 where module1..module4 are inspected).
            $firstExamRows = \app\modules\academics\models\StudentMarks::find()
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->all();

            foreach ($firstExamRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.
                       $row->student_marks_shst_subject_id.'|'.
                       $row->student_marks_subjectexam_exam_id;
                if (!isset($studentMarksFirstByExamMap[$key])) {
                    $studentMarksFirstByExamMap[$key] = $row;
                }
            }
        }

        $smCount = static function ($studentId, $subjectId, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return 0;
            }

            if ($examIds === null) {
                return (int)($studentMarkAggMap[$baseKey]['all']['count'] ?? 0);
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $count = 0;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    $count += (int)$studentMarkAggMap[$baseKey]['exam'][$examKey]['count'];
                }
            }
            return $count;
        };

        $smSum = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $sum = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null) {
                    if ($sum === null) {
                        $sum = 0;
                    }
                    $sum += $value;
                }
            }
            return $sum;
        };

        $smMax = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $max = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null && ($max === null || $value > $max)) {
                    $max = $value;
                }
            }
            return $max;
        };

        $smFirstExam = static function ($studentId, $subjectId, $examId)
            use (&$studentMarksFirstByExamMap)
        {
            $key = $studentId.'|'.$subjectId.'|'.$examId;
            return $studentMarksFirstByExamMap[$key] ?? null;
        };

        return [
            'b' => $b,
            's' => $s,
            'off' => $off,
            'sec' => $sec,
            'ty' => $ty,
            'cour' => $cour,

            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'stu2array' => $stu2array,

            'batchModel' => $batchModel,
            'resway' => $resway,
            'subjectMap' => $subjectMap,
            'universitySubjectMap' => $universitySubjectMap,
            'stuInfoMap' => $stuInfoMap,
            'stuMasterMap' => $stuMasterMap,
            'sectionMasterMap' => $sectionMasterMap,

            'attendanceMap' => $attendanceMap,
            'eodMaxMarkFloatMap' => $eodMaxMarkFloatMap,
            'eodLabSumMap' => $eodLabSumMap,
            'eodStorageMap' => $eodStorageMap,

            'getEvalRecords' => $getEvalRecords,
            'getEvalMax' => $getEvalMax,
            'getEvalOne' => $getEvalOne,

            'studentMarkAggMap' => $studentMarkAggMap,
            'studentMarksFirstMap' => $studentMarksFirstMap,
            'studentMarksFirstByExamMap' => $studentMarksFirstByExamMap,
            'imsFinalMarkMap' => $imsFinalMarkMap,
            'quizCandidateMap' => $quizCandidateMap,
            'smCount' => $smCount,
            'smSum' => $smSum,
            'smMax' => $smMax,
            'smFirstExam' => $smFirstExam,
        ];
    }
 private function prepareF4DisplayData($b, $s, $off, $sec, $ty, $semesterDefinedModel = null)
    {
        $max_lim = ($off == 0) ? 26 : 25;
        $stu2array = [];

        // ============================================================
        // 1. SUBJECT LIST + STUDENT LIST
        //    Conditions copied from the existing _display_f5 view.
        // ============================================================
        if ($sec != 0) {
            if ($ty === 's') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['uni.subject_type', 'emaster.subject_code'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
                if (!empty($studentRegList)) {
                    $stu2array = \app\modules\student\models\StuInfo::find()
                        ->select('stu_info_stu_master_id')
                        ->where(['stu_unique_id' => $studentRegList])
                        ->column();
                }

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_student_master_id' => $stu2array,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'S'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();

            } elseif ($ty === 'h') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_shst_section_house_id' => $sec,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'H'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();
            } else {
                $data = [];
                $data2 = [];
                $data3 = [];
            }
        } else {
            $data = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                ->orderBy([
                    'uni.subject_type' => SORT_DESC,
                    'emaster.subject_code' => SORT_ASC
                ])
                ->all();

            $data2 = (new \yii\db\Query())
                ->select('stu_regd')
                ->distinct()
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd' => SORT_ASC])
                ->all();

            $data3 = (new \yii\db\Query())
                ->select(['us.subject_code', 'us.credit'])
                ->from('student_marks sm')
                ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                ->where([
                    'sm.student_marks_shst_batch_id' => $b,
                    'sm.student_marks_shst_semester' => $s,
                    'sm.student_marks_shst_subject_type' => 'L'
                ])
                ->groupBy(['us.subject_code', 'us.credit'])
                ->orderBy(['us.credit' => SORT_DESC])
                ->all();
        }

        if (empty($stu2array) && !empty($data2)) {
            $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
            if (!empty($studentRegList)) {
                $stu2array = \app\modules\student\models\StuInfo::find()
                    ->select('stu_info_stu_master_id')
                    ->where(['stu_unique_id' => $studentRegList])
                    ->column();
            }
        }

        // Same append-only duplicate check as the original view.
        $arraysize = count($data);
        $arraysize2 = count($data3);
        if (isset($data3)) {
            for ($ll = 0; $ll < $arraysize2; $ll++) {
                $push = 0;
                for ($l = 0; $l < $arraysize; $l++) {
                    if ($data[$l]['subject_code'] === $data3[$ll]['subject_code']) {
                        $push++;
                    }
                }
                if ($push == 0) {
                    $data[] = $data3[$ll];
                }
            }
        }
        // ============================================================
        // 2. MASTER DATA
        // ============================================================
        $batchModel = \app\modules\course\models\Batches::findOne($b);
        $cour = $batchModel ? $batchModel->batch_course_id : null;
        $resway = $semesterDefinedModel ?: SemesterDefined::findOne([
            'sem_batch_master_id' => $b,
            'semester' => $s
        ]);

        $subjectCodes = !empty($data)
            ? array_values(array_unique(array_filter(array_column($data, 'subject_code'))))
            : [];

        $subjectMap = [];
        $universitySubjectMap = [];
        if (!empty($subjectCodes)) {
            /*
             * Keep findOne()-style behaviour as closely as possible:
             * if duplicate subject_code rows exist, keep the FIRST row
             * returned instead of silently replacing it with the last row.
             */
            $subjectRows = \app\modules\course\models\Subjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->all();

            foreach ($subjectRows as $row) {
                if (!isset($subjectMap[$row->subject_code])) {
                    $subjectMap[$row->subject_code] = $row;
                }
            }

            $universitySubjectRows = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->all();

            foreach ($universitySubjectRows as $row) {
                if (!isset($universitySubjectMap[$row->subject_code])) {
                    $universitySubjectMap[$row->subject_code] = $row;
                }
            }
        }

        $studentRegs = !empty($data2)
            ? array_values(array_unique(array_filter(array_column($data2, 'stu_regd'))))
            : [];

        $stuInfoMap = [];
        $stuMasterMap = [];
        $sectionMasterMap = [];
        $studentMasterIds = [];

        if (!empty($studentRegs)) {
            $stuInfoMap = \app\modules\student\models\StuInfo::find()
                ->where(['stu_unique_id' => $studentRegs])
                ->indexBy('stu_unique_id')
                ->all();

            foreach ($stuInfoMap as $infoRow) {
                if (!empty($infoRow->stu_info_stu_master_id)) {
                    $studentMasterIds[] = (int)$infoRow->stu_info_stu_master_id;
                }
            }
            $studentMasterIds = array_values(array_unique($studentMasterIds));

            if (!empty($studentMasterIds)) {
                $stuMasterMap = \app\modules\student\models\StuMaster::find()
                    ->where(['stu_master_id' => $studentMasterIds])
                    ->indexBy('stu_master_id')
                    ->all();

                $branchIds = [];
                foreach ($stuMasterMap as $stuMasterRow) {
                    if (!empty($stuMasterRow->stu_master_branch_id)) {
                        $branchIds[] = (int)$stuMasterRow->stu_master_branch_id;
                    }
                }
                $branchIds = array_values(array_unique($branchIds));

                if (!empty($branchIds)) {
                    $sectionMasterMap = \app\modules\course\models\SectionMaster::find()
                        ->where(['section_master_id' => $branchIds])
                        ->indexBy('section_master_id')
                        ->all();
                }
            }
        }

        $subjectIds = [];
        foreach ($subjectMap as $subjectRow) {
            if (!empty($subjectRow->subject_id)) {
                $subjectIds[] = (int)$subjectRow->subject_id;
            }
        }
        $subjectIds = array_values(array_unique($subjectIds));

        // ============================================================
        // 3. ATTENDANCE
        // ============================================================
        $attendanceMap = [];
        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $attendanceRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_attendance_master_id',
                    'subject_id' => 'shst_subject_id',
                    'total_count' => new \yii\db\Expression('COUNT(*)'),
                    'present_count' => new \yii\db\Expression(
                        'SUM(CASE WHEN student_attendance_present_absent = 0 THEN 1 ELSE 0 END)'
                    ),
                ])
                ->from('student_attendance')
                ->where([
                    'shst_batch_id' => $b,
                    'shst_semester' => $s,
                    'student_attendance_master_id' => $studentMasterIds,
                    'shst_subject_id' => $subjectIds,
                ])
                ->groupBy(['student_attendance_master_id', 'shst_subject_id'])
                ->all();

            foreach ($attendanceRows as $attendanceRow) {
                $attendanceMap[$attendanceRow['student_id'].'|'.$attendanceRow['subject_id']] = [
                    'total' => (int)$attendanceRow['total_count'],
                    'present' => (int)$attendanceRow['present_count'],
                ];
            }
        }

        // ============================================================
        // 4. EOD
        //    Keep MAX/SUM in SQL so NULL/decimal behavior is identical
        //    to the original f4 queries.
        // ============================================================
        $eodMaxMarkFloatMap = [];
        $eodLabSumMap = [];
        $eodStorageMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $eodAggregateRows = (new \yii\db\Query())
                ->select([
                    'stu_regno',
                    'paper_code',
                    'max_mark_float' => new \yii\db\Expression('MAX(mark_float)'),
                    'lab_sum' => new \yii\db\Expression(
                        'SUM(IFNULL(mark_float,0) + IFNULL(lab_mark,0))'
                    ),
                ])
                ->from('eod_improvement_cart')
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->groupBy(['stu_regno', 'paper_code'])
                ->all();

            foreach ($eodAggregateRows as $row) {
                $key = $row['stu_regno'].'|'.$row['paper_code'];
                $eodMaxMarkFloatMap[$key] = $row['max_mark_float'];
                $eodLabSumMap[$key] = $row['lab_sum'];
            }

            // Exact Batch 58 storage-row ordering:
            // mark_float DESC, then id DESC, with mark_float IS NOT NULL.
            $eodStorageRows = \app\modules\academics\models\EodImprovementCart::find()
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->andWhere(['IS NOT', 'mark_float', null])
                ->orderBy([
                    'mark_float' => SORT_DESC,
                    'id' => SORT_DESC,
                ])
                ->all();

            foreach ($eodStorageRows as $row) {
                $key = $row->stu_regno.'|'.$row->paper_code;
                if (!isset($eodStorageMap[$key])) {
                    $eodStorageMap[$key] = $row;
                }
            }
        }

        // 5. EVALUATOR + RECHECK
        // ============================================================
        $evalMainMap = [];
        $evalBackupMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $evalMainRows = EvaluatorMaster::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalMainRows as $row) {
                $evalMainMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }

            $evalBackupRows = \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalBackupRows as $row) {
                $evalBackupMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }
        }

        $getEvalRecords = static function ($source, $regd, $subjectCode, array $filters = [])
            use (&$evalMainMap, &$evalBackupMap)
        {
            $map = ($source === 'backup') ? $evalBackupMap : $evalMainMap;
            $rows = $map[$regd.'|'.$subjectCode] ?? [];

            if (empty($filters)) {
                return $rows;
            }

            $result = [];
            foreach ($rows as $row) {
                $ok = true;
                foreach ($filters as $field => $value) {
                    if ($field === '__stu_code_not_null') {
                        if ($value && $row->stu_code === null) {
                            $ok = false;
                            break;
                        }
                        continue;
                    }

                    if ($row->$field != $value) {
                        $ok = false;
                        break;
                    }
                }
                if ($ok) {
                    $result[] = $row;
                }
            }
            return $result;
        };

        $getEvalMax = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            $max = null;
            foreach ($rows as $row) {
                if ($row->mark_secured === null) {
                    continue;
                }
                if ($max === null || $row->mark_secured > $max) {
                    $max = $row->mark_secured;
                }
            }
            return $max;
        };

        $getEvalOne = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            return !empty($rows) ? reset($rows) : null;
        };

        // ============================================================
        // 6. STUDENT MARK AGGREGATES
        //    Both f5 expressions are retained separately.
        // ============================================================
        $studentMarkAggMap = [];
        $studentMarksFirstMap = [];
        $studentMarksFirstByExamMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $baseExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3';
            $fullExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+mtechp_assessment+mtechp_report+mtechp_viva';

            $aggregateRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'exam_id' => 'student_marks_subjectexam_exam_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id',
                    'student_marks_subjectexam_exam_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                $examKey = (string)$row['exam_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['exam'][$examKey] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // Exact aggregate across all AUTONOMOUS exam rows.
            $aggregateAllRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateAllRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['all'] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // f4 LAB fallback calls StudentMarks::find()->...->one() without exam_rel.
            // Preload the same batch/semester/student/subject rows once.
            $directRows = \app\modules\academics\models\StudentMarks::find()
                ->where([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                ])
                ->all();

            foreach ($directRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.$row->student_marks_shst_subject_id;
                if (!isset($studentMarksFirstMap[$key])) {
                    $studentMarksFirstMap[$key] = $row;
                }
            }

            // F4 uses ->one() for specific AUTONOMOUS exam rows
            // (for example modular exam 69 where module1..module4 are inspected).
            $firstExamRows = \app\modules\academics\models\StudentMarks::find()
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->all();

            foreach ($firstExamRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.
                       $row->student_marks_shst_subject_id.'|'.
                       $row->student_marks_subjectexam_exam_id;
                if (!isset($studentMarksFirstByExamMap[$key])) {
                    $studentMarksFirstByExamMap[$key] = $row;
                }
            }
        }

        $smCount = static function ($studentId, $subjectId, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return 0;
            }

            if ($examIds === null) {
                return (int)($studentMarkAggMap[$baseKey]['all']['count'] ?? 0);
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $count = 0;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    $count += (int)$studentMarkAggMap[$baseKey]['exam'][$examKey]['count'];
                }
            }
            return $count;
        };

        $smSum = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $sum = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null) {
                    if ($sum === null) {
                        $sum = 0;
                    }
                    $sum += $value;
                }
            }
            return $sum;
        };

        $smMax = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $max = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null && ($max === null || $value > $max)) {
                    $max = $value;
                }
            }
            return $max;
        };

        $smFirstExam = static function ($studentId, $subjectId, $examId)
            use (&$studentMarksFirstByExamMap)
        {
            $key = $studentId.'|'.$subjectId.'|'.$examId;
            return $studentMarksFirstByExamMap[$key] ?? null;
        };

        return [
            'b' => $b,
            's' => $s,
            'off' => $off,
            'sec' => $sec,
            'ty' => $ty,
            'cour' => $cour,

            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'stu2array' => $stu2array,

            'batchModel' => $batchModel,
            'resway' => $resway,
            'subjectMap' => $subjectMap,
            'universitySubjectMap' => $universitySubjectMap,
            'stuInfoMap' => $stuInfoMap,
            'stuMasterMap' => $stuMasterMap,
            'sectionMasterMap' => $sectionMasterMap,

            'attendanceMap' => $attendanceMap,
            'eodMaxMarkFloatMap' => $eodMaxMarkFloatMap,
            'eodLabSumMap' => $eodLabSumMap,
            'eodStorageMap' => $eodStorageMap,

            'getEvalRecords' => $getEvalRecords,
            'getEvalMax' => $getEvalMax,
            'getEvalOne' => $getEvalOne,

            'studentMarkAggMap' => $studentMarkAggMap,
            'studentMarksFirstMap' => $studentMarksFirstMap,
            'studentMarksFirstByExamMap' => $studentMarksFirstByExamMap,
            'smCount' => $smCount,
            'smSum' => $smSum,
            'smMax' => $smMax,
            'smFirstExam' => $smFirstExam,
        ];
    }   
      private function prepareF3DisplayData($b, $s, $off, $sec, $ty, $semesterDefinedModel = null)
    {
        $max_lim = ($off == 0) ? 26 : 25;
        $stu2array = [];

        // ============================================================
        // 1. SUBJECT LIST + STUDENT LIST
        //    Conditions copied from the existing _display_f3 view.
        // ============================================================
        if ($sec != 0) {
            if ($ty === 's') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['uni.subject_type', 'emaster.subject_code'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.stu_master_section_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
                if (!empty($studentRegList)) {
                    $stu2array = \app\modules\student\models\StuInfo::find()
                        ->select('stu_info_stu_master_id')
                        ->where(['stu_unique_id' => $studentRegList])
                        ->column();
                }

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_student_master_id' => $stu2array,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'S'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();

            } elseif ($ty === 'h') {
                $data = (new \yii\db\Query())
                    ->select(['emaster.subject_code', 'uni.subject_type'])
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                    ->orderBy([
                        'uni.subject_type' => SORT_DESC,
                        'emaster.subject_code' => SORT_ASC
                    ])
                    ->all();

                $data2 = (new \yii\db\Query())
                    ->select('stu_regd')
                    ->distinct()
                    ->from('evaluator_master emaster')
                    ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                    ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                    ->where([
                        'stu.stu_master_batch_id' => $b,
                        'stu.student_master_house_id' => $sec,
                        'emaster.semester' => $s
                    ])
                    ->limit($max_lim)
                    ->offset($off)
                    ->orderBy(['stu_regd' => SORT_ASC])
                    ->all();

                $data3 = (new \yii\db\Query())
                    ->select(['us.subject_code', 'us.credit'])
                    ->from('student_marks sm')
                    ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                    ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                    ->where([
                        'sm.student_marks_shst_batch_id' => $b,
                        'sm.student_marks_shst_section_house_id' => $sec,
                        'sm.student_marks_shst_semester' => $s,
                        'sm.student_marks_shst_section_house_type' => 'H'
                    ])
                    ->groupBy(['us.subject_code', 'us.credit'])
                    ->orderBy(['us.credit' => SORT_DESC])
                    ->all();
            } else {
                $data = [];
                $data2 = [];
                $data3 = [];
            }
        } else {
            $data = (new \yii\db\Query())
                ->select(['emaster.subject_code', 'uni.subject_type'])
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->innerJoin('university_subjects uni', 'uni.subject_code = emaster.subject_code')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->groupBy(['emaster.subject_code', 'uni.subject_type'])
                ->orderBy([
                    'uni.subject_type' => SORT_DESC,
                    'emaster.subject_code' => SORT_ASC
                ])
                ->all();

            $data2 = (new \yii\db\Query())
                ->select('stu_regd')
                ->distinct()
                ->from('evaluator_master emaster')
                ->innerJoin('stu_info s_info', 's_info.stu_unique_id = emaster.stu_regd')
                ->innerJoin('stu_master stu', 'stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where([
                    'stu.stu_master_batch_id' => $b,
                    'emaster.semester' => $s
                ])
                ->limit($max_lim)
                ->offset($off)
                ->orderBy(['stu_regd' => SORT_ASC])
                ->all();

            $data3 = (new \yii\db\Query())
                ->select(['us.subject_code', 'us.credit'])
                ->from('student_marks sm')
                ->innerJoin('subjects su', 'su.subject_id = sm.student_marks_shst_subject_id')
                ->innerJoin('university_subjects us', 'us.subject_code = su.subject_code')
                ->where([
                    'sm.student_marks_shst_batch_id' => $b,
                    'sm.student_marks_shst_semester' => $s,
                    'sm.student_marks_shst_subject_type' => 'L'
                ])
                ->groupBy(['us.subject_code', 'us.credit'])
                ->orderBy(['us.credit' => SORT_DESC])
                ->all();
        }

        if (empty($stu2array) && !empty($data2)) {
            $studentRegList = array_values(array_filter(array_column($data2, 'stu_regd')));
            if (!empty($studentRegList)) {
                $stu2array = \app\modules\student\models\StuInfo::find()
                    ->select('stu_info_stu_master_id')
                    ->where(['stu_unique_id' => $studentRegList])
                    ->column();
            }
        }

        // Same append-only duplicate check as the original view.
        $arraysize = count($data);
        $arraysize2 = count($data3);
        if (isset($data3)) {
            for ($ll = 0; $ll < $arraysize2; $ll++) {
                $push = 0;
                for ($l = 0; $l < $arraysize; $l++) {
                    if ($data[$l]['subject_code'] === $data3[$ll]['subject_code']) {
                        $push++;
                    }
                }
                if ($push == 0) {
                    $data[] = $data3[$ll];
                }
            }
        }
        // ============================================================
        // 2. MASTER DATA
        // ============================================================
        $batchModel = \app\modules\course\models\Batches::findOne($b);
        $cour = $batchModel ? $batchModel->batch_course_id : null;
        $resway = $semesterDefinedModel ?: SemesterDefined::findOne([
            'sem_batch_master_id' => $b,
            'semester' => $s
        ]);

        $subjectCodes = !empty($data)
            ? array_values(array_unique(array_filter(array_column($data, 'subject_code'))))
            : [];

        $subjectMap = [];
        $universitySubjectMap = [];
        if (!empty($subjectCodes)) {
            /*
             * Keep findOne()-style behaviour as closely as possible:
             * if duplicate subject_code rows exist, keep the FIRST row
             * returned instead of silently replacing it with the last row.
             */
            $subjectRows = \app\modules\course\models\Subjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->all();

            foreach ($subjectRows as $row) {
                if (!isset($subjectMap[$row->subject_code])) {
                    $subjectMap[$row->subject_code] = $row;
                }
            }

            $universitySubjectRows = \app\modules\academics\models\UniversitySubjects::find()
                ->where(['subject_code' => $subjectCodes])
                ->all();

            foreach ($universitySubjectRows as $row) {
                if (!isset($universitySubjectMap[$row->subject_code])) {
                    $universitySubjectMap[$row->subject_code] = $row;
                }
            }
        }

        $studentRegs = !empty($data2)
            ? array_values(array_unique(array_filter(array_column($data2, 'stu_regd'))))
            : [];

        $stuInfoMap = [];
        $stuMasterMap = [];
        $sectionMasterMap = [];
        $studentMasterIds = [];

        if (!empty($studentRegs)) {
            $stuInfoMap = \app\modules\student\models\StuInfo::find()
                ->where(['stu_unique_id' => $studentRegs])
                ->indexBy('stu_unique_id')
                ->all();

            foreach ($stuInfoMap as $infoRow) {
                if (!empty($infoRow->stu_info_stu_master_id)) {
                    $studentMasterIds[] = (int)$infoRow->stu_info_stu_master_id;
                }
            }
            $studentMasterIds = array_values(array_unique($studentMasterIds));

            if (!empty($studentMasterIds)) {
                $stuMasterMap = \app\modules\student\models\StuMaster::find()
                    ->where(['stu_master_id' => $studentMasterIds])
                    ->indexBy('stu_master_id')
                    ->all();

                $branchIds = [];
                foreach ($stuMasterMap as $stuMasterRow) {
                    if (!empty($stuMasterRow->stu_master_branch_id)) {
                        $branchIds[] = (int)$stuMasterRow->stu_master_branch_id;
                    }
                }
                $branchIds = array_values(array_unique($branchIds));

                if (!empty($branchIds)) {
                    $sectionMasterMap = \app\modules\course\models\SectionMaster::find()
                        ->where(['section_master_id' => $branchIds])
                        ->indexBy('section_master_id')
                        ->all();
                }
            }
        }

        $subjectIds = [];
        foreach ($subjectMap as $subjectRow) {
            if (!empty($subjectRow->subject_id)) {
                $subjectIds[] = (int)$subjectRow->subject_id;
            }
        }
        $subjectIds = array_values(array_unique($subjectIds));

        // ============================================================
        // 3. ATTENDANCE
        // ============================================================
        $attendanceMap = [];
        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $attendanceRows = (new \yii\db\Query())
                ->select([
                    'student_id' => 'student_attendance_master_id',
                    'subject_id' => 'shst_subject_id',
                    'total_count' => new \yii\db\Expression('COUNT(*)'),
                    'present_count' => new \yii\db\Expression(
                        'SUM(CASE WHEN student_attendance_present_absent = 0 THEN 1 ELSE 0 END)'
                    ),
                ])
                ->from('student_attendance')
                ->where([
                    'shst_batch_id' => $b,
                    'shst_semester' => $s,
                    'student_attendance_master_id' => $studentMasterIds,
                    'shst_subject_id' => $subjectIds,
                ])
                ->groupBy(['student_attendance_master_id', 'shst_subject_id'])
                ->all();

            foreach ($attendanceRows as $attendanceRow) {
                $attendanceMap[$attendanceRow['student_id'].'|'.$attendanceRow['subject_id']] = [
                    'total' => (int)$attendanceRow['total_count'],
                    'present' => (int)$attendanceRow['present_count'],
                ];
            }
        }

        // ============================================================
        // 4. EOD
        //    Keep MAX/SUM in SQL so NULL/decimal behavior is identical
        //    to the original f3 queries.
        // ============================================================
        $eodMaxMarkFloatMap = [];
        $eodLabSumMap = [];
        $eodStorageMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $eodAggregateRows = (new \yii\db\Query())
                ->select([
                    'stu_regno',
                    'paper_code',
                    'max_mark_float' => new \yii\db\Expression('MAX(mark_float)'),
                    'lab_sum' => new \yii\db\Expression(
                        'SUM(IFNULL(mark_float,0) + IFNULL(lab_mark,0))'
                    ),
                ])
                ->from('eod_improvement_cart')
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->groupBy(['stu_regno', 'paper_code'])
                ->all();

            foreach ($eodAggregateRows as $row) {
                $key = $row['stu_regno'].'|'.$row['paper_code'];
                $eodMaxMarkFloatMap[$key] = $row['max_mark_float'];
                $eodLabSumMap[$key] = $row['lab_sum'];
            }

            // Exact Batch 58 storage-row ordering:
            // mark_float DESC, then id DESC, with mark_float IS NOT NULL.
            $eodStorageRows = \app\modules\academics\models\EodImprovementCart::find()
                ->where([
                    'stu_regno' => $studentRegs,
                    'stu_semester' => $s,
                    'paper_code' => $subjectCodes,
                ])
                ->andWhere(['IS NOT', 'mark_float', null])
                ->orderBy([
                    'mark_float' => SORT_DESC,
                    'id' => SORT_DESC,
                ])
                ->all();

            foreach ($eodStorageRows as $row) {
                $key = $row->stu_regno.'|'.$row->paper_code;
                if (!isset($eodStorageMap[$key])) {
                    $eodStorageMap[$key] = $row;
                }
            }
        }

        // 5. EVALUATOR + RECHECK
        // ============================================================
        $evalMainMap = [];
        $evalBackupMap = [];

        if (!empty($studentRegs) && !empty($subjectCodes)) {
            $evalMainRows = EvaluatorMaster::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalMainRows as $row) {
                $evalMainMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }

            $evalBackupRows = \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()
                ->where([
                    'stu_regd' => $studentRegs,
                    'subject_code' => $subjectCodes,
                    'semester' => $s
                ])
                ->all();

            foreach ($evalBackupRows as $row) {
                $evalBackupMap[$row->stu_regd.'|'.$row->subject_code][] = $row;
            }
        }

        $getEvalRecords = static function ($source, $regd, $subjectCode, array $filters = [])
            use (&$evalMainMap, &$evalBackupMap)
        {
            $map = ($source === 'backup') ? $evalBackupMap : $evalMainMap;
            $rows = $map[$regd.'|'.$subjectCode] ?? [];

            if (empty($filters)) {
                return $rows;
            }

            $result = [];
            foreach ($rows as $row) {
                $ok = true;
                foreach ($filters as $field => $value) {
                    if ($field === '__stu_code_not_null') {
                        if ($value && $row->stu_code === null) {
                            $ok = false;
                            break;
                        }
                        continue;
                    }

                    if ($row->$field != $value) {
                        $ok = false;
                        break;
                    }
                }
                if ($ok) {
                    $result[] = $row;
                }
            }
            return $result;
        };

        $getEvalMax = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            $max = null;
            foreach ($rows as $row) {
                if ($row->mark_secured === null) {
                    continue;
                }
                if ($max === null || $row->mark_secured > $max) {
                    $max = $row->mark_secured;
                }
            }
            return $max;
        };

        $getEvalOne = static function ($source, $regd, $subjectCode, array $filters = [])
            use ($getEvalRecords)
        {
            $rows = $getEvalRecords($source, $regd, $subjectCode, $filters);
            return !empty($rows) ? reset($rows) : null;
        };

        // ============================================================
        // 6. STUDENT MARK AGGREGATES
        //    Both f5 expressions are retained separately.
        // ============================================================
        $studentMarkAggMap = [];
        $studentMarksFirstMap = [];

        if (!empty($studentMasterIds) && !empty($subjectIds)) {
            $baseExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3';
            $fullExpression = 'intqonea + intqoneb + intqonec + intqoned + intqonee + intqonef + intqtwoa + intqtwob + intqthreea + intqthreeb + intqfoura + intqfourb + surpriseqone + surpriseqtwo + surpriseqthree + surpriseqfour + surpriseqfive + quizqone + quizqtwo + quizqthree + quizqfour + quizqfive + quizqsix + quizqseven + quizqeight + quizqnine + quizqten + labperformance + labrecord + seminarmaterial + seminarpresentation + seminarqueans + entreprenurshipmaterial + entreprenurshippresentation + entreprenurshipqueans+int_1+int_2+int_3+int_4+int_5+int_6+int_7+int_8+int_9+int_10+int_11+int_12+int_13+int_14+int_15+int_16+int_17+int_18+int_19+int_20+int_21+int_22+int_23+int_24+int_25+int_26+int_27+int_28+int_29+int_30+ent_1+ent_2+ent_3+ent_4+ent_5+ent_6+ent_7+ent_8+ent_9+ent_10+ent_11+ent_12+lab_exam_marks+assignment+miniproject+module1+module2+module3+mtechp_assessment+mtechp_report+mtechp_viva';

            $aggregateRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'exam_id' => 'student_marks_subjectexam_exam_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id',
                    'student_marks_subjectexam_exam_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                $examKey = (string)$row['exam_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['exam'][$examKey] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // Exact aggregate across all AUTONOMOUS exam rows.
            $aggregateAllRows = \app\modules\academics\models\StudentMarks::find()
                ->select([
                    'student_id' => 'student_marks_student_master_id',
                    'subject_id' => 'student_marks_shst_subject_id',
                    'row_count' => new \yii\db\Expression('COUNT(*)'),
                    'base_sum' => new \yii\db\Expression("SUM($baseExpression)"),
                    'full_sum' => new \yii\db\Expression("SUM($fullExpression)"),
                    'i1_sum' => new \yii\db\Expression('SUM(i1mark)'),
                    'lab_exam_max' => new \yii\db\Expression('MAX(lab_exam_marks)'),
                    'i1_max' => new \yii\db\Expression('MAX(i1mark)'),
                ])
                ->joinWith('examfromExamdefined', false)
                ->andWhere([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                    'examination_defined.exam_rel' => 'AUTONOMOUS',
                ])
                ->groupBy([
                    'student_marks_student_master_id',
                    'student_marks_shst_subject_id'
                ])
                ->asArray()
                ->all();

            foreach ($aggregateAllRows as $row) {
                $baseKey = $row['student_id'].'|'.$row['subject_id'];
                if (!isset($studentMarkAggMap[$baseKey])) {
                    $studentMarkAggMap[$baseKey] = ['exam' => [], 'all' => []];
                }
                $studentMarkAggMap[$baseKey]['all'] = [
                    'count' => (int)$row['row_count'],
                     'base_sum' => $row['base_sum'],
                     'full_sum' => $row['full_sum'],
                     'i1_sum' => $row['i1_sum'],
                     'lab_exam_max' => $row['lab_exam_max'],
                     'i1_max' => $row['i1_max'],
                ];
            }

            // f3 LAB fallback calls StudentMarks::find()->...->one() without exam_rel.
            // Preload the same batch/semester/student/subject rows once.
            $directRows = \app\modules\academics\models\StudentMarks::find()
                ->where([
                    'student_marks_student_master_id' => $studentMasterIds,
                    'student_marks_shst_batch_id' => $b,
                    'student_marks_shst_semester' => $s,
                    'student_marks_shst_subject_id' => $subjectIds,
                ])
                ->all();

            foreach ($directRows as $row) {
                $key = $row->student_marks_student_master_id.'|'.$row->student_marks_shst_subject_id;
                if (!isset($studentMarksFirstMap[$key])) {
                    $studentMarksFirstMap[$key] = $row;
                }
            }
        }

        $smCount = static function ($studentId, $subjectId, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return 0;
            }

            if ($examIds === null) {
                return (int)($studentMarkAggMap[$baseKey]['all']['count'] ?? 0);
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $count = 0;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    $count += (int)$studentMarkAggMap[$baseKey]['exam'][$examKey]['count'];
                }
            }
            return $count;
        };

        $smSum = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $sum = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null) {
                    if ($sum === null) {
                        $sum = 0;
                    }
                    $sum += $value;
                }
            }
            return $sum;
        };

        $smMax = static function ($studentId, $subjectId, $field, $examIds = null)
            use (&$studentMarkAggMap)
        {
            $baseKey = $studentId.'|'.$subjectId;
            if (!isset($studentMarkAggMap[$baseKey])) {
                return null;
            }

            if ($examIds === null) {
                return $studentMarkAggMap[$baseKey]['all'][$field] ?? null;
            }

            $examIds = is_array($examIds) ? $examIds : [$examIds];
            $max = null;
            foreach ($examIds as $examId) {
                $examKey = (string)$examId;
                if (!isset($studentMarkAggMap[$baseKey]['exam'][$examKey])) {
                    continue;
                }
                $value = $studentMarkAggMap[$baseKey]['exam'][$examKey][$field] ?? null;
                if ($value !== null && ($max === null || $value > $max)) {
                    $max = $value;
                }
            }
            return $max;
        };

        return [
            'b' => $b,
            's' => $s,
            'off' => $off,
            'sec' => $sec,
            'ty' => $ty,
            'cour' => $cour,

            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'stu2array' => $stu2array,

            'batchModel' => $batchModel,
            'resway' => $resway,
            'subjectMap' => $subjectMap,
            'universitySubjectMap' => $universitySubjectMap,
            'stuInfoMap' => $stuInfoMap,
            'stuMasterMap' => $stuMasterMap,
            'sectionMasterMap' => $sectionMasterMap,

            'attendanceMap' => $attendanceMap,
            'eodMaxMarkFloatMap' => $eodMaxMarkFloatMap,
            'eodLabSumMap' => $eodLabSumMap,
            'eodStorageMap' => $eodStorageMap,

            'getEvalRecords' => $getEvalRecords,
            'getEvalMax' => $getEvalMax,
            'getEvalOne' => $getEvalOne,

            'studentMarkAggMap' => $studentMarkAggMap,
            'studentMarksFirstMap' => $studentMarksFirstMap,
            'smCount' => $smCount,
            'smSum' => $smSum,
            'smMax' => $smMax,
        ];
    }
}
