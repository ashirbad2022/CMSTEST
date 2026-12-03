<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\jui\DatePicker;
use yii\helpers\Url;
use app\models\Languages;
use app\models\Hobbies;
use kartik\widgets\Select2;
use yii\widgets\Pjax;
?>
<style>
.box .box-solid {
     background-color: #F8F8F8;
}
@keyframes sway {
    0% {
        transform: rotate(0);
        animation-timing-function: ease-in-out;
    }
    10% {
        transform: rotate(-12deg);
        animation-timing-function: ease-in-out;
    }
    30% {
        transform: rotate(8deg);
        animation-timing-function: ease-in-out;
    }
    45% {
        transform: rotate(-4deg);
        animation-timing-function: ease-in-out;
    }
    60% {
        transform: rotate(2deg);
        animation-timing-function: ease-in-out;
    }
    70% {
        transform: rotate(-.1deg);
        animation-timing-function: ease-in-out;
    }
    75% {
        transform: rotate(.05deg);
        animation-timing-function: ease-in-out;
    }
    80% {
        transform: rotate(0);
        animation-timing-function: ease-in-out;
    }
    100% {
        transform: rotate(0);
    }
}


#exampla {
    position: relative;
    display: inline-block;
    font-family: 'Spicy Rice', cursive;
    line-height: 1;
    font-size: 24px;
    animation: sway 5s linear infinite;
    transform-origin: 50% -32px;
    background: linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
        
                radial-gradient(circle at 100% 100%, @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 0 100%,    @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 0 0,       @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 100% 0,    @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),

                linear-gradient(to top,    @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to bottom, @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),

                linear-gradient(to left,   @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to left,   @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to right,  @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to right,  @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),

                radial-gradient(circle at 0 50%,    transparent 0%, transparent 30%, @c 32%, @c 42%, #fff 44%, #fff 48%, @c 50%, @c 100%),
                radial-gradient(circle at 100% 50%, transparent 0%, transparent 30%, @c 32%, @c 42%, #fff 44%, #fff 48%, @c 50%, @c 100%),

                linear-gradient(to right, @c 0%, @c 100%);
    
    background-size: 3px 3px,
        3px 3px,
        3px 3px,
        3px 3px,
        
        16px 16px,
        16px 16px,
        16px 16px,
        16px 16px,
        
        ~'calc(100% - 32px + 4px)' 16px,
        ~'calc(100% - 32px + 4px)' 16px,
        
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        
        32px 32px,
        32px 32px,
        
        ~'calc(100% - 32px + 4px)' ~'calc(100% - 32px)';
    
    background-position: 0 ~'calc(50% - 16px)',
        100% ~'calc(50% - 16px)',
        0 ~'calc(50% + 16px)',
        100% ~'calc(50% + 16px)',
        
        0 0,
        100% 0,
        100% 100%,
        0 100%,
        
        ~'calc(16px - 1px)' 0,
        ~'calc(16px - 1px)' 100%,
        
        0 16px,
        0 ~'calc(100% - 16px)',
        100% 16px,
        100% ~'calc(100% - 16px)',
        
        0 50%,
        100% 50%,
        
        ~'calc(16px - 1px)' 16px;
    
    background-repeat: no-repeat;
    
    &::before {
        content: '';
        height: 2px;
        width: 51%;
        position: absolute;
        top: -16px;
        left: 0;
        z-index: -1;
        transform: rotate(-15deg);
        background: linear-gradient(to right, transparent 0%, transparent 13%, @c 15%, #fff 17%, #fff 100%);
    }
    
    &::after {
        content: '';
        height: 2px;
        width: 51%;
        position: absolute;
        top: -16px;
        right: 0;
        z-index: -1;
        transform: rotate(15deg);
        background: linear-gradient(to left, transparent 0%, transparent 13%, @c 15%, #fff 17%, #fff 100%);
    }
}
</style>
<center><div id='exampla'>Total Marks - <b><?=$total?></b></div></center>
<div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">

<?php Pjax::begin(); ?>
    <?php $form = ActiveForm::begin([
			'id' => 'payee-form',
			'enableAjaxValidation' => true,
			'enableClientValidation' => true,
			'options' => ['data-pjax' => true],
			'validationUrl' => ['mark-entry'],
			
    ]); ?>
    <?= $form->field($model, 'id')->hiddenInput(['value' => $model->id])->label(false) ?>
    <style>
        #eseq1{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}

#eseq2{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}

#eseq3{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}
#eseq4{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}
    </style>
<div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.1&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq1"><?= "<b>".$sum1."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    
     <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
     <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
    
   </div>

   <div class="col-xs-12 col-lg-12 no-padding">
      
      <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1i',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('i.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q1j',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('j.') ?>
    </div>
   </div>
 
   
     <?php
  if($formt==1)
  {
      ?>
  
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.2&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq2"><?= "<b>".$sum2."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
   </div>
   
   <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2i',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('i.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2j',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('j.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2k',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('k.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2l',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('l.') ?>
    </div>
   </div>
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'SET-3&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq3"><?= "<b>".$sum3."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q3a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q3.') ?>
    </div>

    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q3b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q4.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q3c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q5.') ?>
    </div>

    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q3d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q6.') ?>
    </div>
   </div>
    <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">

    </div>
<?php
}
else if($formt==2)
  {
      ?>
  
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.2&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq2"><?= "<b>".$sum2."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
   </div>
   
   <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q2h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    
   </div>
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.3&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq3"><?= "<b>".$sum3."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
    
   </div>
    <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-2 col-lg-2">
    <?= $form->field($model, 'q3h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    
   </div>
   
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.4&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq4"><?= "<b>".$sum4."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q4a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q4b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q4c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-3 col-lg-3">
    <?= $form->field($model, 'q4d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    
   
   </div>
   
    <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">

    </div>
<?php
}
?>
<?php ActiveForm::end(); ?>
    <?php Pjax::end(); ?>

  </div> </div> 


<?php
if($formt==1)
{
    ?>


<script type="text/javascript">
$('#evaluatormaster-q1a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2k').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2l').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

function updateMark(){
    
var id=$("#evaluatormaster-id").val();
var q1a=$("#evaluatormaster-q1a").val();
var q1b=$("#evaluatormaster-q1b").val();
var q1c=$("#evaluatormaster-q1c").val();
var q1d=$("#evaluatormaster-q1d").val();
var q1e=$("#evaluatormaster-q1e").val();
var q1f=$("#evaluatormaster-q1f").val();
var q1g=$("#evaluatormaster-q1g").val();
var q1h=$("#evaluatormaster-q1h").val();
var q1i=$("#evaluatormaster-q1i").val();
var q1j=$("#evaluatormaster-q1j").val();
var q2a=$("#evaluatormaster-q2a").val();
var q2b=$("#evaluatormaster-q2b").val();
var q2c=$("#evaluatormaster-q2c").val();
var q2d=$("#evaluatormaster-q2d").val();
var q2e=$("#evaluatormaster-q2e").val();
var q2f=$("#evaluatormaster-q2f").val();
var q2g=$("#evaluatormaster-q2g").val();
var q2h=$("#evaluatormaster-q2h").val();
var q2i=$("#evaluatormaster-q2i").val();
var q2j=$("#evaluatormaster-q2j").val();
var q2k=$("#evaluatormaster-q2k").val();
var q2l=$("#evaluatormaster-q2l").val();
var q3a=$("#evaluatormaster-q3a").val();
var q3b=$("#evaluatormaster-q3b").val();
var q3c=$("#evaluatormaster-q3c").val();
var q3d=$("#evaluatormaster-q3d").val();


$.ajax({
    type:'post',
        url:'updateMark.php',// put your real file name 
        data:{id: id, q1a: q1a, q1b: q1b, q1c: q1c, q1d: q1d, q1e: q1e, q1f: q1f, q1g: q1g, q1h: q1h, q1i: q1i, q1j: q1j, q2a: q2a, q2b: q2b, q2c: q2c, q2d: q2d, q2e: q2e, q2f: q2f, q2g: q2g, q2h: q2h, q2i: q2i, q2j: q2j, q2k: q2k, q2l: q2l, q3a: q3a, q3b: q3b, q3c: q3c, q3d: q3d
        },
        success:function(msg){
        if (msg=='')
        {
        alert (msg);
        $(document).find('#pModal').modal('hide');
        }
        else
        {
        msg = JSON.parse(msg);
        var var1=msg.data1;
        var var2=msg.data2;
        var var3=msg.data3;
        var var4=msg.data4;
        var var5=msg.data5;
        document.getElementById('eseq1').innerHTML= var1;
        document.getElementById('eseq2').innerHTML="<b>"+ var2 +"</b>";
        document.getElementById('eseq3').innerHTML="<b>"+ var3 +"</b>";
        document.getElementById('exampla').innerHTML="<b>"+ var4 + "</b>";
        document.getElementById('mq1').innerHTML= var1;
        document.getElementById('mq2').innerHTML= var2;
        document.getElementById('mq3').innerHTML= var3;
        document.getElementById('mqt').innerHTML= "<b>"+ var5 + "</b>";
        alert ("The Mark entered by You was Updated! You can Add/ Update marks against other answers or close the modal and continue Evaluation.");
        
        }
        }
 });
}

</script>

<?php
}
else if($formt==2)
{
    ?>
<script type="text/javascript">
$('#evaluatormaster-q1a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

function updateMark(){
    
var id=$("#evaluatormaster-id").val();
var q1a=$("#evaluatormaster-q1a").val();
var q1b=$("#evaluatormaster-q1b").val();
var q1c=$("#evaluatormaster-q1c").val();
var q1d=$("#evaluatormaster-q1d").val();
var q1e=$("#evaluatormaster-q1e").val();
var q1f=$("#evaluatormaster-q1f").val();
var q1g=$("#evaluatormaster-q1g").val();
var q1h=$("#evaluatormaster-q1h").val();
var q1i=$("#evaluatormaster-q1i").val();
var q1j=$("#evaluatormaster-q1j").val();
var q2a=$("#evaluatormaster-q2a").val();
var q2b=$("#evaluatormaster-q2b").val();
var q2c=$("#evaluatormaster-q2c").val();
var q2d=$("#evaluatormaster-q2d").val();
var q2e=$("#evaluatormaster-q2e").val();
var q2f=$("#evaluatormaster-q2f").val();
var q2g=$("#evaluatormaster-q2g").val();
var q2h=$("#evaluatormaster-q2h").val();
var q3a=$("#evaluatormaster-q3a").val();
var q3b=$("#evaluatormaster-q3b").val();
var q3c=$("#evaluatormaster-q3c").val();
var q3d=$("#evaluatormaster-q3d").val();
var q3e=$("#evaluatormaster-q3e").val();
var q3f=$("#evaluatormaster-q3f").val();
var q3g=$("#evaluatormaster-q3g").val();
var q3h=$("#evaluatormaster-q3h").val();
var q4a=$("#evaluatormaster-q4a").val();
var q4b=$("#evaluatormaster-q4b").val();
var q4c=$("#evaluatormaster-q4c").val();
var q4d=$("#evaluatormaster-q4d").val();


$.ajax({
    type:'post',
        url:'updateMarktwo.php',// put your real file name 
        data:{id: id, q1a: q1a, q1b: q1b, q1c: q1c, q1d: q1d, q1e: q1e, q1f: q1f, q1g: q1g, q1h: q1h, q1i: q1i, q1j: q1j, q2a: q2a, q2b: q2b, q2c: q2c, q2d: q2d, q2e: q2e, q2f: q2f, q2g: q2g, q2h: q2h, q3a: q3a, q3b: q3b, q3c: q3c, q3d: q3d, q3e: q3e, q3f: q3f, q3g: q3g, q3h: q3h, q4a: q4a, q4b: q4b, q4c: q4c, q4d: q4d
        },
        success:function(msg){
        if (msg=='')
        {
        alert (msg);
        $(document).find('#pModal').modal('hide');
        }
        else
        {
        msg = JSON.parse(msg);
        var var1=msg.data1;
        var var2=msg.data2;
        var var3=msg.data3;
        var var4=msg.data4;
        var var5=msg.data5;
        var var6=msg.data6;
        document.getElementById('eseq1').innerHTML= var1;
        document.getElementById('eseq2').innerHTML="<b>"+ var2 +"</b>";
        document.getElementById('eseq3').innerHTML="<b>"+ var3 +"</b>";
        document.getElementById('eseq4').innerHTML="<b>"+ var6 +"</b>";
        document.getElementById('exampla').innerHTML="<b>"+ var4 + "</b>";
        document.getElementById('mq1').innerHTML= var1;
        document.getElementById('mq2').innerHTML= var2;
        document.getElementById('mq3').innerHTML= var3;
        document.getElementById('mq4').innerHTML= var6;
        document.getElementById('mqt').innerHTML= "<b>"+ var5 + "</b>";
        alert ("The Mark entered by You was Updated! You can Add/ Update marks against other answers or close the modal and continue Evaluation.");
        
        }
        }
 });
}

</script>    
<?php
}
?>

