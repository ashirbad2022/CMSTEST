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

$this->title = Yii::t('academics', 'Manage Improvement Examination Application Dates');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding"><h3 class="box-title"><i class="fa fa-plus"></i> Manage Application Dates</h3></div>
</div>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
      
<div class="sectionhousesubjectteacher-form">
  
    
    <?php $form = ActiveForm::begin([
            'id' => 'sectionhousesubjectteacher-form',
            'action' => ['createimprovementexamsedate'],
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-sm-5">
    <?= $form->field($model, 'application_type',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('Rechecking'=>'Rechecking','Improvement Test'=>'Improvement Test','Re-Improvement Test'=>'Re-Improvement Test','Supplementary-I'=>'Supplementary-I','Supplementary-II'=>'Supplementary-II'),array('prompt'=>'Select','size'=>1)); ?>
    </div>
    
    <div class="col-sm-3">
       <?= $form->field($model, 'semdefined_id',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\SemesterDefined::find()->where(['publish_result' => 1])->all(),'id',function($model){return \app\modules\course\models\Batches::findOne($model->sem_batch_master_id )->batch_name." (Sem-".$model->semester.")";}),
        [
                    'prompt'=>Yii::t('academics', '--- Select ---'),
                    
                        
                ])->label('Semester'); ?>
    </div>
    
   <div class="col-sm-2">
        <?= $form->field($model, 'start_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'start_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
                'minDate' => '-0d',
                ],
                'options'=>[
            'class'=>'form-control',
                     ],]) ?> 
       </div>
       
       <div class="col-sm-2">
        <?= $form->field($model, 'end_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'end_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
                'minDate' => '-0d',
                ],
                'options'=>[
            'class'=>'form-control',
                     ],]) ?> 
       </div>
   
    </div>

    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

    <?php ActiveForm::end(); ?>
</div>
  </div>
</div>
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
          
          ['label' => Yii::t('academics', 'Status'),
          'format'=>'raw',
          'value' => function ($model) {                      
        if((strtotime(date('Y-m-d'))>=strtotime($model->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($model->end_date)))
        {
        return '<span class="label label-success">Open</span>';
        }
        else
        {
        return '<span class="label label-warning">Closed</span>';
        }
        
    },
          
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


