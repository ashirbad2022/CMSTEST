<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
Modal::begin([
    'header' => 'Upload Question Paper',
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
$this->title = Yii::t('academics', 'Question Papers');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Onscreen Evaluation'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
        	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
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
            ['label' => Yii::t('mentor', 'Exam Date'),
          'attribute' => 'exam_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->exam_date));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'exam_date',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'exam_date',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],

'subject_code',
 ['label'=>'Paper Name',
  'value'=>'paperBy.subject_name',
 ],
'semester',

['label' => Yii::t('academics', 'Uploaded Question Paper'),
            'format' => 'raw',
            'value' => function($model) {
                
                $notesInfo = app\modules\academics\models\EvaluationQuestionpaper::find()->where(['ex_date' => $model->exam_date,'ex_code' => $model->subject_code,'ex_sem' => $model->semester])->orderBy(['ex_id'=>SORT_DESC])->one();
               
                if (isset($notesInfo))
                {
                   
                        return Html::a('<span class = "glyphicon glyphicon-paperclip"></span>&nbsp;&nbsp;View', ['docs-download', 'doc_id' => $notesInfo->ex_id,], ['class' => 'btn-sm btn btn-block btn-primary', 'title' => '', 'data' => ['method' => 'post']]);
                           
                   
                }
                else
            return "";
                
              },
          
          ],
           
           
         [
			'class' => 'app\components\CustomActionColumn',
			'template' => '{upload}','buttons' => [
				'upload' => function ($url, $model) {
				        return ((Yii::$app->user->can("/academics/evaluator-exam/upload")) ? Html::a('<i class="fa fa-cloud-upload"></i>&nbsp;'.Yii::t('stu', 'Upload'), ['upload','sem'=>$model->semester,'ex'=>$model->exam_date,'sub'=>$model->subject_code], ['class' => 'btn-sm btn btn-success', 'data-pjax' => '0']) : '');
				    },
				
			],
		    ],
		],
	    ]); ?>

    
       
       
       </div>
     </div>
  </div>
</div>
