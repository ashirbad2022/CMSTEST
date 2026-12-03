<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\course\models\Batches;
use app\modules\student\models\StuMaster;
use \app\modules\academics\models\SemesterDefined;
use \app\modules\course\models\SectionDefined;
use \app\modules\academics\models\HouseDefined;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Preview Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

 <?= Yii::$app->session->getFlash('msg') ?>
 <?= Yii::$app->session->getFlash('msgsuccess') ?>
 <?= Yii::$app->session->getFlash('msgfailure') ?>

<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-2 left-padding edusecArLangHide">
	    
	</div>
	<div class="col-xs-4 left-padding edusecArLangHide">
	   
	    
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">

	</div>
  </div>
</div>

<?php
$query4 = new \yii\db\Query();

    		$query4->select('stu_master_batch_id,semester,student_master_house_id ')->distinct()
                ->from('stu_master stu')
                ->join('join','stu_info s_info','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','evaluator_master e_master','s_info.stu_unique_id = e_master.stu_regd')
                ->where(['stu_master_course_id'=>1])
                ->andWhere(['or',['semester'=>1],['semester'=>2]]);
$command4=$query4->createCommand();
            $data4=$command4->queryAll();
            
            $query3 = new \yii\db\Query();

    		$query3->select('stu_master_batch_id,semester')->distinct()
                ->from('stu_master stu')
                ->join('join','stu_info s_info','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','evaluator_master e_master','s_info.stu_unique_id = e_master.stu_regd')
                ->where(['<>','stu_master_course_id',1])
                ->andWhere(['or',['semester'=>1],['semester'=>2]]);
$command3=$query3->createCommand();
            $data3=$command3->queryAll();

$query = new \yii\db\Query();

    		$query->select('stu_master_batch_id,semester,stu_master_section_id')->distinct()
                ->from('stu_master stu')
                ->join('join','stu_info s_info','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','evaluator_master e_master','s_info.stu_unique_id = e_master.stu_regd');
               // ->where(['AND',['AND',['<>','semester',1],['<>','semester',2]],['<>','stu_master_course_id',1]]);
$command=$query->createCommand();
            $data=$command->queryAll();
            
          $query2 = new \yii\db\Query();  
            $query2->select('stu_regd')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->join('join','evaluator_master e_master','s_info.stu_unique_id = e_master.stu_regd')
                ->where(['stu.stu_master_batch_id'=>33]);
$command2=$query2->createCommand();
            $data2=$command2->queryAll();
            foreach($data2 as $d2)
            {
                echo $d2['stu_regd']."<br>";
            }

?>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	    <?php
	    $c=0;
	    echo "<table class ='table-bordered table table-striped'>";
	    echo "<tr><th class='text-center'>Sl</th><th class='text-center'>Batch</th><th class='text-center'>Semester</th><th class='text-center'>Section</th><th class='text-center'><font color='blue'>Result Status</font></th><th class='text-center'><font color='blue'>Formulae</font></th><th class='text-center'><font color='#F5A065'>Detail&nbsp;Calculation</font></th><th class='text-center'><font color='#4BB4DE'>Grade&nbsp;Sheet</font></th></tr>";
	    foreach($data3 as $d)
	    {
	        break;
	        $c++;
	        if($d['semester']==1){$p_sem="1ST";}
	        else if($d['semester']==2){$p_sem="2ND";}
	        else if($d['semester']==3){$p_sem="3RD";}
	        else
	        {$p_sem=$d['semester']."TH";}
	        
	        $l=SemesterDefined::findOne(['sem_batch_master_id'=>$d['stu_master_batch_id'],'semester'=>$d['semester']]);
	        
	        $section=SectionDefined::findOne($d['stu_master_section_id'])->section_name;
	
	        
	        
	        $noofstudentx = new \yii\db\Query();
$noofstudentx->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$d['stu_master_batch_id'],'emaster.semester'=>$d['semester']])
                ->orderBy(['stu_regd'=>SORT_ASC]);
