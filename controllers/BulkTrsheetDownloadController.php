<?php
namespace app\modules\academics\controllers;
use yii\web\Controller;
use Yii;
use app\modules\academics\models\UniversityMarks;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMaster;
use app\modules\sms\models\Sms;
use app\modules\sms\models\SmsSearch;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuMasterspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\student\models\StuGuardians;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\UniversitySubjects;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\filters\VerbFilter;
use Mpdf\Mpdf;
class BulkTrsheetDownloadController extends Controller
{
     public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'tabulation-pdf' => ['post'],
                    'provisional-certificate' => ['post'],
                ],
            ],
        ];
    }
    
//     public function actionProvisionalCertificate()
//     {
//         if (isset($_POST['stu']))
//         {
//             $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
//             $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
//             $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;
//             $stuMast=StuMaster::findOne($_POST['stu']);
//             $batch=Batches::findOne($stuMast->stu_master_batch_id);
//             $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
            
//             $bySem=AutonomousMarks::find()->select('semester')->distinct()->andWhere(['stu_id'=>$_POST['stu']])->count();
//             $x=0;
//             if($stuMast->stu_master_course_id==1 AND $bySem==8)
//             {
//                 $x++;
//          }
// //         if ($stuMast->stu_master_course_id == 1 && ($bySem == 6 || $bySem == 8))
// // {
// //     $x++;
// // }
// else if($stuMast->stu_master_course_id==6 AND $bySem==6)
//             {
//                 $x++;
//          }

// else if(($stuMast->stu_master_course_id==2 OR $stuMast->stu_master_course_id==3 OR $stuMast->stu_master_course_id==4 OR $stuMast->stu_master_course_id==5 OR $stuMast->stu_master_course_id==7 OR $stuMast->stu_master_course_id==8 OR $stuMast->stu_master_course_id==9 OR $stuMast->stu_master_course_id==10) AND $bySem==4)
//             {
//                 $x++;
//          }

// if($x>0)
// {
//     $c_name=strtoupper(Courses::findOne($stuMast->stu_master_course_id)->course_name);
//     $s_name="";
//     if($stuMast->stu_master_course_id==3 || $stuMast->stu_master_course_id==7)
//           {
//           $s_name=SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name;
//           }
//     else
//           $s_name=SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name;
          
//           $studentname=strtoupper($stuInf->stu_first_name)." ".strtoupper($stuInf->stu_middle_name)." ".strtoupper($stuInf->stu_last_name);
//           $regdno=$stuInf->stu_unique_id;
          
//          $serial=$stuMast->stu_master_user_id;
          
//           $title = Yii::t('fees', "Provisional Certificate of ").$studentname.' : '.Yii::$app->dateformatter->getDateDisplay(date('d-m-Y'));
        
//          $html="<p style='position: absolute; top: 129px; color: #555; font-weight: 700; mix-blend-mode: multiply;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0".$serial."</p>
         
//       <table width='100%'><tr><th><h5>&nbsp;</h5><br><br><br><br><br><br><center><h1 style='font-size: 35px; font-family:lucida;letter-spacing: 0px;'>Provisional Certificate</h1></center></th></tr></table><br><br><br><table width='100%'><tr><th><br><center><h1 style='font-size: 30px; font-family: verdana;'>".$studentname."</h1></center></th></tr></table><br><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>Registration No. ".$regdno."</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>of</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana; font-weight:normal;'>has successfully completed the prescribed requirements<br>for the award of</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>".$c_name."</h1></center></th></tr></table>";  
         
//           if($stuMast->stu_master_course_id==2){}
//           else if($stuMast->stu_master_course_id==3 || $stuMast->stu_master_course_id==7)
//           {
//           $html.="<br><table width='100%'><tr><th><center><h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>in</h1></center></th></tr><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'><br>Dual Specialization in ".SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name."</h1></center></th></tr></table>";
//           }
//           else
//           {
//           $html.="<br><table width='100%'><tr><th><center><h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>in</h1></center></th></tr><tr><th><h1 style='font-size: 17px; font-family: verdana;'><br>".SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name."</h1></center></th></tr></table>";
          
         
//           }
          
         
//          $batch=Batches::findOne($stuMast->stu_master_batch_id);
//             $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
//             $lastyearplusone = substr(date('Y',strtotime($batch->end_date)),-2) ;
            
//          $html.="<table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'><br>in the academic year ".$lastyear." - ".$lastyearplusone."</h1></center></th></tr></table><br><br><br><p style='font-size: 12px; font-family: verdana; font-weight:normal;'>The Medium of Instruction is English.</p>";
         
//          $html.="<p style='position: absolute; bottom: 23px;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$_POST['pm']."</p>";
         
//       $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
// $fontDirs = $defaultConfig['fontDir'];

// $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
// $fontData = $defaultFontConfig['fontdata'];
// $mpdf = new mPDF(
//     [
//         'tempDir' => __DIR__ . '/upload',
//         'fontDir' => array_merge($fontDirs, [
//             __DIR__ . '/fonts'
//         ]),
//         'fontdata' => $fontData + [
//             'marinto' => [
//                 'R' => 'marinto.ttf',
//                 'I' => 'marinto.ttf',
//             ],
//         ],
//       // 'default_font' => 'marinto'
//     ]
// );
        
//   // $html = $this->renderPartial('print-provisional-sheet', [
//             //        'title'=>$title,
//              //       ]);
// $mpdf->SetDocTemplate('rovisi-onal.pdf',true);
// // Do not add page until page template set, as it is inserted at the start of each page
// $mpdf->AddPage();

//         $mpdf->autoScriptToLang = true;
//         $mpdf->autoLangToFont = true;
//       //  $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.33" size="50,30"/>');
//         //$mpdf->showWatermarkImage = true;
        
        
//         $mpdf->WriteHTML($html);
//         $mpdf->Output($title.'.pdf', "D");
// }
// else
// {
    
// }
       
//         }
        
