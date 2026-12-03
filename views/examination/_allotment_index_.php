<?php
date_default_timezone_set("Asia/Calcutta");
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editable\Editable;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Allot Faculty for Mark Entry aginst Internal Improvement Examination');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
  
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
              'application_type',
              ['label'=>'Batch',
              'attribute'=>'ebatch_id',
              'value'=>function($model)
              {
                 $var=\app\modules\academics\models\SemesterDefined::findOne($model->semdefined_id);
                  return \app\modules\course\models\Batches::findOne($var->sem_batch_master_id)->batch_name;
              },
              'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
                  ],
                   ['label'=>'Semester',
              'attribute'=>'esem_id',
              'value'=>function($model)
              {
                 $var=\app\modules\academics\models\SemesterDefined::findOne($model->semdefined_id);
                  return $var->semester;
              }
              
                  ],
              
              [
			'attribute' => 'start_date',
			'value' => function ($data) {
					return (!empty($data->start_date) ? Yii::$app->formatter->asDate($data->start_date) : ' - ');
				},
			'filter' => \yii\jui\DatePicker::widget([
		            'model'=>$searchModel,
		            'attribute'=>'start_date',
		            'clientOptions' =>[
		                'dateFormat' => 'dd-mm-yyyy',
		                'changeMonth'=> true,
		                'changeYear'=> true,
				'defaultValue'=>null,
				'yearRange'=>'1900:'.(date('Y')+1),
				'defaultDate'=> null,],
			     'options'=>[
				'id' => 'start_date',
		                'value' => NULL,
				'class'=>'form-control',
		                 ],
		        ]),
			'format' => 'html',
		    ],
             [
			'attribute' => 'end_date',
			'value' => function ($data) {
					return (!empty($data->end_date) ? Yii::$app->formatter->asDate($data->end_date) : ' - ');
				},
			'filter' => \yii\jui\DatePicker::widget([
		            'model'=>$searchModel,
		            'attribute'=>'end_date',
		            'clientOptions' =>[
		                'dateFormat' => 'dd-mm-yyyy',
		                'changeMonth'=> true,
		                'changeYear'=> true,
				'defaultValue'=>null,
				'defaultDate'=> null,
				'yearRange'=>'1900:'.(date('Y')+1),],
			     'options'=>[
				'id' => 'end_date',
		                'value' => NULL,
				'class'=>'form-control',
		                 ],
		        ]),
			'format' => 'html',
		    ],
               ['label' => Yii::t('academics', 'Created By'),
          'attribute' => 'created_by',
          
          'value' => function ($model) {                      
        return isset($model->createdbyEmployee)?$model->createdbyEmployee->emp_first_name.' '.$model->createdbyEmployee->emp_middle_name.' '.$model->createdbyEmployee->emp_last_name:'';
    },
          'filter' => ArrayHelper::map(app\modules\academics\models\ImprovementapplyDate::find()->joinWith('createdbyEmployee')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'created_by', 
function($model) {
        return isset($model->createdbyEmployee)?$model->createdbyEmployee->emp_first_name.' '.$model->createdbyEmployee->emp_middle_name.' '.$model->createdbyEmployee->emp_last_name:'';
    }
    )
          ],
          
          [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Display for Mark Entry',
    'attribute'=>'locunlock',
    'format' => 'raw',
    'value'=>function($model)
    {
    if($model->locunlock=='0')
         {
          return '<span class="label label-success">Display</span>';
        }
        if($model->locunlock=='1')
         {
          return '<span class="label label-warning">Hidden</span>';
        } 
    },
    'filter'=>['0'=>'Display','1'=>'Hidden' ],
    'editableOptions'=>[
        'header'=>'Display to Faculty for Mark Entry',
        'formOptions' => ['action' => ['change-visibility']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [0 => 'Display', 1 => 'Hidden'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
       'displayValueConfig'=> [
        '0' => '<span class="label label-success">Display</span>',
        '1' => '<span class="label label-warning">Hidden</span>',
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
   
],
              
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{faculty-allotment}','buttons' => [
				'faculty-allotment' => function ($url, $model) {
				    if((strtotime(date('Y-m-d'))>=strtotime($model->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($model->end_date)))
        {
        return '';
        }
        else
        {
        return ((Yii::$app->user->can("/academics/examination/faculty-allotment")) ? Html::a('<i class="fa fa-group"></i>&nbsp;'.Yii::t('stu', 'Allot'), ['faculty-allotment','id' => $model->iea_id], ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf', 'target' => 'blank']) : '');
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


