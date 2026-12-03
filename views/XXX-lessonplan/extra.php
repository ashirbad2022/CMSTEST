<?php

use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\LessonplanDetail;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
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
    
    
    
     <h4 class="box-title text-aqua"><?php echo Yii::t('academics', 'Lesson Plan: Details of Topics to be covered'); ?></h4>

    <?php foreach ($modelDetails as $i => $modelDetail) : ?>
        <div class="row lessonplan-detail lessonplan-detail-<?= $i ?>">
            <div class="col-md-10">
                <?= Html::activeHiddenInput($modelDetail, "[$i]id") ?>
                <?= Html::activeHiddenInput($modelDetail, "[$i]updateType", ['class' => 'update-type']) ?>
                <div class="col-xs-12 col-lg-12 no-padding">

                    <div class="col-xs-12 col-sm-6 col-lg-1">
                        
                    </div>

                    <div class="col-xs-12 col-sm-6 col-lg-5">
                        <?= $form->field($modelDetail, '[$i]item_name')->textInput(['maxlength' => '200', 'placeholder' => 'Topics to be covered']) ?>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-lg-1">

                    <?= $form->field($modelDetail, '[$i]co')->dropDownList(ArrayHelper::map(\app\modules\academics\models\Courseoutcome::find()->joinWith('subjectCos')->Where(['subjectteacher_id'=>$model->title])->all(),'cotype','cotype'),
                [
                    'prompt'=>Yii::t('academics', '---'),
                                 
                ]); ?>

                    </div>
                     <div class="col-xs-12 col-sm-6 col-lg-3">
                        <?= $form->field($modelDetail, '[$i]bookname')->dropDownList(ArrayHelper::map(\app\modules\academics\models\FacultyBooks::find()->joinWith('subjectteacherBooks')->Where(['subjectteacher_id'=>$model->title])->all(),'book_name','book_name'),
                [
                    'prompt'=>Yii::t('academics', '--- Select Book ---'),
                                 
                ]); ?>

                    
                    </div>
                    <div class="col-xs-12 col-sm-6 col-lg-1">
                        <?= $form->field($modelDetail, '[$i]pagenumber')->textInput(['maxlength' => '5', 'placeholder' => 'Page']) ?>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-lg-1">
                        <?= $form->field($modelDetail, '[$i]ppt_req')-> listBox(array('Y'=>'Yes','N'=>'No'),array('prompt'=>'---','size'=>'1')); ?>
                    </div>
                    

                </div>


            </div>
            <div class="col-md-2">
                <?= Html::button('x', ['class' => 'delete-button btn btn-danger', 'data-target' => "lessonplan-detail-$i"]) ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
        <?= Html::submitButton('Add row', ['name' => 'addRow', 'value' => 'true', 'class' => 'btn btn-info']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
