<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use app\modules\academics\models\SubjectClass;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Class/Subject/Teacher Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 <?php if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  
?>
<div class="col-xs-12">
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-5 col-sm-5 col-xs-12 no-padding" style="padding-top: 20px !important;">
   
      <div class="col-xs-3 left-padding">
        
      </div>
       <div class="col-xs-3 left-padding">
       
       </div>
       
       <div class="col-xs-6 left-padding">
        <?= Html::a(Yii::t('academics', 'All Allotments'), ['all'], ['class' => 'btn btn-block btn-info', 'target'=>'_blank']) ?>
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
            
            'teacher_type',

            
         
               ['label' => Yii::t('academics', 'Weekly Teaching Hours'),
          
          'value' => function ($model) {   
              $val=SubjectClass::findOne(['cs_batch_id'=>$model->shst_batch_id,'cs_semester'=>$model->shst_semester,'cs_section_house_type'=>$model->shst_section_house_type,'cs_section_house_id'=>$model->shst_section_house_id,'cs_subject_id'=>$model->shst_subject_id]);
           return isset($val->cs_teaching_hours)?$val->cs_teaching_hours:'';
        
    },
          
          ],
       
          
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
        [
         'class' => 'yii\grid\ActionColumn', 'template'=>'{update} {delete}',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
