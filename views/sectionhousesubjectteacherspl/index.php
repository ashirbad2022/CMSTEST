<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Temporary Class/Teacher Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Temporary Class and Teacher Allotment')];

?>
 
<div class="col-xs-12">
  <div class="col-lg-5 col-sm-5 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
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
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->andWhere(['is_relevant'=>0])->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name',function($model){
           if($model->subject_type=='T'){return 'THEORY';}
           if($model->subject_type=='L'){return 'LABORATORY';}
           if($model->subject_type=='V'){return 'VALUE ADDED';}
           if($model->subject_type=='H'){return 'HONORS';}
           if($model->subject_type=='M'){return 'MINOR';}
       })
          ],

            [
    'class'=>'kartik\grid\EditableColumn',
    'label' => Yii::t('academics', 'Faculty'),
    'attribute'=>'shst_teacher_id',
    'format' => 'raw',
    'value' => function ($model) {                      
        return $model->facultyBy ? $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name : '<p><font style="background-color:#FF0000;">???</font></p>';

        },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'editableOptions'=>[
        'header'=>'Substitute Teacher Name',
        'formOptions' => ['action' => ['substitutefacultyupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->where(['emp_master.emp_master_category_id'=>'1'])->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Substitute Faculty --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
],
            
            'teacher_type',

           ['label' => Yii::t('academics', 'Weekly Teaching Hours'),
          
          'value' => function ($model) {     
           return app\modules\academics\models\SubjectClass::findOne(['cs_batch_id'=>$model->shst_batch_id,'cs_semester'=>$model->shst_semester,'cs_section_house_type'=>$model->shst_section_house_type,'cs_section_house_id'=>$model->shst_section_house_id,'cs_subject_id'=>$model->shst_subject_id])->cs_teaching_hours;
        
    },
          
          ],
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
