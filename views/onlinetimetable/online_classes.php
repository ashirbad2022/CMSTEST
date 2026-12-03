<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use kartik\widgets\TimePicker;
?>

   

  <div class="videolecture-view">
      
<?php

if(isset($iid))
{
    $thetimetable=Timetablemaster::find()->andWhere(['tt_id'=>$iid])->one();
    if($thetimetable->onlineclasses==0)
    {
     echo "Oops! Please set no. of periods.";   
    }
    else
    {
        
?>
          <?php $form = ActiveForm::begin([
            'id' => 'classroom-form',
            'enableAjaxValidation' => true,
                ]); ?>
        <?= $form->field($itemModel, 'tt_id')->hiddenInput(['value'=>$iid])->label(false); ?>
        <?= $form->field($itemModel, 'cl_no')->hiddenInput(['value'=>$thetimetable->onlineclasses])->label(false); ?>
        
        
        <div class="panel-body">
                    <div class="table-responsive">
                       
                    
			     <table class="table table-condensed" border="1">
                            <thead>
                                
                                <tr>
                                    <th class="highrow text-left" style="padding: 10px;">Day</th>
                                    
                                    <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from1')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to1')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
                                        <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from2')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to2')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
        <?php
    }
    ?>
     <?php
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from3')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to3')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
        <?php
    }
    ?>
     <?php
                                    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from4')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to4')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
        <?php
    }
    ?>
     <?php
                                    if($thetimetable->onlineclasses==5)
    {
        ?>
        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from5')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to5')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
        <?php
    }
    ?>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day1',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Monday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id1',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id1').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id1',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                     <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;">
            <?= $form->field($itemModel, 'ot_subject_id12',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id12').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id12',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
            
        </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;">
            <?= $form->field($itemModel, 'ot_subject_id13',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id13').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id13',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
        </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;">
            <?= $form->field($itemModel, 'ot_subject_id14',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id14').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id14',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
        </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;">
            <?= $form->field($itemModel, 'ot_subject_id15',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id15').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id15',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
        </td>
        <?php
    }
    ?>
                                </tr>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day2',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Tuesday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id2',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id2').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id2',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
                                    <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id22',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id22').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id22',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id23',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id23').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id23',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id24',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id24').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id24',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id25',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id25').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id25',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    ?>
                                </tr>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day3',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Wednesday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id3',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id3').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id3',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
                                    <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id32',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id32').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id32',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id33',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id33').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id33',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id34',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id34').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id34',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id35',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id35').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id35',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    ?>
                                </tr>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day4',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Thursday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id4',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id4').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id4',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
                                   <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;">
            <?= $form->field($itemModel, 'ot_subject_id42',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id42').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id42',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
        </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id43',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id43').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id43',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id44',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id44').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id44',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id45',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id45').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id45',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    ?>
                                </tr>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day5',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Friday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id5',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id5').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id5',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
                                    <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id52',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id52').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id52',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id53',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id53').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id53',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id54',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id54').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id54',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id55',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id55').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id55',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    ?>
                                </tr>
                                <tr>
                                    <td class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day6',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Saturday'),array('size'=>1))->label(false); ?></td>
                                    
                                    <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id6',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id6').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id6',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
                                    <?php
                                    if($thetimetable->onlineclasses==2 OR $thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id62',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id62').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id62',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
   
                                    if($thetimetable->onlineclasses==3 OR $thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id63',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id63').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id63',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==4 OR $thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id64',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id64').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id64',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    if($thetimetable->onlineclasses==5)
    {
        ?>
        <td class="highrow text-right" style="padding: 10px;"><?= $form->field($itemModel, 'ot_subject_id65',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id65').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id65',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                </td>
        <?php
    }
    ?>
                                </tr>
                               
                            </tbody>
                        </table>
			    </div>
                </div>
        
        
    
        

    <div class="form-group">
        <?= Html::submitButton($modelAddress->isNewRecord ? '' : 'Create Timetable', ['class' => 'btn btn-primary']) ?>
       
    </div>

    <?php ActiveForm::end(); ?>
        <?php
    }
      }
      else
      {
          echo "Oops! this action can't be performed.";
      }
      ?>

</div>