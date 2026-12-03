<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\web\Controller;
use app\modules\academics\models\EodUniversityMarks;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuInfo;
use yii\web\Response;
use app\modules\academics\models\EodImprovementCart;
class EodController extends Controller
{
    public function actionIndex()
    {
        //return $this->render('index');
    }

    public function actionResult()
    {
        $regno = Yii::$app->request->post('regno');

        $results = [];

        if (!empty($regno)) {

           $results = EodUniversityMarks::findBySql("
    SELECT um.*
    FROM university_marks um
    INNER JOIN (
        SELECT paper_code, MAX(sl_no) AS latest_sl_no
        FROM university_marks
        WHERE stu_regno = :regno
        GROUP BY paper_code
    ) latest
    ON um.paper_code = latest.paper_code
    AND um.sl_no = latest.latest_sl_no
    WHERE um.stu_regno = :regno
    AND um.grade LIKE 'F(%'
    ORDER BY um.stu_semester ASC
", [
    ':regno' => $regno
])->all();
        }

        return $this->render('result', [
            'results' => $results,
            'regno' => $regno
        ]);
    }
    private function getLoggedStudent()
{
    $userId = Yii::$app->user->id;

    $stuMaster = StuMaster::find()
        ->where(['stu_master_user_id' => $userId])
        ->one();

    if (empty($stuMaster)) {
        throw new \yii\web\NotFoundHttpException(
            'Student master record not found.'
        );
    }

    // EOD allowed only for Batch ID 58
    if ($stuMaster->stu_master_batch_id != 5800) {
        throw new \yii\web\ForbiddenHttpException(
            'Examination On Demand is not  available .'
        );
    }

    $stuInfo = StuInfo::find()
        ->where([
            'stu_info_stu_master_id' => $stuMaster->stu_master_id
        ])
        ->one();

    if (empty($stuInfo)) {
        throw new \yii\web\NotFoundHttpException(
            'Student info record not found.'
        );
    }

    return [
        'studentId' => $stuMaster->stu_master_id,
        'regno' => $stuInfo->stu_unique_id,
    ];
}
// public function actionImprovement()
// {
//     $student = $this->getLoggedStudent();

// $results = EodUniversityMarks::findBySql("
//     SELECT um.*
//     FROM university_marks um
//     INNER JOIN (
//         SELECT paper_code, MAX(sl_no) AS latest_sl_no
//         FROM university_marks
//         WHERE stu_regno = :regno
//         GROUP BY paper_code
//     ) latest
//     ON um.paper_code = latest.paper_code
//     AND um.sl_no = latest.latest_sl_no
//     WHERE um.stu_regno = :regno
//     AND um.grade LIKE 'F(%'
//     ORDER BY um.stu_semester ASC
// ", [
//     ':regno' => $regno
// ])->all();
// $cartSummary = Yii::$app->db->createCommand("
//     SELECT 
//         COUNT(*) AS total_count,
//         COALESCE(SUM(fee_amount), 0) AS total_amount
//     FROM eod_improvement_cart
//     WHERE student_id = :student_id
//     AND stu_regno = :regno
//     AND is_status = 0
// ")
// ->bindValue(':student_id', $student['studentId'])
// ->bindValue(':regno', $student['regno'])
// ->queryOne();
//     return $this->render('improvement', [
//         'results' => $results,
//         'regno' => $student['regno'],
//         'studentId' => $student['studentId'],
//         'cartCount' => $cartSummary['total_count'],
//     'cartTotal' => $cartSummary['total_amount'],
//     ]);
// }
public function actionImprovement()
{
    $student = $this->getLoggedStudent();

    $results = EodUniversityMarks::findBySql("
        SELECT um.*
        FROM university_marks um
        INNER JOIN (
            SELECT paper_code, MAX(sl_no) AS latest_sl_no
            FROM university_marks
            WHERE stu_regno = :regno
            GROUP BY paper_code
        ) latest
        ON um.paper_code = latest.paper_code
        AND um.sl_no = latest.latest_sl_no
        WHERE um.stu_regno = :regno
        AND (
            um.grade LIKE 'F(%'
            OR um.grade IN ('F','M','S')
        )
        ORDER BY um.stu_semester ASC
    ", [
        ':regno' => $student['regno']
    ])->all();

    $cartSummary = Yii::$app->db->createCommand("
        SELECT 
            COUNT(*) AS total_count,
            COALESCE(SUM(fee_amount), 0) AS total_amount
        FROM eod_improvement_cart
        WHERE student_id = :student_id
        AND stu_regno = :regno
        AND is_status = 0
    ")
    ->bindValue(':student_id', $student['studentId'])
    ->bindValue(':regno', $student['regno'])
    ->queryOne();

    return $this->render('improvement', [
        'results' => $results,
        'regno' => $student['regno'],
        'studentId' => $student['studentId'],
        'cartCount' => $cartSummary['total_count'],
        'cartTotal' => $cartSummary['total_amount'],
    ]);
}

// public function actionToggleRegistration()
// {
//     Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

//     $student = $this->getLoggedStudent();

//     $semester = Yii::$app->request->post('semester');
//     $paperCode = Yii::$app->request->post('paper_code');
//     $paperName = Yii::$app->request->post('paper_name');
//     $grade = Yii::$app->request->post('grade');
//     $component = strtoupper(trim(Yii::$app->request->post('component')));

//     $fee = 0;

