<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Lessonplans');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
       
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="lessonplan-index">
      
<?= GridView::widget([
        'dataProvider' => $dataProvider,
        'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
          'label' => Yii::t('academics', 'Subjects Assigned to You'),
          'attribute' => 'title',
          'value' => function($model)
          {
              return $model->subjectBy->subject_name." (".$model->subjectBy->subject_code.")";
          }
          // 'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
              ],
             [
			'header' => Yii::t('fees', 'Excel View'),
			'class' => 'yii\grid\ActionColumn',
			'template' => '{quickview}',
			'buttons'=>[
            'quickview' => function ($url, $model) {
				        return (Html::a(Yii::t('fees', '<i class="fa fa-file-excel-o" style="color:yellow;"></i>&nbsp;&nbsp;EXCEL'), ['quick-view', "id" => $model->id], ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf', 'target' => 'blank']));
				    },
            
                          ]
				
		    ],
            ['class' => 'yii\grid\ActionColumn', 'template'=>'{view}',],
        ],
    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
