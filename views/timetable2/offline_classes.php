<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use kartik\widgets\TimePicker;

$print=\app\modules\academics\models\Timetablemaster::find()->andWhere(['tt_id'=>$iid])->one();
$this->title = Yii::t('academics', 'Manage Timetable Section Wise ('.$print->batchBy->batch_name." ".$print->sectionhouseBy->section_name." Sem-".$print->tt_semester.')');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>

   

  <div class="videolecture-view">
      
<?php

if(isset($iid))
{
    $thetimetable=Timetablemaster::find()->andWhere(['tt_id'=>$iid])->one();
    if($thetimetable->offlineclasses==0)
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
        <?= $form->field($itemModel, 'cl_no')->hiddenInput(['value'=>$thetimetable->offlineclasses])->label(false); ?>
        <?= $form->field($itemModel, 'bl_no')->hiddenInput(['value'=>$mmm])->label(false); ?>
        
        
        <div class="panel-body">
                    <div class="table-responsive">
                       
                    
			     <table class="table table-condensed" border="1">
                            <thead>
                                
                                <tr>
                                    <th class="highrow text-left" style="padding: 10px;">TIME</th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day1',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Monday'),array('size'=>1))->label(false); ?></th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day2',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('2'=>'TuesDay'),array('size'=>1))->label(false); ?></th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day3',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('3'=>'WednesDay'),array('size'=>1))->label(false); ?></th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day4',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('4'=>'ThursDay'),array('size'=>1))->label(false); ?></th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day5',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('5'=>'FriDay'),array('size'=>1))->label(false); ?></th>
                                    <th class="highrow" style="border-right: 1px dotted #000000;padding: 10px;"><?= $form->field($itemModel, 'ot_day6',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('6'=>'SaturDay'),array('size'=>1))->label(false); ?></th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php
                                    if( $thetimetable->offlineclasses==1 OR $thetimetable->offlineclasses==2 OR $thetimetable->offlineclasses==3 OR $thetimetable->offlineclasses==4 OR $thetimetable->offlineclasses==5 OR $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from1')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to1')->widget(TimePicker::classname(), [])->label(false); ?></td>
                                        </tr></table></th>
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id1',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id2',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id3',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id4',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id5',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id6',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                      </tr> 
                                     <?php 
                                    }
                                    if( $thetimetable->offlineclasses==2 OR $thetimetable->offlineclasses==3 OR $thetimetable->offlineclasses==4 OR $thetimetable->offlineclasses==5 OR $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from2')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to2')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id7',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id7').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id7',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id8',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id8').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id8',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id9',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id9').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id9',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id10',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id10').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id10',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id11',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id11').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id11',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id12',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==3 OR $thetimetable->offlineclasses==4 OR $thetimetable->offlineclasses==5 OR $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                       <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from3')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to3')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id13',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id14',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id15',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id16',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id16').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id16',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id17',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id17').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id17',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id18',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id18').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id18',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==4 OR $thetimetable->offlineclasses==5 OR $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from4')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to4')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th> 
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id19',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id19').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id19',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id20',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id20').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id20',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id21',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id21').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id21',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id22',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id23',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id24',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==5 OR $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                       <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from5')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to5')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th> 
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id25',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id26',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id26').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id26',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id27',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id27').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id27',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id28',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id28').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id28',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id29',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id29').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id29',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id30',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id30').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id30',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==6 OR $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from6')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to6')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id31',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id31').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id31',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id32',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id33',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id34',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id35',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id36',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id36').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id36',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==7 OR $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                     <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from7')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to7')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th> 
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id37',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id37').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id37',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id38',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id38').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id38',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id39',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id39').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id39',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id40',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id40').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id40',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id41',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id41').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id41',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id42',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                      </tr>   
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==8 OR $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from8')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to8')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th> 
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id43',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id44',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id45',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id46',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id46').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id46',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id47',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id47').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id47',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id48',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id48').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id48',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                      </tr>  
                                     <?php
                                    }
                                    if( $thetimetable->offlineclasses==9 OR $thetimetable->offlineclasses==10)
                                    {?>
                                       <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from9')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to9')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id49',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id49').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id49',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id50',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id50').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id50',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id51',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id51').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id51',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id52',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id53',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id54',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                      </tr> 
                                     <?php
                                    }
                                    
                                    if( $thetimetable->offlineclasses==10)
                                    {?>
                                      <tr>
                                        <th class="highrow text-right" style="padding: 10px;">
                                        <table class="table table-condensed" border="1"><tr><td><?= $form->field($itemModel, 'ot_from10')->widget(TimePicker::classname(), [])->label(false); ?></td><td><?= $form->field($itemModel, 'ot_to10')->widget(TimePicker::classname(), [])->label(false); ?></td></tr></table></th>  
                                        <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id55',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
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
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id56',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id56').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id56',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id57',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id57').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id57',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id58',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id58').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id58',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id59',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id59').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id59',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                    <td class="highrow text-right" style="padding: 10px;">
                                        
                                        <?= $form->field($itemModel, 'ot_subject_id60',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList(['-1' => 'LUNCH', '-2'=>'BREAK'] + ArrayHelper::map(SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_batch_id'=>$thetimetable->tt_batch_id,'shst_semester'=>$thetimetable->tt_semester,'shst_section_house_type'=>$thetimetable->tt_section_house_type,'shst_section_house_id'=>$thetimetable->tt_section_house_id])->all(),'shst_subject_id','subjectBy.subject_name'),
        [
                    'prompt'=>Yii::t('academics', '--- Select Subject ---'),
                    'onchange'=>'
                        $.get( "'.Url::toRoute('dependent/acadsubjectteacher').'", { id: $(this).val() } )
                            .done(function( data ) {
                                $( "#'.Html::getInputId($itemModel, 'ot_teacher_id60').'" ).html( data );
                            }
                        );
                    '    
                ])->label(false); ?>
                <?= $form->field($itemModel, 'ot_teacher_id60',['inputOptions'=>[ 'class'=>'form-control'] ])->dropDownList([''=>Yii::t('academics', '- Faculty -')])->label(false); ?>
                
                                    </td>
                                      </tr>  
                                     <?php
                                    }
                                    ?>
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