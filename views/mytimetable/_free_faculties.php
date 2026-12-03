<?php
ini_set('max_execution_time', 0);
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\newleave\models\LvClassAdjustment;

$this->title = Yii::t('fees', 'Faculties Without Academic Load and Not on Leave');
$this->params['breadcrumbs'][]= Yii::t('report', 'Academics');
$this->params['breadcrumbs'][]= $this->title;

if (isset($d) AND isset($fm) AND isset($tm))
{
    $this->params['breadcrumbs'][] = Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." ".$fm."-".$tm;
    $dayofweek = date('w', strtotime($d));
}
?>

<div class="row">
    <?php
    if (isset($d) AND isset($fm) AND isset($tm))
    {
        echo "<center><h3>".Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." ".$fm."-".$tm."</h3></center>";
    }
    ?>
    <script src="tinymce/js/tinymce/tinymce.min.js"></script>
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
                    <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['mytimetable/faculty-exam'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
                </div>
            </div>

            <div class="box-body table-responsive no-padding">
                <?php
                    echo "<fieldset><table class ='table-bordered table table-striped'>";
                    if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                    {?>
                        <form action='/index.php?r=academics%2Fmytimetable%2Fexam-duty-mail' method='post'><div class='checkbox'>
                    <?php
                    }

                    echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Faculty Name')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Department')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Contact No.')."</th>";

                    if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                    {
                        echo "<th><input type='checkbox' class='checkall' id='check_all_id'>
                        <label for='check_all_id'> Select/Deselect All</label></th>";
                        echo "<th>Room No.</th>";
                    }

                    echo "</tr>";
                    echo "<tr><th class='text-left' colspan=6><font color='blue'>TEACHING STAFFS</font></th></tr>";
                    $i = 0;

                    $alldata=EmpMaster::find()
                        ->joinWith('empMasterEmpInfo')
                        ->joinWith('empMasterDepartment')
                        ->andWhere(['emp_master.is_status'=>'0'])
                        ->andWhere(['emp_master.emp_master_status_id'=>[1,8]])
                        ->andWhere(['emp_master_category_id'=>'1'])
                        ->andWhere(['NOT LIKE','emp_first_name','NF1_'])
                        ->andWhere(['NOT LIKE','emp_first_name','NF2_'])
                        ->andWhere(['NOT LIKE','emp_first_name','NF'])
                        ->andWhere(['NOT LIKE','emp_first_name','Lab Assistant'])
                        ->andWhere(['NOT LIKE','emp_first_name','Guest'])
                        ->andWhere(['NOT LIKE','emp_first_name','GF'])
                        ->andWhere(['NOT LIKE','emp_last_name','DDU-GKY'])
                        ->andWhere(['NOT LIKE','emp_first_name','CA'])
                        ->andWhere(['NOT LIKE','emp_first_name','SD'])
                        ->andWhere(['emp_department.hide_fromload'=>'N'])
                        ->orderBy(['emp_department_name'=>SORT_ASC,'emp_first_name'=>SORT_ASC])
                        ->all();

                    foreach($alldata as $ad)
                    {
                        $isexist=Tablesheetpublic::find()
                            ->andWhere(['tt_day'=>$dayofweek])
                            ->andWhere(['faculty_namett'=>$ad->emp_master_user_id])
                            ->all();

                        $isonleave = \app\modules\newleave\models\LvLeaveMaster::find()
                            ->andWhere(['<=', 'start_date', Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                            ->andWhere(['>=', 'end_date', Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                            ->andWhere(['<>', 'is_status', 3])
                            ->andWhere(['leave_applied_emp_id' => $ad->emp_master_id])
                            ->one();

                        $hasanyduty=\app\modules\academics\models\ExamdutyAllotment::find()
                            ->andWhere(['date_exam'=>Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                            ->andWhere(['alloted_to'=>$ad->emp_master_user_id])
                            ->one();

                     $classAdjustment = LvClassAdjustment::find()
    ->andWhere(['adjusted_faculty_id' => $ad->emp_master_id])
    ->andWhere([
        'class_date' => Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')
    ])
    ->andWhere(['is_status' => [0,1]])
    ->andWhere([
        'or',
        ['between', 'class_start_time', $fm, $tm],
        ['between', 'class_end_time', $fm, $tm],
        [
            'and',
            ['<=', 'class_start_time', $fm],
            ['>=', 'class_end_time', $tm]
        ]
    ])
    ->all();

                        $classAdjustmentHtml = '';

if (!empty($classAdjustment)) {

    foreach ($classAdjustment as $ca) {

        $classAdjustmentHtml .=
            "<br>
            <span style='color:#fff;
                         background:#ff9800;
                         padding:4px 8px;
                         border-radius:6px;
                         font-weight:bold;
                         display:inline-block;
                         margin-top:4px;'>

                Adjusted Class :
                ".$ca->class_type."
                (".$ca->class_start_time." - ".$ca->class_end_time.")

            </span>";
    }
}

                        $rowHighlightStyle = !empty($classAdjustment)
                            ? "style='background:#fff4cc;'"
                            : "";

                        if(count($isexist)==0 AND !isset($isonleave->leave_id))
                        {
                            $i++;
                            echo "<tr ".$rowHighlightStyle."><td class='text-left'>".$i."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name."<br>"." "
                            .($hasanyduty
                                ? "<span style='color:white;
                                                background-color:red;
                                                padding:4px 8px;
                                                border-radius:6px;
                                                font-weight:bold;'>
                                      ".$hasanyduty->duty_type." from ".$hasanyduty->timefrom." - ".$hasanyduty->timeto."
                                   </span>"
                                : ""
                             )
                            .$classAdjustmentHtml
                            ."</td><td class='text-left'>".$ad->empMasterDepartment->emp_department_name."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_mobile_no."</td>";

                            if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                            {
                                echo "<td><input type='checkbox' name='dem_id[]' value=".$ad->empMasterEmpInfo->emp_info_emp_master_id." checked='checked'></td>";
                                echo "<td><input type='text' name='room_nos_".$ad->empMasterEmpInfo->emp_info_emp_master_id."' value=''></td>";
                            }

                            echo "</tr>";
                        }
                        else
                        {
                            $counter=0;
                            foreach($isexist as $ie)
                            {
                                if(strtotime($ie->timefrom)>=strtotime($fm) AND strtotime($ie->timeto)<=strtotime($tm))
                                {
                                    $counter++;
                                }
                            }

                            if($counter==0 AND !isset($isonleave->leave_id))
                            {
                                $i++;
                                echo "<tr ".$rowHighlightStyle."><td class='text-left'>".$i."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name."<br>"." "
                                .($hasanyduty
                                    ? "<span style='color:white;
                                                    background-color:red;
                                                    padding:4px 8px;
                                                    border-radius:6px;
                                                    font-weight:bold;'>
                                          ".$hasanyduty->duty_type." from ".$hasanyduty->timefrom." - ".$hasanyduty->timeto."
                                       </span>"
                                    : ""
                                 )
                                .$classAdjustmentHtml
                                ."</td><td class='text-left'>".$ad->empMasterDepartment->emp_department_name."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_mobile_no."</td>";

                                if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                                {
                                    echo "<td><input type='checkbox' name='dem_id[]' value=".$ad->empMasterEmpInfo->emp_info_emp_master_id." checked='checked'></td>";
                                    echo "<td><input type='text' name='room_nos_".$ad->empMasterEmpInfo->emp_info_emp_master_id."' value=''></td>";
                                }

                                echo "</tr>";
                            }
                        }
                    }

                    $i=0;
                    if($ad==1)
                    {
                        echo "<tr><th class='text-left' colspan=6><font color='red'>NON TEACHING STAFFS</font></th></tr>";
                        $alldata=EmpMaster::find()
                            ->joinWith('empMasterEmpInfo')
                            ->joinWith('empMasterDepartment')
                            ->andWhere(['emp_master.is_status'=>'0'])
                            ->andWhere(['emp_master.emp_master_status_id'=>[1,8]])
                            ->andWhere(['<>','emp_master_category_id','1'])
                            ->andWhere(['NOT LIKE','emp_first_name','NF1_'])
                            ->andWhere(['NOT LIKE','emp_first_name','NF2_'])
                            ->andWhere(['NOT LIKE','emp_first_name','NF'])
                            ->andWhere(['NOT LIKE','emp_first_name','Lab Assistant'])
                            ->andWhere(['NOT LIKE','emp_first_name','Guest'])
                            ->andWhere(['NOT LIKE','emp_first_name','GF'])
                            ->andWhere(['NOT LIKE','emp_last_name','DDU-GKY'])
                            ->andWhere(['NOT LIKE','emp_first_name','CA'])
                            ->andWhere(['emp_department.hide_fromload'=>'N'])
                            ->orderBy(['emp_department_name'=>SORT_ASC,'emp_first_name'=>SORT_ASC])
                            ->all();

                        foreach($alldata as $ad)
                        {
                            $isexist=Tablesheetpublic::find()
                                ->andWhere(['tt_day'=>$dayofweek])
                                ->andWhere(['faculty_namett'=>$ad->emp_master_user_id])
                                ->all();

                            $isonleave = \app\modules\newleave\models\LvLeaveMaster::find()
                                ->andWhere(['<=', 'start_date', Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                                ->andWhere(['>=', 'end_date', Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                                ->andWhere(['<>', 'is_status', 3])
                                ->andWhere(['leave_applied_emp_id' => $ad->emp_master_id])
                                ->one();

                            $hasanyduty=\app\modules\academics\models\ExamdutyAllotment::find()
                                ->andWhere(['date_exam'=>Yii::$app->formatter->asDate($d, 'yyyy-MM-dd')])
                                ->andWhere(['alloted_to'=>$ad->emp_master_user_id])
                                ->one();

                            if(count($isexist)==0 AND !isset($isonleave->leave_id))
                            {
                                $i++;
                                echo "<tr><td class='text-left'>".$i."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name."<br>"." "
                                .($hasanyduty
                                    ? "<span style='color:white;
                                                    background-color:red;
                                                    padding:4px 8px;
                                                    border-radius:6px;
                                                    font-weight:bold;'>
                                          ".$hasanyduty->duty_type." from ".$hasanyduty->timefrom." - ".$hasanyduty->timeto."
                                       </span>"
                                    : ""
                                 )."</td><td class='text-left'>".$ad->empMasterDepartment->emp_department_name."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_mobile_no."</td>";

                                if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                                {
                                    echo "<td><input type='checkbox' name='dem_id[]' value=".$ad->empMasterEmpInfo->emp_info_emp_master_id." checked='checked'></td>";
                                    echo "<td><input type='text' name='room_nos_".$ad->empMasterEmpInfo->emp_info_emp_master_id."' value=''></td>";
                                }

                                echo "</tr>";
                            }
                            else
                            {
                                $counter=0;
                                foreach($isexist as $ie)
                                {
                                    if(strtotime($ie->timefrom)>=strtotime($fm) AND strtotime($ie->timeto)<=strtotime($tm))
                                    {
                                        $counter++;
                                    }
                                }

                                if($counter==0 AND !isset($isonleave->leave_id))
                                {
                                    $i++;
                                    echo "<tr><td class='text-left'>".$i."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name."<br>"." "
                                    .($hasanyduty
                                        ? "<span style='color:white;
                                                        background-color:red;
                                                        padding:4px 8px;
                                                        border-radius:6px;
                                                        font-weight:bold;'>
                                              ".$hasanyduty->duty_type." from ".$hasanyduty->timefrom." - ".$hasanyduty->timeto."
                                           </span>"
                                        : ""
                                     )."</td><td class='text-left'>".$ad->empMasterDepartment->emp_department_name."</td><td class='text-left'>".$ad->empMasterEmpInfo->emp_mobile_no."</td>";

                                    if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                                    {
                                        echo "<td><input type='checkbox' name='dem_id[]' value=".$ad->empMasterEmpInfo->emp_info_emp_master_id." checked='checked'></td>";
                                        echo "<td><input type='text' name='room_nos_".$ad->empMasterEmpInfo->emp_info_emp_master_id."' value=''></td>";
                                    }

                                    echo "</tr>";
                                }
                            }
                        }
                    }

                    if(Yii::$app->user->can('/academics/mytimetable/exam-duty-mail'))
                    {
                        $dutyTypes = [
                            ''             => '-- Select Duty Category --',
                            'Invigilation' => 'Invigilation (3 Hours)',
                            'Frisking'     => 'Frisking (1 Hour)',
                            'Squad'        => 'Squad (1.5 Hours)',
                            'Reliever'     => 'Reliever (1 Hour)',
                            'Modular'      => 'Modular (1 Hour)',
                        ];

                        echo '<tr>
                            <th colspan="6">
                                <div class="form-group">
                                    <label class="control-label"><b>Category of Duty</b></label>
                                    <select name="duty_type" class="form-control" required>';
                                        foreach ($dutyTypes as $key => $label) {
                                            echo '<option value="'.$key.'">'.$label.'</option>';
                                        }
                        echo '      </select>
                                </div>
                            </th>
                        </tr>';

                        echo '<tr><th colspan="6"><div class="col-xs-12 col-lg-12 no-padding">
                            <div class="col-sm-12">
                                <div class="form-group field-managepages-page_content">
                                    <label class="control-label" for="managepages-page_content"<br></label>
                                    <textarea rows="10" id="your_msg" class="form-control" name="your_msg" placeholder="Write here the message to be sent ...">
<font color="blue">Dear Madam / Sir,<br><br>

You are required to report at the examination cell for the {DUTY_TYPE} duty on date: '.Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." (".date('l', strtotime($d)).") ".$fm." - ".$tm.' for the _____________.<br><br>

Timing of Examination: _____ and <br>
Reporting Time: _____. <br><br>

Your confirmation of attendance would be greatly appreciated.<br><br>

In the unlikely event that an issue arises preventing you from attending, please notify us by clicking the link below.
<br>

<a href="{SITENAME}/index.php?r=academics%2Fdefault%2Fexam-duties" target="_blank">Click Here to Enter Reasons in CMS</a>
<br><br>
<font color="red">No other method of communication will be acknowledged or addressed.</font>
</font>
</textarea>

<div class="help-block"></div>
</div></div></div></th></tr>';

                        echo "<tr><th colspan=\"6\"><input type=\"hidden\" name=\"_csrf\" value=".Yii::$app->request->getCsrfToken().">
                        <input type='hidden' name='dateofexam' value=".$d.">
                        <input type='hidden' name='tfrom' value=".$fm.">
                        <input type='hidden' name='tto' value=".$tm.">
                        <input type=\"submit\" name=\"demand\" value=\"Send e-Mail\"></th></tr>";

                        echo "</div></form>";
                    }

                    echo "</div>";
                    echo "</table></fieldset>";
                ?>
            </div>
        </div>
    </div>
</div>

<script>
$(function () {
    $('.checkall').click(function () {
        $(this).parents('fieldset:eq(0)').find(':checkbox').prop('checked', this.checked);
        if(this.checked)
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",true);
        else
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",false);
    });
});

$(document).ready(function(){
    $('.btn.generate').click(function (e) {
        if($("input[type=checkbox]:checked").length === 0)
        {
            e.preventDefault();
            alert("<?php echo Yii::t('report', 'Please select atleast one checkbox') ?>");
            return false;
        }
    });
});

tinymce.init({
    selector: '#your_msg',
    promotion: false,
    branding: false
});
</script>