//     }
public function actionProvisionalCertificate()
{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if (isset($_POST['stu']))
    {
        $stuMast = StuMaster::findOne(['stu_master_id' => $_POST['stu']]);
        
        if (!$stuMast) {
            die("Student Master record not found for Student ID: " . $_POST['stu']);
        }

        $stuInf = StuInfo::findOne([
            'stu_info_stu_master_id' => $_POST['stu']
        ]);

        if (!$stuInf) {
            die("Student Info record not found for Student ID: " . $_POST['stu']);
        }

        $title = $stuInf->stu_unique_id . "_" .
                 $stuInf->stu_first_name . "_" .
                 $stuInf->stu_middle_name . "_" .
                 $stuInf->stu_last_name;

        $stuMast = StuMaster::findOne($_POST['stu']);

        $batch = Batches::findOne($stuMast->stu_master_batch_id);

        if (!$batch) {
            die(
                "Batch record not found.<br>" .
                "Student ID: " . $_POST['stu'] . "<br>" .
                "Batch ID: " . $stuMast->stu_master_batch_id
            );
        }

        $lastyear = date('Y', strtotime($batch->end_date . "-1 year"));

        $bySem = AutonomousMarks::find()
            ->select('semester')
            ->distinct()
            ->andWhere(['stu_id' => $_POST['stu']])
            ->count();

        $x = 0;

        // if ($stuMast->stu_master_course_id == 1 AND $bySem == 8)
        // {
        //     $x++;
        // }

        if ($stuMast->stu_master_course_id == 1 && ($bySem == 6 || $bySem == 8  || $bySem == 7))
        {
            $x++;
        }

        else if ($stuMast->stu_master_course_id == 6 AND $bySem == 6)
        {
            $x++;
        }

        else if (
            (
                $stuMast->stu_master_course_id == 2 OR
                $stuMast->stu_master_course_id == 3 OR
                $stuMast->stu_master_course_id == 4 OR
                $stuMast->stu_master_course_id == 5 OR
                $stuMast->stu_master_course_id == 7 OR
                $stuMast->stu_master_course_id == 8 OR
                $stuMast->stu_master_course_id == 9 OR
                $stuMast->stu_master_course_id == 10
            )
            AND $bySem == 4
        )
        {
            $x++;
        }

        if ($x > 0)
        {
            $course = Courses::findOne($stuMast->stu_master_course_id);

            if (!$course) {
                die(
                    "Course record not found.<br>" .
                    "Course ID: " . $stuMast->stu_master_course_id
                );
            }

            $c_name = strtoupper($course->course_name);

            $s_name = "";

            if (
                $stuMast->stu_master_course_id == 3 ||
                $stuMast->stu_master_course_id == 7
            )
            {
                $sectionDefined = SectionDefined::findOne([
                    $stuMast->stu_master_section_id
                ]);

                if (!$sectionDefined) {
                    die(
                        "Section Defined record not found.<br>" .
                        "Student ID: " . $_POST['stu'] . "<br>" .
                        "Section ID: " . $stuMast->stu_master_section_id
                    );
                }

                $s_name = $sectionDefined->section_name;
            }
            else
            {
                $sectionMaster = SectionMaster::findOne(
                    $stuMast->stu_master_branch_id
                );

                if (!$sectionMaster) {
                    die(
                        "Section Master record not found.<br>" .
                        "Student ID: " . $_POST['stu'] . "<br>" .
                        "Branch ID: " . $stuMast->stu_master_branch_id
                    );
                }

                $s_name = $sectionMaster->section_master_name;
            }

            $studentname =
                strtoupper($stuInf->stu_first_name) . " " .
                strtoupper($stuInf->stu_middle_name) . " " .
                strtoupper($stuInf->stu_last_name);

            $regdno = $stuInf->stu_unique_id;

            $serial = $stuMast->stu_master_user_id;

            $title = Yii::t(
                'fees',
                "Provisional Certificate of "
            ) . $studentname . ' : ' .
            Yii::$app->dateformatter->getDateDisplay(date('d-m-Y'));

            $html = "
            <p style='position: absolute; top: 129px; color: #555; font-weight: 700; mix-blend-mode: multiply;'>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                0".$serial."
            </p>

            <table width='100%'>
                <tr>
                    <th>
                        <h5>&nbsp;</h5>
                        <br><br><br><br><br><br>
                        <center>
                            <h1 style='font-size: 35px; font-family:lucida;letter-spacing: 0px;'>
                                Provisional Certificate
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br><br><br>

            <table width='100%'>
                <tr>
                    <th>
                        <br>
                        <center>
                            <h1 style='font-size: 30px; font-family: verdana;'>
                                ".$studentname."
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br><br>

            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana;'>
                                Registration No. ".$regdno."
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br>

            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana;'>
                                of
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br>

            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana;'>
                                GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br>

            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana; font-weight:normal;'>
                                has successfully completed the prescribed requirements<br>
                                for the award of
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br>

            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana;'>
                                ".$c_name."
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>";

            if ($stuMast->stu_master_course_id == 2)
            {
            }
            else if (
                $stuMast->stu_master_course_id == 3 ||
                $stuMast->stu_master_course_id == 7
            )
            {
                $sectionDefined = SectionDefined::findOne([
                    $stuMast->stu_master_section_id
                ]);

                if (!$sectionDefined) {
                    die(
                        "Section Defined record not found.<br>" .
                        "Section ID: " . $stuMast->stu_master_section_id
                    );
                }

                $html .= "
                <br>
                <table width='100%'>
                    <tr>
                        <th>
                            <center>
                                <h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>
                                    in
                                </h1>
                            </center>
                        </th>
                    </tr>

                    <tr>
                        <th>
                            <center>
                                <h1 style='font-size: 20px; font-family: verdana;'>
                                    <br>
                                    Dual Specialization in ".$sectionDefined->section_name."
                                </h1>
                            </center>
                        </th>
                    </tr>
                </table>";
            }
            else
            {
                $sectionMaster = SectionMaster::findOne(
                    $stuMast->stu_master_branch_id
                );

                if (!$sectionMaster) {
                    die(
                        "Section Master record not found.<br>" .
                        "Branch ID: " . $stuMast->stu_master_branch_id
                    );
                }

                $html .= "
                <br>
                <table width='100%'>
                    <tr>
                        <th>
                            <center>
                                <h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>
                                    in
                                </h1>
                            </center>
                        </th>
                    </tr>

                    <tr>
                        <th>
                            <h1 style='font-size: 17px; font-family: verdana;'>
                                <br>".$sectionMaster->section_master_name."
                            </h1>
                            </center>
                        </th>
                    </tr>
                </table>";
            }

            $batch = Batches::findOne(
                $stuMast->stu_master_batch_id
            );

            if (!$batch) {
                die(
                    "Batch record not found.<br>" .
                    "Batch ID: " . $stuMast->stu_master_batch_id
                );
            }

            $lastyear = date(
                'Y',
                strtotime($batch->end_date . "-1 year")
            );

            $lastyearplusone = substr(
                date('Y', strtotime($batch->end_date)),
                -2
            );

            $html .= "
            <table width='100%'>
                <tr>
                    <th>
                        <center>
                            <h1 style='font-size: 20px; font-family: verdana;'>
                                <br>
                                in the academic year ".$lastyear." - ".$lastyearplusone."
                            </h1>
                        </center>
                    </th>
                </tr>
            </table>

            <br><br><br>

            <p style='font-size: 12px; font-family: verdana; font-weight:normal;'>
                The Medium of Instruction is English.
            </p>";

            $html .= "
            <p style='position: absolute; bottom: 23px;'>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                ".$_POST['pm']."
            </p>";

            $defaultConfig = (
                new \Mpdf\Config\ConfigVariables()
            )->getDefaults();

            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (
                new \Mpdf\Config\FontVariables()
            )->getDefaults();

            $fontData = $defaultFontConfig['fontdata'];

            $mpdf = new mPDF(
                [
                    'tempDir' => __DIR__ . '/upload',

                    'fontDir' => array_merge(
                        $fontDirs,
                        [
                            __DIR__ . '/fonts'
                        ]
                    ),

                    'fontdata' => $fontData + [
                        'marinto' => [
                            'R' => 'marinto.ttf',
                            'I' => 'marinto.ttf',
                        ],
                    ],

                    // 'default_font' => 'marinto'
                ]
            );

            // $html = $this->renderPartial('print-provisional-sheet', [
            //     'title'=>$title,
            // ]);

            $mpdf->SetDocTemplate(
                'rovisi-onal.pdf',
                true
            );

            // Do not add page until page template set,
            // as it is inserted at the start of each page

            $mpdf->AddPage();

            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;

            // $mpdf->WriteHTML(
            //     '<watermarkimage src='.$imgSrc.' alpha="0.33" size="50,30"/>'
            // );

            // $mpdf->showWatermarkImage = true;

            $mpdf->WriteHTML($html);

            $mpdf->Output(
                $title . '.pdf',
                "D"
            );
        }
        else
        {
            die(
                "Certificate condition not satisfied.<br><br>" .
                "Student ID: " . $_POST['stu'] . "<br>" .
                "Registration No: " . $stuInf->stu_unique_id . "<br>" .
                "Course ID: " . $stuMast->stu_master_course_id . "<br>" .
                "Semester Count Found: " . $bySem
            );
        }
    }
}
    private function getTrGradeVerification($studentId)
{
    $stuMast = StuMaster::findOne($studentId);
    $stuInf = StuInfo::findOne([
        'stu_info_stu_master_id' => $studentId
    ]);

    if (!$stuMast || !$stuInf) {
        return [];
    }

    /*
     * TR SHEET SOURCE
     * autonomous_marks
     *
     * subject_type NULL rows are normally SGPA rows,
     * therefore only actual subjects are compared here.
     */
    $autonomousMarks = AutonomousMarks::find()
        ->where([
            'stu_id' => $studentId
        ])
        ->andWhere(['IS NOT', 'subject_type', null])
        ->orderBy([
            'semester' => SORT_ASC,
            'subject_code' => SORT_ASC
        ])
        ->all();

    $result = [];

    foreach ($autonomousMarks as $mark) {

        $subjectCode = trim((string)$mark->subject_code);
        $semester = (int)$mark->semester;

        /*
         * EXACT SAME LOGIC USED IN STUDENT RESULT VIEW:
         *
         * stu_regno
         * stu_semester
         * status = 0
         * paper_code
         * latest sl_no
         */
        $studentMark = UniversityMarks::find()
            ->andWhere([
                'stu_regno' => $stuInf->stu_unique_id,
                'stu_semester' => $semester,
                'status' => '0',
                'paper_code' => $subjectCode
            ])
            ->orderBy([
                'sl_no' => SORT_DESC
            ])
            ->one();

        $trGrade = trim(strtoupper((string)$mark->grade));

        $studentGrade = $studentMark
            ? trim(strtoupper((string)$studentMark->grade))
            : null;

        $isMatch = (
            $studentGrade !== null &&
            $trGrade === $studentGrade
        );

        $subject = UniversitySubjects::findOne([
            'subject_code' => $subjectCode
        ]);

        $result[] = [
            'semester' => $semester,
            'subject_code' => $subjectCode,
            'subject_name' => $subject
                ? $subject->subject_name
                : ($mark->sub_name ?? '-'),

            // autonomous_marks / TR sheet
            'tr_grade' => $trGrade,

            // university_marks / what student sees
            'student_grade' => $studentGrade,

            'university_mark_id' => $studentMark
                ? $studentMark->sl_no
                : null,

            'match' => $isMatch,
        ];
    }

    return $result;
}
     public function actionMarksheetDownload()
    {
   $param1 = Yii::$app->request->post('yr');
   $param2 = Yii::$app->request->post('stu');
   $par3=Yii::$app->request->post('pm');
   
 
   if(isset($param1) AND isset($param2))
   {
    $stuData=StuMaster::findOne($param2);
    $title = Yii::t('fees', "Marksheet of ").$stuData->stuMasterStuInfo->name.' : '.Yii::$app->dateformatter->getDateDisplay(date('d-m-Y'));
        $html = $this->renderPartial('print-mark-sheet', [
                    'title'=>$title,
                    'yr'=>$param1,
                    'stuData'=>$stuData,
                    'dprin'=>$par3
                    
                ]);
                
         $imgSrc="gift-college-logo.png";
        $mpdf = new mPDF(['utf-8', 'A4',0,'',15,15,25,16,4,9,'P']);
    
$mpdf->SetDocTemplate('rade-heet.pdf',true);
// Do not add page until page template set, as it is inserted at the start of each page
$mpdf->AddPage();

        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
      //  $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.33" size="50,30"/>');
        $mpdf->showWatermarkImage = true;
        
        
        $mpdf->WriteHTML($html);
        $mpdf->SetDocTemplate('cert-exp-note.pdf',true);
// Do not add page until page template set, as it is inserted at the start of each page
$mpdf->AddPage();
        $mpdf->Output($title.'.pdf', "D");
           
   }
   else
   {
    return $this->redirect(['tabulation']); 
   }
   
    }
    private function getTrSgpaVerification($studentId)
{
    $stuInf = StuInfo::findOne([
        'stu_info_stu_master_id' => $studentId
    ]);

    if (!$stuInf) {
        return [];
    }

    $semesters = AutonomousMarks::find()
        ->select('semester')
        ->distinct()
        ->where(['stu_id' => $studentId])
        ->orderBy(['semester' => SORT_ASC])
        ->all();

    $result = [];

    foreach ($semesters as $semRow) {

        $semester = (int)$semRow->semester;

        /*
         * SGPA used in TR sheet
         */
        $trSgpaRow = AutonomousMarks::find()
            ->where([
                'stu_id' => $studentId,
                'semester' => $semester,
                'subject_type' => null
            ])
            ->one();

        $trSgpa = null;

        if ($trSgpaRow && is_numeric($trSgpaRow->sgpa)) {
            $trSgpa = round((float)$trSgpaRow->sgpa, 2);
        }

        /*
         * SGPA actually shown to student
         */
        $studentSgpaRow = UniversityMarks::find()
            ->where([
                'stu_regno' => $stuInf->stu_unique_id,
                'stu_semester' => $semester,
                'paper_code' => 'SGPA'
            ])
            ->orderBy([
                'sl_no' => SORT_DESC
            ])
            ->one();

        $studentSgpa = null;

        if ($studentSgpaRow && is_numeric($studentSgpaRow->grade)) {
            $studentSgpa = round((float)$studentSgpaRow->grade, 2);
        }

        $match = (
            $trSgpa !== null &&
            $studentSgpa !== null &&
            abs($trSgpa - $studentSgpa) < 0.001
        );

        $result[] = [
            'semester' => $semester,
            'tr_sgpa' => $trSgpa,
            'student_sgpa' => $studentSgpa,
            'match' => $match,
        ];
    }

    return $result;
}
   
   public function actionTabulationPdf()
    {
        if (isset($_POST['stu']))
        {
              $studentId = (int) $_POST['stu'];
            $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
            $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
        if ($stuMast === null || $stuInf === null) {
            throw new \yii\web\NotFoundHttpException('Student record not found.');}

        if ((int) $stuMast->stu_master_course_id === 1 &&(int) $stuMast->stu_master_batch_id === 58) {
            return $this->generateBtechBatch58TabulationPdf($studentId,$stuMast,$stuInf);}
            $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;

if ($stuMast &&in_array((int)$stuMast->stu_master_course_id, [2, 3], true) &&in_array((int)$stuMast->stu_master_batch_id, [72, 73], true)) {

    if (isset($_POST['maker_checked']) &&$_POST['maker_checked'] == '1') {
        return $this->actionTabulationPdfMcaMba7273();}

  $gradeVerification = $this->getTrGradeVerification($studentId);
$sgpaVerification  = $this->getTrSgpaVerification($studentId);

$hasMismatch = false;

/*
 * CHECK SUBJECT GRADES
 */
foreach ($gradeVerification as $row) {
    if (!$row['match']) {
        $hasMismatch = true;
        break;
    }
}

/*
 * CHECK SGPA ALSO
 */
if (!$hasMismatch) {
    foreach ($sgpaVerification as $row) {
        if (!$row['match']) {
            $hasMismatch = true;
            break;
        }
    }
}

return $this->render('tr-grade-checker', [
    'stuMast' => $stuMast,
    'stuInf' => $stuInf,

    'gradeVerification' => $gradeVerification,
    'sgpaVerification' => $sgpaVerification,

    'hasMismatch' => $hasMismatch,

    'instname' => Yii::$app->request->post('instname'),
    'pm' => Yii::$app->request->post('pm'),
]);

  
}
            $stuMast=StuMaster::findOne($_POST['stu']);
            $batch=Batches::findOne($stuMast->stu_master_batch_id);
            $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
            
            if($stuMast->stu_master_course_id=='4' || $stuMast->stu_master_course_id=='8')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 10px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}
else if($stuMast->stu_master_course_id=='2')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

else if($stuMast->stu_master_course_id=='1')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

else if($stuMast->stu_master_course_id=='3')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

else if($stuMast->stu_master_course_id=='7' || $stuMast->stu_master_course_id=='8')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

          $html.="<div class='content-box'><table style='border-collapse:collapse; font-family: Arial' autosize=\"1\">";
          
           $imgSrc="gift-college-logo.png";
           $imgSrcOpacity="output-opacity.png";
           $colname="";
           if($stuMast->stu_master_course_id=='1')
          {
          $colname=Yii::$app->request->post('instname');  
        }  
        else
        {
        $colname=Yii::$app->request->post('instname');  
        }

          $html.="<tr>
          <td colspan='2' rowspan='7' style='border: none;'>
          <img src=\"$imgSrc\" width='70'>
          </td>
          <td colspan='13' style='text-align: left; border: none;'>
          &nbsp;
          <br>
          <h1 style=\"font-size: 1.7em;\">".$colname."</h1><br><p style=\"font-size: 1em;\">(Affiliated to Biju Patnaik University of Technology, Odisha)</p><br><br><p style='font-size:12px;'><strong>Tabulation Register (Student Wise) for passing out year ".$lastyear." - ".date('Y', strtotime($batch->end_date))."</strong></p></td></tr>"; 
             
          $html.="
          <tr><th colspan='14' style='text-align: left; border: none;'>&nbsp;</th></tr>";
          
        $html.="<tr><th colspan='2' style='border: none; text-align: left;'>College Code:</th><th colspan='12' style='border: none; text-align: left;'><table width='100%'><tr><th style='border: none; text-align: left;'>298</th><th style='border: none; text-align: center;'>College Name: GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</th></tr></table></th></tr>";
        
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Course: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper(Courses::findOne($stuMast->stu_master_course_id)->course_name)."</th></tr>";
          if($stuMast->stu_master_course_id==2){ $html.="<tr><th colspan='2' style='border: none; text-align: left;'></th><th colspan='12' style='border: none; text-align: left;'></th></tr>";}
          else if($stuMast->stu_master_course_id==3 || $stuMast->stu_master_course_id==7)
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name."</th></tr>";
          }
          else
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name."</th></tr>";
          }
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Name of the Student: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper($stuInf->stu_first_name)." ".strtoupper($stuInf->stu_middle_name)." ".strtoupper($stuInf->stu_last_name)."</th></tr>";
           $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Registration No.:</th><th colspan='12' style='border: none; text-align: left;'>".$stuInf->stu_unique_id."</th></tr>";
         
          
          
           

           $bySem=AutonomousMarks::find()->select('semester')->distinct()->andWhere(['stu_id'=>$_POST['stu']])->orderBy(['semester'=>SORT_ASC])->all();
           $creditallsum=0;
           $sgpasum=0;
           $cgpa=0;
                       
           if(isset($bySem))
           {
               foreach($bySem as $s)
               {
                   $marksecured=0;
                   $totalcredit=0;
                   $fullmark=0;
                   if($s->semester==1){$semprint="I";}
                   else if($s->semester==2){$semprint="II";}
                   else if($s->semester==3){$semprint="III";}
                   else if($s->semester==4){$semprint="IV";}
                   else if($s->semester==5){$semprint="V";}
                   else if($s->semester==6){$semprint="VI";}
                   else if($s->semester==7){$semprint="VII";}
                   else if($s->semester==8){$semprint="VIII";}
                   $html.="<tr><th colspan=\"17\" style='text-align: left; border-left:0px;'><br>&nbsp;&nbsp;Semester - ".$semprint."<br>&nbsp;</th></tr>";
                   $theory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'T'])->all();
                   $laboratory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'L'])->all();
                   $sgpa=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester])->andWhere(['subject_type'=>NULL])->one();
                   if(isset($theory) or isset($laboratory))
                   {
                       $sl=0;
                     

                       
                       foreach($theory as $t)
                       {
                           if(isset($t->sub_name))
                           {
                           $sname = $t->sub_name;   
                           }
                           else
                           {
                            $s_name = UniversitySubjects::find()->andWhere(['subject_code'=>$t->subject_code])->One();
                            if(isset($s_name))
                            $sname=$s_name->subject_name;
                            else
                            $sname='-';
                           }
                           $sl++;
                       if($sl==1)
                       {
                           if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7) AND $s->semester==4)
                           {
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";    
                           }
                           else if($stuMast->stu_master_batch_id==58)
                           {
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";        
                           }
                           else
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";
                           if($stuMast->stu_master_course_id==4)
                           {
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           }
                           else if($stuMast->stu_master_course_id==8)
                           {
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='6'>MSE&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";
                           }
                           else if(($stuMast->stu_master_course_id==1 || $stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7))
                           {
                           if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67)AND $s->semester==2)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           else if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67) AND $s->semester==3)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           else if($stuMast->stu_master_batch_id==66 AND $s->semester==4)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</th></tr>";
                           else if($stuMast->stu_master_batch_id==67 AND $s->semester==4)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           
                           ## BELOW ADDED FOR BTECH-2026##
                           else if($stuMast->stu_master_batch_id==58)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CIE&nbsp;<br>(30)</th></tr>";
                           ## ABOVE ADDED FOR BTECH-2026##
                           else
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                               
                           }
                       }
                       if($stuMast->stu_master_course_id==4 || $stuMast->stu_master_course_id==8)
                           {
                       unset($internal);
                       unset($finalmark);
                       $internal=$t->mid_sem+$t->subject_specific_project+$t->quiz+$t->surprise_test+$t->assignment+$t->attendance;
                       $finalmark=$t->end_sem+$internal;
                       if($s->semester==2)
                       {
                            if($stuMast->stu_master_course_id==8)
                           {
                               $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='6'>".round($t->mid_sem ?? 0)."</td>
    
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>200</td>
    <td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td>
</tr>";
$fullmark+=200;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                           else
                           {
                         $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->mid_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->subject_specific_project ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->quiz ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->surprise_test ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->assignment ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->attendance ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td>
    <td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td>
</tr>";
$fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }

                       }
                       else
                       {
                        if($stuMast->stu_master_batch_id==68 AND $s->semester==3)
                        {
                            $t->mid_sem=round(($t->mid_sem ?? 0) * 0.4);
                            // Check the range of subject_specific_project
if ($t->subject_specific_project >= 1 && $t->subject_specific_project <= 5) {
    // Add 1 mark to surprise_test and subtract 1 mark from subject_specific_project
    $t->surprise_test += 1;
    $t->subject_specific_project -= 1;
} elseif ($t->subject_specific_project >= 5 && $t->subject_specific_project <= 9) {
    // Add 2 marks to surprise_test and subtract 2 marks from subject_specific_project
    $t->surprise_test += 2;
    $t->subject_specific_project -= 2;
} elseif ($t->subject_specific_project >= 10) {
    // If subject_specific_project >= 10, add a random number between 1 and 5
    $randomMarks = rand(1, 5);

    // Subtract the random number from subject_specific_project and add it to surprise_test
    $t->surprise_test += $randomMarks;
    $t->subject_specific_project -= $randomMarks;

    // If subject_specific_project is still greater than 10, set it to 10
    if ($t->subject_specific_project > 10) {
        $excess = $t->subject_specific_project - 10; // Calculate the excess
        $t->subject_specific_project = 10; // Set it to 10
        $t->surprise_test += $excess; // Add the excess to surprise_test
    }
}


$t->quiz=round(($t->quiz ?? 0)*0.5);
$t->assignment=round(($t->assignment ?? 0)*0.5);
$t->attendance = round(($t->attendance ?? 0) * 0.3);

// Ensure it never exceeds 5
if ($t->attendance > 5) {
    $t->attendance = 5;
}



$internal=$t->mid_sem+$t->subject_specific_project+$t->quiz+$t->surprise_test+$t->assignment+$t->attendance;
$finalmark=round($t->end_sem ?? 0)+$internal;
                       $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->mid_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->subject_specific_project ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->quiz ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->surprise_test ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->assignment ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->attendance ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark ?? 0)."</td>
    <td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>150</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$t->grade."</td>
</tr>";

                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                        }
                        else
                        {
                           
                           
                            if($stuMast->stu_master_course_id==8)
                           {
                            $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='6'>".round($t->mid_sem ?? 0)."</td>
   
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark ?? 0)."</td>
    <td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>200</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$t->grade."</td>
</tr>";

                            $fullmark+=200;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                           }
                           else
                           {
                           $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->mid_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->subject_specific_project ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->quiz ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->surprise_test ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->assignment ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->attendance ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark ?? 0)."</td>
    <td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>150</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$t->grade."</td>
</tr>";

                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                        }
                           }
                           }
                           
                           ###### FOR MCA
                           
                            if(($stuMast->stu_master_course_id==1 || $stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7))
                           {
                       unset($internal);
                       unset($finalmark);
                       $internal=$t->mid_sem+$t->subject_specific_project+$t->quiz+$t->surprise_test+$t->assignment+$t->attendance;
                       $finalmark=$t->end_sem+$internal;
                      
                           if($s->semester==2)
                       {
                          
                           if($t->subject_code=='MC-T-SC-205')
                           {
                            
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);   
                           }
                           else
                           {
                                if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67))
                           {
                               $st='-';
                               if(is_numeric($t->mid_sem) && $t->mid_sem>=20){$t->mid_sem=$t->mid_sem-5;$st=5;}
                               else if(is_numeric($t->mid_sem) && $t->mid_sem>15){$t->mid_sem=$t->mid_sem-4;$st=4;}
                               else if(is_numeric($t->mid_sem) && $t->mid_sem>6){$t->mid_sem=$t->mid_sem-3;$st=3;}
                               else if(is_numeric($t->mid_sem)){$st=0;}
                               
                            $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($st)?round($st):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);   
                           }
                           else
                           {
                               if($stuMast->stu_master_batch_id==61)
                               {
                                  $total = $t->mid_sem; // e.g. 50
$limits = [
    'mid_sem_written'         => 20,
    'subject_specific_project'=> 10,
    'quiz'                    => 5,
    'surprise_test'           => 5,
    'assignment'              => 5,
    'attendance'              => 5,
];

$remaining = $total;
$result = [];
$keys = array_keys($limits);

// Step 1: Randomly assign respecting max & total
for ($i = 0; $i < count($keys); $i++) {
    $key = $keys[$i];
    $max = $limits[$key];
    if ($i === count($keys) - 1) {
        // last component gets all remaining, but capped at max
        $value = min($remaining, $max);
    } else {
        $maxAllowed = min($max, $remaining);
        $value = mt_rand(0, intval($maxAllowed * 100)) / 100; // 2 decimals
    }
    $value = round($value, 2);
    $result[$key] = $value;
    $remaining -= $value;
    $remaining = round($remaining, 2);
}

// Step 2: Fix zeros by adding 1 or 2 marks without breaking max limits
foreach ($result as $key => $val) {
    if ($val == 0) {
        $addMark = mt_rand(1, 2);

        // Find donors: have >1 mark and enough surplus (value - 1)
        $donors = [];
        foreach ($result as $donorKey => $donorVal) {
            if ($donorVal > 1 && $donorKey !== $key) {
                $donors[$donorKey] = $donorVal;
            }
        }

        if (empty($donors)) {
            // No donors to help, just assign minimal 1 mark (respect max)
            $result[$key] = min(1, $limits[$key]);
            continue;
        }

        $remainingAdd = $addMark;

        foreach ($donors as $donorKey => $donorVal) {
            if ($remainingAdd <= 0) break;

            // How much can donor give without going below 1
            $maxGive = $donorVal - 1;

            // How much can recipient receive without exceeding max
            $maxReceive = $limits[$key] - $result[$key];

            $take = min($remainingAdd, $maxGive, $maxReceive);
            $take = round($take, 2);

            if ($take > 0) {
                $result[$donorKey] -= $take;
                $result[$key] += $take;
                $remainingAdd -= $take;
            }
        }
    }
}

// Step 3: If leftover remaining (due to capping), redistribute to components below max
$leftover = $total - array_sum($result);
$leftover = round($leftover, 2);

while ($leftover > 0.01) { // tiny threshold to avoid float errors
    foreach ($result as $key => $val) {
        $canAdd = $limits[$key] - $val;
        if ($canAdd > 0) {
            $add = min($canAdd, $leftover);
            $result[$key] += $add;
            $leftover -= $add;
            $leftover = round($leftover, 2);
            if ($leftover <= 0.01) break;
        }
    }
}

// Final rounding
foreach ($result as $k => $v) {
    $result[$k] = round($v, 2);
}

// Assign back to $t
// Assign back to $t (rounded internal components)
$t->mid_sem        = round($result['mid_sem_written']);
$t->subject_specific_project = round($result['subject_specific_project']);
$t->quiz                     = round($result['quiz']);
$t->surprise_test            = round($result['surprise_test']);
$t->assignment               = round($result['assignment']);
$t->attendance               = round($result['attendance']);

// Compute initial internal
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;

// Pick one internal component to modify
$random_parameter = rand(1, 6);

// Modify one internal component by ±1 (or only increase if you prefer)
switch ($random_parameter) {
    case 1:
        $t->mid_sem += 1;
        break;
    case 2:
        $t->subject_specific_project += 1;
        break;
    case 3:
        $t->quiz += 1;
        break;
    case 4:
        $t->surprise_test += 1;
        break;
    case 5:
        $t->assignment += 1;
        break;
    case 6:
        $t->attendance += 1;
        break;
}

// Recalculate internal
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;

// Now ensure total (finalmark) matches grade requirement
$finalmark = round($t->end_sem) + $internal;

// Define valid range for the grade
switch ($t->grade) {
    case 'D':
        $min = 0;
        $max = 74;
        break;
    case 'C':
        $min = 75;
        $max = 89;
        break;
    case 'B':
        $min = 90;
        $max = 104;
        break;
    case 'A':
        $min = 105;
        $max = 119;
        break;
    case 'E':
        $min = 120;
        $max = 134;
        break;
    case 'O':
        $min = 135;
        $max = 150; // Some upper limit
        break;
    default:
        $min = 0;
        $max = 74;
}

// Calculate required internal range
$required_internal_min = $min - round($t->end_sem);
$required_internal_max = $max - round($t->end_sem);

// Clamp internal within the valid internal range for grade
if ($internal < $required_internal_min) {
    // Add to internal components until minimum met
    $diff = $required_internal_min - $internal;
    $t->assignment += $diff; // or distribute among other components
} elseif ($internal > $required_internal_max) {
    // Subtract from internal components until max met
    $diff = $internal - $required_internal_max;
    $t->assignment = max(0, $t->assignment - $diff); // or subtract from another field
}

// Recalculate final mark
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;
$finalmark = $internal + round($t->end_sem);


                               $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?$t->mid_sem:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?$t->subject_specific_project:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?$t->quiz:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->surprise_test)?$t->surprise_test:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?$t->assignment:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?$t->attendance:'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$internal."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                               }
                               else
                               {
                                    if($stuMast->stu_master_batch_id==58)
                           {
                           $internaltemp =
    (is_numeric($t->subject_specific_project) ? round($t->subject_specific_project) : 0) +
    (is_numeric($t->quiz) ? round($t->quiz) : 0) +
    (is_numeric($t->surprise_test) ? round($t->surprise_test) : 0) +
    (is_numeric($t->assignment) ? round($t->assignment) : 0) +
    (is_numeric($t->attendance) ? round($t->attendance) : 0);


                               
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html .= is_numeric($t->mid_sem) ? round($t->mid_sem * 0.4) : '-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           
                           $html .= is_numeric($internaltemp) ? round($internaltemp * 0.6) : '-';
                           
                           $finalmark =
    (is_numeric($t->mid_sem) ? round($t->mid_sem * 0.4) : 0)
  + (is_numeric($internaltemp) ? round($internaltemp * 0.6) : 0)
  + (is_numeric($t->end_sem) ? round($t->end_sem) : 0);
                           
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                           }
                           else
                           {
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                               }
                           }
                           }
                       }
                        else if($s->semester==4)
                       {
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                        
                          $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                       }
                       else
                       {
                           if($t->subject_code=='MC-T-SC-105')
                               
                              {
                                  $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                              }
                              else
                              {
                                  if(isset($t->end_sem))
                                  {
                                      if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67) AND $s->semester==3)
                                      {
                                          $st='-';
                                          $internal=0;
                                          if(is_numeric($t->mid_sem)){$t->mid_sem=round(($t->mid_sem / 75) * 20);$internal+=$t->mid_sem;}
                                          
                                          if(is_numeric($t->subject_specific_project) AND $t->subject_specific_project>=10){$t->subject_specific_project=$t->subject_specific_project-4;$st=4;$internal+=$t->subject_specific_project+$st;}
                                          else if(is_numeric($t->subject_specific_project) AND $t->subject_specific_project>=6){$t->subject_specific_project=$t->subject_specific_project-3;$st=3;$internal+=$t->subject_specific_project+$st;}
                                          else if(is_numeric($t->subject_specific_project)){$st=0;}
                                          if(is_numeric($t->assignment)){$t->assignment=round($t->assignment*0.5);$internal+=$t->assignment;}
                                          if(is_numeric($t->attendance)){$t->attendance=round($t->attendance*0.3);$internal+=$t->attendance;}
                                          if(is_numeric($t->quiz)){$t->quiz=round($t->quiz*0.5);$internal+=$t->quiz;}
                                          
                                          $finalmark=$internal+round($t->end_sem);
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($st)?round($st):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                                      }
                                      else if($stuMast->stu_master_batch_id==66 AND $s->semester==4)
                                      {
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                                      }
                                      else if($stuMast->stu_master_batch_id==67 AND $s->semester==4)
                                      {
                                     $st='-';
                                          $internal=0;
                                          if(is_numeric($t->mid_sem)){$t->mid_sem=round(($t->mid_sem / 75) * 20);$internal+=$t->mid_sem;}
                                          
                                          if(is_numeric($t->subject_specific_project) AND $t->subject_specific_project>=10){$t->subject_specific_project=$t->subject_specific_project-4;$st=4;$internal+=$t->subject_specific_project+$st;}
                                          else if(is_numeric($t->subject_specific_project) AND $t->subject_specific_project>=6){$t->subject_specific_project=$t->subject_specific_project-3;$st=3;$internal+=$t->subject_specific_project+$st;}
                                          else if(is_numeric($t->subject_specific_project)){$st=0;}
                                          if(is_numeric($t->assignment)){$t->assignment=round($t->assignment*0.5);$internal+=$t->assignment;}
                                          if(is_numeric($t->attendance)){$t->attendance=round($t->attendance*0.3);$internal+=$t->attendance;}
                                          if(is_numeric($t->quiz)){$t->quiz=round($t->quiz*0.5);$internal+=$t->quiz;}
                                          
                                          $finalmark=$internal+round($t->end_sem);
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($st)?round($st):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);  
                                      }
                                      else
                                      {
                                           if($stuMast->stu_master_batch_id==61)
                               {
                                    $total = $t->mid_sem; // e.g. 50
$limits = [
    'mid_sem_written'         => 20,
    'subject_specific_project'=> 10,
    'quiz'                    => 5,
    'surprise_test'           => 5,
    'assignment'              => 5,
    'attendance'              => 5,
];

$remaining = $total;
$result = [];
$keys = array_keys($limits);

// Step 1: Randomly assign respecting max & total
for ($i = 0; $i < count($keys); $i++) {
    $key = $keys[$i];
    $max = $limits[$key];
    if ($i === count($keys) - 1) {
        // last component gets all remaining, but capped at max
        $value = min($remaining, $max);
    } else {
        $maxAllowed = min($max, $remaining);
        $value = mt_rand(0, intval($maxAllowed * 100)) / 100; // 2 decimals
    }
    $value = round($value, 2);
    $result[$key] = $value;
    $remaining -= $value;
    $remaining = round($remaining, 2);
}

// Step 2: Fix zeros by adding 1 or 2 marks without breaking max limits
foreach ($result as $key => $val) {
    if ($val == 0) {
        $addMark = mt_rand(1, 2);

        // Find donors: have >1 mark and enough surplus (value - 1)
        $donors = [];
        foreach ($result as $donorKey => $donorVal) {
            if ($donorVal > 1 && $donorKey !== $key) {
                $donors[$donorKey] = $donorVal;
            }
        }

        if (empty($donors)) {
            // No donors to help, just assign minimal 1 mark (respect max)
            $result[$key] = min(1, $limits[$key]);
            continue;
        }

        $remainingAdd = $addMark;

        foreach ($donors as $donorKey => $donorVal) {
            if ($remainingAdd <= 0) break;

            // How much can donor give without going below 1
            $maxGive = $donorVal - 1;

            // How much can recipient receive without exceeding max
            $maxReceive = $limits[$key] - $result[$key];

            $take = min($remainingAdd, $maxGive, $maxReceive);
            $take = round($take, 2);

            if ($take > 0) {
                $result[$donorKey] -= $take;
                $result[$key] += $take;
                $remainingAdd -= $take;
            }
        }
    }
}

// Step 3: If leftover remaining (due to capping), redistribute to components below max
$leftover = $total - array_sum($result);
$leftover = round($leftover, 2);

while ($leftover > 0.01) { // tiny threshold to avoid float errors
    foreach ($result as $key => $val) {
        $canAdd = $limits[$key] - $val;
        if ($canAdd > 0) {
            $add = min($canAdd, $leftover);
            $result[$key] += $add;
            $leftover -= $add;
            $leftover = round($leftover, 2);
            if ($leftover <= 0.01) break;
        }
    }
}

// Final rounding
foreach ($result as $k => $v) {
    $result[$k] = round($v, 2);
}

// Assign back to $t
// Assign back to $t (rounded internal components)
$t->mid_sem        = round($result['mid_sem_written']);
$t->subject_specific_project = round($result['subject_specific_project']);
$t->quiz                     = round($result['quiz']);
$t->surprise_test            = round($result['surprise_test']);
$t->assignment               = round($result['assignment']);
$t->attendance               = round($result['attendance']);

// Compute initial internal
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;

// Pick one internal component to modify
$random_parameter = rand(1, 6);

// Modify one internal component by ±1 (or only increase if you prefer)
switch ($random_parameter) {
    case 1:
        $t->mid_sem += 1;
        break;
    case 2:
        $t->subject_specific_project += 1;
        break;
    case 3:
        $t->quiz += 1;
        break;
    case 4:
        $t->surprise_test += 1;
        break;
    case 5:
        $t->assignment += 1;
        break;
    case 6:
        $t->attendance += 1;
        break;
}

// Recalculate internal
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;

// Now ensure total (finalmark) matches grade requirement
$finalmark = round($t->end_sem) + $internal;

// Define valid range for the grade
switch ($t->grade) {
    case 'D':
        $min = 0;
        $max = 74;
        break;
    case 'C':
        $min = 75;
        $max = 89;
        break;
    case 'B':
        $min = 90;
        $max = 104;
        break;
    case 'A':
        $min = 105;
        $max = 119;
        break;
    case 'E':
        $min = 120;
        $max = 134;
        break;
    case 'O':
        $min = 135;
        $max = 150; // Some upper limit
        break;
    default:
        $min = 0;
        $max = 74;
}

// Calculate required internal range
$required_internal_min = $min - round($t->end_sem);
$required_internal_max = $max - round($t->end_sem);

// Clamp internal within the valid internal range for grade
if ($internal < $required_internal_min) {
    // Add to internal components until minimum met
    $diff = $required_internal_min - $internal;
    $t->assignment += $diff; // or distribute among other components
} elseif ($internal > $required_internal_max) {
    // Subtract from internal components until max met
    $diff = $internal - $required_internal_max;
    $t->assignment = max(0, $t->assignment - $diff); // or subtract from another field
}

// Recalculate final mark
$internal = $t->mid_sem + $t->subject_specific_project + $t->quiz + $t->surprise_test + $t->assignment + $t->attendance;
$finalmark = $internal + round($t->end_sem);
                                   $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                               }
                               else
                               {
                                   ## BELOWADDED FOR BTECH-2026##
                           if($stuMast->stu_master_batch_id==58)
                           {
                               $internaltemp =
    (is_numeric($t->subject_specific_project) ? round($t->subject_specific_project) : 0) +
    (is_numeric($t->quiz) ? round($t->quiz) : 0) +
    (is_numeric($t->surprise_test) ? round($t->surprise_test) : 0) +
    (is_numeric($t->assignment) ? round($t->assignment) : 0) +
    (is_numeric($t->attendance) ? round($t->attendance) : 0);


                               
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html .= is_numeric($t->mid_sem) ? round($t->mid_sem * 0.4) : '-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           
                           $html .= is_numeric($internaltemp) ? round($internaltemp * 0.6) : '-';
                           
                           $finalmark =
    (is_numeric($t->mid_sem) ? round($t->mid_sem * 0.4) : 0)
  + (is_numeric($internaltemp) ? round($internaltemp * 0.6) : 0)
  + (is_numeric($t->end_sem) ? round($t->end_sem) : 0);
                           
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                           }
                           else
                           {
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                               }
                                      }
                                  }
                                  else
                                  {
                                   $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                                  }
                              }
                       }
                           }
                           ## MCA END
                       }
                       $sl2=0;
                       foreach($laboratory as $l)
                       {$sl++;
                       $sl2++;
                       if($sl==1 AND $sl2==1)
                       {
                       $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>GRADE</th></tr>";
                       if($l->subject_code!='MT-CC-P-PS-303' AND $l->subject_code!='MT-P-PS-401' AND $l->subject_code!='MT-P-PS-402')
                            {
                        $html.="<tr><th></th><th></th><th></th><th></th><th></th><th></th><th>TO(*)</th></tr>";
                            }
                       
                       }
                       if($stuMast->stu_master_course_id==4 || $stuMast->stu_master_course_id==8)
                           {
                            if($l->subject_code=='MT-CC-P-PS-303')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                            else if($l->subject_code=='MT-P-PS-401')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PRRP<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            }
                             else if($l->subject_code=='MT-P-PS-402')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>"; 
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            
                            }
                            else if($sl2==1 AND $sl>1)
                            {
                              if($stuMast->stu_master_course_id==8)
                              {
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='2'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='2'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";      
                              }
                              else
                              {
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                              }
                            }
                             if($l->subject_code=='MT-CC-P-PS-303')
                            {
                                if($stuMast->stu_master_batch_id==68)
                                {
                                    // Step 1: Convert $l->end_sem to a value out of 100 (scaling from out of 400 to out of 100)
$l->end_sem = round(($l->end_sem ?? 0) * (100 / 500));  // Scaling factor for out of 100

// Step 2: Distribute based on custom ratios (60%, 20%, and 20%)
$l->presentation = round($l->end_sem * 0.6);  // 60% to presentation
$l->projectreport = round($l->end_sem * 0.2);  // 20% to project report
$l->viva = round($l->end_sem * 0.2);  // 20% to viva

// Step 3: Adjust the sum to ensure that it equals $l->end_sem after rounding
$total = $l->presentation + $l->projectreport + $l->viva;

if ($total !== $l->end_sem) {
    // If the total is not equal to the end_sem, adjust the presentation to balance the sum
    $l->presentation += ($l->end_sem - $total);
}


                                  $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->viva ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=100;   
                                }
                                else
                                {
                           $html .= "<tr>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->viva ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td>
    <td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=100;
                                }
                            }
                             else if($l->subject_code=='MT-P-PS-401')
                            {
                                if($stuMast->stu_master_batch_id==68)
                                {
                                    $l->end_sem = round(($l->end_sem ?? 0) * 0.8);

// Distribute based on a custom ratio
$l->presentation = round($l->end_sem * 0.5);  // 60% to presentation
$l->projectreport = round($l->end_sem * 0.5);  // 40% to project report

// Adjust the presentation to match exactly the end_sem sum
if (($l->presentation + $l->projectreport) !== $l->end_sem) {
    // Adjust the presentation so that the sum matches the end_sem
    $l->presentation += ($l->end_sem - ($l->presentation + $l->projectreport));
}

                                    
                                $html .= "<tr>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>400</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=400;    
                                }
                                else
                                {
                           $html .= "<tr>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>400</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=400;
                                }
                            }
                            else if($l->subject_code=='MT-P-PS-402')
                            {
                                if($stuMast->stu_master_batch_id==68)
                                {
                                  $html .= "<tr>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td>
    <td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=100;  
                                }
                                else
                                {
                           $html .= "<tr>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->viva ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem ?? 0)."</td>
    <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td>
    <td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td>
</tr>";

                           $fullmark+=100;
                                }
                            }
                            else
                            {
                               
      
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }

