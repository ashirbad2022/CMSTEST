<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpAddress;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpDepartment;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\UniversitySubjects;

$this->title = Yii::t('report', 'Paper Evaluation Report (for Remuneration)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
if($mode==1){$print="End Semester Evaluation";}
else if($mode==2){$print="Improvement Evaluation";}
else if($mode==3){$print="Rechecking Evaluation";}
else if($mode==4){$print="All Categories";}
?>
<style>
.example-date {
    background-color: #987;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}
.examplesunday-date {
    background-color: #DA8C52;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}
.exampleholiday-date {
    background-color: #F9C196;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}

.example-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.example-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.example-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.example-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}


.examplesunday-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.examplesunday-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.examplesunday-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.examplesunday-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}


.exampleholiday-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.exampleholiday-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.exampleholiday-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.exampleholiday-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}

</style>
<div class="row">
  <div class="col-xs-12">
     <div class="box box-primary">

       <div class="box-header">
	          <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $print ?>&nbsp;&nbsp;<?php echo "(".Yii::$app->formatter->asDate($fromdate, 'dd-MM-yyyy')." - ".Yii::$app->formatter->asDate($todate, 'dd-MM-yyyy').")";?></h3>
          <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
          	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> '.Yii::t('report', "Back"), ['index'], ['class'=>'btn btn-back', 'style'=>'color:#fff']);?> &nbsp;
            
          </div> <!-- box-tools -->
        </div><!-- /.box-header -->

 <div class="box-body table-responsive no-padding">
 <?php 



if($mode==1)
{
    $total=0;
    $query = new \yii\db\Query();
    		$query->select('emaster.subject_code,emaster.eval_by,emaster.semester')
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','copied_for_recheck'=>'N'])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['>','emaster.eval_by',0])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.subject_code,emaster.eval_by,emaster.semester');
$command=$query->createCommand();
$data=$command->queryAll();

$query2 = new \yii\db\Query();
$query2->select('emaster.subject_code,emaster.eval_by,emaster.semester')
                ->from('evaluator_master_recheckcopy emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y'])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['>','emaster.eval_by',0])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.subject_code,emaster.eval_by,emaster.semester');
$command2=$query2->createCommand();
$data2=$command2->queryAll();

$array3=array();
$array3=array_merge(array_values($data), array_values($data2));

$sl=0;
if(!is_null($array3))
{
    echo "<table class ='table-bordered table table-striped'>";
	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Faculty Name.')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Subject Name')."</th><th class='text-center'>".Yii::t('report', 'No. of Papers Evaluated')."</th></tr>";

foreach($array3 as $d)
{
     $query3 = new \yii\db\Query();
    		$query3->select('emaster.stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['emaster.eval_by'=>$d['eval_by']])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.stu_regd');
$command3=$query3->createCommand();
$data3=$command3->queryAll();


$query4 = new \yii\db\Query();
    		$query4->select('emaster.stu_regd')->distinct()
                ->from('evaluator_master_recheckcopy emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['emaster.eval_by'=>$d['eval_by']])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.stu_regd');
$command4=$query4->createCommand();
$data4=$command4->queryAll();

   if (!is_null($data3) || !is_null($data4)) {

    $val = 0;

    if (!is_null($data3)) {
        $val += count($data3);
    }

    if (!is_null($data4)) {
        $val += count($data4);
    }

    // Fetch subject safely
    $subject = UniversitySubjects::findOne(['subject_code' => $d['subject_code']]);
    $subject_name = $subject ? $subject->subject_name : 'N/A';

    // Fetch employee only once (IMPORTANT optimization)
    $empMaster = EmpMaster::findOne(['emp_master_user_id' => $d['eval_by']]);
    $empInfo = $empMaster ? EmpInfo::findOne(['emp_info_emp_master_id' => $empMaster->emp_master_id]) : null;

    $emp_name = $empInfo 
        ? $empInfo->emp_title . " " . $empInfo->emp_first_name . " " . $empInfo->emp_middle_name . " " . $empInfo->emp_last_name
        : 'Unknown';

    $sl++;

    echo "<tr>
        <td class='text-center'>" . Yii::t('report', $sl) . "</td>
        <td class='text-center'>" . $emp_name . "</td>
        <td class='text-center'>" . Yii::t('report', $d['semester']) . "</td>
        <td class='text-center'>" . $subject_name . "</td>
        <th class='text-center'>" . $val . "</th>
    </tr>";

    $total += $val;
}
}

  echo "<tr><th class='text-center' colspan='4'></th><th class='text-center'>".$total."</th></tr>"; 
  echo "</table>";
}

}


if($mode==3)
{
    $total=0;
    $query = new \yii\db\Query();
    		$query->select('emaster.subject_code,emaster.eval_by,emaster.semester')
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','copied_for_recheck'=>'Y'])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['>','emaster.eval_by',0])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.subject_code,emaster.eval_by,emaster.semester');
$command=$query->createCommand();
$data=$command->queryAll();



$sl=0;
if(!is_null($data))
{
    echo "<table class ='table-bordered table table-striped'>";
	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Faculty Name.')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Subject Name')."</th><th class='text-center'>".Yii::t('report', 'No. of Papers Evaluated')."</th></tr>";

