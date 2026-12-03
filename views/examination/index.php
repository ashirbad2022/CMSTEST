<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\student\models\StuMaster;
use yii\db\Query;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Examination and Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

Modal::begin([
    'header' => 'Link a Quiz if already conducted for...',
    'id'=>'qModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#qModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

?>
<?= Yii::$app->session->getFlash('msg') ?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
  <div class="alert alert-success alert-dismissable">
  <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
  <h4><i class="icon fa fa-check"></i>Saved!</h4>
  <?= Yii::$app->session->getFlash('success') ?>
  </div>
<?php endif; ?>
 <?php if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  
?>

<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'PDF'), ['export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
      </div>
       <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="examination-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
    'rowOptions'=>function($model, $key, $index, $grid){
        if ($model->btchBy->exam_relatin == $model->examfromExamdefined->exam_rel) 
        {
         return ['style' => 'visibility:visible;'];
        }
         else{
        return ['style' => 'visibility:collapse;'];  
      }
         
    },
   
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],

              
    //     [
    //       'label' => Yii::t('academics', 'Subjects'),
    //       'attribute' => 'subjectexam_shst_id',
    //       'value' => function ($model) {
    //       if(isset($model->facs) AND $model->facs->shst_section_house_type=='S')  {                    
    //     return $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifsectionBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
    //       }
    //       else if(isset($model->facs) AND $model->facs->shst_section_house_type=='H' AND isset($model->subjectfromShst->subject_name))  {      
              
    //     return $model->btchBy->batch_name.'-SEM-'.$model->facs->shst_semester.'-'.$model->onlyifhouseBy->section_name.'-'.$model->subjectfromShst->subject_name.'-'.$model->facs->student_group;
    //       }
    //       else
    //       return '-';
    //       },
    //       'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section_defined.section_name as sectionname')->distinct()->joinWith(['courseBy', 'batchBy', 'facultyBy','subjectBy','onlyifsectionBy','onlyifhouseBy'])->where(['section_house_subject_teacher.is_status' => 0])->andWhere(['shst_teacher_id' => \Yii::$app->user->identity->id])->andWhere(['teacher_type' => 'M'])->all(), 'shst_id',function($model, $defaultValue) {
    //     //return $model['empname'].'-'.$model['shst_id'].'-'.$model['ccorse'].'-'.$model['bbatch'].'-'.$model['shst_semester'].'-'.$model['shst_section_house_type'].'-'.$model['shst_section_house_id'].'-'.$model['subjectname'].'-'.$model['student_group'];
    //     if ($model['shst_section_house_type']=='H'){
    //     return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['housename'].'-'.$model['subjectname'].'-'.$model['student_group'];}
    //      if ($model['shst_section_house_type']=='S'){
    //     return $model['bbatch'].'-SEM-'.$model['shst_semester'].'-'.$model['sectionname'].'-'.$model['subjectname'].'-'.$model['student_group'];}
    // })
    //     ],
   [
    'label' => Yii::t('academics', 'Subjects'),
    'attribute' => 'subjectexam_shst_id',
    'value' => function ($model) {

        if (
            isset($model->facs)
            && $model->facs->shst_section_house_type == 'S'
            && isset($model->subjectfromShst)
            && isset($model->subjectfromShst->subject_name)
        ) {

            return $model->btchBy->batch_name
                . '-SEM-' . $model->facs->shst_semester
                . '-' . $model->onlyifsectionBy->section_name
                . '-' . $model->subjectfromShst->subject_name
                . '-' . $model->facs->student_group;
        }

        else if (
            isset($model->facs)
            && $model->facs->shst_section_house_type == 'H'
            && isset($model->subjectfromShst)
            && isset($model->subjectfromShst->subject_name)
        ) {

            return $model->btchBy->batch_name
                . '-SEM-' . $model->facs->shst_semester
                . '-' . $model->onlyifhouseBy->section_name
                . '-' . $model->subjectfromShst->subject_name
                . '-' . $model->facs->student_group;
        }

        else {
            return '-';
        }
    },

    'filter' => ArrayHelper::map(
        app\modules\academics\models\SectionHouseSubjectTeacher::find()
            ->select('shst_teacher_id, shst_id, shst_course_id, shst_batch_id, shst_semester, shst_section_house_type, shst_section_house_id, shst_subject_id, student_group, courses.course_name AS ccorse, batches.batch_name AS bbatch,emp_info.emp_first_name AS empname, subjects.subject_name AS subjectname, house_defined.section_name as housename, section_defined.section_name as sectionname')
            ->distinct()
            ->joinWith(['courseBy', 'batchBy', 'facultyBy', 'subjectBy', 'onlyifsectionBy', 'onlyifhouseBy'])
            ->where(['section_house_subject_teacher.is_status' => 0])
            ->andWhere(['shst_teacher_id' => Yii::$app->user->identity->id])
            ->andWhere(['teacher_type' => 'M'])
            ->all(),
        'shst_id',
        function ($model, $defaultValue) {

            if ($model['shst_section_house_type'] == 'H') {
                return $model['bbatch']
                    . '-SEM-' . $model['shst_semester']
                    . '-' . $model['housename']
                    . '-' . $model['subjectname']
                    . '-' . $model['student_group'];
            }

            if ($model['shst_section_house_type'] == 'S') {
                return $model['bbatch']
                    . '-SEM-' . $model['shst_semester']
                    . '-' . $model['sectionname']
                    . '-' . $model['subjectname']
                    . '-' . $model['student_group'];
            }
        }
    )
],
        [
          'label' => Yii::t('academics', 'Examination Name'),
          'attribute' => 'subjectexam_exam_id',
          'value' => 'examfromExamdefined.exam_name',
          'filter' => ArrayHelper::map(app\modules\academics\models\ExaminationDefined::find()->all(), 'exam_id', 'exam_name')
              ],
        [
          'label' => Yii::t('academics', 'Full Mark'),
          'attribute' => 'subjectexam_exam_id',
          'value' => 'examfromExamdefined.exam_fullmark',
          'filter' => '',
              ],

        [
          'label' => Yii::t('academics', 'Students Attended Exam'),
          'value' => function ($model) {
           //   if($model->markfetch_id>0)
           //   {
                  
     //             if($model->facs->shst_section_house_type=='S')
    //              {
     //           $isattempted = (new Query())->select('*')
   // ->from('savsoft_result s_r')
   // ->join('join','stu_master s_m', 's_m.stu_master_user_id = s_r.uid')
   // ->where(['quid' =>$model->markfetch_id])
   // ->andWhere(['s_m.stu_master_batch_id'=>$model->btchBy->batch_id])
   // ->andWhere(['s_m.stu_master_section_id'=>$model->onlyifsectionBy->sid])
  //  ->count();
          //        }
   // else if($model->facs->shst_section_house_type=='H')
          //        {
            //    $isattempted = (new Query())->select('*')
    //->from('savsoft_result s_r')
    //->join('join','stu_master s_m', 's_m.stu_master_user_id = s_r.uid')
    //->where(['quid' =>$model->markfetch_id])
   // ->andWhere(['s_m.stu_master_batch_id'=>$model->btchBy->batch_id])
    //->andWhere(['s_m.student_master_house_id'=>$model->onlyifhouseBy->id])
   // ->count();
             //     }
    
   // return $isattempted;
          //    }
            //  else
           //   {
          $stuCount = app\modules\academics\models\StudentMarks::find()->where([ 'student_marks_subjectexam_exam_id' => $model->subjectexam_exam_id])->andWhere([ 'student_marks_subjectexam_shst_id' => $model->subjectexam_shst_id])->andWhere([ 'student_marks_present_absent' => 1])->all();
          return count($stuCount);
            //  }
          }
              ],
              
               [
          'label' => Yii::t('academics', ''),
          'format'=>'raw',
          'value' => function ($model) {
              if($model->markfetch_id>0)
              {
          $isattempted = (new Query())->select('*')
    ->from('savsoft_result')
    ->where(['quid' =>$model->markfetch_id])
    ->count();
    if($isattempted==0)
    {
     return Html::a('<i class="fa fa-adjust"></i>&nbsp;'.Yii::t('stu', 'Set Question'), 'https://cms.gift.edu.in/onlineexam/index.php/quiz/edit_quiz/'.$model->markfetch_id, ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf', 'target' => 'blank'])."<br>".Html::a(Yii::t('course', '<i class="fa fa-warning"></i>&nbsp;Link to a Quiz already Conducted'), ['linkquiz', 'id' => $model->subjectexam_id], ['class' => 'btn btn-block btn-danger', 'data-pjax' => '0']);
     
    }
    else
          {
              return '';
          }
          }
          else
          {
              return '';
          }
          }
              ],
              ['label'=>'Created By',
              'attribute'=>'created_by',
              'format'=>'raw',
              'value'=>function($model)
              {if(isset($model->theFac))
              {
                  if(Yii::$app->getid->getId()<>$model->created_by)
                return "<font color='red'>".$model->theFac->emp_title." ".$model->theFac->emp_first_name." ".$model->theFac->emp_middle_name.' '.$model->theFac->emp_last_name."</font>";
                else
                return $model->theFac->emp_title." ".$model->theFac->emp_first_name." ".$model->theFac->emp_middle_name.' '.$model->theFac->emp_last_name;
              }
              else
              {
                  return '-';
              }
                  
              },
              'filter'=>''],
              
              [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{view} {unmarked}', 'buttons'=> [ 'unmarked'=> function($url,$model) {

          $queryismarkedntered = app\modules\academics\models\StudentMarks::find()->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id])->count();
        $strength=0;
if ($queryismarkedntered>0) {


  $queryshst = Examination::find()->andWhere(['subjectexam_id'=>$model->subjectexam_id])->one();

  if (isset($queryshst->subjectexam_shst_id) AND isset($queryshst->subjectexam_exam_id))
{
  $queryshstfinal = SectionHouseSubjectTeacher::find()->andWhere(['shst_id'=>$queryshst->subjectexam_shst_id])->one();
  if (isset($queryshstfinal->shst_subject_id))
{
$subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $queryshstfinal->shst_subject_id, 'is_status' => 0])->one();

$alreadymarked = app\modules\academics\models\StudentMarks::find()->joinwith('stuMasters')->andWhere(['student_marks_subjectexam_id'=>$model->subjectexam_id,'student_marks.is_status' => 0])->andWhere(['stu_master.stu_master_stu_status_id'=>'0'])->count();


if(isset($subjectrow) AND $subjectrow->subject_type=='T')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}
//
if(isset($subjectrow) AND $subjectrow->subject_type=='V')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'vcourse1'=>$queryshstfinal->shst_subject_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}

