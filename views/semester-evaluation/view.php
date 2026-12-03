<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Semester Paper Evaluation Mark Entry');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
if($t->semester=='1'){$sem="1ST";}
else if($t->semester=='2'){$sem="2ND";}
else if($t->semester=='3'){$sem="3RD";}
else {$sem=$t->semester."TH";}


?>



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

<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-book"></i> <?=$sem." Semester / Subject Code: ".$t->subject_code."/ Subject: ".\app\modules\academics\models\UniversitySubjects::findOne(['subject_code'=>$t->subject_code])->subject_name." /Control Bundle No.: ".$t->bundle_name?></h4></div></div>

 
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	   <?php Pjax::begin(); ?>
	    <?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'summary' => '',
		'columns' => [
		    ['class' => 'yii\grid\SerialColumn'],
		    
		     [
		         'label'=>'Code',
		         'attribute'=>'stu_code',
		         'format'=>'raw',
		         'value'=>function($model)
		         {
		             if($model->stu_code==NULL)
		             {
		                 return '<font color="red">ABSENT</font>';
		             }
		             else
		             {
		                 return $model->stu_code;
		             }
		         }
		         ],
		         
		        
		    
		     [
	'attribute' => 'mark_secured',
	'format'=>'raw',
    'class' => 'kartik\grid\EditableColumn',
    'editableOptions'=>
    function ($model, $key, $index, $widget) {
        if($model->is_file_available=='N')
        {
    return [
        'formOptions' => ['action' => ['markupdate']],
        'valueIfNull' => '<i class="fa fa-exclamation-circle" style="color:red"></i>',
        'inputType' => \kartik\editable\Editable::INPUT_HTML5,
        'options' => [
            'type' => 'number',
            'min' => '0',
            'step' => '0.5',
            'max'=>'100'
        ],
    ];
        }
        else
        {
            return [
                'valueIfNull' => '<i class="fa fa-ban" style="color:red">&nbsp;Enter Mark through Onscreen Evaluation</i>',
                'readonly'=> true,];
        }
    }
],

		  
		    ['class' => 'app\components\CustomActionColumn', 'template' => '',
		    
		    ],
		],
	    ]); ?>
	    <?php Pjax::end(); ?>
        </div>
     </div>
   </div>
</div>