//     if ($component == 'ESE' || $component == 'EXT' || $component == 'S') {
//         $fee = 2000;
//     } elseif ($component == 'CIE' || $component == 'INT') {
//         $fee = 1000;
//     }

//     $existing = EodImprovementCart::find()
//         ->where([
//             'student_id' => $student['studentId'],
//             'stu_regno' => $student['regno'],
//             'stu_semester' => $semester,
//             'paper_code' => $paperCode,
//             'component' => $component,
//             'is_status' => 0,
//         ])
//         ->one();

//     if (!empty($existing)) {

//         return [
//             'success' => true,
//             'action' => 'already',
//             'message' => 'Already registered for this paper.',
//             'count' => $this->getEodCartCount($student),
//             'total' => number_format($this->getEodCartTotal($student)),
//         ];
//     }

//     $model = new EodImprovementCart();

//     $model->student_id = $student['studentId'];
//     $model->stu_regno = $student['regno'];
//     $model->stu_semester = $semester;
//     $model->paper_code = $paperCode;
//     $model->paper_name = $paperName;
//     $model->grade = $grade;
//     $model->component = $component;
//     $model->fee_amount = $fee;
//     $model->payment_status = 0;
//     $model->application_status = 0;
//     $model->created_by = Yii::$app->user->id;
//     $model->is_status = 0;

//     $model->save(false);

//     return [
//         'success' => true,
//         'action' => 'added',
//         'message' => 'Added to registration',
//         'count' => $this->getEodCartCount($student),
//         'total' => number_format($this->getEodCartTotal($student)),
//     ];
// }
public function actionToggleRegistration()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $student = $this->getLoggedStudent();

    $semester = Yii::$app->request->post('semester');
    $paperCode = Yii::$app->request->post('paper_code');
    $paperName = Yii::$app->request->post('paper_name');
    $grade = Yii::$app->request->post('grade');
    $component = strtoupper(trim(Yii::$app->request->post('component')));

    $fee = 0;

    if ($component == 'ESE') {
        $fee = 2000;
    } elseif ($component == 'INT' || $component == 'LAB') {
        $fee = 1000;
    }

    $existing = EodImprovementCart::find()
        ->where([
            'student_id' => $student['studentId'],
            'stu_regno' => $student['regno'],
            'stu_semester' => $semester,
            'paper_code' => $paperCode,
            'component' => $component,
            'is_status' => 0,
        ])
        ->one();

if (!empty($existing)) {

    $existing->delete();

    return [
        'success' => true,
        'action' => 'removed',
        'message' => 'Removed from registration',
        'count' => $this->getEodCartCount($student),
        'total' => number_format($this->getEodCartTotal($student)),
    ];
}

    // LIMIT CHECK START
    $eseCount = EodImprovementCart::find()
        ->where([
            'student_id' => $student['studentId'],
            'stu_regno' => $student['regno'],
            'component' => 'ESE',
            'is_status' => 0,
        ])
        ->count();

    $internalLabCount = EodImprovementCart::find()
        ->where([
            'student_id' => $student['studentId'],
            'stu_regno' => $student['regno'],
            'is_status' => 0,
        ])
        ->andWhere(['in', 'component', ['INT', 'LAB']])
        ->count();

    if ($component == 'ESE' && $eseCount >= 5) {
        return [
            'success' => false,
            'message' => 'Maximum 5 End Semester exams can be registered.',
            'count' => $this->getEodCartCount($student),
            'total' => number_format($this->getEodCartTotal($student)),
        ];
    }

    if (($component == 'INT' || $component == 'LAB') && $internalLabCount >= 10) {
        return [
            'success' => false,
            'message' => 'Maximum 10 Internal/Lab exams can be registered.',
            'count' => $this->getEodCartCount($student),
            'total' => number_format($this->getEodCartTotal($student)),
        ];
    }
    // LIMIT CHECK END

    $model = new EodImprovementCart();

    $model->student_id = $student['studentId'];
    $model->stu_regno = $student['regno'];
    $model->stu_semester = $semester;
    $model->paper_code = $paperCode;
    $model->paper_name = $paperName;
    $model->grade = $grade;
    $model->component = $component;
    $model->fee_amount = $fee;
    $model->payment_status = 0;
    $model->application_status = 0;
    $model->created_by = Yii::$app->user->id;
    $model->is_status = 0;

    $model->save(false);

    return [
        'success' => true,
        'action' => 'added',
        'message' => 'Added to registration',
        'count' => $this->getEodCartCount($student),
        'total' => number_format($this->getEodCartTotal($student)),
    ];
}
private function getEodCartCount($student)
{
    return Yii::$app->db->createCommand("
        SELECT COUNT(*)
        FROM eod_improvement_cart
        WHERE student_id = :student_id
        AND stu_regno = :regno
        AND is_status = 0
    ")
    ->bindValue(':student_id', $student['studentId'])
    ->bindValue(':regno', $student['regno'])
    ->queryScalar();
}

private function getEodCartTotal($student)
{
    return Yii::$app->db->createCommand("
        SELECT COALESCE(SUM(fee_amount), 0)
        FROM eod_improvement_cart
        WHERE student_id = :student_id
        AND stu_regno = :regno
        AND is_status = 0
    ")
    ->bindValue(':student_id', $student['studentId'])
    ->bindValue(':regno', $student['regno'])
    ->queryScalar();
}
}