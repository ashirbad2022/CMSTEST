<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Restore Class/Subject/Teacher Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
  <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo "List of <font color='red'>Deleted</font> Class/Subject/Teacher Allotments" ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
        
      </div>
       <div class="col-xs-4 left-padding">
        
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
          'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->orderBy(['(student_group)' => SORT_ASC])->all(), 'student_group', 'student_group')
          ],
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

           
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{restore}', 'buttons'=> [
        
               
            'restore' => function ($url, $model) {
                return ((Yii::$app->user->can("/academics/undelete/teacherallotment")) ? Html::a('<span class="glyphicon glyphicon-refresh"></span>', $url, ['title' => Yii::t('stu', 'Restore'), 'data' => ['confirm' => Yii::t('stu', 'Are you sure you want to restore this item?'),'method' => 'post'],]) : '');
            }

              ],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
