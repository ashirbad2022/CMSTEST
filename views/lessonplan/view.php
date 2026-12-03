<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use dosamigos\switchinput\SwitchRadio;
use app\modules\academics\models\LessonplanDocs;
use app\assets_b\EduSecUserProfile;
EduSecUserProfile::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\student\models\StuMaster */
if (isset($model->subjectBy->subject_name)){$this->title = $model->subjectBy->subject_name;}
else {return Yii::$app->response->redirect(Url::to(['lessonplan/index']));}

$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => 'Lessonplan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?php if(\Yii::$app->session->hasFlash('file_upload_err')) : ?>
<div class="bg-danger text-danger" style = "padding:10px">
    <?php echo \Yii::$app->session->getFlash('file_upload_err'); ?>
</div>
<?php endif; ?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"> <i class="fa fa-book"></i> <?= Html::encode($this->title) ?> </h3>
  </div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 edusecArLangHide"></div>
    <div class="col-xs-4 edusecArLangHide"></div>
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
  </div>
</div>




<section class="content edusec-user-profile">
<div class="row">
    <div class="col-lg-3 table-responsive edusec-pf-border no-padding edusecArLangCss" style="margin-bottom:15px">
        <div class="col-md-12 text-center">
            
            <h1><?= Html::img(Yii::$app->request->baseUrl.'/images/book-img.jpg', ['width'=>'150px;']) ?></h1>
       
        </div>
        <table class="table table-striped">
         
            
            <tr>
                <th><? echo Yii::t('academics', 'Books'); ?></th>
                <td>
<?php
 $xxcountbooks = \app\modules\academics\models\FacultyBooks::find()->joinWith('subjectteacherBooks')->andWhere(['subjectteacher_employee_id'=> \Yii::$app->user->identity->id])->andWhere(['subject_id' => $model->subjectBy->subject_id])->all();
 //return $this->hasMany(\app\modules\academics\models\FacultyBooks::className(), ['subject_id' => 'subject_id'])->via('subjectBy');
if (isset($xxcountbooks)){ 
    echo"<table><tr><th>Books</th></tr>";
    if (count($xxcountbooks) > 0){
foreach ($xxcountbooks as $k => $v) {
    echo '<tr><td><i class="fa fa-book" aria-hidden="true">.</i>'.($k+1).'</td><td>'.$v['book_name'].'</td></tr>';
}


    }
    else { echo '<tr><td colspan="2"><i class="fa fa-exclamation-triangle" aria-hidden="true" style="color:red;"></i> No information available. To add topics you must enter atleast one book name.</td></tr>'; }
    echo "</table>";
                        }

     ?>
         
     </td>
            </tr>
            
            
           
           
        </table>
    </div>

    <div class="col-lg-9 profile-data">
        <ul class="nav nav-tabs responsive" id = "profileTab">
            <li class="active" id = "topics-tab"><a href="#topics" data-toggle="tab"><i class="fa fa-file-text"></i> <?php echo Yii::t('academics', 'Topics to be covered'); ?></a></li>
            <li id = "documents-tab"><a href="#documents" data-toggle="tab"><i class="fa fa-file-video-o"></i> <?php echo Yii::t('academics', 'Related PPT and Videos'); ?></a></li>
             
        </ul>
         <div id='content' class="tab-content responsive">
            <div class="tab-pane active" id="topics">
                
<div class="lessonplan-view">

   <!---Start Permenant Address Block--->
<div class="row">
  <div class="col-xs-12">
    <h4 class="edusec-border-bottom-warning page-header edusec-profile-title-1">    
        <i class="fa fa-files-o"></i> <?= Html::encode(Yii::t('academics', 'Lesson Plan')) ?>
    </h4>
  </div><!-- /.col -->
</div>

       
   
    <table class="table table-bordered">
      
        <tr>
    <th class="text-left" width="5%"><?php echo Yii::t('academics', 'Lesson No.'); ?></th>
    <th class="text-left" width="60%"><?= Html::activeLabel($model, 'item_name') ?></th>
    <th class="text-left" width="5%"><?= Html::activeLabel($model, 'lesson_co') ?></th>
    <th class="text-left" width="25%"><?= Html::activeLabel($model, 'lesson_book') ?></th>
    <th class="text-left" width="5%"><?= Html::activeLabel($model, 'book_page') ?></th>
    <th class="text-left" width="5%"><?= Html::activeLabel($model, 'PPTs') ?></th>
       
