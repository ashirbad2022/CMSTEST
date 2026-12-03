<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\SubjectClass;
use app\modules\academics\models\ModularTestAttendance;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Modular Test Attendance');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
.truncate {
   max-width: 200px !important;
   overflow: hidden;
   white-space: nowrap;
   text-overflow: ellipsis;
}

.truncate:hover{
   overflow: visible;
   white-space: normal;
   width: auto;
}
</style>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', 'Modular Test Attendance') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    
    <div class="col-xs-3 left-padding">
   
    </div>
    <div class="col-xs-3 left-padding">
    
    </div>
    <div class="col-xs-6 left-padding">
     
    </div>
  </div>
</div>
<?= Yii::$app->session->getFlash('msgg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
   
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
          'filter' => ArrayHelper::map(\app\modules\academics\models\SectionHouseSubjectTeacher::find()->all(), function($model){if($model->shst_section_house_type=='S')
              return $model->shst_section_house_id;
              else 
              return $model->shst_section_house_id;
          },function($model){if($model->shst_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->shst_section_house_type=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
          ['label' => Yii::t('academics', 'Student Group'),
          'attribute' => 'student_group',
          'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacherdeleted::find()->orderBy(['(student_group)' => SORT_ASC])->all(), 'student_group', 'student_group')
          ],
          
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'format'=>'raw',
          'value' => function($model)
          {return $model->subjectBy->subject_name."<b><i>(".$model->subjectBy->subject_code.")</i></b>";
              },
              
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->andWhere(['is_relevant'=>0])->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name',function($model){
           if($model->subject_type=='T'){return 'THEORY';}
           if($model->subject_type=='L'){return 'LABORATORY';}
           if($model->subject_type=='V'){return 'VALUE ADDED';}
           if($model->subject_type=='H'){return 'HONORS';}
           if($model->subject_type=='M'){return 'MINOR';}
       })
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
          
          
           ['label' => Yii::t('academics', 'M-1'),
          'value' => function ($model) {                      
        return ModularTestAttendance::find()->andWhere(['which_modul'=>1,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>1,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>1])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>1,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>2])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>1,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>3])->count();
    },
          
          ],
          
          ['label' => Yii::t('academics', 'M-2'),
          'value' => function ($model) {                      
        return ModularTestAttendance::find()->andWhere(['which_modul'=>2,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>2,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>1])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>2,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>2])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>2,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>3])->count();
    },
          
          ],
          
           ['label' => Yii::t('academics', 'M-3'),
          'value' => function ($model) {                      
        return ModularTestAttendance::find()->andWhere(['which_modul'=>3,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>3,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>1])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>3,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>2])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>3,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>3])->count();
    },
          
          ],
          
          
           ['label' => Yii::t('academics', 'M-4'),
          'value' => function ($model) {                      
        return ModularTestAttendance::find()->andWhere(['which_modul'=>4,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>4,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>1])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>4,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>2])->count().'/'.ModularTestAttendance::find()->andWhere(['which_modul'=>4,'shst_batch_id'=>$model->shst_batch_id,'shst_semester'=>$model->shst_semester,'shst_section_house_type'=>$model->shst_section_house_type,'shst_section_house_id'=>$model->shst_section_house_id,'shst_subject_id'=>$model->shst_subject_id,'student_attendance_present_absent'=>3])->count();
    },
          
          ],
          
            
            

            
         
        [
         'class' => 'yii\grid\ActionColumn', 'template'=>'{create}','buttons'=> [
                'create'=> function($url,$model) {
if (Yii::$app->user->can('/academics/modular-test/create') AND ModularTestAttendance::find()->andWhere(['shst_master_id'=>$model->shst_id])->max('which_modul')<4) {

                    return Html::a( '<span class="glyphicon glyphicon-user"></span>', $url);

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
