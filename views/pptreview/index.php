<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('course', 'Review PPTs');
$this->params['breadcrumbs'][] = ['label' => Yii::t('course', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('course', 'Review PPTs') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
	
  </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="courses-index">
	<?php $visible = Yii::$app->user->can("/academics/pptreview/create") ? true : false; ?>
	<?php
	\yii\widgets\Pjax::begin(
	    [
		'id' => 'lessonplan_docs_id',
		'enablePushState'=>false,
		'enableReplaceState' =>false,
	    ]
	); ?>
	    <?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'summary'=>'',
		'columns' => [
		    ['class' => 'yii\grid\SerialColumn'],
		    //'lessonplan_docs_id',
		         ['label' => Yii::t('academics', 'Subject'),
			'attribute'=>'lessonplan_master_id',
			'value' => 'subjectBy.subject_name',
			'filter' => '',
		    ],
		       ['label' => Yii::t('academics', 'Faculty'),
			'attribute'=>'lessonplan_master_id',
			'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => '',
		    ],
		       ['label' => Yii::t('academics', 'Topic'),
			'attribute'=>'lessonplan_docs_lessonplan_detail_id',
			'value' => 'topicBy.item_name',
			'filter' => '',
		    ],

		    //'lessonplan_docs_details',
		    //'lessonplan_master_id',
		     ['label' => Yii::t('mentor', 'Uploaded at'),
          'attribute' => 'lessonplan_docs_submited_at',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->lessonplan_docs_submited_at));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'lessonplan_docs_submited_at',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'lessonplan_docs_submited_at',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
		    ['label' => Yii::t('academics', 'Download'),
		    'attribute'=>'lessonplan_docs_path',
		    'format'=>'raw',
		    'value' => function ($model) {if ($model->lessonplan_docs_path!=''){return '<a class="btn-sm btn btn-block btn-primary" href="/index.php?r=academics%2Fpptreview%2Fdocs-download&amp;ppt_doc_id='.$model->lessonplan_docs_id.'title="" data-method="post"><span class = "glyphicon glyphicon-download"></span></a>';}},
		    'filter'=>''
		 	],
		    
		    [
			'attribute'=>'lessonplan_docs_status',
			'format'=>'raw',
			'value' => function ($model) {if ($model->lessonplan_docs_status=='0'){return '<span class="label label-info">Pending</span>';}
          if ($model->lessonplan_docs_status=='1'){return '<span class="label label-success">Approved</span>';}
          if ($model->lessonplan_docs_status=='2'){return '<span class="label label-danger">Disapproved</span>';}
          
            },
			'filter'=>''
		    ],
		    ['label' => Yii::t('academics', 'Action'),
			'attribute'=>'lessonplan_docs_status',
			'format'=>'raw',
			'value' => function ($model) {if ($model->lessonplan_docs_status=='0'){return '<div class="dropdown" style="width:100%"><button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    Action
		    <span class="caret"></span>
		  </button>
		 <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		    <li role="presentation" style=""><a class="btn btn-success btn-block" href="/index.php?r=academics%2Fpptreview%2Fchange-status&amp;ppt_doc_id='.$model->lessonplan_docs_id.'&amp;d_status=APPROVED" role="menuitem">Approved</a></li>
		    <li role="presentation" style=""><a class="btn btn-warning btn-block" href="/index.php?r=academics%2Fpptreview%2Fchange-status&amp;ppt_doc_id='.$model->lessonplan_docs_id.'&amp;d_status=DISAPPROVED" role="menuitem">Disapproved</a></li>			
		  </ul>
		  </div>';}
          if ($model->lessonplan_docs_status=='1'){return '';}
          if ($model->lessonplan_docs_status=='2'){return '';}
          
            },
			'filter'=>''
		    ],
		    ['label' => Yii::t('mentor', 'Reviewed at'),
          'attribute' => 'reviewed_at',
          'value' => function ($model, $key, $index, $widget) { 
          			if ($model->reviewed_at == '0000-00-00 00:00:00'){
          				return '<i class="fa fa-question-circle" aria-hidden="true"></i>';
          			}
          			else 
          			{
          				return date("d-m-Y", strtotime($model->reviewed_at));
          			}
                  
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'reviewed_at',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'reviewed_at',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
		    // [
			//'class' => '\pheme\grid\ToggleColumn',
			//'contentOptions' => ['class' => 'text-center'],
			//'attribute'=>'lessonplan_docs_status',
			//'enableAjax' => false,
			//'filter'=>''
		    //],
		    [
			'class' => 'app\components\CustomActionColumn',
			'visible' => $visible,
		    ],
		],
	    ]); ?>
	<?php \yii\widgets\Pjax::end(); ?>
       </div>
     </div>
   </div>
</div>
