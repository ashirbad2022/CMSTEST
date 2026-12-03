<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\LessonplanDetail;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'View Lessonplans');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'View Lessonplans')];

?>

<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
       
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="lessonplanstatus-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'subjectteacher_subject_id',
          'value' => 'subjectteacherSubject.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->andWhere(['<>','subject_type','L'])->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],

           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'subjectteacher_employee_id',
          
          'value' => function ($model) {     
              if(isset($model->subjectteacherEmployee))
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
        else
        return '';
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],
            
          ['label' => Yii::t('academics', 'No. of Lessons Planned'),
          'format'=>'raw',
          'value' => function($model)
          {
              $x=Lessonplan::find()->andWhere(['title'=>$model->subjectteacher_id])->one(); 
              $all=LessonplanDetail::find()->andWhere(['lessonplan_id'=>$x->id])->all();
              if(count($all)==0)
              {
                  return '<font color="red">NIL</font>';
              }
              else
              return count($all);
          }
          
          ],  

           
         [
			'class' => 'app\components\CustomActionColumn',
			'template'=>'{download}', 'buttons'=> [
                'download'=> function($url,$model) {
                    
                    $x=Lessonplan::find()->andWhere(['title'=>$model->subjectteacher_id])->one(); 
              $all=LessonplanDetail::find()->andWhere(['lessonplan_id'=>$x->id])->all();
              if(count($all)==0)
              {
                  return '';
              }
              else
              return Html::a( '<span class="glyphicon glyphicon-download-alt"></span>', $url);
              

                    



                },	
		    ],
		],
	],
]);

       ?>
    
       
       </div>
     </div>
  </div>
</div>