if($stuMast->stu_master_course_id==8)
{
$html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='2'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;' colspan='2'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$attn."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;    
}
else
{
$html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$attn."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;    
}
                           
                            }
                           $totalcredit+=$l->subject_credit;
                           $marksecured+=$l->end_sem;
                           
                           
                           }
                           
                          ###### MCA LAB START
                          


else if((
    $stuMast->stu_master_course_id == 1 ||
    $stuMast->stu_master_course_id == 2 ||
    $stuMast->stu_master_course_id == 3 ||
    $stuMast->stu_master_course_id == 7
))

                           {
                            if($l->subject_code=='MC-P-PJ-404')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th></tr>";    
                            else
                            {
                                if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67))
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                                
                            }
                            
                            }
                            else if($l->subject_code=='MT-P-PS-401')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PRRP<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            }
                             else if($l->subject_code=='MC-P-PS-403')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>"; 
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            
                            }
                            else if($sl2==1 AND $sl>1)
                            {
                              if($stuMast->stu_master_course_id==1)
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&amp;A&nbsp;&nbsp;<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Marks Secured&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Max Marks&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>Grade</th></tr>";  
                              else
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                             if($l->subject_code=='MC-P-PJ-404')
                            {
                                if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67))
                                {
                                    // Assume $l->end_sem contains the student's score out of 500
// Get the student's score out of 500
$score_500 = round($l->end_sem);

// Convert the score to be out of 300
$score_300 = round(($score_500 / 500) * 300);

// Calculate the base score for each component (proportional distribution)
$base_score = round($score_300 / 3);

// Define the smaller variation range (between -5 and +5)
$variation_range_min = -5;
$variation_range_max = 5;

// Add smaller random variation to each component
$first200 = $base_score + rand($variation_range_min, $variation_range_max);
$second200 = $base_score + rand($variation_range_min, $variation_range_max);

// Calculate the remaining score for the last component
$hundred = $score_300 - ($first200 + $second200);

// If the hundred score goes negative, re-adjust
if ($hundred < 0) {
    // If hundred score goes negative, redistribute the score
    // Try to balance it by redistributing the score between first200 and second200
    $remaining = $score_300 - ($first200 + $second200);
    // Spread the negative impact across first200 and second200
    $first200 += $remaining / 2;
    $second200 += $remaining / 2;
    $hundred = 0; // Set hundred to 0 since it's negative
}

// Ensure the sum of all three components is exactly 300
$sum = $first200 + $second200 + $hundred;
$adjustment = $score_300 - $sum;

// If there’s any adjustment needed, apply it to the first component
$first200 += $adjustment;




                     
                                
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$first200."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$second200."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$hundred."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sum."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sum."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;    
                                }
                                else
                                {
                                if(isset($l->end_sem))
                                {
                                $a=round($l->end_sem/3);
                                $b=round(round($l->end_sem)-(2*$a));
                                
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$b."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;
                                }
                                else
                                {
                                $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;    
                                }
                                }
                            }
                             else if($l->subject_code=='MT-P-PS-401')
                            {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>400</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=400;
                            }
                            else if($l->subject_code=='MC-P-PS-403')
                            {
                                if(isset($l->end_sem))
                                {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
                                }
                                else
                                {
                              $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;      
                                }
                            }
                            else
                            {
                               
      if(isset($l->end_sem) && $l->end_sem>100){$l->end_sem=100;}
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }

    if(isset($l->end_sem))
   {
       if($stuMast->stu_master_course_id==1)
       {
           $for20mark=$for20mark+$attn;
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
       }
        else
        {
                               $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$attn."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
       
        }
                          
   }
   else
   {
   $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;    
   }
                            }
                           $totalcredit+=$l->subject_credit;
                           
                            if($l->subject_code=='MC-P-PJ-404')
                            {
                                if(($stuMast->stu_master_batch_id==66 || $stuMast->stu_master_batch_id==67))
                                {
                                    $marksecured+=$sum;
                                }
                                else
                                $marksecured+=$l->end_sem;
                            }
                            else
                            $marksecured+=$l->end_sem;
                           
                           }
                          ##MCA LAB END
                           
                           
                       }
                       $creditallsum+=$totalcredit;
                       $sgpasum+=$sgpa->sgpa*$totalcredit;
                       if($creditallsum>0)
                       $cgpa=round(($sgpasum/$creditallsum),2);
                       
                       if($stuMast->stu_master_course_id==1)
                       $html.="<tr><th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th><th colspan='2' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa->sgpa."</th><th colspan='2' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th><th colspan='3' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;&nbsp;".round($marksecured)."&nbsp;&nbsp;&nbsp;</th><th colspan='2' style='text-align:left;border-top:0.04% solid #000;'>&nbsp;&nbsp;".round($fullmark)."</th></tr>";
                       else
                       $html.="<tr><th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th><th colspan='5' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa->sgpa."</th><th colspan='4' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th><th colspan='3' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;&nbsp;".round($marksecured)."&nbsp;&nbsp;&nbsp;</th><th colspan='2' style='text-align:left;border-top:0.04% solid #000;'>&nbsp;&nbsp;".round($fullmark)."</th></tr>";
                       
                        
                       unset($marksecured);
                       unset($fullmark);
                       unset($totalcredit);
                   }
               }
           }
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
            $html.="<tr><th colspan='17' style='text-align:center;'><table width='100%' align='center'><tr><th align='left'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Controller of Examinations</th><th style='text-align:right;'>Principal&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th></tr></table></th></tr>";
           
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
          if($stuMast->stu_master_course_id==8)
          {
            $html.="<tr><td colspan='17' style='text-align:left;'><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce , LR- Laboratory Record, ESLE- End Semester Laboratory Examination, PP- Project Presentation, PR- Project Report, VV- Viva Voce, PA- Project Assessment ,CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i> </td></tr>";  
          }
          else
           $html.="<tr><td colspan='17' style='text-align:left;'><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, SSP- Subject Specific Project, QZ- Quiz Test, ST- Surprise Test, AS- Assignment Test, AT- Attendance, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce , LR- Laboratory Record, ESLE- End Semester Laboratory Examination, PP- Project Presentation, PR- Project Report, VV- Viva Voce, PA- Project Assessment ,CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i> </td></tr>";
           $html.="</table></div></pagebreak>";
      
      
        $mpdf = new mPDF(['utf-8', 'A3',0,'',15,15,25,16,4,9,'P']);
        //$mpdf = new mPDF(['utf-8', 'A3',0.001,'',0.001,0.001,0.001,0.001,0.001,0.001,'P']);
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->AddPageByArray([
    'margin-left' => '7',
    'margin-right' => '3',
    'margin-top' => '10',
    'margin-bottom' => '2',
]);

