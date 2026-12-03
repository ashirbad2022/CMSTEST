<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Define Semesters');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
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
     <div class="semesterdefined-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
        ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'sem_course_master_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
        ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'sem_batch_master_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
            ],
        ['label' => Yii::t('academics', 'Semester'),
          'attribute' => 'semester',
          'value' => 'semester'],
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'sem_section_house_type',
          'value' => function ($model) {if ($model->sem_section_house_type=='H'){return 'House';}
          else if ($model->sem_section_house_type=='S'){return 'Section';}
          else {return 'Others';}
            },
          'filter' => ArrayHelper::map(app\modules\academics\models\SemesterDefined::find()->select('sem_section_house_type')->distinct()->all(), 'sem_section_house_type', function ($model) {if ($model->sem_section_house_type=='H'){return 'House';}
          else if ($model->sem_section_house_type=='S'){return 'Section';}
          else {return 'Others';}
            })

        ],
         ['label' => Yii::t('academics', 'Is Active?'),
          'attribute' => 'is_active',
          'format' => 'raw',
          'value' => function ($model) {if ($model->is_active=='0'){return 'Yes';}
          if ($model->is_active=='1'){return '<font color="red">No</font>';}
        
            },
         'filter'=>['0'=>'Active', '1'=>'Inactive'],
        ],
         ['label' => Yii::t('academics', 'Is Accounts Considered?'),
          'attribute' => 'is_active',
          'format' => 'raw',
          'value' => function ($model) {if ($model->consider_for_accounts=='0'){return 'Yes';}
          if ($model->consider_for_accounts=='1'){return '<font color="red">No</font>';}
        
            },
         'filter'=>['0'=>'Active', '1'=>'Inactive'],
        ],
        ['label' => Yii::t('academics', 'Is Considered for Biometric Report?'),
          'attribute' => 'bio',
          'format' => 'raw',
          'value' => function ($model) {if ($model->bio=='0'){return 'Yes';}
          if ($model->bio=='2'){return '<font color="red">No</font>';}
        
            },
         'filter'=>['0'=>'Yes', '2'=>'No'],
        ],
        ['label' => Yii::t('academics', 'Quiz Mail?'),
          'attribute' => 'quizmail',
          'format' => 'raw',
          'value' => function ($model) {if ($model->quizmail=='Y'){return 'Yes';}
          if ($model->quizmail=='N'){return '<font color="red">No</font>';}
        
            },
         'filter'=>['Y'=>'Yes', 'N'=>'No'],
        ],
        [
         'class' => 'app\components\CustomActionColumn',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>

