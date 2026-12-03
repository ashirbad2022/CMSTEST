<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Weekly Teaching Hours Setup');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Syllabus')];
$this->params['breadcrumbs'][] = $this->title;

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
          'showOnEmpty'=>true,
          'emptyText'=>'No data available.',
          'showPageSummary' => true,
          'columns' => [
              ['class' => 'kartik\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'cs_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'cs_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'cs_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'cs_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\SubjectClass::find()->all(), function($model){if($model->cs_section_house_type=='S')
              return $model->cs_section_house_id;
              else 
              return $model->cs_section_house_id;
          },function($model){if($model->cs_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->cs_section_house_type=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
         
          //'student_group',
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'cs_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],
            ['label' => Yii::t('academics', 'Type'),
          'attribute' => 'subtype',
          'value' => 'subjectBy.subject_type',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_type', 'subject_type')
          ],
          
            
           // 'teacher_type',

            
              
         [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Weekly Teaching Hours (in Hours)',
    'attribute'=>'cs_teaching_hours',
    //'format' => 'raw',
    'value' => 'cs_teaching_hours',
    'editableOptions'=>[
        'header'=>'Weekly Teaching Hours',
        'formOptions' => ['action' => ['loadupdate']],
        'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'options' => ['class'=>'form-control', 'placeholder'=>'Hours...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
   'pageSummary'=>true,
        'footer'=>true,
],

 
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
       
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
