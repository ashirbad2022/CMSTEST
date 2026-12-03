<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Answer Script Codes');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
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
		    
		    'stu_code',
		    ['label'=>'Status of Uploaded Script Pages',
		    'format'=>'raw',
		    'value'=>function($model)
		    {
		        if($model->folder_name!='')
		        {
		        $i=0;
		        $filesare="";
 for ($f=3;$f<=38;$f++)
  {
      $i++;
 $dir = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$model->folder_name.'/'.$model->stu_code.'-'.$f.'.pdf';
 
 if(file_exists($dir))
          {
              if($i==1)
              $filesare.=$f;
              else
             $filesare.=",".$f; 
          }
else
{
  if($i==1)
              $filesare.="<font color='red'>".$f."</font>";
              else
             $filesare.=",<font color='red'>".$f."</font>";   
}
  }
  return $filesare;
		        }
		        else
		        {
		            return "<font color='red'><i>-Not Uploaded-</i></font>";
		        }
		    }
		        
		        ],
		    
		    ['class' => 'app\components\CustomActionColumn', 'template' => '{upload}',
		    'buttons'=> [
                'upload'=> function($url,$model) {
                    return ((Yii::$app->user->can("/academics/upload-answerscript/upload")) ? Html::a('<i class="fa fa-upload"></i>&nbsp;'.Yii::t('stu', 'Upload'), ['view', 'id' => $model->id], ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf']) : '');

                    



                },	
		    ],
		    ],
		],
	    ]); ?>
	
        </div>
     </div>
   </div>
</div>
