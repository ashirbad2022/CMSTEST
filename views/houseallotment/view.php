<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\mentor\models\Mentorallotment */

$this->title = $model->stu_master_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Mentorallotments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mentorallotment-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('mentor', 'Update'), ['update', 'id' => $model->stu_master_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('mentor', 'Delete'), ['delete', 'id' => $model->stu_master_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('mentor', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'stu_master_id',
            'stu_master_stu_info_id',
            'stu_master_user_id',
            'stu_master_nationality_id',
            'stu_master_category_id',
            'stu_master_course_id',
            'stu_master_batch_id',
            'stu_master_section_id',
            'student_master_house_id',
            'grop',
            'honors',
            'vcourse1',
            'vcourse2',
            'vcourse3',
            'mentor_id',
            'stu_master_stu_status_id',
            'stu_master_stu_address_id',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'is_status',
        ],
    ]) ?>

</div>