$noofstudentcommand2=$noofstudentx->createCommand();
$noofstudentdata2=$noofstudentcommand2->queryAll();
	        
	        //$noofstudent=StuMaster::find()->andWhere(['stu_master_batch_id'=>$d['stu_master_batch_id']])->count();
	        $noofstudent=count($noofstudentdata2);
	        $noofsheets=ceil($noofstudent/25);
	        
	        if($l->publish_result==1){$pub="<font color='blue'>Published</font>";}
	        else
	        {$pub="<font color='maroon'>Pending</font>";}
	        
	        if($l->reimprovement_open=='Y'){$pub="<font color='maroon'>Improvement</font>";}
	        
	        
	        if($l->markcalcformulae==''){$fpub="<font color='blue'>Old Formulae</font>";}
	        else if($l->markcalcformulae=='f2'){$fpub="<font color='blue'>New Formulae</font>";}
	        else if($l->markcalcformulae=='f3'){$fpub="<font color='blue'>New Formulae(3Module+6Quiz)</font>";}
	        else if($l->markcalcformulae=='f4'){$fpub="<font color='blue'>New Formulae(2Module+6Quiz/SSP)</font>";}
	        
	        
	        
	        echo "<tr><th class='text-center'>".$c."</th><td class='text-center'>".Batches::findOne($d['stu_master_batch_id'])->batch_name."</td><td class='text-center'>".$p_sem."</td><td class='text-left'>".$section."</td><td class='text-left'>";
	        
	        ?>
	        
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php 
		    echo Yii::t('stu', $pub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		    <?php
		      if($l->publish_result==1)
		      {
		          ?>
		      
		      <?php
		      if($l->reimprovement_open=='Y')
		      {
		          ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'Close Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMPREVOKE'], ['class' => 'btn btn-back btn-block', 'role' => 'menuitem']) ?></li>    
		          <?
		      }
		      else
		      {
		      ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Un Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'REVOKE'], ['class' => 'btn btn-danger btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Open Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMP'], ['class' => 'btn btn-info btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      }
		      if($l->publish_result==0)
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'PUBLISHED'], ['class' => 'btn btn-success btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		    </ul>
	      </div>
	      
	        <?php
	        
	        echo "</td>";
	        
	        echo "<td class='text-left'>";
	        
	        ?>
	        
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php 
		    echo Yii::t('stu', $fpub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		    <?php
		      if($l->markcalcformulae=='')
		      {
		     ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php    
		      }
		     
		      else if($l->markcalcformulae=='f2')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      else if($l->markcalcformulae=='f3')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      else if($l->markcalcformulae=='f4')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		    </ul>
	      </div>
	      
	        <?php
	        
	        echo "</td>";
	        
	        echo "<td class='text-center'>";
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	                
	           echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>$offset,'sec'=>0,'ty'=>'x'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>0,'sec'=>0,'ty'=>'x'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td><td class='text-center'>";
	        
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	            echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>$offset,'sec'=>0,'ty'=>'x'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);    
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>0,'sec'=>0,'ty'=>'x'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td></tr>";
	    }
	    foreach($data as $d)
	    {
	        if(Batches::findOne($d['stu_master_batch_id'])->batch_course_id==1 AND ($d['semester']==1 OR $d['semester']==2))
	        {
	            
	            
	        }
	        else
	        {
	        $c++;
	        if($d['semester']==1){$p_sem="1ST";}
	        else if($d['semester']==2){$p_sem="2ND";}
	        else if($d['semester']==3){$p_sem="3RD";}
	        else
	        {$p_sem=$d['semester']."TH";}
	        
	        $l=SemesterDefined::findOne(['sem_batch_master_id'=>$d['stu_master_batch_id'],'semester'=>$d['semester']]);
	        
	        $section=SectionDefined::findOne($d['stu_master_section_id'])->section_name;
	
	        
	        
	        $noofstudentx = new \yii\db\Query();
$noofstudentx->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$d['stu_master_batch_id'],'emaster.semester'=>$d['semester'],'stu.stu_master_section_id'=>$d['stu_master_section_id']])
                ->orderBy(['stu_regd'=>SORT_ASC]);