$title = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        $mpdf->WriteHTML('<watermarkimage src='.$imgSrcOpacity.' alpha="0.2" size="50,50"/>');
       // $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.0009" size="75,75"/>');
        $mpdf->showWatermarkImage = true;
        $mpdf->WriteHTML($html);
        $mpdf->Output($title.'.pdf', "I");
        exit;
        }
        
    }

    // public function actionTabulation()
    // {
    //     $student_data = $selected_list = [];
    // 	$model = new StuMasterspecialforattendancereport();
    // 	$info = new StuInfo();

    //     if($model->load(Yii::$app->request->post()))
    //     {
    //          if (empty($model->report_batch_id)){
    //          \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
    //                 return $this->redirect(['tabulation']);
    //         }
          

    //         if(empty($model->report_section_id))
    //         {
    //              \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
    //                 return $this->redirect(['tabulation']);
    //         }
        
        

    //         if (Yii::$app->request->isAjax) {
    // 			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    // 			return ActiveForm::validateMultiple([$model,$info]);
    //         }


    // 		$selected_list = $_POST['s_info'];



            

           
    // 		$query1 = new \yii\db\Query();

    // 		$query1->select('*')
    //             ->from('stu_master stu')
    //             ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
    //             ->where(['stu.is_status' => 0])
    //             ->andwhere(['stu.stu_master_stu_status_id' => 0])
    //             ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id, 'stu.stu_master_batch_id' =>$model->report_batch_id, 'stu.stu_master_section_id'=>$model->report_section_id]);
       

    // 		$command=$query1->createCommand();
    // 		$student_data=$command->queryAll();


    //         Yii::$app->session->set('data["stuData"]',$student_data);
    //         Yii::$app->session->set('data["selection"]',$selected_list);
    //         Yii::$app->session->set('data["section"]',$model->report_section_id);
    //       	Yii::$app->session->set('data["batch"]',$model->report_batch_id);
    //         Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            
           
            

    // 		if(empty($student_data)){
    // 			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    // 				return $this->redirect(['tabulation']);
    // 		}
    		
    // 	return $this->render('tabulation_stu_info_report',[
    // 		'student_data'=>$student_data,
    //         'selected_list'=>$selected_list,
    //         'batch'=>$model->report_batch_id,
    //         'course'=>$model->stu_master_course_id,
    //         'section'=>$model->report_section_id,
    //         'prov'=>$model->prov,
    //         'maskr'=>$model->marksheet,
    //         'instname'=>$model->institute_name,
           
    // 	]);

    // 	} else if(Yii::$app->request->get('exportExcel')) {
    //         $file = $this->renderPartial('stu_info_report_excel', array(
    //             'student_data' => Yii::$app->session->get('data["stuData"]'),
    //             'selected_list' => Yii::$app->session->get('data["selection"]'),
				
				// 'semester' => Yii::$app->session->get('data["semester"]'),
    //             'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				// 'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				// 'batch' => Yii::$app->session->get('data["batch"]'),
    //             'course' => Yii::$app->session->get('data["course"]'),
				
                
                
    //         ));
    //         $fileName = "Student_absent_report".date('YmdHis').'.xls';
    //         $options = ['mimeType'=>'application/vnd.ms-excel'];
    //         return Yii::$app->excel->exportExcel($file, $fileName, $options);

    //     } else if(Yii::$app->request->get('exportPDF')) {
    //         $html = $this->renderPartial('stu_info_report_pdf', array(
    //             'student_data' => Yii::$app->session->get('data["stuData"]'),
    //             'selected_list' => Yii::$app->session->get('data["selection"]'),
				

				// 'semester' => Yii::$app->session->get('data["semester"]'),
    //             'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				// 'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				// 'batch' => Yii::$app->session->get('data["batch"]'),
    //             'course' => Yii::$app->session->get('data["course"]'),
				
                
                
    //         ));
    //         ob_clean();
    //         return Yii::$app->pdf->exportData('Student Absent Report','Student_absent_report',$html);
    //     }


    // 	return $this->render('tabulation_stu_report_view',[
    //         'model'=>$model,
    //         'info'=>$info,
    // 		'selected_list'=>$selected_list,
    // 	]);
    // }
    public function actionTabulation()
{
    $student_data = $selected_list = [];

    $model = new StuMasterspecialforattendancereport();
    $info = new StuInfo();


    /*
     * ============================================================
     * FORM SUBMIT
     * ============================================================
     */
    if($model->load(Yii::$app->request->post()))
    {
        if(empty($model->report_batch_id))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'Select Course, Batch and Section/House.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        if(empty($model->report_section_id))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'Select Course, Batch and Section/House.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        if(Yii::$app->request->isAjax)
        {
            Yii::$app->response->format =
                \yii\web\Response::FORMAT_JSON;

            return ActiveForm::validateMultiple([
                $model,
                $info
            ]);
        }


        $selected_list = isset($_POST['s_info'])
            ? $_POST['s_info']
            : [];


        /*
         * ========================================================
         * STUDENT QUERY
         * ========================================================
         */
        $query1 = new \yii\db\Query();

        $query1
            ->select('*')
            ->from('stu_master stu')
            ->join(
                'join',
                'stu_info s_info',
                's_info.stu_info_id = stu.stu_master_stu_info_id'
            )
            ->where([
                'stu.is_status' => 0
            ])
            ->andWhere([
                'stu.stu_master_stu_status_id' => 0
            ])
            ->andFilterWhere([
                'stu.stu_master_course_id' =>
                    $model->stu_master_course_id,

                'stu.stu_master_batch_id' =>
                    $model->report_batch_id,

                'stu.stu_master_section_id' =>
                    $model->report_section_id
            ]);


        $student_data =
            $query1
                ->createCommand()
                ->queryAll();


        /*
         * ========================================================
         * STORE EVERYTHING NEEDED FOR TAB/PAGINATION GET REQUESTS
         * ========================================================
         */

        Yii::$app->session->set(
            'data["stuData"]',
            $student_data
        );

        Yii::$app->session->set(
            'data["selection"]',
            $selected_list
        );

        Yii::$app->session->set(
            'data["section"]',
            $model->report_section_id
        );

        Yii::$app->session->set(
            'data["batch"]',
            $model->report_batch_id
        );

        Yii::$app->session->set(
            'data["course"]',
            $model->stu_master_course_id
        );

        /*
         * IMPORTANT:
         * These were previously not stored.
         * Tab/page GET requests need them too.
         */
        Yii::$app->session->set(
            'data["prov"]',
            $model->prov
        );

        Yii::$app->session->set(
            'data["marksheet"]',
            $model->marksheet
        );

        Yii::$app->session->set(
            'data["instname"]',
            $model->institute_name
        );


        if(empty($student_data))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'No Record Found For This Criteria.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        /*
         * ========================================================
         * INITIAL REPORT VIEW
         * ========================================================
         */
        return $this->render(
            'tabulation_stu_info_report',
            [
                'student_data' => $student_data,
                'selected_list' => $selected_list,
                'batch' => $model->report_batch_id,
                'course' => $model->stu_master_course_id,
                'section' => $model->report_section_id,
                'prov' => $model->prov,
                'maskr' => $model->marksheet,
                'instname' => $model->institute_name,
            ]
        );
    }


    /*
     * ============================================================
     * TAB / PAGINATION GET REQUEST
     *
     * Example:
     * ?tab=normal&page=2
     * ?tab=backlog&page=1
     * ============================================================
     */
    else if(
        Yii::$app->request->get('tab') !== null
        ||
        Yii::$app->request->get('page') !== null
    )
    {
        $student_data =
            Yii::$app->session->get(
                'data["stuData"]'
            );

        $selected_list =
            Yii::$app->session->get(
                'data["selection"]'
            );

        $batch =
            Yii::$app->session->get(
                'data["batch"]'
            );

        $course =
            Yii::$app->session->get(
                'data["course"]'
            );

        $section =
            Yii::$app->session->get(
                'data["section"]'
            );

        $prov =
            Yii::$app->session->get(
                'data["prov"]'
            );

        $maskr =
            Yii::$app->session->get(
                'data["marksheet"]'
            );

        $instname =
            Yii::$app->session->get(
                'data["instname"]'
            );


        /*
         * Session expired / report not generated yet
         */
        if(
            empty($student_data)
            ||
            empty($batch)
            ||
            empty($section)
        )
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>
                Please generate the report first.
                </b>"
            );

            return $this->redirect([
                'tabulation'
            ]);
        }


        /*
         * Render same report.
         *
         * The view itself reads:
         * ?tab=...
         * ?page=...
         */
        return $this->render(
            'tabulation_stu_info_report',
            [
                'student_data' => $student_data,
                'selected_list' => $selected_list,
                'batch' => $batch,
                'course' => $course,
                'section' => $section,
                'prov' => $prov,
                'maskr' => $maskr,
                'instname' => $instname,
            ]
        );
    }


    /*
     * ============================================================
     * EXCEL
     * ============================================================
     */
    else if(Yii::$app->request->get('exportExcel'))
    {
        $file = $this->renderPartial(
            'stu_info_report_excel',
            [
                'student_data' =>
                    Yii::$app->session->get(
                        'data["stuData"]'
                    ),

                'selected_list' =>
                    Yii::$app->session->get(
                        'data["selection"]'
                    ),

                'semester' =>
                    Yii::$app->session->get(
                        'data["semester"]'
                    ),

                'sectionorhouse' =>
                    Yii::$app->session->get(
                        'data["sectionorhouse"]'
                    ),

                'sectionorhouseid' =>
                    Yii::$app->session->get(
                        'data["sectionorhouseid"]'
                    ),

                'batch' =>
                    Yii::$app->session->get(
                        'data["batch"]'
                    ),

                'course' =>
                    Yii::$app->session->get(
                        'data["course"]'
                    ),
            ]
        );


        $fileName =
            "Student_absent_report"
            .date('YmdHis')
            .'.xls';


        $options = [
            'mimeType' =>
                'application/vnd.ms-excel'
        ];


        return Yii::$app->excel->exportExcel(
            $file,
            $fileName,
            $options
        );
    }


    /*
     * ============================================================
     * PDF
     * ============================================================
     */
    else if(Yii::$app->request->get('exportPDF'))
    {
        $html = $this->renderPartial(
            'stu_info_report_pdf',
            [
                'student_data' =>
                    Yii::$app->session->get(
                        'data["stuData"]'
                    ),

                'selected_list' =>
                    Yii::$app->session->get(
                        'data["selection"]'
                    ),

                'semester' =>
                    Yii::$app->session->get(
                        'data["semester"]'
                    ),

                'sectionorhouse' =>
                    Yii::$app->session->get(
                        'data["sectionorhouse"]'
                    ),

                'sectionorhouseid' =>
                    Yii::$app->session->get(
                        'data["sectionorhouseid"]'
                    ),

                'batch' =>
                    Yii::$app->session->get(
                        'data["batch"]'
                    ),

                'course' =>
                    Yii::$app->session->get(
                        'data["course"]'
                    ),
            ]
        );


        ob_clean();


        return Yii::$app->pdf->exportData(
            'Student Absent Report',
            'Student_absent_report',
            $html
        );
    }


    /*
     * ============================================================
     * FIRST PAGE / SEARCH FORM
     * ============================================================
     */
    return $this->render(
        'tabulation_stu_report_view',
        [
            'model' => $model,
            'info' => $info,
            'selected_list' => $selected_list,
        ]
    );
}
    
    
    public function actionIndex()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
        $thebatch=explode(',',$model->report_batch_id);
        $thesectionhouse=explode(',',$model->report_section_id);
        
        

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            

           
    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0])
                ->andWhere(['stu.stu_master_stu_status_id' => 0])
                //->andWhere(['<>','s_info.stu_thumb','0'])
                ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id]);
            if ($model->report_batch_id<>''){
            $query1->andFilterWhere(['stu.stu_master_batch_id' => $thebatch[2]]);
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['index']);
            }

            if(empty($model->report_section_id))
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['index']);
            }
            else
            {   
            if ($thesectionhouse[0]=='S'){
            $query1->andFilterWhere(['stu.stu_master_section_id' => $thesectionhouse[4]]);
            }
            if ($thesectionhouse[0]=='H'){
            $query1->andFilterWhere(['stu.student_master_house_id' => $thesectionhouse[4]]);
            }
            }  
            //$query1->limit(10);
           

    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            

            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
           
			Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["sectionorhouseid"]',$thesectionhouse[4]);

			Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            
           
            

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['index']);
    		}
    		
    	return $this->render('stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            
            'prov'=>$model->prov,
            'marksh'=>$model->marksheet,
           
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				
				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            $fileName = "Student_absent_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Student Absent Report','Student_absent_report',$html);
        }


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    
    public function actionSummaryIndex()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
        $thebatch=explode(',',$model->report_batch_id);
       
            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];
            if ($model->report_batch_id<>''){
            
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Semester.')."</b>");
                    return $this->redirect(['summary-index']);
            }

            
           
    	return $this->render('stu_info_summary_report',[
            'semester'=>$thebatch[3],
            'sectionorhouse'=>$thebatch[0],
            'batch'=>$thebatch[2],
            
    	]);

    	} 


    	return $this->render('stu_report_summary_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
 public function actionTabulationPdfMcaMba7273()
    {
        if (isset($_POST['stu']))
        {
            $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
            $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
            $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;
            $stuMast=StuMaster::findOne($_POST['stu']);

            // This dedicated TR-sheet function is only for MCA/MBA batches 72 and 73.
            if (
                !$stuMast ||
                !in_array((int) $stuMast->stu_master_course_id, [2, 3], true) ||
                !in_array((int) $stuMast->stu_master_batch_id, [72, 73], true)
            ) {
                throw new \yii\web\BadRequestHttpException(
                    'This TR-sheet function is only available for course IDs 2 and 3, batch IDs 72 and 73.'
                );
            }

            $batch=Batches::findOne($stuMast->stu_master_batch_id);
            $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
           if($stuMast->stu_master_course_id=='2')
            {
          $html=" 
            <style>
 table, table td, table th {
    font-size: 8.5px;
    line-height: 0.90em;
    text-align: center;
}
</style>";}



else if($stuMast->stu_master_course_id=='3')
            {
          $html=" 
            <style>
   table, table td, table th {
    font-size: 8.5px;
    line-height: 0.90em;
    text-align: center;
}
</style>";}



          $html.="<div class='content-box'><table style='border-collapse:collapse; font-family: Arial' autosize=\"1\">";
          
           $imgSrc="gift-college-logo.png";
           $imgSrcOpacity="output-opacity.png";
           $colname="";
           if($stuMast->stu_master_course_id=='1')
          {
          $colname=Yii::$app->request->post('instname');  
        }  
        else
        {
        $colname=Yii::$app->request->post('instname');  
        }

          $html.="<tr>
          <td colspan='2' rowspan='7' style='border: none;'>
          <img src=\"$imgSrc\" width='70'>
          </td>
          <td colspan='13' style='text-align: left; border: none;'>
          &nbsp;
          <br>
          <h1 style=\"font-size: 1.7em;\">".$colname."</h1><br><p style=\"font-size: 1em;\">(Affiliated to Biju Patnaik University of Technology, Odisha)</p><br><br><p style='font-size:12px;'><strong>Tabulation Register (Student Wise) for passing out year ".$lastyear." - ".date('Y', strtotime($batch->end_date))."</strong></p></td></tr>"; 
             
          $html.="
          <tr><th colspan='14' style='text-align: left; border: none;'>&nbsp;</th></tr>";
                  $html.="<tr><th colspan='2' style='border: none; text-align: left;'>College Code:</th><th colspan='12' style='border: none; text-align: left;'><table width='100%'><tr><th style='border: none; text-align: left;'>432</th><th style='border: none; text-align: center;'>College Name: GIFT Autonomous, Bhubaneswar</th></tr></table></th></tr>";
        
     
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Course: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper(Courses::findOne($stuMast->stu_master_course_id)->course_name)."</th></tr>";
         
      
         if($stuMast->stu_master_course_id==3 || $stuMast->stu_master_course_id==2)
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name."</th></tr>";
          }
          else
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name."</th></tr>";
          }
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Name of the Student: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper($stuInf->stu_first_name)." ".strtoupper($stuInf->stu_middle_name)." ".strtoupper($stuInf->stu_last_name)."</th></tr>";
           $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Registration No.:</th><th colspan='12' style='border: none; text-align: left;'>".$stuInf->stu_unique_id."</th></tr>";
         
          
          
           

           $bySem=AutonomousMarks::find()->select('semester')->distinct()->andWhere(['stu_id'=>$_POST['stu']])->orderBy(['semester'=>SORT_ASC])->all();
           $creditallsum=0;
           $sgpasum=0;
           $cgpa=0;
                       
           if(isset($bySem))
           {
               foreach($bySem as $s)
               {
                   $marksecured=0;
                   $totalcredit=0;
                   $fullmark=0;
                   if($s->semester==1){$semprint="I";}
                   else if($s->semester==2){$semprint="II";}
                   else if($s->semester==3){$semprint="III";}
                   else if($s->semester==4){$semprint="IV";}
                   else if($s->semester==5){$semprint="V";}
                   else if($s->semester==6){$semprint="VI";}
                   else if($s->semester==7){$semprint="VII";}
                   else if($s->semester==8){$semprint="VIII";}
                   $html.="<tr><th colspan=\"17\" style='text-align: left; border-left:0px;'><br>&nbsp;&nbsp;Semester - ".$semprint."<br>&nbsp;</th></tr>";
                   $theory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'T'])->all();
                   $laboratory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'L'])->all();
                   $sgpa=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester])->andWhere(['subject_type'=>NULL])->one();
                   if(isset($theory) or isset($laboratory))
                   {
                       $sl=0;
                     

                       
                       foreach($theory as $t)
                       {
                           $onlyEndSemPaperCodes = [
                        'MC-T-AE-107',       
    'MC-T-OO-401',
    'MC-T-OO-402',
    'MC-T-OO-403',
    'MC-T-OO-404',
    'MC-T-OO-405',
    'MC-T-OO-406',
    'MC-T-OO-407',
    'MC-T-OO-408',
    'MC-T-OO-409',
    'MC-T-OO-410',
    'MC-T-OO-411',
    'MC-T-OO-412',
    'MC-T-OO-413',
    'MC-T-OO-414',
    'MC-T-OO-415',
    'MC-T-OO-416',
    'MC-T-OO-417',
    'MC-T-OO-418',
    'MC-T-OO-419',
    'MC-T-OO-420',
];

$currentTheoryCode = trim((string) $t->subject_code);

$isOnlyEndSemPaper = in_array(
    $currentTheoryCode,
    $onlyEndSemPaperCodes,
    true
);
                           if(isset($t->sub_name))
                           {
                           $sname = $t->sub_name;   
                           }
                           else
                           {
                            $s_name = UniversitySubjects::find()->andWhere(['subject_code'=>$t->subject_code])->One();
                            if(isset($s_name))
                            $sname=$s_name->subject_name;
                            else
                            $sname='-';
                           }
                           $sl++;
                       if($sl==1)
                       {
                           if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3) AND $s->semester==4)
                           {
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='6' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";    
                           }
                          
                           else
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='6' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";
                           if(( $stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3))
                           {
                            if(($stuMast->stu_master_batch_id==72 || $stuMast->stu_master_batch_id==73)AND $s->semester==1)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(50)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";
                            else if(($stuMast->stu_master_batch_id==72 || $stuMast->stu_master_batch_id==73)AND $s->semester==2)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(50)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";
                            else if(($stuMast->stu_master_batch_id==72 || $stuMast->stu_master_batch_id==73)AND $s->semester==3)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(50)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";
                            else if(($stuMast->stu_master_batch_id==72 || $stuMast->stu_master_batch_id==73)AND $s->semester==4)
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(50)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(15)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";
                        
                           else
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                               
                           }
                       }
                   
                           ###### FOR MCA
                           
                            if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3))
                           {
                               unset($internal);
unset($externalMark);
unset($finalmark);

$externalMark = is_numeric($t->end_sem)
    ? (int) round((float) $t->end_sem)
    : 0;

if ($isOnlyEndSemPaper)
{
    // Paper has no internal assessment
    $internal = 0;
    $finalmark = $externalMark;
    $theoryFullMark = 100;
}
else
{
    $internal =
        (is_numeric($t->mid_sem)
            ? (int) round((float) $t->mid_sem)
            : 0
        ) +
        (is_numeric($t->subject_specific_project)
            ? (int) round((float) $t->subject_specific_project)
            : 0
        ) +
        (is_numeric($t->quiz)
            ? (int) round((float) $t->quiz)
            : 0
        ) +
        (is_numeric($t->assignment)
            ? (int) round((float) $t->assignment)
            : 0
        ) +
        (is_numeric($t->attendance)
            ? (int) round((float) $t->attendance)
            : 0
        );

    $finalmark = $internal + $externalMark;
    $theoryFullMark = 200;
}

                           if($s->semester==2)
                       {
                          
                         
                        
                           if(($stuMast->stu_master_batch_id==73 || $stuMast->stu_master_batch_id==72))
                           {
                               $st='-';
                           
                               
                            $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                     
                        
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                        //  $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                        $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".((isset($internal) && round($internal) != 0) ? round($internal) : '-')."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
    ".$theoryFullMark."
</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark += $theoryFullMark;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);   
                           }
                          
                           else
                           {
                              
                           }
                           
                       }
                    //     else if($s->semester==4 AND ($t->subject_code=='MC-T-OO-401' OR $t->subject_code=='MB-T-OO-401' OR $t->subject_code=='MB-T-OO-414' OR $t->subject_code=='MB-T-OO-402' OR $t->subject_code=='MB-T-OO-403' OR $t->subject_code=='MB-T-OO-404' OR $t->subject_code=='MB-T-OO-405' OR $t->subject_code=='MB-T-OO-406' OR $t->subject_code=='MB-T-OO-407' OR $t->subject_code=='MB-T-OO-408' OR $t->subject_code=='MB-T-OO-409' OR $t->subject_code=='MB-T-OO-410' OR $t->subject_code=='MB-T-OO-411' OR $t->subject_code=='MB-T-OO-412' OR $t->subject_code=='MB-T-OO-413' OR $t->subject_code=='MB-T-OO-415' OR $t->subject_code=='MB-T-OO-416' OR $t->subject_code=='MB-T-OO-417' OR $t->subject_code=='MB-T-OO-418' OR $t->subject_code=='MB-T-OO-419' OR $t->subject_code=='MB-T-OO-412'))
                    //   {
                    else if (
    $s->semester == 4 &&
    in_array($t->subject_code, [
        'MC-T-AE-107',

        'MB-T-OO-401',
        'MB-T-OO-402',
        'MB-T-OO-403',
        'MB-T-OO-404',
        'MB-T-OO-405',
        'MB-T-OO-406',
        'MB-T-OO-407',
        'MB-T-OO-408',
        'MB-T-OO-409',
        'MB-T-OO-410',
        'MB-T-OO-411',
        'MB-T-OO-412',
        'MB-T-OO-413',
        'MB-T-OO-414',
        'MB-T-OO-415',
        'MB-T-OO-416',
        'MB-T-OO-417',
        'MB-T-OO-418',
        'MB-T-OO-419',
        'MB-T-OO-420',
        'MB-T-OO-421',
        'MB-T-OO-422',
        'MB-T-OO-423',
        'MB-T-OO-424',
        'MB-T-OO-425',
        'MB-T-OO-426',
        'MB-T-OO-427',
        'MB-T-OO-428',
        'MB-T-OO-429',
        'MB-T-OO-430',
    ], true)
)
{
 
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                        
                          $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                          
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                       }
                       else
                       {
                           if($t->subject_code=='MC-T-SC-105')
                               
                              {
                                  
                              }
                              else
                              {
                                  if(isset($t->end_sem))
                                  {
                                   if($stuMast->stu_master_batch_id==73 || $stuMast->stu_master_batch_id==72 AND $s->semester==1)
                                      {
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
       $internal =
    (is_numeric($t->mid_sem) ? round($t->mid_sem) : 0) +
    (is_numeric($t->subject_specific_project) ? round($t->subject_specific_project) : 0) +
    (is_numeric($t->quiz) ? round($t->quiz) : 0) +
    (is_numeric($t->assignment) ? round($t->assignment) : 0) +
    (is_numeric($t->attendance) ? round($t->attendance) : 0);


    //                       $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$internal."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
    // ".$theoryFullMark."
    $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
$html .= (!empty($internal) && round($internal) != 0) ? round($internal) : '-';
$html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
".$theoryFullMark."
</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark += $theoryFullMark;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                                      }
                                      
                                      else if($stuMast->stu_master_batch_id==73 || $stuMast->stu_master_batch_id==72 AND $s->semester==3)
                                      {
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                      
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
 $internal =
    (is_numeric($t->mid_sem) ? round($t->mid_sem) : 0) +
    (is_numeric($t->subject_specific_project) ? round($t->subject_specific_project) : 0) +
    (is_numeric($t->quiz) ? round($t->quiz) : 0) +
    (is_numeric($t->assignment) ? round($t->assignment) : 0) +
    (is_numeric($t->attendance) ? round($t->attendance) : 0);

    //                       $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
    // ".$theoryFullMark."
    $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
$html .= (!empty($internal) && round($internal) != 0) ? round($internal) : '-';
$html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
".$theoryFullMark."
</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                          $fullmark += $theoryFullMark;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                                      }
                                      else if($stuMast->stu_master_batch_id==73 || $stuMast->stu_master_batch_id==72 AND $s->semester==4)
                                      {
                                     $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';

                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                          $internal =
    (is_numeric($t->mid_sem) ? round($t->mid_sem) : 0) +
    (is_numeric($t->subject_specific_project) ? round($t->subject_specific_project) : 0) +
    (is_numeric($t->quiz) ? round($t->quiz) : 0) +
    (is_numeric($t->assignment) ? round($t->assignment) : 0) +
    (is_numeric($t->attendance) ? round($t->attendance) : 0);

    //                       $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
    // ".$theoryFullMark."
    $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
$html .= (!empty($internal) && round($internal) != 0) ? round($internal) : '-';
$html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
".$theoryFullMark."
</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                           $fullmark += $theoryFullMark;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);     
                                      }
                                
                                      else
                                      {
                                          
                                      }
                                  }
                                  else
                                  {
                                   $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';

                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                                  }
                              }
                       }
                           }
                           ## MCA END
                       }
                       $sl2=0;
                       foreach($laboratory as $l)
                       {$sl++;
                       $sl2++;
                       if($sl==1 AND $sl2==1)
                       {
                       $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='6' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>GRADE</th></tr>";
                       if($l->subject_code!='MT-CC-P-PS-303' AND $l->subject_code!='MT-P-PS-401' AND $l->subject_code!='MT-P-PS-402')
                            {
                      $html .= "<tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th>TO(*)</th>
    </tr>";
                            }
                       
                       }
//                       if(
//     $stuMast->stu_master_course_id==4 ||
//     $stuMast->stu_master_course_id==8 ||
//     $stuMast->stu_master_course_id==2 ||
//     (
//         $stuMast->stu_master_course_id==3 &&
//         $stuMast->stu_master_batch_id!=72
//     )
// )
if (
    $stuMast->stu_master_course_id == 4 ||
    $stuMast->stu_master_course_id == 8 ||
    (
        in_array(
            (int) $stuMast->stu_master_course_id,
            [2, 3],
            true
        ) &&
        !in_array(
            (int) $stuMast->stu_master_batch_id,
            [72, 73],
            true
        )
    )
)
                           {
                        if($sl2==1 AND $sl>1)
                            {
                              if($stuMast->stu_master_course_id==8)
                              {}
                              else
                              {
                            //   $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                          $html .= "<tr>
    <th colspan='5'
        style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        DPVV<br>(40)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        LR<br>(20)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        ESLE<br>(30)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        AT<br>(10)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        -
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        TO<br>(100)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        -
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        TO
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        TM
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;
               border-right:0.04% solid #000;'>
        GRADE
    </th>
</tr>";
                              }
                            }
                             if($l->subject_code=='MT-CC-P-PS-303')
                            {
                               
                            }
                            
                           
                            else
                            {
                               
      
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }

if($stuMast->stu_master_course_id==8)
{

}

       else
{
    $displayTotal = is_numeric($l->end_sem)
        ? (int) round((float)$l->end_sem)
        : (is_numeric($l->full_mark)
            ? (int) round((float)$l->full_mark)
            : 0
        );

    $subject = UniversitySubjects::findOne([
        'subject_code' => $l->subject_code
    ]);

    $subjectName = $subject
        ? $subject->subject_name
        : $l->subject_code;

    $html .= "<tr>
        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;text-align:left;'>
            ".$subjectName."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$l->subject_code."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$l->subject_credit."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for40mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for20mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for30mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$attn."
        </td>
 

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$displayTotal."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$displayTotal."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td>

        <td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$l->grade."
        </td>
    </tr>";

    $fullmark += 100;
}                    
                            }
                           $totalcredit+=$l->subject_credit;
                           $marksecured+=$l->end_sem;
                           
                           
                           }
                           
                          ###### MCA LAB START
                          
                           else if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3))
                           {
                               $internshipPaperCodes = ['MC-P-SC-307','MB-P-SC-404','MB-P-SC-304'];

$isInternshipPaper = in_array(
    $l->subject_code,
    $internshipPaperCodes,
    true
);
                           if (
    $l->subject_code == 'MC-P-PJ-404' ||
    $isInternshipPaper
)
{
    // Normal laboratory heading will not be printed
    // for internship/project subjects.
}
                       
                           
                            
                            else if($sl2==1 AND $sl>1)
                            {
                              if($stuMast->stu_master_course_id==2 || $stuMast->stu_master_course_id==3)
                            
                            //  $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                           $html .= "<tr>
    <th colspan='5'
        style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        DPVV<br>(40)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        LR<br>(20)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        ESLE<br>(30)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        AT<br>(10)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        -
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        TO<br>(100)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
        TO<br>(100)
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;'>
    </th>

    <th style='border-top:0.04% solid #000;
               border-left:0.04% solid #000;
               border-right:0.04% solid #000;'>
    </th>
</tr>";
                            }
                            if ($isInternshipPaper)
{
    /*
    |--------------------------------------------------------------------------
    | Internship subject: INT 55 + EXT 25 + AT 10 + QZ 10 = 100
    |--------------------------------------------------------------------------
    */

    $internalMark = is_numeric($l->internal)
        ? (int) round((float) $l->internal)
        : 0;

    $externalMark = is_numeric($l->external)
        ? (int) round((float) $l->external)
        : 0;

    $attendanceMark = is_numeric($l->attendance)
        ? (int) round((float) $l->attendance)
        : 0;

    $quizMark = is_numeric($l->quiz)
        ? (int) round((float) $l->quiz)
        : 0;

    $internshipTotal =
        $internalMark +
        $externalMark +
        $attendanceMark +
        $quizMark;

    $subject = UniversitySubjects::findOne([
        'subject_code' => $l->subject_code
    ]);

    $subjectName = $subject
        ? $subject->subject_name
        : $l->subject_code;

    /*
    |--------------------------------------------------------------------------
    | Special heading for internship subjects
    |--------------------------------------------------------------------------
    */

    $html .= "
    <tr>
        <th colspan='5'
            style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            INT<br>(55)
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            EXT<br>(25)
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            AT<br>(10)
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            QZ<br>(10)
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
        </th>
<th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            TO<br>(100)
        </th>
        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
        </th>

        

    

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            TO<br>(100)
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
        </th>

        <th style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;
                   border-right:0.04% solid #000;'>
        </th>
    </tr>";

    /*
    |--------------------------------------------------------------------------
    | Internship subject mark row
    |--------------------------------------------------------------------------
    */

    $html .= "
    <tr>
        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$sl."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;
                   text-align:left;'>
            ".$subjectName."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$l->subject_code."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$l->subject_credit."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            P
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$internalMark."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$externalMark."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$attendanceMark."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$quizMark."
        </td>

     

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            -
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$internshipTotal."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            -
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            ".$internshipTotal."
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;'>
            100
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;
                   border-right:0.04% solid #000;'>
            ".$l->grade."
        </td>
    </tr>";

    $fullmark += 100;
}
else if (
    $l->subject_code == '-MC-P-PJ-404' ||
    $l->subject_code == '--MC-P-PS-401' ||
    $l->subject_code == '-MB-P-SC-404' ||
    $l->subject_code == '-MB-P-SC-304'
)
                        
                            {
                                if (

    $stuMast->stu_master_batch_id == 72 ||
    $stuMast->stu_master_batch_id == 73
)
                                {
                                    // Assume $l->end_sem contains the student's score out of 500
// Get the student's score out of 500
$score_500 = is_numeric($l->end_sem)
    ? round($l->end_sem)
    : 0;

// Convert the score to be out of 300
$score_300 = round(($score_500 / 500) * 300);
// Calculate the base score for each component (proportional distribution)
$base_score = round($score_300 / 3);

// Define the smaller variation range (between -5 and +5)
$variation_range_min = -5;
$variation_range_max = 5;

// Add smaller random variation to each component
$first200 = $base_score + rand($variation_range_min, $variation_range_max);
$second200 = $base_score + rand($variation_range_min, $variation_range_max);

// Calculate the remaining score for the last component
$hundred = $score_300 - ($first200 + $second200);

// If the hundred score goes negative, re-adjust
if ($hundred < 0) {
    // If hundred score goes negative, redistribute the score
    // Try to balance it by redistributing the score between first200 and second200
    $remaining = $score_300 - ($first200 + $second200);
    // Spread the negative impact across first200 and second200
    $first200 += $remaining / 2;
    $second200 += $remaining / 2;
    $hundred = 0; // Set hundred to 0 since it's negative
}

// Ensure the sum of all three components is exactly 300
$sum = $first200 + $second200 + $hundred;
$adjustment = $score_300 - $sum;

// If there’s any adjustment needed, apply it to the first component
$first200 += $adjustment;




                     
                                
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$first200."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$second200."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$hundred."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sum."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sum."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;    
                                }
                                else
                                {
                                if(isset($l->end_sem))
                                {
                                $a=round($l->end_sem/3);
                                $b=round(round($l->end_sem)-(2*$a));
                                
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$b."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;
                                }
                                else
                                {
                                $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;    
                                }
                                }
                            }
                            
                        
                            else
                            {
                               
      if(isset($l->end_sem) && $l->end_sem>100){$l->end_sem=100;}
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }

if (isset($l->end_sem))
{
    $labTotal = is_numeric($l->end_sem)
        ? (int) round((float) $l->end_sem)
        : 0;

    $subject = UniversitySubjects::findOne([
        'subject_code' => $l->subject_code
    ]);

    $subjectName = $subject
        ? $subject->subject_name
        : $l->subject_code;

    $html .= "<tr>
        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$sl."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;text-align:left;'>
            ".$subjectName."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$l->subject_code."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$l->subject_credit."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            P
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for40mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for20mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$for30mark."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$attn."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            -
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$labTotal."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            -
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            ".$labTotal."
        </td>

        <td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>
            100
        </td>

        <td style='border-top:0.04% solid #000;
                   border-left:0.04% solid #000;
                   border-right:0.04% solid #000;'>
            ".$l->grade."
        </td>
    </tr>";

    $fullmark += 100;
}
   else
   {
   $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;    
   }
                            }
                           $totalcredit+=$l->subject_credit;
                           
                            if($l->subject_code=='MC-P-PJ404' || $l->subject_code=='MB-PSC-404' || $l->subject_code=='MB-P-SC-04')
                            {
                                if (

        $stuMast->stu_master_batch_id == 72 ||
        $stuMast->stu_master_batch_id == 73
    )
                                {
                                    $marksecured+=$sum;
                                }
                                else
                                $marksecured+=$l->end_sem;
                            }
                            else
                            $marksecured+=$l->end_sem;
                           
                           }
                          ##MCA LAB END
                           
                           
                       }
                       $creditallsum+=$totalcredit;
                       $sgpasum+=$sgpa->sgpa*$totalcredit;
                       if($creditallsum>0)
                       $cgpa=round(($sgpasum/$creditallsum),2);
                       
                       if($stuMast->stu_master_course_id==1)
                       $html.="<tr><th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th><th colspan='2' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa->sgpa."</th><th colspan='2' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th><th colspan='3' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;&nbsp;".round($marksecured)."&nbsp;&nbsp;&nbsp;</th><th colspan='2' style='text-align:left;border-top:0.04% solid #000;'>&nbsp;&nbsp;".round($fullmark)."</th></tr>";
                       else
