<?php

use yii\helpers\Html;
//use yii\widgets\ActiveForm;
use yii\bootstrap\ActiveForm;


/* @var $this yii\web\View */
/* @var $model app\modules\course\models\Courses */
/* @var $form yii\widgets\ActiveForm */
if(Yii::$app->controller->action->id == 'create')
    $label = Yii::t('subjects', 'Add');
else
    $label = Yii::t('subjects', 'Update');
?>

<div class="col-xs-12 col-lg-12">
    <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
        <div class="subjects-form">
            <?php $form = ActiveForm::begin(); ?>

            <!--h3 class="box-title text-green"><?= $label; ?> Course</h3-->

<div class="col-xs-12 col-sm-12 col-lg-12">
                <?= $form->field($model, 'subject_name')->textInput(['maxlength' => 100, 'placeholder' => $model->getAttributeLabel('subject_name')]) ?>
            </div>

            <div class="col-xs-12 col-lg-12 no-padding">
                <div class="col-xs-12 col-sm-6 col-lg-6">
                    <?= $form->field($model, 'subject_code')->textInput(['maxlength' => 50, 'placeholder' => $model->getAttributeLabel('subject_code')]) ?>
                </div>

                <div class="col-xs-12 col-sm-6 col-lg-3">
                    <?= $form->field($model, 'subject_alias')->textInput(['maxlength' => 35, 'placeholder' => $model->getAttributeLabel('subject_alias')]) ?>
                </div>
                
                <div class="col-xs-12 col-sm-6 col-lg-2">
                    <?= $form->field($model, 'subject_type')-> listBox(array('T'=>'Theory','L'=>'Lab','H'=>'Honors','M'=>'Minor','V'=>'Value Added'),array('prompt'=>'--Type--','size'=>1)); ?>
                </div>
            </div>

                


                <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
                   
       <div class="col-xs-6">
                        <?= Html::submitButton($model->isNewRecord ? Yii::t('subjects', 'Create') : Yii::t('subjects', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
                    </div>
                    <div class="col-xs-6">
                        <?= Html::a(Yii::t('subjects', 'Cancel'), ['index'], ['class' => 'btn btn-default btn-block']) ?>
                    </div>
    </div>
               

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>













   


   

   