$noofstudentcommand2=$noofstudentx->createCommand();
$noofstudentdata2=$noofstudentcommand2->queryAll();
	        
	        //$noofstudent=StuMaster::find()->andWhere(['stu_master_batch_id'=>$d['stu_master_batch_id']])->count();
	        $noofstudent=count($noofstudentdata2);
	        $noofsheets=ceil($noofstudent/25);
	        
	        if(isset($l) AND $l->publish_result==1){$pub="<font color='blue'>Published</font>";}
	        else
	        {$pub="<font color='maroon'>Pending</font>";}
	        if(isset($l) AND $l->reimprovement_open=='Y'){$pub="<font color='maroon'>Improvement</font>";}
	        
	        if(isset($l) AND $l->markcalcformulae==''){$fpub="<font color='blue'>Old Formulae</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f2'){$fpub="<font color='blue'>New Formulae</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f3'){$fpub="<font color='blue'>New Formulae(3Module+6Quiz)</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f4'){$fpub="<font color='blue'>New Formulae(2Module+6Quiz/SSP)</font>";}
	        
	        echo "<tr><th class='text-center'>".$c."</th><td class='text-center'>".Batches::findOne($d['stu_master_batch_id'])->batch_name."</td><td class='text-center'>".$p_sem."</td><td class='text-left'>".$section."</td><td class='text-left'>";
	        ?>
	         
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php echo Yii::t('stu', $pub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		      <?php
		      if(isset($l) AND $l->publish_result==1)
		      {
		          ?>
		      
		      <?php
		      if(isset($l) AND $l->reimprovement_open=='Y')
		      {
		          ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'Close Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMPREVOKE'], ['class' => 'btn btn-back btn-block', 'role' => 'menuitem']) ?></li>    
		          <?
		      }
		      else
		      {
		      ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Un Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'REVOKE'], ['class' => 'btn btn-danger btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'Open Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMP'], ['class' => 'btn btn-info btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      }
		      if(isset($l) AND $l->publish_result==0)
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'PUBLISHED'], ['class' => 'btn btn-success btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		      
		    
		     
		    </ul>
	      </div>
	      
	        <?php
	         
	        echo "</td>";
	        
	         echo "<td class='text-left'>";
	        
	        ?>
	        
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php 
		    echo Yii::t('stu', $fpub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		    <?php
		      if(isset($l) AND $l->markcalcformulae=='')
		      {
		     ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>    
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php    
		      }
		     
		      else if(isset($l) AND $l->markcalcformulae=='f2')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		       else if(isset($l) AND $l->markcalcformulae=='f3')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li> 
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		       else if(isset($l) AND $l->markcalcformulae=='f4')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li> 
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		    </ul>
	      </div>
	      
	        <?php
	        
	        echo "</td>";
	        
	        echo "<td class='text-center'>";
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	                
	           echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>$offset,'sec'=>$d['stu_master_section_id'],'ty'=>'s'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>0,'sec'=>$d['stu_master_section_id'],'ty'=>'s'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td><td class='text-center'>";
	        
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	            echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>$offset,'sec'=>$d['stu_master_section_id'],'ty'=>'s'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);    
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>0,'sec'=>$d['stu_master_section_id'],'ty'=>'s'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td></tr>";
	        }
	    }
	    ####
	    
	    foreach($data4 as $d)
	    {
	        $c++;
	        if($d['semester']==1){$p_sem="1ST";}
	        else if($d['semester']==2){$p_sem="2ND";}
	        else if($d['semester']==3){$p_sem="3RD";}
	        else
	        {$p_sem=$d['semester']."TH";}
	        
	        $l=SemesterDefined::findOne(['sem_batch_master_id'=>$d['stu_master_batch_id'],'semester'=>$d['semester']]);
	        
	        $section=HouseDefined::findOne($d['student_master_house_id'])->section_name;
	
	        
	        
	        $noofstudentx = new \yii\db\Query();
$noofstudentx->select('stu_regd')->distinct()
                ->from('evaluator_master emaster')
                ->join('join','stu_info s_info','s_info.stu_unique_id = emaster.stu_regd')
                ->join('join','stu_master stu','stu.stu_master_stu_info_id = s_info.stu_info_id')
                ->where(['stu.stu_master_batch_id'=>$d['stu_master_batch_id'],'emaster.semester'=>$d['semester'],'stu.student_master_house_id'=>$d['student_master_house_id']])
                ->orderBy(['stu_regd'=>SORT_ASC]);
$noofstudentcommand2=$noofstudentx->createCommand();
$noofstudentdata2=$noofstudentcommand2->queryAll();
	        
	        //$noofstudent=StuMaster::find()->andWhere(['stu_master_batch_id'=>$d['stu_master_batch_id']])->count();
	        $noofstudent=count($noofstudentdata2);
	        $noofsheets=ceil($noofstudent/25);
	        
	        if(isset($l) AND $l->publish_result==1){$pub="<font color='blue'>Published</font>";}
	        else
	        {$pub="<font color='maroon'>Pending</font>";}
	        if(isset($l) AND $l->reimprovement_open=='Y'){$pub="<font color='maroon'>Improvement</font>";}
	        
	        if(isset($l) AND $l->markcalcformulae==''){$fpub="<font color='blue'>Old Formulae</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f2'){$fpub="<font color='blue'>New Formulae</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f3'){$fpub="<font color='blue'>New Formulae(3Module+6Quiz)</font>";}
	        else if(isset($l) AND $l->markcalcformulae=='f4'){$fpub="<font color='blue'>New Formulae(2Module+6Quiz/SSP)</font>";}
	        echo "<tr><th class='text-center'>".$c."</th><td class='text-center'>".Batches::findOne($d['stu_master_batch_id'])->batch_name."</td><td class='text-center'>".$p_sem."</td><td class='text-left'>".$section."</td><td class='text-left'>";
	        ?>
	         
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php echo Yii::t('stu', $pub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		      <?php
		      if(isset($l) AND $l->publish_result==1)
		      {
		          ?>
		      
		      <?php
		      if(isset($l) AND $l->reimprovement_open=='Y')
		      {
		          ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'Close Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMPREVOKE'], ['class' => 'btn btn-back btn-block', 'role' => 'menuitem']) ?></li>    
		          <?
		      }
		      else
		      {
		      ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Un Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'REVOKE'], ['class' => 'btn btn-danger btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'Open Improvement'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'IMP'], ['class' => 'btn btn-info btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      }
		      if(isset($l) AND $l->publish_result==0)
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Publish'), ['publish', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'PUBLISHED'], ['class' => 'btn btn-success btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		      
		    
		     
		    </ul>
	      </div>
	      
	        <?php
	         
	        echo "</td>";
	        
	         echo "<td class='text-left'>";
	        
	        ?>
	        
	        <div class="dropdown" style="width:100%">
		  <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
		    <?php 
		    echo Yii::t('stu', $fpub); ?>
		    <span class="caret"></span>
		  </button>
		  <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
		    <?php
		      if(isset($l) AND $l->markcalcformulae=='')
		      {
		     ?>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>   
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		       <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php    
		      }
		     
		      else if(isset($l) AND $l->markcalcformulae=='f2')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		       else if(isset($l) AND $l->markcalcformulae=='f3')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li> 
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(2Module+6Quiz/SSP)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      else if(isset($l) AND $l->markcalcformulae=='f4')
		      {
		          ?>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'Old Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li> 
		      <li role="presentation"><?= Html::a(Yii::t('stu', 'New Formulae(3Module+6Quiz)'), ['formulaechange', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block', 'role' => 'menuitem']) ?></li>
		      <?php
		      }
		      ?>
		    </ul>
	      </div>
	      
	        <?php
	        
	        echo "</td>";
	        
	        echo "<td class='text-center'>";
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	                
	           echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>$offset,'sec'=>$d['student_master_house_id'],'ty'=>'h'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['display', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'], 'offset'=>0,'sec'=>$d['student_master_house_id'],'ty'=>'h'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td><td class='text-center'>";
	        
	        $offset=1;
	        
	        for($i=1;$i<=$noofsheets;$i++)
	        {
	            $onset=$offset+24;
	            if($onset>$noofstudent)
	            {
	             $onset=$noofstudent;   
	            }
	            if($offset>1)
	            {
	            echo "&nbsp;&nbsp;".Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>$offset,'sec'=>$d['student_master_house_id'],'ty'=>'h'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);    
	            }
	            else
	            {
	            echo Html::a('<i class=\"fa fa-user\"></i>&nbsp;'.Yii::t('stu', '['.$offset."-".$onset.']'), ['finalmark', 'b' => $d['stu_master_batch_id'], 's' => $d['semester'],'offset'=>0,'sec'=>$d['student_master_house_id'],'ty'=>'h'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => '_blank']);
	            }
	        $offset+=25;
	        
	        }
	        
	        echo "</td></tr>";
	    }
	    
	    echo "</table>";
	    ?>
        </div>
     </div>
   </div>
</div>