</tr>
        <?php 
        $i='1';
        foreach($model->lessonplanDetails as $lessonplanDetail) :?>

        <?php
        if ($lessonplanDetail->lplan_status<>'2'){
          ?>
            <tr>
                <!--<td><?= $lessonplanDetail->id ?></td>-->
                <td><?= $i++;?></td><td><?= $lessonplanDetail->item_name ?></td>
                <td><?= $lessonplanDetail->lesson_co ?></td> <td><?php
 $bookDetailname = \app\modules\academics\models\FacultyBooks::findOne(['book_id' => $lessonplanDetail->lesson_book]);
if (isset($bookDetailname)){if (isset($bookDetailname)){echo $bookDetailname->book_name;}}?></td>
                <td><?= $lessonplanDetail->book_page ?></td>
                <td><?= $lessonplanDetail->ppt_status ?></td>
            </tr>
<?php
}
?>
        <?php endforeach; ?>
    </table>

     <div class="row">
  <div class="col-xs-12">
    <h2 class="page-header">    
    
    <div class="<?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'?>">
        <?php
if (count($xxcountbooks) > 0){
         echo Html::a('<i class="fa fa-pencil-square-o"></i> '.Yii::t('academics', 'Add or Update Topics'), ['update', 'id' => $model->id, 'tab' => 'topics'], ['class' => 'btn btn-primary btn-sm', 'id' => 'update-data']) ;
     }
     ?>
   
    </div>
    </h2>
  </div><!-- /.col -->
</div>

</div>

            </div>
            
            <div class="tab-pane" id="documents">
                <!--<?//= $this->render('/academics/views/lessonplans/index', ['model'=>$model]) ?>  -->

                <?php 
$adminUser = array_keys(\Yii::$app->authManager->getRolesByUser(Yii::$app->user->getId()));
?>

<!---Start Permenant Address Block--->
<div class="row">
  <div class="col-xs-12">
    <h4 class="edusec-border-bottom-warning page-header edusec-profile-title-1">    
        <i class="fa fa-file-video-o"></i> <?= Html::encode(Yii::t('academics', 'PPT and Video Details')) ?>
    </h4>
  </div><!-- /.col -->
</div>
<?php

      if(Yii::$app->user->can('/academics/lessonplan/adddocs') || (in_array("SuperAdmin", $adminUser))) {
    $display = "";  
      }
      else {
    $display = "hidden";
      }
?>


<div class="table-responsive disp-doc">

<table class="table table-bordered">
<tr>
    <th class="text-left"><?= Html::activeLabel($model, 'item_name') ?></th>
        <th class="text-left">Video URL</th>
        <th class="text-center">PPT Information</th>
    <th class="text-center">PPT Review Status</th>
    <th class="text-left <?= $display ?>" style="width:200px"><?= Html::encode(Yii::t('academics', 'Action')) ?></th>
</tr>
<?php
$s_doc_data = app\modules\academics\models\Lessonplans::find()->joinWith('pptDetails')->andWhere("lessonplan_docs.lessonplan_docs_path <> ''")->andWhere(['lessonplan_id'=>$model->id])->all();
if(!empty($s_doc_data)) {

foreach($s_doc_data as $d_data) :

    $x_s_docait_data = app\modules\academics\models\LessonplanDocs::find()->andWhere(['lessonplan_docs_lessonplan_detail_id' => $d_data->id])->all();
?>
<tr>
    <td class="text-left" rowspan="<?= count($x_s_docait_data) ?>"><?= $d_data->item_name ?></td>
    <td class="text-left" rowspan="<?= count($x_s_docait_data) ?>"><?= $d_data->video_url ?></td>
<?php foreach($x_s_docait_data as $digig_data) : ?>
    <td class="text-left"><?= $digig_data->lessonplan_docs_details ?></td>
   

    <?php $d = ''; $s = '';?>
    <td class="text-center"><?php if($digig_data->lessonplan_docs_status == 1) { ?>
        <span class="label label-success"><?php echo Yii::t('academics', 'Approved'); ?></span>
        <?php $d = 'display:none'; $s = "display:block";  ?>
        <?php } elseif($digig_data->lessonplan_docs_status == 2) { 
        $d = 'display:block'; $s = "display:none"; ?>
        <span class="label label-danger"><?php echo Yii::t('academics', 'Disapproved'); ?></span>
        <?php } elseif($digig_data->lessonplan_docs_status == 0) { ?>
        <?php $d = 'display:none'; $s = "display:block";  ?>
        <span class="label label-info"><?php echo Yii::t('academics', 'Pending'); ?></span>
        <?php } ?>
    </td>
<td class="text-center <?= $display ?>">
<div class="col-lg-12 no-padding">
    <?php
          if(Yii::$app->user->can('/academics/lessonplan/adddocs') || (in_array("SuperAdmin", $adminUser)))  { ?>
    <div class="col-lg-4 col-xs-12 col-sm-4 col-md-4 no-padding">
        <?= Html::a('<span class = "glyphicon glyphicon-download"></span>', ['docs-download', 'ppt_id' => $d_data->pptDetails->lessonplan_docs_id,], ['class' => 'btn-sm btn btn-block btn-primary', 'title' => '', 'data' => ['method' => 'post']]) ?>
    </div>
    <div class="col-lg-1 col-xs-1 col-sm-1 col-md-1 no-padding">
      
    </div>
    <?php }
         if(Yii::$app->user->can('/academics/lessonplan/adddocs') || (in_array("SuperAdmin", $adminUser))) { ?>
    <div class="col-lg-4 col-xs-12 col-sm-4 col-md-4 no-padding">
        <?=  Html::a('<i class="fa fa-trash-o"></i> '. Yii::t('stu','Delete'), ['delete-doc', 'ppt_id' => $d_data->pptDetails->lessonplan_docs_id,'l_id' => $model->id], [
            'class' => 'btn-sm btn btn-danger btn-block',
            'data' => [
            'confirm' => Yii::t('stu', 'Are you sure you want to delete this item?'),
            'method' => 'post',
            ],
        ])  ?>
    <?php } ?>
    </div>
    </div>
</td>
     

</tr>   
<?php
endforeach;

endforeach;
}
else { ?>
<tr>
    <th class="text-center" colspan="7"><?= Html::encode(Yii::t('stu', 'You have not uploaded any PPT for any Topic..')) ?></th>
</tr>       
<?php   }
echo "</table></div>";
$docs = app\modules\academics\models\Lessonplans::find()->andWhere("ppt_required = '1'")->all();



