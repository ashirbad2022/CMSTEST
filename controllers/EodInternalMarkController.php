<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;

use app\modules\academics\models\EodImprovementCart;

class EodInternalMarkController extends Controller
{
    /**
     * Pending / Completed Internal Mark Entry
     *
     * component = INT
     * mark_float = total internal mark
     * mid_sem + cie = mark_float
     *
     * Both MSE and CIE are out of 50.
     */
    public function actionIndex($status = 'pending')
    {
        /*
         * ============================================================
         * SAVE MARKS
         * ============================================================
         */
        if (Yii::$app->request->isPost) {

            $id = Yii::$app->request->post('id');

            $midSem = Yii::$app->request->post('mid_sem');
            $cie    = Yii::$app->request->post('cie');

            $model = EodImprovementCart::findOne($id);

            if (!$model) {
                Yii::$app->session->setFlash(
                    'error',
                    'Record not found.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * Only INT component can be edited here
             */
            if (strtoupper(trim($model->component)) !== 'INT') {

                Yii::$app->session->setFlash(
                    'error',
                    'Only INT component records can be updated.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * mark_float must exist
             */
            if ($model->mark_float === null || $model->mark_float === '') {

                Yii::$app->session->setFlash(
                    'error',
                    'Internal mark is not available for this record.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            $totalInternal = (float)$model->mark_float;


            /*
             * Convert submitted values
             */
            $midSem = (
                $midSem !== null &&
                $midSem !== ''
            )
                ? (float)$midSem
                : null;


            $cie = (
                $cie !== null &&
                $cie !== ''
            )
                ? (float)$cie
                : null;


            /*
             * At least one value required
             */
            if ($midSem === null && $cie === null) {

                Yii::$app->session->setFlash(
                    'error',
                    'Please enter MSE or CIE mark.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * ========================================================
             * AUTO CALCULATE OTHER FIELD
             * ========================================================
             */

            /*
             * MSE entered
             * CIE blank
             */
            if ($midSem !== null && $cie === null) {

                $cie = $totalInternal - $midSem;
            }


            /*
             * CIE entered
             * MSE blank
             */
            if ($cie !== null && $midSem === null) {

                $midSem = $totalInternal - $cie;
            }


            /*
             * ========================================================
             * VALIDATION
             * ========================================================
             */

            /*
             * MSE maximum 50
             */
            if ($midSem < 0 || $midSem > 50) {

                Yii::$app->session->setFlash(
                    'error',
                    'MSE must be between 0 and 50.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * CIE maximum 50
             */
            if ($cie < 0 || $cie > 50) {

                Yii::$app->session->setFlash(
                    'error',
                    'CIE must be between 0 and 50.'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * MSE + CIE must exactly match mark_float
             *
             * 0.01 tolerance used for decimal marks
             */
            if (
                abs(
                    ($midSem + $cie) - $totalInternal
                ) > 0.01
            ) {

                Yii::$app->session->setFlash(
                    'error',
                    'MSE + CIE must be equal to Internal Mark (' .
                    $totalInternal .
                    ').'
                );

                return $this->redirect([
                    'index',
                    'status' => $status
                ]);
            }


            /*
             * ========================================================
             * UPDATE ONLY mid_sem AND cie
             * ========================================================
             */

            $updated = Yii::$app->db
                ->createCommand()
                ->update(
                    'eod_improvement_cart',
                    [
                        'mid_sem' => $midSem,
                        'cie'     => $cie,
                    ],
                    [
                        'id' => $model->id,
                        'component' => 'INT',
                    ]
                )
                ->execute();


            if ($updated) {

                Yii::$app->session->setFlash(
                    'success',
                    'Internal mark breakup saved successfully.'
                );

            } else {

                /*
                 * It may return 0 if same values are submitted again.
                 */
                Yii::$app->session->setFlash(
                    'success',
                    'No changes required. Marks are already saved.'
                );
            }


            /*
             * Keep user on same tab
             */
            return $this->redirect([
                'index',
                'status' => $status
            ]);
        }


        /*
         * ============================================================
         * FETCH RECORDS
         * ============================================================
         */

        $query = EodImprovementCart::find()
            ->where([
                'component' => 'INT'
            ])

            /*
             * Only records where mark_float exists
             */
            ->andWhere([
                'not',
                ['mark_float' => null]
            ]);


        /*
         * ============================================================
         * COMPLETED
         * ============================================================
         *
         * Both mid_sem and cie available
         */
        if ($status === 'complete') {

            $query
                ->andWhere([
                    'not',
                    ['mid_sem' => null]
                ])
                ->andWhere([
                    'not',
                    ['cie' => null]
                ]);
        }


        /*
         * ============================================================
         * PENDING
         * ============================================================
         *
         * Either MSE or CIE is missing
         */
        else {

            $status = 'pending';

            $query->andWhere([
                'or',

                [
                    'mid_sem' => null
                ],

                [
                    'cie' => null
                ]
            ]);
        }


        /*
         * ============================================================
         * DATA PROVIDER
         * ============================================================
         */
        $dataProvider = new ActiveDataProvider([

            'query' => $query,

            'pagination' => [
                'pageSize' => 50,
            ],

            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);


        /*
         * ============================================================
         * RENDER SAME INDEX PAGE
         * ============================================================
         */
        return $this->render('index', [

            'dataProvider' => $dataProvider,

            'status' => $status,

        ]);
    }


    /**
     * Optional:
     * prevents direct access to another edit/update page.
     */
    public function actionUpdate($id)
    {
        return $this->redirect([
            'index'
        ]);
    }


    /**
     * Optional helper
     */
    protected function findModel($id)
    {
        $model = EodImprovementCart::findOne($id);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(
            'The requested record does not exist.'
        );
    }
}