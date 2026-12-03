<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'EOD Improvement Evaluation Assignment';
?>

<h3><?= Html::encode($this->title) ?></h3>

<?php $form = ActiveForm::begin(); ?>

<div class="row" style="margin-bottom:15px;">
    <div class="col-md-4">
        <?= Html::dropDownList('employee_id', null, $employeeList, [
            'class' => 'form-control',
            'prompt' => 'Select Employee'
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= Html::submitButton('Assign Selected', [
            'class' => 'btn btn-success'
        ]) ?>
    </div>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
 [
    'class' => 'yii\grid\CheckboxColumn',
    'checkboxOptions' => function ($model) {
        if ($model->payment_status != 1) {
            return [
                'value' => $model->id,
                'disabled' => true,
            ];
        }

        return [
            'value' => $model->id,
        ];
    },
],

       // 'id',
       // 'student_id',
        'stu_regno',
        'stu_semester',
        'paper_code',
[
    'label' => 'Subject Name',
    'format' => 'raw',
    'value' => function ($model) {

        $subject = Yii::$app->db->createCommand("
            SELECT subject_name
            FROM university_subjects
            WHERE subject_code = :code
            LIMIT 1
        ")
        ->bindValue(':code', $model->paper_code)
        ->queryScalar();

        return $subject ?: '<span style="color:red;font-weight:bold;">--</span>';
    }
],
        'grade',
        'component',



       

       [
    'attribute' => 'mark_float',
    'format' => 'raw',
    'value' => function ($model) {
        return $model->mark_float !== null
            ? $model->mark_float
            : '<span style="color:red;font-weight:bold;">--</span>';
    },
],
      [
    'attribute' => 'lab_mark',
    'format' => 'raw',
    'value' => function ($model) {
        return $model->lab_mark !== null
            ? $model->lab_mark
            : '<span style="color:red;font-weight:bold;">--</span>';
    },
],

        [
            'attribute' => 'assigned_to',
            'label' => 'Assigned Employee',
            'filter' => $employeeList,
            'value' => function ($model) {
                if ($model->assignedEmployee && $model->assignedEmployee->empInfo) {
                    return trim(
                        $model->assignedEmployee->empInfo->emp_first_name . ' ' .
                        $model->assignedEmployee->empInfo->emp_middle_name . ' ' .
                        $model->assignedEmployee->empInfo->emp_last_name
                    );
                }

                return 'Not Assigned';
            }
        ],

      [
    'attribute' => 'assigned_on',
    'format' => 'raw',
    'value' => function ($model) {
        return !empty($model->assigned_on)
            ? $model->assigned_on
            : '<span style="color:red;font-weight:bold;">--</span>';
    },
],
      [
    'attribute' => 'evaluated_at',
    'format' => 'raw',
    'value' => function ($model) {
        return !empty($model->evaluated_at)
            ? $model->evaluated_at
            : '<span style="color:red;font-weight:bold;">--</span>';
    },
],
       
    ],
]); ?>

<?php ActiveForm::end(); ?>