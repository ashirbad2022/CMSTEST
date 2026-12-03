<?php

use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\LessonplanDetail;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Receipt */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelDetail app\models\ReceiptDetail */
?>
<?php $this->registerJs("
    $('.delete-button').click(function() {
        var detail = $(this).closest('.lessonplan-detail');
        var updateType = detail.find('.update-type');
        if (updateType.val() === " . json_encode(LessonplanDetail::UPDATE_TYPE_UPDATE) . ") {
            //marking the row for deletion
            updateType.val(" . json_encode(LessonplanDetail::UPDATE_TYPE_DELETE) . ");
            detail.hide();
        } else {
            //if the row is a new row, delete the row
            detail.remove();
        }

    });
");
?>
<div class="lessonplan-form">

    <?php $form = ActiveForm::begin([
        'enableClientValidation' => false
    ]); ?>

    <?= Html::activeHiddenInput($model, "title") ?>
   
     <h4 class="box-title text-aqua"><?php echo Yii::t('academics', '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lesson Plan Organizer : Details of Topics to be covered'); ?></h4>

    <?php 
    $lcount="0";
    foreach ($modelDetails as $i => $modelDetail) :
        
        if ($modelDetail->lplan_status<>2){
            $lcount++;
            ?>
        <div class="col-xs-12 col-lg-12 no-padding">
        <div class="row lessonplan-detail lessonplan-detail-<?= $i ?>">
            <div class="col-md-10">
                <div class="col-sm-1">
                <?= Html::label($lcount) ?>
                <?= Html::button('x', ['class' => 'delete-button btn btn-danger', 'data-target' => "lessonplan-detail-$i"]) ?>
                </div>
                <div class="col-sm-11">
                <?= Html::activeHiddenInput($modelDetail, "[$i]id") ?>
                <?= Html::activeHiddenInput($modelDetail, "[$i]updateType", ['class' => 'update-type']) ?>
                <?= $form->field($modelDetail, "[$i]item_name") ?>
                </div>
                
                <div class="col-sm-1">
                
                </div>
                <div class="col-sm-1">
                <?= $form->field($modelDetail,"[$i]lesson_co",['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\Courseoutcome::find()->joinWith('subjectCos')->andWhere(['subjectteacher_subject_id' => $model->subjectBy->subject_id])->orderBy(['(cotype)' => SORT_ASC])->all(),'cotype','cotype'),
                [
                    'prompt'=> Yii::t('academics', '-')
                  
                ]       
                )->label('CO')
                ?>
                </div>
                <div class="col-sm-3">

                <?= $form->field($modelDetail,"[$i]lesson_book",['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(\app\modules\academics\models\FacultyBooks::find()->joinWith('subjectteacherBooks')->andWhere(['subject_id' => $model->subjectBy->subject_id])->orderBy(['(book_name)' => SORT_ASC])->all(),'book_id','book_name'),
                [
                    'prompt'=> Yii::t('academics', '--- Select Book ---')
                  
                ]       
                )->label('Choose Book')
                ?>
                </div>
                <div class="col-sm-1">
                <?= $form->field($modelDetail, "[$i]book_page") ?>
                </div>
                <div class="col-sm-2">
                <?= $form->field($modelDetail, "[$i]ppt_required",['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Required','0'=>'Not Required'),array('prompt'=>'-','size'=>1)); ?>
                
                </div>
                <div class="col-sm-4">
                <?= $form->field($modelDetail, "[$i]video_url") ?>
                </div>
            </div>
            <!--<div class="col-md-2">
                
            </div>-->
        </div>
        </div>
        <?php
    }
    ?>
       <hr width="100%">
    <?php endforeach; ?>

    <div class="form-group">
        <?= Html::submitButton('Add a New Topic', ['name' => 'addRow', 'value' => 'true', 'class' => 'btn btn-info']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        
    </div>

    <?php ActiveForm::end(); ?>

</div>
