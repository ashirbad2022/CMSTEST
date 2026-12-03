<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Evaluation Reassignment';

?>

<div class="evaluation-reassign-index">

    <div class="panel panel-default">

        <div class="panel-heading">
            <strong>
                Evaluation Reassignment
            </strong>
        </div>

        <div class="panel-body">

            <?= Html::beginForm(
                ['index'],
                'get',
                [
                    'class' => 'form-inline'
                ]
            ) ?>

            <div class="form-group" style="width:75%;">

                <?= Html::textInput(
                    'stu_code',
                    $search,
                    [
                        'class' => 'form-control',
                        'style' => 'width:100%;',
                        'placeholder' =>
                            'Enter Student Codes separated by comma. Example: 98001,98002'
                    ]
                ) ?>

            </div>

            <?= Html::submitButton(
                '<i class="fa fa-search"></i> Search',
                [
                    'class' => 'btn btn-primary'
                ]
            ) ?>

            <?= Html::a(
                'Clear',
                ['index'],
                [
                    'class' => 'btn btn-default'
                ]
            ) ?>

            <?= Html::endForm() ?>

        </div>
    </div>


    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>

        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?>">
            <?= Html::encode($message) ?>
        </div>

    <?php endforeach; ?>


    <?php if ($search !== ''): ?>

        <div class="alert alert-info" style="padding:8px 12px;">
            Only evaluation records uploaded within the
            <strong>last 90 days</strong> are displayed.
        </div>


        <div class="table-responsive">

            <table class="table table-bordered table-striped table-condensed">

                <thead>

                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Student Code</th>
                        <th>Uploaded At</th>
                        <th style="width:100px;">Saved</th>
                        <th style="width:140px;">Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (!empty($data)): ?>

                    <?php foreach ($data as $key => $row): ?>

                        <tr>

                            <td>
                                <?= $key + 1 ?>
                            </td>

                            <td>
                                <strong>
                                    <?= Html::encode($row['stu_code']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= !empty($row['uploaded_at'])
                                    ? date(
                                        'd-m-Y h:i A',
                                        strtotime($row['uploaded_at'])
                                    )
                                    : '-'
                                ?>
                            </td>

                            <td>

                                <?php if ($row['is_saved'] === 'Y'): ?>

                                    <span class="label label-success">
                                        Y
                                    </span>

                                <?php else: ?>

                                    <span class="label label-default">
                                        N
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?php if ($row['is_saved'] === 'Y'): ?>

                                    <?= Html::beginForm(
                                        ['reassign'],
                                        'post',
                                        [
                                            'style' => 'display:inline;'
                                        ]
                                    ) ?>

                                    <?= Html::hiddenInput(
                                        'id',
                                        $row['id']
                                    ) ?>

                                    <?= Html::submitButton(
                                        '<i class="fa fa-refresh"></i> Reassign',
                                        [
                                            'class' =>
                                                'btn btn-warning btn-sm',

                                            'data-confirm' =>
                                                'Are you sure you want to reassign this student?'
                                        ]
                                    ) ?>

                                    <?= Html::endForm() ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Already Reassigned
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5"
                            class="text-center text-muted"
                            style="padding:25px;">

                            No matching evaluation records found
                            within the last 45 days.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>