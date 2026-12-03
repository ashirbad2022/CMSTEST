<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Class/Subject/Teacher Allotment (All)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 
<div class="col-xs-12">
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-5 col-sm-5 col-xs-12 no-padding" style="padding-top: 20px !important;">
   
       
       <div class="col-xs-9 left-padding">
        <?= Html::a(Yii::t('academics', 'Active Semester Allotments'), ['index'], ['class' => 'btn btn-block btn-info', 'target'=>'_blank']) ?>
       </div>
       
       <div class="col-xs-3 left-padding">
            <?= Html::a(Yii::t('course', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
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
            
            'teacher_type',

            ['label' => Yii::t('academics', 'Students'),
            'format' => 'raw',
            'value' => function($model) {
                
                $stuInfo = app\modules\academics\models\SectionHouseSubjectTeacher::find()->where([ 'shst_id' => $model->shst_id])->one();
               
                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='S' AND $stuInfo->student_group=='ALL')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'stu_master_section_id' => $model->shst_section_house_id])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);
                }

                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='H' AND $stuInfo->student_group=='ALL')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'student_master_house_id' => $model->shst_section_house_id])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);
                }

                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='S' AND $stuInfo->student_group=='GR1')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'stu_master_section_id' => $model->shst_section_house_id])->andWhere([ 'grop' => '1'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);
                }

                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='H' AND $stuInfo->student_group=='GR1')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'student_master_house_id' => $model->shst_section_house_id])->andWhere([ 'grop' => '1'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);
                }

                 if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='S' AND $stuInfo->student_group=='GR2')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'stu_master_section_id' => $model->shst_section_house_id])->andWhere([ 'grop' => '2'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);
                }

                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='H' AND $stuInfo->student_group=='GR2')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'student_master_house_id' => $model->shst_section_house_id])->andWhere([ 'grop' => '2'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                    return count($stuInfo);
                }


                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='S' AND $stuInfo->student_group=='HON')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'stu_master_section_id' => $model->shst_section_house_id])->andWhere([ 'honors' => 'Y'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);
                  return count($stuInfo);

                }

                if ($stuInfo->teacher_type=='M' AND $stuInfo->shst_section_house_type=='H' AND $stuInfo->student_group=='HON')
                {
                  $stuInfo = app\modules\student\models\StuMaster::find()->where([ 'stu_master_course_id' => $model->shst_course_id])->andWhere([ 'stu_master_batch_id' => $model->shst_batch_id])->andWhere([ 'student_master_house_id' => $model->shst_section_house_id])->andWhere([ 'honors' => 'Y'])->all();
                  //return Html::a(count($stuInfo), ['/student/stu-master/index', 'parent' => $model->shst_id]);

                  return count($stuInfo);

                }
                
                
               
                //return (count($stuInfo));

                
              },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],
         
              
         [
   
    'label'=>'Weekly Teaching Hours (in Hours)',
    'attribute'=>'teaching_hours',
    //'format' => 'raw',
    'value' => 'teaching_hours',
   
],
          
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
        [
         'class' => 'yii\grid\ActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
