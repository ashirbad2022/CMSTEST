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
use app\modules\student\models\StuGuardians;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuCategory;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\SectionMaster;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\UniversityMarks;
use \aayushmhu\htmltocsv\ExportButton;
$this->title = Yii::t('report', 'Detail Attendance Report');
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Detail Attendance Report',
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
                $add_city_c = $add_c =$add_city = $add_s = $add_co = $padd_city_c = $padd_c = $padd_city = $padd_s = $padd_co = null;
                if(!empty($student_data) && !empty($selected_list))
                {
                	$s_info = new StuInfo();
                	echo "<table class ='table-bordered table table-striped' id='tbl'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                	foreach($selected_list as $s)
                	{
                		if($s=='batch_name')
                			echo "<th class='text-center'>".Yii::t('report', 'Batch')."</th>";
                		else if($s=='stu_cadd')
                        {
                			echo "<th class='text-center'>".Yii::t('report', 'Local Address')."</th>";
                                                echo "<th class='text-center'>".Yii::t('report', 'City')."</th>";
                        echo "<th class='text-center'>".Yii::t('report', 'State/Country/Pin')."</th>";
                    }
                		else if($s=='stu_padd')
                        {
                			echo "<th class='text-center'>".Yii::t('report', 'Permanent Address')."</th>";
                        echo "<th class='text-center'>".Yii::t('report', 'City')."</th>";
                        echo "<th class='text-center'>".Yii::t('report', 'State/Country/Pin')."</th>";
                        }
                		else if($s=='stu_email_id')
                			echo "<th class='text-center'>".Yii::t('report', 'Email ID')."</th>";
                		else if($s=='city')
                			echo "<th class='text-center'>".Yii::t('report', 'City')."</th>";
                		else if($s=='stu_bloodgroup')
                			echo "<th class='text-center'>".Yii::t('report', 'Blood Group')."</th>";
                		else if($s=='course_name')
                			echo "<th class='text-center'>".Yii::t('report', 'Course')."</th>";
                			else if($s=='stu_master_branch_id')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Branch')."</th>";
                            
                        }
                		else if($s=='section_name')
                			echo "<th class='text-center'>".Yii::t('report', 'Section')."</th>";
                        else if($s=='student_master_house_id')
                            echo "<th class='text-center'>".Yii::t('report', 'House')."</th>";
                        else if($s=='mentor_id')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Mentor')."</th>";
                            echo "<th class='text-center'>".Yii::t('report', 'Mentor Contact')."</th>";
                           
                        }
                        else if($s=='stu_guardian_id')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Father\'s name')."</th>";
                            echo "<th class='text-center'>".Yii::t('report', 'Mother\'s name')."</th>";
                            
                        }
                        else if($s=='guardian_income')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Father\'s Annual Income')."</th>";
                            echo "<th class='text-center'>".Yii::t('report', 'Mother\'s  Annual Income')."</th>";
                            
                        }
                        
                         else if($s=='stu_master_category_id')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Category')."</th>";
                            
                        }
                        else if($s=='full_name')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Full Name')."</th>";
                            
                        }
                        
                          else if($s=='stu_guardian_mobile')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Guardian\'s Mobile')."</th>";
                            
                        }
                        else if($s=='tenthschoolname')
                        {
                            echo "<th class='text-center'>".Yii::t('report', '10th School Name')."</th>";
                            
                        }
                        else if($s=='twelevethcollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', '+2/12th College Name')."</th>";
                            
                        }
                        else if($s=='diplomacollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'Diploma College Name')."</th>";
                            
                        }
                        else if($s=='babsccollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'BA/BCOM/BSC College Name')."</th>";
                            
                        }
                        else if($s=='bcacollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'BCA College Name')."</th>";
                            
                        }
                        else if($s=='bbacollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'BBA College Name')."</th>";
                            
                        }
                        else if($s=='btechcollegename')
                        {
                            echo "<th class='text-center'>".Yii::t('report', 'BTech College Name')."</th>";
                            
                        }

                		else
                			echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                	}
                	
                		echo "<th class='text-center'>".Yii::t('report', 'Status')."</th>";
                		
                	echo "</tr>";
                	$i = 1;
                	foreach($student_data as $t=>$sd)
                	{
                		echo "<tr>";
                		echo "<td class='text-center'>".$i."</td>";
                		foreach($selected_list as $s)
                		{
                			if($s == 'batch_name')
                			{
                				if($sd['stu_master_batch_id']==0)
                					echo "<td class='text-center'><i>".Yii::t('report', 'Not Set')."</i></td>";
                				else
                				echo "<td class='text-center'>".Batches::findOne($sd['stu_master_batch_id'])->$s."</td>";
                			}
                			else if($s == 'course_name')
                			{
                				if($sd['stu_master_course_id'] == 0 )
                					echo "<td></i> ".Yii::t('report', 'Not Set')."</i></td>";
                				else
                					echo "<td>".Courses::findOne($sd['stu_master_course_id'])->$s."</td>";
                			}
                			else if($s == 'stu_master_branch_id')
                			{
                				if($sd['stu_master_branch_id'] == 0 )
                					echo "<td></i> ".Yii::t('report', 'Not Set')."</i></td>";
                				else
                					echo "<td>".SectionMaster::findOne($sd['stu_master_branch_id'])->section_master_name."</td>";
                			}
                            else if($s == 'student_master_house_id')
                            {
                                if($sd['student_master_house_id'] == 0 )
                                    echo "<td></i> ".Yii::t('report', 'Not Set')."</i></td>";
                                else
                                    echo "<td>".HouseDefined::findOne($sd['student_master_house_id'])->section_name."</td>";
                            }
                            
                            else if($s == 'slno')
                            {
                                
                                    echo "<td>".$sd['att_serial']."</td>";
                            }
                            else if($s == 'grp')
                            {
                                
                                    echo "<td>".$sd['grop']."</td>";
                            }
                            
                            else if($s == 'stu_master_category_id')
                            {
                                if($sd['stu_master_category_id'] == 0 or $sd['stu_master_category_id'] == '')
                                    echo "<td></i> ".Yii::t('report', 'Not Set')."</i></td>";
                                else
                                    echo "<td>".StuCategory::findOne($sd['stu_master_category_id'])->stu_category_name."</td>";
                            }
                			else if($s == 'section_name')
                			{
                				if($sd['stu_master_section_id'] == 0)
                					echo "<td> ".Yii::t('report', 'Not Set')." </td>";
                				else
                					echo "<td>". SectionDefined::findOne($sd['stu_master_section_id'])->$s."</td>";
                			}
                            else if($s == 'stu_guardian_id')
                            {
                                $stuG = StuGuardians::find()->andWhere([ 'guardia_stu_master_id' => $sd['stu_master_id']])->andWhere([ 'guardian_relation' => 'Father'])->one();
                                if (isset($stuG)){
                                    echo "<td class='text-center'>".$stuG->guardian_name."</td>";
                                }
                                else
                                {
                                    echo "<td class='text-center'>Not Set</td>";
                                }
                                $stuG = StuGuardians::find()->andWhere([ 'guardia_stu_master_id' => $sd['stu_master_id']])->andWhere([ 'guardian_relation' => 'Mother'])->one();
                                if (isset($stuG)){
                                    echo "<td class='text-center'>".$stuG->guardian_name."</td>";
                                }
                                else
                                {
                                    echo "<td class='text-center'>Not Set</td>";
                                }
                            }
                            
                            else if($s == 'guardian_income')
                            {
                                $stuG = StuGuardians::find()->andWhere([ 'guardia_stu_master_id' => $sd['stu_master_id']])->andWhere([ 'guardian_relation' => 'Father'])->one();
                                if (isset($stuG)){
                                    echo "<td class='text-center'>".$stuG->guardian_income."</td>";
                                }
                                else
                                {
                                    echo "<td class='text-center'>Not Set</td>";
                                }
                                $stuG = StuGuardians::find()->andWhere([ 'guardia_stu_master_id' => $sd['stu_master_id']])->andWhere([ 'guardian_relation' => 'Mother'])->one();
                                if (isset($stuG)){
                                    echo "<td class='text-center'>".$stuG->guardian_income."</td>";
                                }
                                else
                                {
                                    echo "<td class='text-center'>Not Set</td>";
                                }
                            }
                            
                            
                             else if($s=='stu_guardian_mobile')
                        {
                            $stuG = StuGuardians::find()->andWhere([ 'guardia_stu_master_id' => $sd['stu_master_id']])->one();
                                if (isset($stuG)){
                                    echo "<td class='text-center'>".$stuG->guardian_mobile_no."</td>";
                                }
                                else
                                {
                                    echo "<td class='text-center'>Not Set</td>";
                                }
                        }
                            else if($s == 'mentor_id')
                            {
                                if($sd['mentor_id'] == 0)
                                {
                                 echo "<td> ".Yii::t('report', '<font color="red">Not Set</font>')." </td>";
                                 echo "<td> ".Yii::t('report', '<font color="red">Not Set</font>')." </td>";
                                }
                                else{
                                    $stuInfo = EmpInfo::find()->joinWith('empInfoEmpMaster')->where([ 'emp_master_user_id' => $sd['mentor_id']])->one();
                                    if (isset($stuInfo)){
                                    if ($stuInfo->emp_title=='Dr.'){
                                    echo "<td>".$stuInfo->emp_title.' '.$stuInfo->emp_first_name.' '.$stuInfo->emp_middle_name.' '.$stuInfo->emp_last_name."</td>";
                                    echo "<td>".$stuInfo->emp_mobile_no."</td>";
                                }
                                 else{
                                    echo "<td>".$stuInfo->emp_first_name.' '.$stuInfo->emp_middle_name.' '.$stuInfo->emp_last_name."</td>";
                                    echo "<td>".$stuInfo->emp_mobile_no."</td>";
                                }    
                                    }
                                    else
                                     {

                                 echo "<td> ".Yii::t('report', '<font color="red">Not Set</font>')." </td>";
                                                                 
                                     }   
                                    
                                }
                                    
                            }
                			else if($s == 'stu_cadd')
                			{
                				if($sd['stu_master_stu_address_id']!=0)
                				{
                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_city))
                					{
                						$add_c = City::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_city);
                						if(!empty($add_c))
                							$add_city=$add_c->city_name." , ";
                						else
                							$add_city = '';
                					}
                					else
                					{
                						$add_city = '';
                					}

                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_state))
                					{
                						$add_s = State::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_state)->state_name.", ";
                					}
                					else
                					{
                						$add_s = '';
                					}

                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_country))
                					{
                						$add_co = Country::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_country)->country_name;
                					}
                					else
                					{
                						$add_co = '';
                					}
                					//echo "<td class='text-center'>".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd."<br>".$add_city."<br>".$add_s."<br>".$add_co."<br>".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_pincode."</td>";
                                echo "<td class='text-center'>".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd."</td>";
                                echo "<td class='text-center'>".$add_city."</td>";
                                echo "<td class='text-center'>".$add_s.",".$add_co." - ".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_cadd_pincode."</td>";

                				}
                				else
                                {
                				echo "<td class='text-center'>&nbsp;</td>";
                                echo "<td class='text-center'>&nbsp;</td>";
                                echo "<td class='text-center'>&nbsp;</td>";
                            }
                			}
                			else if($s=='stu_padd')
                			{
                				if($sd['stu_master_stu_address_id']!=0)
                				{
                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_city))
                					{
                						$padd_c = City::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_city);
                						if(!empty($add_c))
                							$padd_city_c = $add_c->city_name." , ";
                						else
                							$padd_city_c = '';
                					}
                					else
                					{
                						$padd_c = '';
                					}

                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_state))
                					{
                						$padd_s = State::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_state)->state_name.", ";
                					}
                					else
                					{
                						$padd_s = '';
                					}

                					if(!empty(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_country))
                					{
                						$padd_co = Country::findOne(StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_country)->country_name;
                					}
                					else
                					{
                						$padd_co = '';
                					}
                				echo "<td class='text-center'>".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd."</td>";
                                echo "<td class='text-center'>".$padd_city_c."</td>";
                                echo "<td class='text-center'>".$padd_s.",".$padd_co." - ".StuAddress::findOne($sd['stu_master_stu_address_id'])->stu_padd_pincode."</td>";
                               
                				}
                				else  {
                				echo "<td>&nbsp;</td>";
                                echo "<td>&nbsp;</td>";
                                echo "<td>&nbsp;</td>";
                				  }
                			}
                			else if($s=='city')
                			{
                				if($sd['stu_master_stu_address_id']!=0)
                				{
                					$add = StuAddress::findOne($sd['stu_master_stu_address_id']);
                					if(!empty($add))
                						$city=City::findOne($add->stu_cadd_city);
                					if(!empty($add->stu_cadd_city))
                					   echo "<td style='text-align:center;'>".$city['city_name']."</td>";
                					else
                					   echo "<td>&nbsp;</td>";
                				}
                				else
                					echo "<td>&nbsp;</td>";
                			}
                			
                			else if($s=='stu_padd_state')
                			{
                				if($sd['stu_master_stu_address_id']!=0)
                				{
                					$add = StuAddress::findOne($sd['stu_master_stu_address_id']);
                					if(!empty($add))
                						$city=State::findOne($add->stu_padd_state);
                					if(!empty($add->stu_padd_state))
                					   echo "<td style='text-align:center;'>".$city['state_name']."</td>";
                					else
                					   echo "<td>&nbsp;</td>";
                				}
                				else
                					echo "<td>&nbsp;</td>";
                			}
                			else if($s=='stu_email_id')
                			{
                				if(StuInfo::findOne($sd['stu_master_stu_info_id'])->$s != null)
                					echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";
                				else
                					echo "<td class='text-center'>&nbsp; </td>";
                			}
                			else if($s=='full_name')
                        {
                            echo "<td>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td>";
                            
                        }
                			else if($s=='stu_admission_date')
                			{
                				$date=StuInfo::findOne($sd['stu_master_stu_info_id'])->$s;
                				echo "<td class='text-center'>".date('d-m-Y',strtotime($date))."</td>";
                			}
                			else if($s=='stu_dob')
                			{
                				$dob=StuInfo::findOne($sd['stu_master_stu_info_id'])->$s;
                				echo "<td class='text-center'>".date('d-m-Y',strtotime($dob))."</td>";
                			}
                			
                			 else if($s=='tenthschoolname')
                        {
                            echo "<td class='text-center'>".$sd['tenthschoolname']."</td>";
                            
                        }
                        else if($s=='twelevethcollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['twelevethcollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['twelevethcollegename'])->college_address."</td>";
                            
                        }
                        
                        ## BELOW FOR AUTONOMOUS SEMETSRE MARKS
                        else if($s=='sem1')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>1,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem2')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>2,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem3')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>3,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem4')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>4,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem5')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>5,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem6')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>6,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem7')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>7,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        else if($s=='sem8')
                        {
                            echo "<td class='text-center'>".round(UniversityMarks::findOne(['paper_code'=>'SGPA','stu_semester'=>8,'stu_regno'=>StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id])->grade,2)."</td>";
                            
                        }
                        
                        ## ABOVE FOR AUTONOMOUS SEMETSRE MARKS
                        else if($s=='tenth')
                        {
                            echo "<td class='text-center'>".$sd['tenth']."</td>";
                            
                        }
                         else if($s=='tweleveth')
                        {
                            echo "<td class='text-center'>".$sd['tweleveth']."</td>";
                            
                        }
                        else if($s=='diploma')
                        {
                            echo "<td class='text-center'>".$sd['diploma']."</td>";
                            
                        }
                        else if($s=='babsc')
                        {
                            echo "<td class='text-center'>".$sd['babsc']."</td>";
                            
                        }
                        else if($s=='bca')
                        {
                            echo "<td class='text-center'>".$sd['bca']."</td>";
                            
                        }
                        else if($s=='bba')
                        {
                            echo "<td class='text-center'>".$sd['bba']."</td>";
                            
                        }
                         else if($s=='other_mark')
                        {
                            echo "<td class='text-center'>".$sd['other_mark']."</td>";
                            
                        }
                         else if($s=='itimark')
                        {
                            echo "<td class='text-center'>".$sd['itimark']."</td>";
                            
                        }
                        else if($s=='diplomacollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['diplomacollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['diplomacollegename'])->college_address."</td>";
                            
                        }
                        else if($s=='babsccollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['babsccollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['babsccollegename'])->college_address."</td>";
                            
                        }
                        else if($s=='bcacollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['bcacollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['bcacollegename'])->college_address."</td>";
                            
                        }
                        else if($s=='bbacollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['bbacollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['bbacollegename'])->college_address."</td>";
                            
                        }
                        else if($s=='btechcollegename')
                        {
                            echo "<td class='text-center'>".\app\modules\student\models\Institution::findOne($sd['btechcollegename'])->institution_name."<br>".\app\modules\student\models\Institution::findOne($sd['btechcollegename'])->college_address."</td>";
                            
                        }
                        else if($s=='btech')
                        {
                            echo "<td class='text-center'>".$sd['btech']."</td>";
                            
                        }
                			
                			else
                			{
                			   echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s."</td>";
                			}
                		}
                		
                		
                	    
                		  if($sd['stu_master_stu_status_id']=='0')
                		  {
                		        echo "<td class='text-center'><font color='green'>Active</font></td>";   
                		  }
                		  if($sd['stu_master_stu_status_id']=='1')
                		  {
                		        echo "<td class='text-center'><font color='red'>InActive</font></td>";   
                		  }
                	        if($sd['stu_master_stu_status_id']=='2')
                		  {
                		        echo "<td class='text-center'><font color='red'>Discontinued</font></td>";   
                		  }
                		    if($sd['stu_master_stu_status_id']=='3')
                		  {
                		        echo "<td class='text-center'><font color='red'>Alumni</font></td>";   
                		  }
                		    if($sd['stu_master_stu_status_id']=='4')
                		  {
                		        echo "<td class='text-center'><font color='red'>Class Work Over</font></td>";   
                		  }
                		    if($sd['stu_master_stu_status_id']=='5')
                		  {
                		        echo "<td class='text-center'><font color='red'>Suspended</font></td>";   
                		  }
                		
                		
                		
                		
                		
                		$i++;
                		echo "</tr>";

                	}
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
