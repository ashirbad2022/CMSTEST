<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Class and Subject Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
  <?php if($model->isNewRecord) 
    echo $this->render('create_cs', ['model' => $model]); 
    
   else
    echo $this->render('update_cs', ['model' => $model]);  
?>
<div class="col-xs-12">
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-5 col-sm-5 col-xs-12 no-padding" style="padding-top: 20px !important;">
         <div class="col-xs-6 left-padding">
       
       </div>
      <div class="col-xs-3 left-padding">
        <?= Html::a(Yii::t('academics', 'PDF'), ['export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
      </div>
       <div class="col-xs-3 left-padding">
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
         
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'cs_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->andWhere(['is_relevant'=>0])->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name',function($model){
           if($model->subject_type=='T'){return 'THEORY';}
           if($model->subject_type=='L'){return 'LABORATORY';}
           if($model->subject_type=='V'){return 'VALUE ADDED';}
           if($model->subject_type=='H'){return 'HONORS';}
           if($model->subject_type=='M'){return 'MINOR';}
       })
          ],

          
              
       'cs_teaching_hours',
          
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
        [
         'class' => 'yii\grid\ActionColumn', 'template'=>'{deletele}',
         'buttons'=> [
                'deletele'=> function($url,$model) {
if (Yii::$app->user->can('/academics/syllabus/deletele')) {

                    return Html::a( '<span class="glyphicon glyphicon-trash"></span>', $url);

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
