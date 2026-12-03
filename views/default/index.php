<!--
<div class="academics-default-index">
    <h1><?= $this->context->action->uniqueId ?></h1>
    <p>
        Hello Priyabrata, This is the view content for action "<?= $this->context->action->id ?>".
        The action belongs to the controller "<?= get_class($this->context) ?>"
        in the "<?= $this->context->module->id ?>" module.
    </p>
    <p>
        You may customize this page by editing the following file:<br>
        <code><?= __FILE__ ?></code>
    </p>
</div>
-->
<?php 
use yii\helpers\Html; 
$this->title = Yii::t('academics', 'Academics');
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="box box-default">
   <div class="box-header with-border">
        <!--<h3 class="box-title"><i class="glyphicon glyphicon-cog"></i> <?php //echo Yii::t('academics', 'Academics'); ?></h3>
        -->
        <center>
        <img src="https://cms.gift.edu.in/images/academics.jpeg">
    </center>
   </div>
   
</div>




