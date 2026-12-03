<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Floormanagerrole */

$this->title = $model->emp_master_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floormanagerroles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="floormanagerrole-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->emp_master_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->emp_master_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('academics', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'emp_master_id',
            'emp_master_emp_info_id',
            'emp_master_user_id',
            'emp_master_department_id',
            'emp_master_designation_id',
            'emp_master_category_id',
            'emp_master_nationality_id',
            'emp_master_emp_address_id',
            'emp_master_status_id',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'is_floormanager',
            'is_status',
        ],
    ]) ?>

</div>
