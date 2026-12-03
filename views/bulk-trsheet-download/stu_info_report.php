<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\City;
use app\models\State;
use app\models\Country;
use yii\web\Controller;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversitySubjects;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Student TR Sheet Report ');
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = Batches::findOne($batch)->batch_name;
if ($semester=='1'){
$this->params['breadcrumbs'][] = "1st Semester"; 
$sm="1ST";
}
else if ($semester=='2'){
$this->params['breadcrumbs'][] = "2nd Semester";  
$sm="2ND";
}
else if ($semester=='3'){
$this->params['breadcrumbs'][] = "3rd Semester";    
$sm="3RD";
}
else
{
$this->params['breadcrumbs'][] = $semester."th Semester";    
$sm=$semester."TH";
}

if($sectionorhouse == 'S')
{
    $this->params['breadcrumbs'][] = SectionDefined::findOne($sectionorhouseid)->section_name;   
    $ea=SectionDefined::findOne($sectionorhouseid)->section_name;
}
else
{
     $this->params['breadcrumbs'][] = HouseDefined::findOne($sectionorhouseid)->section_name; 
     $ea=HouseDefined::findOne($sectionorhouseid)->section_name;
}




?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title."/ ".Batches::findOne($batch)->batch_name."/ ".$sm." Semester/ ".$ea ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['bulk-trsheet-download/index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'TR Sheet Report',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
                if(!empty($student_data) && !empty($selected_list))
                {
                    $sturegdarray=array();
                    foreach($student_data as $t=>$sd)
                    {
                    $sturegdarray[]=StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id;    
                    }
                }
               
                if(!empty($student_data) && !empty($selected_list))
                {
                    
                    
                	$s_info = new StuInfo();
                	echo "<table class ='table-bordered table table-striped' id='tbl'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Branch')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Registration No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Student Name')."</th>";
                    
                    $papersare=UniversityMarks::find()->select('paper_code')->andWhere(['stu_regno'=>$sturegdarray])->andWhere(['stu_semester'=>$semester])->andWhere(['<>','paper_code','SGPA'])->groupBy('paper_code')->all();
                    
                   
                    if(!is_null($papersare))
                    {
                        foreach ($papersare as $p)
                        {
                            if (isset($p->paper_code))
                            {
                                $ra=UniversitySubjects::find()->andWhere(['subject_code'=>$p->paper_code])->One();
                                if(isset($ra))
                        echo "<th class='text-center'>".$p->paper_code."<br>".$ra->subject_name."</th>";
                            }
                        }
                    }
                     echo "<th class='text-center'>SGPA</th>";
                    echo "</tr>";
                    
                	$i = 1;
                	
                	foreach($student_data as $t=>$sd)
                	{
                   $stuk=$sd['stu_unique_id']; 
                   $secma=SectionMaster::find()->andWhere(['section_master_id'=>$sd['stu_master_branch_id']])->One();
                   $j=0;    
                       
                 echo "<tr><th class='text-center'>".$i++."</th>";
                  echo "<th class='text-center'>".$secma->section_master_name."</th>";
                	echo "<td class='text-center'>".$stuk."</td>";
                    echo "<td class='text-center'>".$sd['stu_first_name']." ".$sd['stu_middle_name']." ".$sd['stu_last_name']."</td>";
                   
                    if(isset($papersare))
                    {
                        foreach ($papersare as $p)
                        {
                            $j++;
                        $mymark=UniversityMarks::find()->andWhere(['stu_regno'=>$stuk,'stu_semester'=>$semester,'paper_code'=>$p->paper_code])->orderBy(['sl_no'=>SORT_DESC])->One();
                        if(isset($mymark->grade))
                        {
                            
                            echo "<td class='text-center'>".$mymark->grade."</td>";
                        
                        }
                        else
                        {
                        $id="j".$i."_".$j;
                        
                        echo "<td class='text-center' id='$id'><select id='ins' onchange=\"recp(this,'$id','$stuk',$semester,'$p->paper_code')\"><option value=''>-</option><option value='S'>ABSENT</option><option value='M'>MALPRACTICE</option></select></td>";
                        }
                        
                        }
                    }
                    $mysgpa=UniversityMarks::find()->andWhere(['stu_regno'=>$stuk,'stu_semester'=>$semester,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->One();
                    
                   if(isset($mysgpa))
                            echo "<td class='text-center'>".round($mysgpa->grade,2)."</td>";
                            else
                            echo "<td class='text-center'>-</td>";
                   
                    echo "</tr>";

                	}

                    
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>

<script type="text/javascript">

function recp($this,elm,regd,sem,pcode){
    var grade=$this.value;
    $.ajax({
    type:'post',
        url:'result_insert.php', 
        data:{id: grade, reg: regd, s:sem, p:pcode},
        success:function(msg){
        if (msg=='')
        {
        alert ('Error!!');
               }
        else
        {
          
        document.getElementById(elm).innerHTML=msg;
        }
        }
 });
}

</script>