//
if(isset($subjectrow) AND $subjectrow->subject_type=='H')
{
if ($queryshstfinal->shst_section_house_type=='S')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'honors'=>'Y','is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}

//
if(isset($subjectrow) AND $subjectrow->subject_type=='L')
{
    
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR1')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='GR2')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='S' AND $queryshstfinal->student_group=='ALL')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'stu_master_section_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR1')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>1,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='GR2')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'grop'=>2,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
if ($queryshstfinal->shst_section_house_type=='H' AND $queryshstfinal->student_group=='ALL')
{
    $strength += StuMaster::find()->andWhere(['stu_master_course_id'=>$queryshstfinal->shst_course_id,'stu_master_batch_id'=>$queryshstfinal->shst_batch_id,'student_master_house_id'=>$queryshstfinal->shst_section_house_id,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->count();
}
}
if($alreadymarked<$strength)
{
    $howm=$strength-$alreadymarked;
return Html::a( '<button type="button" class="btn btn-default btn-sm">
          <span class="glyphicon glyphicon-exclamation-sign" style="color:red;"></span> '.$alreadymarked."/".$strength.'<br>click to enter '.$howm.' skipped student\'s mark
        </button>', $url);  
}

}

}         

                    

} 

                },
               
                ],
        ],
          ],
      ]); ?> 
    
       
       </div>
     </div>
  </div>
</div>