$html.="<tr>
<th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th>
<th colspan='4' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa->sgpa."</th>
<th colspan='3' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th>
<th colspan='4' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;".round($marksecured)."</th>
<th colspan='2'
    style='text-align:left;
           border-top:0.04% solid #000;'>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".round($fullmark)."
</th>
</tr>";
                        
                       unset($marksecured);
                       unset($fullmark);
                       unset($totalcredit);
                   }
               }
           }
           $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";
           
            $html.="<tr><th colspan='16' style='text-align:center;'><br><table width='100%' align='center'><tr><th align='left'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Controller of Examinations</th><th style='text-align:right;'>Principal&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th></tr></table></th></tr>";
           
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
          if($stuMast->stu_master_course_id==8)
          {
            $html.="<tr><td colspan='17' style='text-align:left;'><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce , LR- Laboratory Record, ESLE- End Semester Laboratory Examination, PP- Project Presentation, PR- Project Report, VV- Viva Voce, PA- Project Assessment ,CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i> </td></tr>";  
          }
          else
           $html.="<tr><td colspan='17' style='text-align:left;'><br><br><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, SSP- Subject Specific Project, QZ- Quiz Test, ST- Surprise Test, AS- Assignment Test, AT- Attendance, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce , LR- Laboratory Record, ESLE- End Semester Laboratory Examination, PP- Project Presentation, PR- Project Report, VV- Viva Voce, PA- Project Assessment , INT- Internal, EXT- External, CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i> </td></tr>";
           $html.="</table></div></pagebreak>";
      
      
        $mpdf = new mPDF(['utf-8', 'A3',0,'',15,15,25,16,4,9,'P']);
        //$mpdf = new mPDF(['utf-8', 'A3',0.001,'',0.001,0.001,0.001,0.001,0.001,0.001,'P']);
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->AddPageByArray([
    'margin-left' => '7',
    'margin-right' => '3',
    'margin-top' => '10',
    'margin-bottom' => '2',
]);

