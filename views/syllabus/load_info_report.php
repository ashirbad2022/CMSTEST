<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\academics\models\Tablesheet;
use app\modules\academics\models\SubjectClass;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('academics', 'Weekly Subject vs Hours Assigned and Allotted in Editing Timetable Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Syllabus')];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['syllabus/hours-assigned-report'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	               <?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'Weekly Subject vs Hours Assigned and Allotted in Editing Timetable Report',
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
                $choose=0;
                $sl=0;
                if(!is_null($selected_list))
                {
                    $allsems=Timetablemaster::find()->andWhere(['is_status'=>0])->orderBy(['tt_semester'=>SORT_ASC, 'tt_batch_id'=>SORT_ASC, 'tt_course_id'=>SORT_ASC])->all();
                    
                    	foreach($selected_list as $s)
                	{
                	    $choose++;
                	    $value=$s;
                	    
                	}
                	
                	if($choose==2)
                	{
                	    echo "<table class ='table-bordered table table-striped' id='tblx'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Course')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Section/House')."</th><th class='text-center'>".Yii::t('report', 'No.of Subjects<br><font color="blue">(As set during Allotment)</font>')."</th><th class='text-center'>".Yii::t('report', 'Total Hours<br> <font color="blue">(Default hours set in Allotment)</font>')."</th><th class='text-center'>".Yii::t('report', 'No.of Subjects<br><font color="red">(As per editing Timetable)</font>')."</th><th class='text-center'>".Yii::t('report', 'Total Hours<br><font color="red">(Editing Timetable)</font>')."</th></tr>";
                	if(!is_null($allsems))
                	{
                	foreach($allsems as $as)
                	{
                	    $sl++;
                	    $total_hours_public="";
                	    
                	  $no_of_subject=SubjectClass::find()->select('cs_subject_id')->andWhere(['cs_course_id'=>$as->tt_course_id,'cs_batch_id'=>$as->tt_batch_id,'cs_semester'=>$as->tt_semester,'cs_section_house_type'=>$as->tt_section_house_type,'cs_section_house_id'=>$as->tt_section_house_id])->distinct()->count();
                	  
                	 
                	  $load_in_public=SubjectClass::find()->andWhere(['cs_course_id'=>$as->tt_course_id,'cs_batch_id'=>$as->tt_batch_id,'cs_semester'=>$as->tt_semester,'cs_section_house_type'=>$as->tt_section_house_type,'cs_section_house_id'=>$as->tt_section_house_id])->sum('cs_teaching_hours');
                	  
                	   
                	 
                	    
                	    
                	    
                	    
                        
                        $subjectload_in_live=Tablesheet::find()->select(['subject_tt'])->andWhere(['course_tt'=>$as->tt_course_id,'batch_tt'=>$as->tt_batch_id,'semester_tt'=>$as->tt_semester,'sectionhousetype_tt'=>$as->tt_section_house_type,'sectionhousename_tt'=>$as->tt_section_house_id])->andWhere(['<>','subject_tt','0'])->andWhere(['<>','room_no','303'])->distinct()->all();
                        
                        
                        $noslive=0;
                	  $load_in_live=0;
                	  foreach($subjectload_in_live as $n_s)
                	  {
                	  $noslive++;
                	  }
                        
                        $load_in_live+=Tablesheet::find()->select(['cell','tt_day'])->andWhere(['course_tt'=>$as->tt_course_id,'batch_tt'=>$as->tt_batch_id,'semester_tt'=>$as->tt_semester,'sectionhousetype_tt'=>$as->tt_section_house_type,'sectionhousename_tt'=>$as->tt_section_house_id])->andWhere(['<>','subject_tt','0'])->andWhere(['<>','room_no','303'])->distinct()->count();
                	    $load_in_live=$load_in_live*30;
                	    $hours = floor($load_in_live / 60);
                        $minutes = ($load_in_live % 60);
                        
                        $total_hours_live=$hours.":".$minutes;
                        
                        if($load_in_public<2340 or $load_in_public>2340){$total_hours_public="<font color='red'>".$total_hours_public."</font>";}
                        if($load_in_live<2340 or $load_in_live>2340){$total_hours_live="<font color='red'>".$total_hours_live."</font>";}
                        
                	    echo "<tr><th class='text-center'>".Yii::t('report', $sl)."</th><td class='text-center'>".Yii::t('report', \app\modules\course\models\Courses::findOne($as->tt_course_id)->course_name)."</td><td class='text-center'>".Yii::t('report',$as->tt_semester)."</td><td class='text-center'>".Yii::t('report',$as->sectionhouseBy->section_name)."</td><td class='text-center'>".Yii::t('report', $no_of_subject)."</td><td class='text-center'>".Yii::t('report', $load_in_public)."</td><td class='text-center'>".Yii::t('report', $noslive)."</td><td class='text-center'>".Yii::t('report', $total_hours_live)."</td></tr>";   
                	}
                	}
                	echo "</table>"; 
                	}
                	else
                	{
                	    if($value=='v1')
                	    {
                	   echo "<table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Course')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Section/House')."</th><th class='text-center'>".Yii::t('report', 'No.of Subjects<br><font color="blue">(As set during Allotment)</font>')."</th><th class='text-center'>".Yii::t('report', 'Total Hours<br> <font color="blue">(Default hours set in Allotment)</font>')."</th></tr>";
                	if(!is_null($allsems))
                	{
                	foreach($allsems as $as)
                	{
                	    $sl++;
                	    
                	        $no_of_subject=SubjectClass::find()->select('cs_subject_id')->andWhere(['cs_course_id'=>$as->tt_course_id,'cs_batch_id'=>$as->tt_batch_id,'cs_semester'=>$as->tt_semester,'cs_section_house_type'=>$as->tt_section_house_type,'cs_section_house_id'=>$as->tt_section_house_id])->distinct()->count();
                	  
                	 
                	  $load_in_public=SubjectClass::find()->andWhere(['cs_course_id'=>$as->tt_course_id,'cs_batch_id'=>$as->tt_batch_id,'cs_semester'=>$as->tt_semester,'cs_section_house_type'=>$as->tt_section_house_type,'cs_section_house_id'=>$as->tt_section_house_id])->sum('cs_teaching_hours');
                        
                	    
                	    echo "<tr><th class='text-center'>".Yii::t('report', $sl)."</th><td class='text-center'>".Yii::t('report', \app\modules\course\models\Courses::findOne($as->tt_course_id)->course_name)."</td><td class='text-center'>".Yii::t('report',$as->tt_semester)."</td><td class='text-center'>".Yii::t('report',$as->sectionhouseBy->section_name)."</td><td class='text-center'>".Yii::t('report', $no_of_subject)."</td><td class='text-center'>".Yii::t('report', $load_in_public)."</td></tr>";   
                	}
                	}
                	echo "</table>"; 
                	 }
                	    else if($value=='v2')
                	    {
                	    echo "<table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Course')."</th><th class='text-center'>".Yii::t('report', 'Semester')."</th><th class='text-center'>".Yii::t('report', 'Section/House')."</th><th class='text-center'>".Yii::t('report', 'No.of Subjects<br><font color="red">(As per editing Timetable)</font>')."</th><th class='text-center'>".Yii::t('report', 'Total Hours<br><font color="red">(Editing Timetable)</font>')."</th></tr>";
                	if(!is_null($allsems))
                	{
                	foreach($allsems as $as)
                	{
                	    $sl++;
                	    
                	    
                	    $subjectload_in_live=Tablesheet::find()->select(['subject_tt'])->andWhere(['course_tt'=>$as->tt_course_id,'batch_tt'=>$as->tt_batch_id,'semester_tt'=>$as->tt_semester,'sectionhousetype_tt'=>$as->tt_section_house_type,'sectionhousename_tt'=>$as->tt_section_house_id])->andWhere(['<>','subject_tt','0'])->andWhere(['<>','room_no','303'])->distinct()->all();
                        
                        
                        $noslive=0;
                	  $load_in_live=0;
                	  foreach($subjectload_in_live as $n_s)
                	  {
                	  $noslive++;
                	  }
                        
                        $load_in_live+=Tablesheet::find()->select(['cell','tt_day'])->andWhere(['course_tt'=>$as->tt_course_id,'batch_tt'=>$as->tt_batch_id,'semester_tt'=>$as->tt_semester,'sectionhousetype_tt'=>$as->tt_section_house_type,'sectionhousename_tt'=>$as->tt_section_house_id])->andWhere(['<>','subject_tt','0'])->andWhere(['<>','room_no','303'])->distinct()->count();
                	    $load_in_live=$load_in_live*30;
                	    $hours = floor($load_in_live / 60);
                        $minutes = ($load_in_live % 60);
                        
                        $total_hours_live=$hours.":".$minutes;
                        if($load_in_live<2340 or $load_in_live>2340){$total_hours_live="<font color='red'>".$total_hours_live."</font>";}
                	    
                	    echo "<tr><th class='text-center'>".Yii::t('report', $sl)."</th><td class='text-center'>".Yii::t('report', \app\modules\course\models\Courses::findOne($as->tt_course_id)->course_name)."</td><td class='text-center'>".Yii::t('report',$as->tt_semester)."</td><td class='text-center'>".Yii::t('report',$as->sectionhouseBy->section_name)."</td><td class='text-center'>".Yii::t('report', $noslive)."</td><td class='text-center'>".Yii::t('report', $total_hours_live)."</td></tr>";   
                	}
                	}
                	echo "</table>";   
                	    }
                	}
                	
                	
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
