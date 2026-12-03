<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\Response;
use yii\db\Query;

class EvaluationReassignController extends Controller
{
    public function actionIndex()
    {
        $search = trim(Yii::$app->request->get('stu_code', ''));
        $data = [];

        if ($search !== '') {

            /*
             * Allow:
             * 2201298001,2201298002,2201298003
             */

            $codes = array_filter(
                array_unique(
                    array_map('trim', explode(',', $search))
                )
            );

            if (!empty($codes)) {

                $fromDate = date(
                    'Y-m-d H:i:s',
                    strtotime('-90 days')
                );

                $data = (new Query())
                    ->from('evaluator_master')
                    ->where([
                        'stu_code' => $codes
                    ])
                    ->andWhere([
                        '>=',
                        'uploaded_at',
                        $fromDate
                    ])
                    ->orderBy([
                        'uploaded_at' => SORT_DESC
                    ])
                    ->all();
            }
        }

        return $this->render('index', [
            'search' => $search,
            'data' => $data,
        ]);
    }


    public function actionReassign()
    {
        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Invalid request.');
        }

        $id = (int)Yii::$app->request->post('id');

        if (!$id) {
            throw new BadRequestHttpException(
                'Evaluation record not found.'
            );
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {

            /*
             * Lock the record so that two users
             * cannot reassign at the same time.
             */

            $row = Yii::$app->db
                ->createCommand(
                    "SELECT *
                     FROM evaluator_master
                     WHERE id = :id
                     FOR UPDATE",
                    [
                        ':id' => $id
                    ]
                )
                ->queryOne();

            if (!$row) {
                throw new \Exception(
                    'Evaluation record not found.'
                );
            }


            /*
             * Only records uploaded within
             * last 45 days can be reassigned.
             */

            $fromDate = date(
                'Y-m-d H:i:s',
                strtotime('-90 days')
            );

            if (
                empty($row['uploaded_at']) ||
                $row['uploaded_at'] < $fromDate
            ) {
                throw new \Exception(
                    'This record is older than 90 days and cannot be reassigned.'
                );
            }


            /*
             * Only Y can be changed to N.
             */

            if ($row['is_saved'] !== 'Y') {
                throw new \Exception(
                    'This record is already reassigned.'
                );
            }


            /*
             * Update evaluation master.
             */

            Yii::$app->db
                ->createCommand()
                ->update(
                    'evaluator_master',
                    [
                        'is_saved' => 'N'
                    ],
                    [
                        'id' => $id,
                        'is_saved' => 'Y'
                    ]
                )
                ->execute();


            /*
             * Store complete reassignment audit.
             */

            Yii::$app->db
                ->createCommand()
                ->insert(
                    'evaluation_reassign_log',
                    [
                        'evaluation_master_id' => $id,
                        'stu_code' => $row['stu_code'],
                        'old_is_saved' => 'Y',
                        'new_is_saved' => 'N',
                    'reassigned_by' => Yii::$app->user->id,
            'reassigned_at' => new \yii\db\Expression('NOW()'),
                    ]
                )
                ->execute();


            $transaction->commit();

            Yii::$app->session->setFlash(
                'success',
                'Student evaluation has been reassigned successfully.'
            );

        } catch (\Throwable $e) {

            $transaction->rollBack();

            Yii::$app->session->setFlash(
                'error',
                $e->getMessage()
            );
        }

        return $this->redirect(
            Yii::$app->request->referrer
            ?: ['index']
        );
    }
}