$title = preg_replace('/[^A-Za-z0-9_-]/', '_', $title);
        $mpdf->WriteHTML('<watermarkimage src='.$imgSrcOpacity.' alpha="0.2" size="50,50"/>');
       // $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.0009" size="75,75"/>');
        $mpdf->showWatermarkImage = true;
        $mpdf->WriteHTML($html);
        $mpdf->Output($title.'.pdf', "I");
        exit;
        }
        
    }  
private function generateBtechBatch58TabulationPdf(int $studentId,$stuMast,$stuInf) {
  
    if ($stuMast === null) {
        throw new \yii\web\NotFoundHttpException('Student master record not found.');
    }

    if ($stuInf === null) {
        throw new \yii\web\NotFoundHttpException('Student information record not found.');
    }

    if ((int) $stuMast->stu_master_course_id !== 1 ||(int) $stuMast->stu_master_batch_id !== 58) {throw new \yii\web\BadRequestHttpException('This tabulation function is only available for BTech Batch 58.');}

    $batch = Batches::findOne($stuMast->stu_master_batch_id);
if ($batch === null) {throw new \yii\web\NotFoundHttpException('Batch record not found.');}

    $course = Courses::findOne($stuMast->stu_master_course_id);

    if ($course === null) {throw new \yii\web\NotFoundHttpException('Course record not found.');}

    $branch = SectionMaster::findOne($stuMast->stu_master_branch_id);

    $numericValue = static function ($value): float {return is_numeric($value)? (float) $value: 0;};

    $displayMark = static function ($value): string {
        if ($value === null ||$value === '' ||!is_numeric($value)) {return '-';}
        $number = (float) $value;
        if (floor($number) == $number) {return (string) (int) $number;}

return rtrim(rtrim(number_format($number, 2, '.', ''),'0'),'.');};

    $escape = static function ($value): string {return htmlspecialchars((string) $value,ENT_QUOTES,'UTF-8');};

    $getAttribute = static function ($model,string $attribute) {
        if ($model !== null &&method_exists($model, 'hasAttribute') &&$model->hasAttribute($attribute)) {return $model->getAttribute($attribute);}
        return null;
    };

    $getSubjectName = static function ($subject): string {
        if (method_exists($subject, 'hasAttribute') &&$subject->hasAttribute('sub_name') && trim((string) $subject->getAttribute('sub_name')) !== '') {
            return trim((string) $subject->getAttribute('sub_name'));}

        $universitySubject = UniversitySubjects::find()->where(['subject_code' => trim((string) $subject->subject_code)])->one();

        if ($universitySubject !== null &&trim((string) $universitySubject->subject_name) !== '') {return trim((string) $universitySubject->subject_name);}

        return trim((string) $subject->subject_code) !== ''? trim((string) $subject->subject_code): '-';};

    /*
    |--------------------------------------------------------------------------
    | REPORT DETAILS
    |--------------------------------------------------------------------------
    */

    $courseName = strtoupper(trim((string) $course->course_name));
    $branchName = $branch !== null ? trim((string) $branch->section_master_name): '-';
    $collegeName = Yii::$app->request->post('instname','GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR');
    $passingStartYear = date('Y',strtotime($batch->end_date . ' -1 year'));
    $passingEndYear = date('Y',strtotime($batch->end_date));
    $studentName = trim(strtoupper(trim((string) $stuInf->stu_first_name) . ' ' .trim((string) $stuInf->stu_middle_name) . ' ' .trim((string) $stuInf->stu_last_name)));

    $title =$stuInf->stu_unique_id . '_' .$stuInf->stu_first_name . '_' .$stuInf->stu_middle_name . '_' .$stuInf->stu_last_name;
    $title = preg_replace('/[^A-Za-z0-9_-]/','_',$title);

    $imgSrc = 'gift-college-logo.png';
    $imgSrcOpacity = 'output-opacity.png';

   
 /*
    |--------------------------------------------------------------------------
    | SEMESTER-WISE DEFINITION
    |--------------------------------------------------------------------------
    |
    | Every semester is explicitly defined below, similar to the MCA/MBA
    | semester-wise structure.
    |
    | Add a paper code inside only_end_sem_codes when that paper must always
    | display only ESE (100), even if some old internal values exist.
    |
    | If the array remains empty, the function also automatically identifies
    | an end-sem-only theory paper when all internal fields are empty/zero and
    | end_sem contains a mark.
    |
    */

   $semesterRoman = [1 => 'I',2 => 'II',3 => 'III',4 => 'IV',5 => 'V',6 => 'VI',7 => 'VII',8 => 'VIII',];

    $specialSubjectDefinition = ['only_end_sem' => [],'internship' => [''],];
    $semesterData = [];
    $creditAllSum = 0;
    $sgpaWeightedSum = 0;
    $runningCgpa = 0;

    for ($semester = 1; $semester <= 8; $semester++) { $theorySubjects = AutonomousMarks::find()->where(['stu_id' => $studentId,'semester' => $semester,'subject_type' => 'T'])
            ->orderBy(['subject_code' => SORT_ASC])->all();

        $laboratorySubjects = AutonomousMarks::find()->where(['stu_id' => $studentId,'semester' => $semester,'subject_type' => 'L'])->orderBy(['subject_code' => SORT_ASC])->all();

        $sgpaRecord = AutonomousMarks::find()->where(['stu_id' => $studentId,'semester' => $semester,'subject_type' => null])->one();

        /*
         * Separate blocks for every semester.
         */
        $normalTheoryRows = [];
        $endSemOnlyRows = [];
        $laboratoryRows = [];
        $internshipRows = [];

        $semesterCredit = 0;
        $semesterMarks = 0;
        $semesterFullMarks = 0;
        $serialNumber = 0;

        /*
        |--------------------------------------------------------------------------
        | THEORY SUBJECTS
        |--------------------------------------------------------------------------
        */

        foreach ($theorySubjects as $subject) {

            $subjectCode = trim((string) $subject->subject_code);

            if ($subjectCode === '') {continue;}
            $serialNumber++;
            $subjectName = $getSubjectName($subject);
            $subjectCredit = $numericValue($subject->subject_credit);

            $midSemValue = $getAttribute($subject,'mid_sem');
            $sspValue = $getAttribute($subject,'subject_specific_project');
            $quizValue = $getAttribute($subject,'quiz');
            $surpriseTestValue = $getAttribute($subject,'surprise_test');
            $assignmentValue = $getAttribute($subject,'assignment');
            $attendanceValue = $getAttribute($subject,'attendance');
            $endSemValue = $getAttribute($subject,'end_sem');

            $isConfiguredEndSemOnly = in_array($subjectCode,$specialSubjectDefinition['only_end_sem'],true);


            $hasAnyInternalMark = $numericValue($midSemValue) != 0 || $numericValue($sspValue) != 0 || $numericValue($quizValue) != 0 ||$numericValue($surpriseTestValue) != 0 ||$numericValue($assignmentValue) != 0 ||$numericValue($attendanceValue) != 0;

            $isAutoDetectedEndSemOnly =!$hasAnyInternalMark &&is_numeric($endSemValue);

            $isOnlyEndSemPaper =$isConfiguredEndSemOnly ||$isAutoDetectedEndSemOnly;

          
            $mse = null;
            $cie = null;
            $internal = 0;
            $internalTotal = null;
            $ese = null;
            $finalMark = 0;
            $theoryFullMark = 0;

            /*
            |--------------------------------------------------------------------------
            | SEMESTER 1
            |--------------------------------------------------------------------------
            */
            if ($semester == 1) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)? (int) round((float) $endSemValue): null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)? (int) round((float) $midSemValue * 0.4): null;
                    $cieSource =$numericValue($sspValue) +$numericValue($quizValue) +$numericValue($surpriseTestValue) +$numericValue($assignmentValue) +$numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)? (int) round((float) $endSemValue): null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 2 */
            else if ($semester == 2) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource = $numericValue($sspValue) +$numericValue($quizValue) +$numericValue($surpriseTestValue) +$numericValue($assignmentValue) +$numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 3 */
            else if ($semester == 3) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 4 */
            else if ($semester == 4) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 5 */
            else if ($semester == 5) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 6 */
            else if ($semester == 6) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 7 */
            else if ($semester == 7) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }

            /* SEMESTER 8 */
            else if ($semester == 8) {
                if ($isOnlyEndSemPaper) {
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $ese ?? 0;
                    $theoryFullMark = 100;
                } else {
                    $mse = is_numeric($midSemValue)
                        ? (int) round((float) $midSemValue * 0.4)
                        : null;
                    $cieSource =
                        $numericValue($sspValue) +
                        $numericValue($quizValue) +
                        $numericValue($surpriseTestValue) +
                        $numericValue($assignmentValue) +
                        $numericValue($attendanceValue);
                    $cie = (int) round($cieSource * 0.6);
                    $internal = ($mse ?? 0) + $cie;
                    $internalTotal = $internal;
                    $ese = is_numeric($endSemValue)
                        ? (int) round((float) $endSemValue)
                        : null;
                    $finalMark = $internal + ($ese ?? 0);
                    $theoryFullMark = 200;
                }
            }
            // =====================================================