?>
<?php
use yii\widgets\ActiveForm;
use yii\jui\DatePicker;
?>

<?php
if(count($docs) == '0')
    $st = "display:none";
else
    $st = "display:block";

  if(Yii::$app->user->can('/academics/lessonplan/adddocs')) :
?>
<div class="col-xs-12 col-lg-12 no-padding" style="<?= $st; ?>">
  <div class="row">
      <div class="col-xs-12">
        <h4 class="edusec-border-bottom-warning page-header edusec-profile-title-1">
        <i class="fa fa-upload"></i> <?= Html::encode(Yii::t('academics', 'Upload PPT')) ?>
         </h4>
      </div><!-- /.col -->
  </div>

    <div class="lessonplan-form">
    
  
        
            


             <table class="table table-bordered">
      
        
        <?php 
       $lessonplandocs=new LessonplanDocs();
       $s_doc_data = app\modules\academics\models\LessonplanDocs::find()->andWhere("lessonplan_docs_path <> ''")->all();
        foreach($model->lessonplanDetails as $lessonplanDetail) :
 if ($lessonplanDetail->ppt_required=='1' && $lessonplanDetail->lplan_status=='0'){?>
    <div class="lessonplan-docs-form">

    <?php  $form = ActiveForm::begin([
        'options' => ['class' => 'form-horizontal',  'enctype' => 'multipart/form-data'],
        'id' => 'lessonplan-docs-form',
        'action' => ['createppt'],
        
        //'fieldConfig' => [
         //   'template' => "{label}{input}{error}",
        //],
    ]);
    ?>
    <?= $form->field($lessonplandocs, 'Topic')->textInput(['value' => $lessonplanDetail->item_name, 'readOnly' => true,]) ?>

    <?= $form->field($lessonplandocs, 'lessonplan_docs_details')->textInput(['maxlength' => 100]) ?>

    <?= $form->field($lessonplandocs, 'lessonplan_docs_lessonplan_detail_id')->hiddenInput(['value' => $lessonplanDetail->id])->label(false); ?>
    <?= $form->field($lessonplandocs, 'lessonplan_master_id')->hiddenInput(['value' => $lessonplanDetail->lessonplan_id])->label(false); ?>
    <?= $form->field($lessonplandocs, 'lessonplan_docs_path')->fileInput() ?>
    

    

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Create') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
<h4 class="edusec-border-bottom-warning page-header edusec-profile-title-1">
                </h4>
</div>
        <?php 
    }
        endforeach; ?>
        
    </table>
           
           
           
           
          
          

       
    
      
   
   
   
    </div>
  </div>



</div>
<?php  endif; ?>





























            
       
        </div>
    </div>
     </div> <!---End Row Div--->
</section>

<!--  POP UP Window for Photo Upload/Update -->
<div class="modal fade col-xs-12 col-lg-12" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="photoup">
  <div class="modal-dialog">
    <div class="modal-content row">
    </div>
  </div>
</div>

<?php $this->registerJs("(function($) {
      fakewaffle.responsiveTabs(['xs', 'sm']);
  })(jQuery);", yii\web\View::POS_END, 'responsive-tab'); ?>










