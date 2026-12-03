<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\fees\models\BankMaster */

$this->title = 'Admit Card Setup';
$this->params['breadcrumbs'][] = ['label' => 'Academics'];
$this->params['breadcrumbs'][] = $this->title;

$this->params['breadcrumbs'][] = Yii::t('fees', 'Update');
?>

<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding"><h3 class="box-title"><i class="fa fa-edit"></i> <?php echo Yii::t('fees', 'Update Semester Registration Details'); ?></h3></div>
</div>

<div class="bank-master-update">
    <?= $this->render('_form', [
        'modelCustomer' => $modelCustomer,
        'modelsAddress' => $modelsAddress,
        
        
    ]) ?>
</div>
