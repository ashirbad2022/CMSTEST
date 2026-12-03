<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Course Coverage Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Course Coverage Report')];

?>

<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'shst_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'shst_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'shst_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ''
          ],
          'student_group',
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],

           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'shst_teacher_id',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],
            
            

            ['label' => Yii::t('academics', 'Classes Held'),
            'format' => 'raw',
            'value' => function($model) {
                
                $classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group')->distinct()->where(['shst_course_id' => $model->shst_course_id])->andWhere(['shst_batch_id' => $model->shst_batch_id])->andWhere(['shst_semester' => $model->shst_semester])->andWhere(['shst_section_house_type' => $model->shst_section_house_type])->andWhere(['shst_section_house_id' => $model->shst_section_house_id])->andWhere(['shst_subject_id' => $model->shst_subject_id])->andWhere(['student_group' => $model->student_group])->all();

                //$classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date','student_attendance_classstarttime','student_attendance_classendtime','shst_course_id','shst_batch_id','shst_semester','shst_section_house_type','shst_section_house_id','shst_subject_id','student_group')->distinct()->where([ 'shst_course_id' => $model->shst_course_id, 'shst_batch_id' => $model->shst_batch_id, 'shst_semester' => $model->shst_semester, 'shst_section_house_type' => $model->shst_section_house_type, 'shst_section_house_id' => $model->shst_section_house_id, 'shst_subject_id' => $model->shst_subject_id, 'student_group' => $model->student_group])->all();

                return count($classheld);
               
              },
          ],
             [
          'label' => Yii::t('academics', 'Classes Planned'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

            $findsubjectteacherid = app\modules\academics\models\Subjectteacher::find()->where([ 'subjectteacher_subject_id' => $model->shst_subject_id, 'subjectteacher_employee_id'=>$model->shst_teacher_id])->one();
            if (isset($findsubjectteacherid)){

              $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $findsubjectteacherid->subjectteacher_id])->one();
               if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id, 'lplan_status'=>0])->all();
             if(!is_null($xlessonplanInfo)){return count($xlessonplanInfo);}
             else{
if($findsubjectteacherid->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($findsubjectteacherid->lessonplan_exempted=='1'){
                    return 'Not Required';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return 'Not Required';
                  }
            }

            }
            
           
          },

          'filter' => ''

              ],

                [
          'label' => Yii::t('academics', '%ge Covered'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

             $classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group')->distinct()->where(['shst_course_id' => $model->shst_course_id])->andWhere(['shst_batch_id' => $model->shst_batch_id])->andWhere(['shst_semester' => $model->shst_semester])->andWhere(['shst_section_house_type' => $model->shst_section_house_type])->andWhere(['shst_section_house_id' => $model->shst_section_house_id])->andWhere(['shst_subject_id' => $model->shst_subject_id])->andWhere(['student_group' => $model->student_group])->all();

               

            $findsubjectteacherid = app\modules\academics\models\Subjectteacher::find()->where([ 'subjectteacher_subject_id' => $model->shst_subject_id, 'subjectteacher_employee_id'=>$model->shst_teacher_id])->one();
            if (isset($findsubjectteacherid)){

              $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $findsubjectteacherid->subjectteacher_id])->one();
               if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id, 'lplan_status'=>0])->all();
             if(!is_null($xlessonplanInfo)){
                if(count($xlessonplanInfo)!=0)
              return round((count($classheld)/count($xlessonplanInfo)*100),2).'%';
                 else
                 return '-';
             }
             else{
if($findsubjectteacherid->lessonplan_exempted=='0'){
                    return '<font color="red">-</font>';
                  }
                  if($findsubjectteacherid->lessonplan_exempted=='1'){
                    return '-';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">-</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '-';
                  }
            }

            }
            
           
          },

          'filter' => ''

              ],
           
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
