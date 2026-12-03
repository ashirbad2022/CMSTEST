<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use kartik\date\DatePicker;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\academics\models\EvaluatorMastergroupSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Assign Evaluator');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'header' => 'Set Examination Conducted on Date',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-success').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

Modal::begin([
    'header' => 'Show/Hide From Evaluator',
    'id'=>'qModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#qModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

Modal::begin([
    'header' => 'Change Question Format',
    'id'=>'zModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-warning').click(function(e){
       e.preventDefault();      
       $('#zModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

?>

 <?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-2 left-padding edusecArLangHide">
	    
	</div>
	<div class="col-xs-4 left-padding edusecArLangHide">
	   
	    
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
  </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	    <?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'summary' => '',
		'columns' => [
		    ['class' => 'yii\grid\SerialColumn'],

		    // ---------- Examination Date (now filterable) ----------
		    [
		        'label'     => 'Examination Date',
		        'attribute' => 'exam_date',
		        'format'    => 'raw',
		        'enableSorting' => false,
		        'filter'    => DatePicker::widget([
		            'model'         => $searchModel,
		            'attribute'     => 'exam_date',
		            'options'       => ['placeholder' => 'Select date', 'style' => 'min-width:120px'],
		            'pluginOptions' => [
		                'format'         => 'yyyy-mm-dd',
		                'autoclose'      => true,
		                'todayHighlight' => true,
		            ],
		        ]),
		        'value' => function ($model) {
		            $m = app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->one();

		            if ($m->exam_date == NULL) {
		                return Html::a(Yii::t('course', 'Set Date'), ['exam-date', 'id' => $m->id], ['class' => 'btn btn-block btn-success', 'data-pjax' => '0']);
		            }
		            return date("d-m-Y", strtotime($m->exam_date));
		        },
		    ],

		    ['attribute'=>'semester'],
		    'subject_code',

		    // ---------- Paper Name (now filterable) ----------
		    [
		        'label'         => 'Paper Name',
		        'attribute'     => 'paper_name',
		        'enableSorting' => false,
		        'value'         => 'paperBy.subject_name',
		    ],

		    ['label'=>'Control Bundle No',
		     'attribute'=>'bundle_name',
		    ],

		    ['label'=>'Quantity',
		     'value'=>function($model)
		     {
		        return app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->count();
		     },
		    ],

		    ['label'=>'Papers Evaluated',
		     'value'=>function($model)
		     {
		        if($model->is_file_available=='N')
		        return app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->andWhere(['<>','mark_secured','NULL'])->count();
		        else
		        return app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'is_saved'=>'Y','date_loaded'=>$model->date_loaded])->count();
		     },
		    ],

		    ['label'=>'Assigned To',
		     'format' => 'raw',
		     'value' => function($model)
		     {
		        $data=app\modules\academics\models\EvaluatorMaster::find()->select('faculty_assignedto')->distinct()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name])->andWhere(['<>','faculty_assignedto','0'])->all();
		        if(count($data)>0)
		        {
		            $c=0;
		            foreach($data as $d)
		            {
		                $c++;
		                $nos=app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name])->andWhere(['faculty_assignedto'=>$d->faculty_assignedto])->count();
		                $content="";
		                if($c==1)
		                $content.=$d->facultyBy->emp_first_name." ".$d->facultyBy->emp_middle_name." ".$d->facultyBy->emp_last_name."&nbsp;(".$nos.")";
		                else
		                $content.="<hr>".$d->facultyBy->emp_first_name." ".$d->facultyBy->emp_middle_name." ".$d->facultyBy->emp_last_name."&nbsp;(".$nos.")";
		            }
		            return $content;
		        }
		        else
		        return '-';
		     }
		    ],

		    [
		        'label'=>'Display to Evaluator',
		        'format' => 'raw',
		        'value' => function ($model) {
		            $m= app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->one();
		            if($m->locunlock=='0')
		            {
		                return Html::a(Yii::t('course', '<b><i class="fa fa-check-circle" style="color:green"></b>'), ['change-status', 'id' => $m->id], ['class' => 'btn btn-block btn-danger', 'data-pjax' => '0']);
		            }
		            if($m->locunlock=='1')
		            {
		                return Html::a(Yii::t('course', '<b><i class="fa fa-times-circle" style="color:red"></b>'), ['change-status', 'id' => $m->id], ['class' => 'btn btn-block btn-danger', 'data-pjax' => '0']);
		            }
		        },
		    ],

		    [
		        'label'=>'Question Format',
		        'format' => 'raw',
		        'value' => function ($model) {
		            $m= app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->one();
		            if($m->q_format=='1')
		            {
		                return Html::a(Yii::t('course', '<b>Old Format</b>'), ['change-format', 'id' => $m->id], ['class' => 'btn btn-block btn-warning', 'data-pjax' => '0']);
		            }
		            if($m->q_format=='2')
		            {
		                return Html::a(Yii::t('course', '<b>New Format</b>'), ['change-format', 'id' => $m->id], ['class' => 'btn btn-block btn-warning', 'data-pjax' => '0']);
		            }
		        },
		    ],

		    ['class' => 'app\components\CustomActionColumn', 'template' => '{update}',
		     'buttons'=> [
		        'update'=> function($url,$model) {
		            $m= app\modules\academics\models\EvaluatorMaster::find()->andWhere(['semester'=>$model->semester,'subject_code'=>$model->subject_code,'bundle_name'=>$model->bundle_name,'date_loaded'=>$model->date_loaded])->one();

		            if($m->exam_date==NULL)
		            {
		            }
		            else
		                return Html::a( '<span class="glyphicon glyphicon-user"></span>', ['update','id'=>$m->id]);
		        },
		     ],
		    ],
		],
	    ]); ?>
        </div>
     </div>
   </div>
</div>