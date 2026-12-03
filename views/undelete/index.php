<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Restore Subject-Teacher Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo "List of <font color='red'>Deleted</font> Subject-Teacher Allotments" ?></h3></div>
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
     <div class="subjectteacher-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],

              
        [
          'label' => Yii::t('academics', 'Subjects'),
          'attribute' => 'subjectteacher_subject_id',
                'value' => 'subjectteacherSubject.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')

              ],
        [
          'label' => Yii::t('academics', 'Faculty Name'),
          'attribute' => 'subjectteacher_employee_id',
          'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],
            
             [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{undelete}', 'buttons'=> [
        
               
            'undelete' => function ($url, $model) {
                return ((Yii::$app->user->can("/academics/undelete/subjectteacher")) ? Html::a('<span class="glyphicon glyphicon-refresh"></span>', $url, ['title' => Yii::t('stu', 'Restore'), 'data' => ['confirm' => Yii::t('stu', 'Are you sure you want to restore this item?'),'method' => 'post'],]) : '');
            }

              ],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>






