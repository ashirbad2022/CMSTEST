<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\fees\models\BankMaster */

$this->title = 'Semester Registration Subject Setup';
$this->params['breadcrumbs'][] = ['label' => 'Academics'];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding"><h3 class="box-title"><i class="fa fa-plus-square"></i> <?php echo Yii::t('fees', 'Semester Registration Subject Setup'); ?></h3></div>
</div>

<div class="bank-master-create">
    <?= $this->render('_form', [
        'modelCustomer' => $modelCustomer,
        'modelsAddress' => $modelsAddress,
    ]) ?>
</div>