// OLD EOD MSE/CIE RE-EVALUATION
// =====================================================

if (!$isOnlyEndSemPaper) {

    $adjustedMarks =
        $this->adjustOldEodTheoryMarksByGrade(
            $subject->grade,
            $mse ?? 0,
            $cie ?? 0,
            $ese ?? 0
        );

    $mse = $adjustedMarks['mse'];
    $cie = $adjustedMarks['cie'];
    $ese = $adjustedMarks['ese'];

    $internal = $adjustedMarks['internal'];
    $internalTotal = $internal;

    $finalMark = $adjustedMarks['total'];

    $theoryFullMark = 200;
}

            /*
            |--------------------------------------------------------------------------
            | STORE THEORY ROW AFTER SEMESTER-WISE CALCULATION
            |--------------------------------------------------------------------------
            */
            if ($isOnlyEndSemPaper) {
                $endSemOnlyRows[] = [
                    'sl' => $serialNumber,
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCode,
                    'credit' => $subjectCredit,
                    'type' => 'T',
                    'mse' => null,
                    'cie' => null,
                    'internal_total' => null,
                    'ese' => $ese,
                    'total' => $finalMark,
                    'maximum' => $theoryFullMark,
                    'grade' => $subject->grade
                ];
            } else {
                $normalTheoryRows[] = [
                    'sl' => $serialNumber,
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCode,
                    'credit' => $subjectCredit,
                    'type' => 'T',
                    'mse' => $mse,
                    'cie' => $cie,
                    'internal_total' => $internalTotal,
                    'ese' => $ese,
                    'total' => $finalMark,
                    'maximum' => $theoryFullMark,
                    'grade' => $subject->grade
                ];
            }

            $semesterCredit += $subjectCredit;
            $semesterMarks += $finalMark;
            $semesterFullMarks += $theoryFullMark;

            unset(
                $mse,
                $cie,
                $internal,
                $internalTotal,
                $ese,
                $finalMark,
                $theoryFullMark
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LABORATORY AND INTERNSHIP SUBJECTS
        |--------------------------------------------------------------------------
        */

        foreach ($laboratorySubjects as $subject) {

            $subjectCode = trim(
                (string) $subject->subject_code
            );

            if ($subjectCode === '') {
                continue;
            }

            $serialNumber++;

            $subjectName = $getSubjectName($subject);

            $subjectCredit = $numericValue(
                $subject->subject_credit
            );

            $isInternshipPaper = in_array(
                $subjectCode,
                $specialSubjectDefinition['internship'],
                true
            );

            /*
            |--------------------------------------------------------------------------
            | INTERNSHIP / PROJECT BLOCK
            |--------------------------------------------------------------------------
            |
            | INT = 55
            | EXT = 25
            | AT  = 10
            | QZ  = 10
            | TM  = 100
            |
            */

            if ($isInternshipPaper) {

                $internalValue = $getAttribute(
                    $subject,
                    'internal'
                );

                $externalValue = $getAttribute(
                    $subject,
                    'external'
                );

                $attendanceValue = $getAttribute(
                    $subject,
                    'attendance'
                );

                $quizValue = $getAttribute(
                    $subject,
                    'quiz'
                );

                $internalMark = is_numeric($internalValue)
                    ? (int) round((float) $internalValue)
                    : 0;

                $externalMark = is_numeric($externalValue)
                    ? (int) round((float) $externalValue)
                    : 0;

                $attendanceMark = is_numeric($attendanceValue)
                    ? (int) round((float) $attendanceValue)
                    : 0;

                $quizMark = is_numeric($quizValue)
                    ? (int) round((float) $quizValue)
                    : 0;

                $internshipTotal =
                    $internalMark +
                    $externalMark +
                    $attendanceMark +
                    $quizMark;

                $internshipRows[] = [
                    'sl' => $serialNumber,
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCode,
                    'credit' => $subjectCredit,
                    'type' => 'P',

                    'internal' => $internalMark,
                    'external' => $externalMark,
                    'attendance' => $attendanceMark,
                    'quiz' => $quizMark,

                    'total' => $internshipTotal,
                    'maximum' => 100,
                    'grade' => $subject->grade
                ];

                $semesterCredit += $subjectCredit;
                $semesterMarks += $internshipTotal;
                $semesterFullMarks += 100;

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | NORMAL LABORATORY BLOCK
            |--------------------------------------------------------------------------
            |
            | DPVV = 40
            | LR   = 20
            | ESLE = 30
            | AT   = 10
            | TM   = 100
            |
            | The database laboratory total is read from end_sem.
            |
            */

            $labEndSemValue = $getAttribute(
                $subject,
                'end_sem'
            );

            $labTotal = is_numeric($labEndSemValue)
                ? (int) round((float) $labEndSemValue)
                : 0;

            $labTotal = max(
                0,
                min(100, $labTotal)
            );

            $attendanceMark = (int) round(
                $labTotal / 10
            );

            $remainingMark =
                $labTotal - $attendanceMark;

            $dpvv = (int) round(
                (40 / 90) * $remainingMark
            );

            $laboratoryRecord = (int) round(
                (20 / 90) * $remainingMark
            );

            /*
             * Use remaining balance in ESLE so the sum is exact.
             */
            $esle =
                $remainingMark -
                $dpvv -
                $laboratoryRecord;

            $laboratoryTotal =
                $dpvv +
                $laboratoryRecord +
                $esle +
                $attendanceMark;

            $laboratoryRows[] = [
                'sl' => $serialNumber,
                'subject_name' => $subjectName,
                'subject_code' => $subjectCode,
                'credit' => $subjectCredit,
                'type' => 'P',

                'dpvv' => $dpvv,
                'lr' => $laboratoryRecord,
                'esle' => $esle,
                'attendance' => $attendanceMark,

                'total' => $laboratoryTotal,
                'maximum' => 100,
                'grade' => $subject->grade
            ];

            $semesterCredit += $subjectCredit;
            $semesterMarks += $laboratoryTotal;
            $semesterFullMarks += 100;
        }

        /*
        |--------------------------------------------------------------------------
        | SGPA AND CGPA
        |--------------------------------------------------------------------------
        */

        $sgpa = (
            $sgpaRecord !== null &&
            is_numeric($sgpaRecord->sgpa)
        )
            ? (float) $sgpaRecord->sgpa
            : 0;

        $creditAllSum += $semesterCredit;

        $sgpaWeightedSum +=
            $sgpa * $semesterCredit;

        if ($creditAllSum > 0) {
            $runningCgpa = round(
                $sgpaWeightedSum / $creditAllSum,
                2
            );
        }

        $semesterData[$semester] = [
            'roman' => $semesterRoman[$semester] ?? (string) $semester,

            'normal_theory' => $normalTheoryRows,
            'end_sem_only' => $endSemOnlyRows,
            'laboratory' => $laboratoryRows,
            'internship' => $internshipRows,

            'total_credit' => $semesterCredit,
            'sgpa' => $sgpa,
            'cgpa' => $runningCgpa,
            'marks_secured' => $semesterMarks,
            'full_marks' => $semesterFullMarks
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD ONE COMPLETE SEMESTER BLOCK
    |--------------------------------------------------------------------------
    |
    | This closure is also inside this same function.
    |
    */

    $buildSemesterBlock = function (
        int $semester,
        array $semesterInfo
    ) use (
        $displayMark,
        $escape
    ): string {
        $normalTheoryRows =
            $semesterInfo['normal_theory'] ?? [];

        $endSemOnlyRows =
            $semesterInfo['end_sem_only'] ?? [];

        $laboratoryRows =
            $semesterInfo['laboratory'] ?? [];

        $internshipRows =
            $semesterInfo['internship'] ?? [];

        $semesterRoman =
            $semesterInfo['roman'] ?? (string) $semester;

        $hasAnyRecord =
            !empty($normalTheoryRows) ||
            !empty($endSemOnlyRows) ||
            !empty($laboratoryRows) ||
            !empty($internshipRows);

        /*
        |--------------------------------------------------------------------------
        | MCA/MBA STYLE COMMON SEMESTER TABLE
        |--------------------------------------------------------------------------
        |
        | One common heading is printed for the complete semester.
        | Separate THEORY SUBJECTS / LABORATORY SUBJECTS title rows are not used.
        | Only the required component heading is inserted before laboratory or
        | internship rows, exactly like the MCA/MBA structure.
        |
        */

        $blockHtml = '
<div class="semester-block semester-block-' .
    $semester .
'">

    <div class="semester-title">
        Semester - ' .
        $escape($semesterRoman) .
    '</div>

    <table class="semester-table">

        <colgroup>
                    <col style="width:4%;">
                    <col style="width:24%;">
                    <col style="width:15%;">
                    <col style="width:4%;">
                    <col style="width:4%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                </colgroup>

              

';

        if ($semester == 1) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 2) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 3) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 4) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 5) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 6) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 7) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 8) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>MSE<br>(50)</th>
        <th colspan="4">CIE<br>(50)</th>
        <th>TO<br>(100)</th>
    </tr>
            ';
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL THEORY ROWS
        |--------------------------------------------------------------------------
        */

        foreach ($normalTheoryRows as $row) {
            $blockHtml .= '
            <tr>
                <td>' .
                    $displayMark($row['sl'] ?? null) .
                '</td>

                <td class="subject-name">' .
                    $escape($row['subject_name'] ?? '-') .
                '</td>

                <td>' .
                    $escape($row['subject_code'] ?? '-') .
                '</td>

                <td>' .
                    $displayMark($row['credit'] ?? null) .
                '</td>

                <td>T</td>

                <td>' .
                    $displayMark($row['mse'] ?? null) .
                '</td>

                <td colspan="4">' .
                    $displayMark($row['cie'] ?? null) .
                '</td>

                <td>' .
                    $displayMark(
                        $row['internal_total'] ?? null
                    ) .
                '</td>

                <td>' .
                    $displayMark($row['ese'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['total'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['maximum'] ?? null) .
                '</td>

                <td>' .
                    $escape($row['grade'] ?? '-') .
                '</td>
            </tr>';
        }

        /*
        |--------------------------------------------------------------------------
        | END-SEMESTER-ONLY THEORY ROWS
        |--------------------------------------------------------------------------
        |
        | No separate heading is printed.
        | Internal columns display dash, ESE is shown and TM remains 100.
        |
        */

        foreach ($endSemOnlyRows as $row) {
            $blockHtml .= '
            <tr>
                <td>' .
                    $displayMark($row['sl'] ?? null) .
                '</td>

                <td class="subject-name">' .
                    $escape($row['subject_name'] ?? '-') .
                '</td>

                <td>' .
                    $escape($row['subject_code'] ?? '-') .
                '</td>

                <td>' .
                    $displayMark($row['credit'] ?? null) .
                '</td>

                <td>T</td>

                <td>-</td>
                <td colspan="4">-</td>
                <td>-</td>

                <td>' .
                    $displayMark($row['ese'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['total'] ?? null) .
                '</td>

                <td>100</td>

                <td>' .
                    $escape($row['grade'] ?? '-') .
                '</td>
            </tr>';
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL LABORATORY ROWS
        |--------------------------------------------------------------------------
        |
        | Print the laboratory component heading only when laboratory rows exist.
        |
        */

        if (!empty($laboratoryRows)) {
            $blockHtml .= '
            <tr class="component-heading lab-heading">
                <th colspan="5"></th>

                <th>
                    DPVV<br>(40)
                </th>

                <th>
                    LR<br>(20)
                </th>

                <th>
                    ESLE<br>(30)
                </th>

                <th>
                    AT<br>(10)
                </th>

                <th>-</th>

                <th>
                    TO<br>(100)
                </th>

                <th>-</th>
                <th>TO</th>
                <th>TM</th>
                <th>GRADE</th>
            </tr>';

            foreach ($laboratoryRows as $row) {
                $blockHtml .= '
                <tr>
                    <td>' .
                        $displayMark($row['sl'] ?? null) .
                    '</td>

                    <td class="subject-name">' .
                        $escape($row['subject_name'] ?? '-') .
                    '</td>

                    <td>' .
                        $escape($row['subject_code'] ?? '-') .
                    '</td>

                    <td>' .
                        $displayMark($row['credit'] ?? null) .
                    '</td>

                    <td>P</td>

                    <td>' .
                        $displayMark($row['dpvv'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['lr'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['esle'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['attendance'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>100</td>

                    <td>' .
                        $escape($row['grade'] ?? '-') .
                    '</td>
                </tr>';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | INTERNSHIP / PROJECT ROWS
        |--------------------------------------------------------------------------
        |
        | Print the internship component heading only when internship rows exist.
        |
        */

        if (!empty($internshipRows)) {
            $blockHtml .= '
            <tr class="component-heading internship-heading">
                <th colspan="5"></th>

                <th>
                    INT<br>(55)
                </th>

                <th>
                    EXT<br>(25)
                </th>

                <th>
                    AT<br>(10)
                </th>

                <th>
                    QZ<br>(10)
                </th>

                <th>-</th>

                <th>
                    TO<br>(100)
                </th>

                <th>-</th>
                <th>TO</th>
                <th>TM</th>
                <th>GRADE</th>
            </tr>';

            foreach ($internshipRows as $row) {
                $blockHtml .= '
                <tr>
                    <td>' .
                        $displayMark($row['sl'] ?? null) .
                    '</td>

                    <td class="subject-name">' .
                        $escape($row['subject_name'] ?? '-') .
                    '</td>

                    <td>' .
                        $escape($row['subject_code'] ?? '-') .
                    '</td>

                    <td>' .
                        $displayMark($row['credit'] ?? null) .
                    '</td>

                    <td>P</td>

                    <td>' .
                        $displayMark($row['internal'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['external'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['attendance'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['quiz'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>100</td>

                    <td>' .
                        $escape($row['grade'] ?? '-') .
                    '</td>
                </tr>';
            }
        }

        if (!$hasAnyRecord) {
            $blockHtml .= '
            <tr>
                <td colspan="15"
                    class="no-record">
                    No records
                </td>
            </tr>';
        }

        $blockHtml .= '
            <tr class="semester-total">
                <th colspan="3">
                    Total Credit: ' .
                    $displayMark(
                        $semesterInfo['total_credit'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    SGPA: ' .
                    $displayMark(
                        $semesterInfo['sgpa'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    CGPA: ' .
                    $displayMark(
                        $semesterInfo['cgpa'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    Total: ' .
                    $displayMark(
                        $semesterInfo['marks_secured'] ?? 0
                    ) .
                '</th>

                <th colspan="3">' .
                    $displayMark(
                        $semesterInfo['full_marks'] ?? 0
                    ) .
                '</th>
            </tr>

            </table>

        </div>';

        return $blockHtml;
    };

    /*
    |--------------------------------------------------------------------------
    | MAIN HTML
    |--------------------------------------------------------------------------
    */

    $html = '
    <style>
        @page {
            size: A3 portrait;
            margin: 7mm 3mm 2mm 7mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #000;
        }

        .tabulation-wrapper {
            width: 100%;
        }

        .main-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2mm;
        }

        .main-header td {
            border: none;
            vertical-align: middle;
        }

        .college-logo {
            width: 14%;
            text-align: center;
        }

        .college-heading {
            width: 86%;
            text-align: center;
        }

        .college-heading h1 {
            margin: 0;
            padding: 0;
            font-size: 17px;
            line-height: 1.15;
        }

        .college-heading p {
            margin: 1mm 0 0;
            padding: 0;
            font-size: 9px;
        }

        .report-title {
            margin-top: 2mm !important;
            font-size: 11px !important;
            font-weight: bold;
        }

        .student-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2mm;
        }

        .student-info td {
            border: none;
            padding: 0.5mm 0.7mm;
            font-size: 8px;
            text-align: left;
        }

        .student-label {
            width: 18%;
            font-weight: bold;
        }

        /*
         * Two-sided layout:
         *
         * Semester I    | Semester II
         * Semester III  | Semester IV
         * Semester V    | Semester VI
         * Semester VII  | Semester VIII
         */
        .semester-pair {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
            margin: 0 0 2mm 0;
        }

        .semester-pair > tbody > tr > td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .semester-left,
        .semester-right {
            width: 49.5%;
            vertical-align: top;
        }

        .semester-gap {
            width: 2mm;
            min-width: 2mm;
            max-width: 2mm;
            background: #fff;
            border: none;
        }

        /*
         * Every semester is an independent block.
         */
        .semester-block {
            width: 100%;
            margin: 0;
            padding: 0;
            border: none;
        }

        .semester-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
            padding: 0;
        }

      .semester-table th,
.semester-table td {
    border: 0.18mm solid #000;
    padding: 0.50mm 0.35mm;
    font-size: 5.9px;
    line-height: 1.10;
}
.semester-title {
    font-size: 8.5px;
    font-weight: bold;
    text-align: left;
    margin: 0 0 0.8mm 0;
    padding: 0;
    border: none;
}

        .block-heading th {
            font-size: 5.8px;
            font-weight: bold;
            text-align: center;
            padding: 0.5mm 0.35mm;
            background: #f2f2f2;
        }

.main-heading th,
.sub-heading th,
.component-heading th {
    font-size: 5.6px;
    font-weight: bold;
    padding: 0.50mm 0.35mm;
}
        .component-heading th {
            background: #f7f7f7;
        }

        .subject-name {
            text-align: left !important;
        }

        .no-record {
            height: 7mm;
            font-size: 6px !important;
        }

        .semester-total th {
            font-size: 5.6px;
            padding: 0.45mm 0.25mm;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3mm;
        }

       .signature-table td {
    width: 50%;
    border: none;
    font-size: 8px;
    font-weight: bold;
    padding-top: 5mm;
}

.signature-left {
    text-align: left;
    padding-left: 8mm;
}

.signature-right {
    text-align: right;
    padding-right: 8mm;
}

        .signature-left {
            text-align: left;
        }

        .signature-right {
            text-align: right;
        }

        .abbreviation {
            margin-top: 2mm;
            font-size: 5.5px;
            line-height: 1.25;
            text-align: left;
        }
    </style>

    <div class="tabulation-wrapper">

        <table class="main-header">
            <tr>
                <td class="college-logo">
                    <img src="' .
                        $escape($imgSrc) .
                    '" width="70">
                </td>

                <td class="college-heading">
                    <h1>' .
                        $escape($collegeName) .
                    '</h1>

                    <p>
                        (Affiliated to Biju Patnaik University of
                        Technology, Odisha)
                    </p>

                    <p class="report-title">Tabulation Register (Student Wise) for passing out year ' .
                        $escape($passingStartYear) .
                        ' - ' .
                        $escape($passingEndYear) .
                    '</p>
                </td>
            </tr>
        </table>

        <table class="student-info"><tr><td class="student-label">College Code:</td>  <td>298</td>

        <td class="student-label">College Name:</td>

        <td>GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</td></tr>

    <tr><td class="student-label">Course:</td><td>'.$escape($courseName).'</td>

        <td class="student-label">Branch/Specialisation:</td>

        <td>'.$escape($branchName).'</td></tr>

    <tr><td class="student-label">Name of the Student:</td>

        <td>'.$escape($studentName).'</td>

        <td class="student-label">Registration Number:</td>

        <td>'.$escape($stuInf->stu_unique_id).'</td></tr>
</table>';

    /*
    |--------------------------------------------------------------------------
    | EACH SEMESTER IS EXPLICITLY PRINTED
    |--------------------------------------------------------------------------
    */

    /*
     * Semester I and Semester II
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    1,
                    $semesterData[1]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    2,
                    $semesterData[2]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester III and Semester IV
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    3,
                    $semesterData[3]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    4,
                    $semesterData[4]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester V and Semester VI
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    5,
                    $semesterData[5]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    6,
                    $semesterData[6]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester VII and Semester VIII
     */
    $html .= '
    <table class="semester-pair">
        <tr><td class="semester-left">' .$buildSemesterBlock(7,$semesterData[7]) . '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    8,
                    $semesterData[8]
                ) .
            '</td>
        </tr>
    </table>';

    $html .= '
        <table class="signature-table">
            <tr>
                <td class="signature-left">
                    Controller of Examinations
                </td>

                <td class="signature-right">
                    Principal
                </td>
            </tr>
        </table>
<br><br>
        <div class="abbreviation">
            <strong>Abbreviations used:</strong><br>

            CR- Subject Credit,
            T- Theory,
            P- Practical,
            MSE- Mid Semester Examination,
            CIE- Continuous Internal Evaluation,
            ESE- End Semester Examination,
            TO- Total Obtained Mark,
            TM- Total Maximum Mark,
            DPVV- Daily Performance &amp; Viva Voce,
            LR- Laboratory Record,
            ESLE- End Semester Laboratory Examination,
            AT- Attendance,
            INT- Internal,
            EXT- External,
            QZ- Quiz,
            CGPA- Cumulative Grade Point Average,
            SGPA- Semester Grade Point Average.
        </div>

    </div>';

    /*
    |--------------------------------------------------------------------------
    | PDF GENERATION
    |--------------------------------------------------------------------------
    */

    $mpdf = new mPDF(['utf-8','A3', 0,'',15,15,25,16,4,9,'P']);

    $mpdf->autoScriptToLang = true;
    $mpdf->autoLangToFont = true;

    $mpdf->AddPageByArray([
        'margin-left' => '7',
        'margin-right' => '3',
        'margin-top' => '10',
        'margin-bottom' => '2'
    ]);

    $mpdf->WriteHTML(
        '<watermarkimage src="' .
        $imgSrcOpacity .
        '" alpha="0.2" size="50,50"/>'
    );

    $mpdf->showWatermarkImage = true;

    $mpdf->WriteHTML($html);

    $mpdf->Output(
        $title . '.pdf',
        'I'
    );

    Yii::$app->end();
}
public function actionCheckBtechResultBeforePdf()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $studentId = (int) Yii::$app->request->post('student_id');

    if ($studentId <= 0) {
        return [
            'success' => false,
            'message' => 'Invalid student ID.',
        ];
    }

    $stuMast = \app\modules\student\models\StuMaster::findOne(
        $studentId
    );

    if ($stuMast === null) {
        return [
            'success' => false,
            'message' => 'Student master record not found.',
        ];
    }

    $stuInfo = \app\modules\student\models\StuInfo::find()
        ->where([
            'stu_info_stu_master_id' => $studentId
        ])
        ->one();

    if ($stuInfo === null) {
        return [
            'success' => false,
            'message' => 'Student information record not found.',
        ];
    }

    $mismatches = [];
    $matchedCount = 0;
    $checkedCount = 0;

    /*
    |--------------------------------------------------------------------------
    | COMPARE GRADES SEMESTER 1 TO 8
    |--------------------------------------------------------------------------
    */

    for ($semester = 1; $semester <= 8; $semester++) {

        $autonomousMarks =
            \app\modules\academics\models\AutonomousMarks::find()
            ->where([
                'stu_id' => $studentId,
                'semester' => $semester
            ])
            ->andWhere([
                'in',
                'subject_type',
                ['T', 'L']
            ])
            ->all();

        foreach ($autonomousMarks as $autonomousMark) {

            $subjectCode = trim(
                (string) $autonomousMark->subject_code
            );

            if ($subjectCode === '') {
                continue;
            }

            $checkedCount++;

            $studentVisibleMark =
                \app\modules\academics\models\UniversityMarks::find()
                ->where([
                    'stu_regno' => $stuInfo->stu_unique_id,
                    'stu_semester' => $semester,
                    'paper_code' => $subjectCode,
                    'status' => '0'
                ])
                ->orderBy([
                    'sl_no' => SORT_DESC
                ])
                ->one();

            $calculatedGrade = strtoupper(
                trim((string) $autonomousMark->grade)
            );

            $studentVisibleGrade =
                $studentVisibleMark !== null
                    ? strtoupper(
                        trim(
                            (string) $studentVisibleMark->grade
                        )
                    )
                    : null;

            if (
                $studentVisibleGrade !== null &&
                $calculatedGrade === $studentVisibleGrade
            ) {
                $matchedCount++;
                continue;
            }

            $mismatches[] = [
                'type' => 'Grade',
                'semester' => $semester,
                'subject_code' => $subjectCode,
                'calculated_value' => $calculatedGrade !== ''
                    ? $calculatedGrade
                    : '-',
                'student_value' => $studentVisibleGrade !== null &&
                    $studentVisibleGrade !== ''
                        ? $studentVisibleGrade
                        : 'Not Found',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATE CHECKER CGPA FROM AUTONOMOUS MARKS
    |--------------------------------------------------------------------------
    */

    $checkerWeightedSgpa = 0;
    $checkerTotalCredit = 0;

    for ($semester = 1; $semester <= 8; $semester++) {

        $sgpaRecord =
            \app\modules\academics\models\AutonomousMarks::find()
            ->where([
                'stu_id' => $studentId,
                'semester' => $semester,
                'subject_type' => null
            ])
            ->one();

        if (
            $sgpaRecord === null ||
            !is_numeric($sgpaRecord->sgpa)
        ) {
            continue;
        }

        $semesterCredit =
            \app\modules\academics\models\AutonomousMarks::find()
            ->where([
                'stu_id' => $studentId,
                'semester' => $semester
            ])
            ->andWhere([
                'in',
                'subject_type',
                ['T', 'L']
            ])
            ->sum('subject_credit');

        $semesterCredit = is_numeric($semesterCredit)
            ? (float) $semesterCredit
            : 0;

        if ($semesterCredit <= 0) {
            continue;
        }

        $checkerWeightedSgpa +=
            (float) $sgpaRecord->sgpa *
            $semesterCredit;

        $checkerTotalCredit += $semesterCredit;
    }

    $checkerCgpa = $checkerTotalCredit > 0
        ? round(
            $checkerWeightedSgpa / $checkerTotalCredit,
            2
        )
        : null;

    /*
    |--------------------------------------------------------------------------
    | STUDENT-VISIBLE CGPA
    |--------------------------------------------------------------------------
    */

    $publishedCgpa =
        \app\modules\academics\models\UniversityMarks::find()
        ->where([
            'stu_regno' => $stuInfo->stu_unique_id,
            'paper_code' => 'CGPA'
        ])
        ->orderBy([
            'sl_no' => SORT_DESC
        ])
        ->one();

    $studentCgpa =
        $publishedCgpa !== null &&
        is_numeric($publishedCgpa->grade)
            ? round((float) $publishedCgpa->grade, 2)
            : null;

    $cgpaMatched =
        $checkerCgpa !== null &&
        $studentCgpa !== null &&
        $checkerCgpa == $studentCgpa;

    if (!$cgpaMatched) {
        $mismatches[] = [
            'type' => 'CGPA',
            'semester' => '-',
            'subject_code' => 'CGPA',
            'calculated_value' => $checkerCgpa ?? 'Not Found',
            'student_value' => $studentCgpa ?? 'Not Found',
        ];
    }

    return [
        'success' => true,
        'student_name' => trim(
            $stuInfo->stu_first_name . ' ' .
            $stuInfo->stu_middle_name . ' ' .
            $stuInfo->stu_last_name
        ),
        'registration_number' => $stuInfo->stu_unique_id,
        'checked_count' => $checkedCount,
        'matched_count' => $matchedCount,
        'mismatch_count' => count($mismatches),
        'mismatches' => $mismatches,
        'checker_cgpa' => $checkerCgpa,
        'student_cgpa' => $studentCgpa,
        'cgpa_matched' => $cgpaMatched,
    ];
}
private function adjustOldEodTheoryMarksByGrade(
    $grade,
    $mse,
    $cie,
    $ese
) {
    /*
     * Grade ranges for total out of 200
     */
    $ranges = [
        'D' => [0, 99],
        'C' => [100, 119],
        'B' => [120, 139],
        'A' => [140, 159],
        'E' => [160, 179],
        'O' => [180, 200],
    ];

    $grade = strtoupper(trim((string)$grade));

    /*
     * Current calculated components
     */
    $mse = is_numeric($mse)
        ? (int) round($mse)
        : 0;

    $cie = is_numeric($cie)
        ? (int) round($cie)
        : 0;

    $ese = is_numeric($ese)
        ? (int) round($ese)
        : 0;

    /*
     * Hard component limits
     */
    $mse = max(0, min(50, $mse));
    $cie = max(0, min(50, $cie));
    $ese = max(0, min(100, $ese));

    $oldMse = $mse;
    $oldCie = $cie;

    /*
     * Unknown grade -> don't adjust
     */
    if (!isset($ranges[$grade])) {
        return [
            'mse' => $mse,
            'cie' => $cie,
            'ese' => $ese,
            'internal' => $mse + $cie,
            'total' => $mse + $cie + $ese,
            'adjusted' => false,
        ];
    }

    [$gradeMin, $gradeMax] = $ranges[$grade];

    $currentInternal = $mse + $cie;
    $currentTotal = $currentInternal + $ese;

    /*
     * Already correct according to grade.
     * Keep original calculated values.
     */
    if (
        $currentTotal >= $gradeMin &&
        $currentTotal <= $gradeMax
    ) {
        return [
            'mse' => $mse,
            'cie' => $cie,
            'ese' => $ese,
            'internal' => $currentInternal,
            'total' => $currentTotal,
            'adjusted' => false,
            'grade_min' => $gradeMin,
            'grade_max' => $gradeMax,
        ];
    }

    /*
     * Minimum possible alteration:
     *
     * Below range -> use minimum grade total
     * Above range -> use maximum grade total
     */
    if ($currentTotal < $gradeMin) {
        $targetTotal = $gradeMin;
    } else {
        $targetTotal = $gradeMax;
    }

    /*
     * ESE is trusted and never changed.
     */
    $requiredInternal = $targetTotal - $ese;

    /*
     * MSE + CIE can only be 0..100.
     */
    $requiredInternal = max(
        0,
        min(100, $requiredInternal)
    );

    /*
     * Preserve existing MSE:CIE proportion wherever possible.
     */
    $oldInternal = $mse + $cie;

    if ($oldInternal > 0) {

        $mseRatio = $mse / $oldInternal;

        $newMse = (int) round(
            $requiredInternal * $mseRatio
        );

        $newCie = $requiredInternal - $newMse;

    } else {

        /*
         * No existing proportion available.
         * Use a slightly unequal split.
         */
        $newMse = (int) ceil(
            $requiredInternal * 0.51
        );

        $newCie = $requiredInternal - $newMse;
    }

    /*
     * MSE cannot exceed 50.
     */
    if ($newMse > 50) {

        $extra = $newMse - 50;

        $newMse = 50;
        $newCie += $extra;
    }

    /*
     * CIE cannot exceed 50.
     */
    if ($newCie > 50) {

        $extra = $newCie - 50;

        $newCie = 50;
        $newMse += $extra;
    }

    $newMse = max(0, min(50, $newMse));
    $newCie = max(0, min(50, $newCie));

    /*
     * Avoid MSE == CIE when mathematically possible,
     * without changing internal total.
     */
    if (
        $newMse === $newCie &&
        $requiredInternal > 1
    ) {

        if ($newMse < 50 && $newCie > 0) {

            $newMse++;
            $newCie--;

        } elseif ($newCie < 50 && $newMse > 0) {

            $newMse--;
            $newCie++;
        }
    }

    $newInternal = $newMse + $newCie;
    $newTotal = $newInternal + $ese;

    return [
        'mse' => $newMse,
        'cie' => $newCie,
        'ese' => $ese,

        'internal' => $newInternal,
        'total' => $newTotal,

        'adjusted' =>
            $newMse !== $oldMse ||
            $newCie !== $oldCie,

        'old_mse' => $oldMse,
        'old_cie' => $oldCie,

        'grade_min' => $gradeMin,
        'grade_max' => $gradeMax,
    ];
}
}