foreach($data as $d)
{
     $query3 = new \yii\db\Query();
    		$query3->select('emaster.stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'Y','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['emaster.eval_by'=>$d['eval_by']])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.stu_regd');
$command3=$query3->createCommand();
$data3=$command3->queryAll();




    if (!is_null($data3)) {

    // Fetch employee safely (ONLY ONCE)
    $empMaster = EmpMaster::findOne(['emp_master_user_id' => $d['eval_by']]);
    $empInfo = $empMaster ? EmpInfo::findOne(['emp_info_emp_master_id' => $empMaster->emp_master_id]) : null;

    $emp_name = $empInfo
        ? $empInfo->emp_title . " " . $empInfo->emp_first_name . " " . $empInfo->emp_middle_name . " " . $empInfo->emp_last_name
        : 'Unknown';

    // Fetch subject safely
    $subject = UniversitySubjects::findOne(['subject_code' => $d['subject_code']]);
    $subject_name = $subject ? $subject->subject_name : 'N/A';

    $sl++;

    echo "<tr>
        <td class='text-center'>" . Yii::t('report', $sl) . "</td>
        <td class='text-center'>" . $emp_name . "</td>
        <td class='text-center'>" . Yii::t('report', $d['semester']) . "</td>
        <td class='text-center'>" . $subject_name . "</td>
        <th class='text-center'>" . count($data3) . "</th>
    </tr>";

    $total += count($data3);
}
}

  echo "<tr><th class='text-center' colspan='4'></th><th class='text-center'>".$total."</th></tr>"; 
  echo "</table>";
}

}

	
if($mode==2)
{
    $total=0;
    $query = new \yii\db\Query();
    		$query->select('emaster.subject_code,emaster.eval_by,emaster.semester')
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','copied_for_recheck'=>'N'])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['>','emaster.eval_by',0])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.subject_code,emaster.eval_by,emaster.semester');
$command=$query->createCommand();
$data=$command->queryAll();

$query2 = new \yii\db\Query();
$query2->select('emaster.subject_code,emaster.eval_by,emaster.semester')
                ->from('evaluator_master_recheckcopy emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y'])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['>','emaster.eval_by',0])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])
                ->groupBy('emaster.subject_code,emaster.eval_by,emaster.semester');
$command2=$query2->createCommand();
$data2=$command2->queryAll();

$array3=array();
$array3=array_merge(array_values($data), array_values($data2));

$sl=0;
if(!is_null($array3))
{
    echo "<table class ='table-bordered table table-striped'>";
	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Faculty Name.')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Subject Name')."</th><th class='text-center'>".Yii::t('report', 'No. of Papers Evaluated')."</th></tr>";

foreach($array3 as $d)
{
    $imp=0;
     $query3 = new \yii\db\Query();
    		$query3->select('emaster.stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['emaster.eval_by'=>$d['eval_by']])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')]);
$command3=$query3->createCommand();
$data3=$command3->queryAll();


$query4 = new \yii\db\Query();
    		$query4->select('emaster.stu_regd')->distinct()
                ->from('evaluator_master_recheckcopy emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name',''])
                ->andWhere(['emaster.eval_by'=>$d['eval_by']])
                ->andWhere(['>=','emaster.evl_at',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])
                ->andWhere(['<=','emaster.evl_at',Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')]);
$command4=$query4->createCommand();
$data4=$command4->queryAll();

$array5=array();
$array5=array_merge(array_values($data3), array_values($data4));


$temp=array();
foreach ($array5 as $a5)
{
    
    $temp[]=$a5['stu_regd'];
    
}


 $query5 = new \yii\db\Query();
    		$query5->select('emaster.stu_regd')
                ->from('evaluator_master emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['IN','emaster.stu_regd',$temp])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name','']);
$command5=$query5->createCommand();
$data5=$command5->queryAll();
$query6 = new \yii\db\Query();
    		$query6->select('emaster.stu_regd')
                ->from('evaluator_master_recheckcopy emaster')
                ->where(['<>','emaster.stu_code',''])
                ->andWhere(['>=','emaster.mark_secured',0])
                ->andWhere(['IN','emaster.stu_regd',$temp])
                ->andWhere(['emaster.is_saved'=>'Y','emaster.is_file_available'=>'Y','emaster.copied_for_recheck'=>'N','emaster.subject_code'=>$d['subject_code'],'emaster.semester'=>$d['semester']])
                ->andWhere(['<>','emaster.folder_name','']);
$command6=$query6->createCommand();
$data6=$command6->queryAll();


$array6=array();
$array6=array_merge(array_values($data5), array_values($data6));

$imp=count($array6)-count($array5);

if ($imp > 0) {

    // Fetch employee safely (only once)
    $empMaster = EmpMaster::findOne(['emp_master_user_id' => $d['eval_by']]);
    $empInfo = $empMaster ? EmpInfo::findOne(['emp_info_emp_master_id' => $empMaster->emp_master_id]) : null;

    $emp_name = $empInfo
        ? trim($empInfo->emp_title . " " . $empInfo->emp_first_name . " " . $empInfo->emp_middle_name . " " . $empInfo->emp_last_name)
        : 'Unknown';

    // Fetch subject safely
    $subject = UniversitySubjects::findOne(['subject_code' => $d['subject_code']]);
    $subject_name = $subject ? $subject->subject_name : 'N/A';

    $sl++;

    echo "<tr>
        <td class='text-center'>" . Yii::t('report', $sl) . "</td>
        <td class='text-center'>" . $emp_name . "</td>
        <td class='text-center'>" . Yii::t('report', $d['semester']) . "</td>
        <td class='text-center'>" . $subject_name . "</td>
        <th class='text-center'>" . $imp . "</th>
    </tr>";

    $total += $imp;
    unset($imp);
}




   
     
   
    
}

  echo "<tr><th class='text-center' colspan='4'></th><th class='text-center'>".$total."</th></tr>"; 
  echo "</table>";
}

}
?>
</div></div>
</div> <!---/end box-body--->
</div> <!---/end box--->

