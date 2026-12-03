<?php
namespace app\modules\academics\controllers;

use Yii;
use arogachev\excel\import\basic\Importer;
use yii\web\UploadedFile;
use PHPExcel;
use PHPExcel_IOFactory;
use yii\helpers\Html;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterSearch;
use app\modules\academics\models\EvaluatorMastergroupSearch;
use app\modules\academics\models\AutonomousStudentBatchSemesterSearch;
use \app\modules\academics\models\SemesterDefined;
use app\models\User;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;

class AutonomousMarkviewController extends \yii\web\Controller
{
    
     public function actionAutonomouspublish()
    {
       if(isset($_POST['_dda']))
       {
        foreach($_POST['_dda'] as $_d)
            {
                $model=new AutonomousMarks;
                unset($stutocheck);
                $par=explode('^',$_d);
                foreach($par as $p)
                {
                $p2= explode(',',$p);
               
                if($p2[0]=='stu_id') 
                $model->stu_id=$p2[1];
                else if($p2[0]=='stu_regd') 
                $model->stu_regd=$p2[1];
                else if($p2[0]=='course') 
                $model->course=$p2[1];
                else if($p2[0]=='batch') 
                $model->batch=$p2[1];
                else if($p2[0]=='branch') 
                $model->branch=$p2[1];
                else if($p2[0]=='semester') 
                $model->semester=$p2[1];
                else if($p2[0]=='subject_type') 
                $model->subject_type=$p2[1];
                else if($p2[0]=='subject_code') 
                $model->subject_code=$p2[1];
                else if($p2[0]=='subject_name') 
                $model->subject_name=$p2[1];
                else if($p2[0]=='full_mark') 
                $model->full_mark=$p2[1];
                else if($p2[0]=='internal_fullmark') 
                $model->internal_fullmark=$p2[1];
                else if($p2[0]=='subject_credit') 
                $model->subject_credit=$p2[1];
                else if($p2[0]=='credit_index') 
                $model->credit_index=$p2[1];
                else if($p2[0]=='end_sem') 
                $model->end_sem=$p2[1];
                else if($p2[0]=='mid_semfullmark') 
                $model->mid_semfullmark=$p2[1];
                else if($p2[0]=='mid_sem') 
                $model->mid_sem=$p2[1];
                else if($p2[0]=='sps_fullmark') 
                $model->sps_fullmark=$p2[1];
                else if($p2[0]=='subject_specific_project') 
                $model->subject_specific_project=$p2[1];
                else if($p2[0]=='minip_fullmark') 
                $model->minip_fullmark=$p2[1];
                else if($p2[0]=='mini_project') 
                $model->mini_project=$p2[1];
                else if($p2[0]=='assignment_fullmark') 
                $model->assignment_fullmark=$p2[1];
                else if($p2[0]=='assignment') 
                $model->assignment=$p2[1];
                else if($p2[0]=='sptest_fullmark') 
                $model->sptest_fullmark=$p2[1];
                else if($p2[0]=='surprise_test') 
                $model->surprise_test=$p2[1];
                else if($p2[0]=='quiz_fullmark') 
                $model->quiz_fullmark=$p2[1];
                else if($p2[0]=='quiz') 
                $model->quiz=$p2[1];
                else if($p2[0]=='attendance_fullmark') 
                $model->attendance_fullmark=$p2[1];
                else if($p2[0]=='attendance') 
                $model->attendance=$p2[1];
                else if($p2[0]=='grade') 
                $model->grade=$p2[1];
                else if($p2[0]=='sgpa') 
                $model->sgpa=$p2[1];
                else if($p2[0]=='exp1') 
                $model->exp1=$p2[1];
                else if($p2[0]=='exp2') 
                $model->exp2=$p2[1];
                else if($p2[0]=='exp3') 
                $model->exp3=$p2[1];
                else if($p2[0]=='exp4') 
                $model->exp4=$p2[1];
                else if($p2[0]=='exp5') 
                $model->exp5=$p2[1];
                else if($p2[0]=='exp6') 
                $model->exp6=$p2[1];
                else if($p2[0]=='exp7') 
                $model->exp7=$p2[1];
                else if($p2[0]=='exp8') 
                $model->exp8=$p2[1];
                else if($p2[0]=='exp9') 
                $model->exp9=$p2[1];
                else if($p2[0]=='exp10') 
                $model->exp10=$p2[1];
                else if($p2[0]=='exptotal') 
                $model->exptotal=$p2[1];
                else if($p2[0]=='labexam') 
                $model->labexam=$p2[1];
                
                else if($p2[0]=='presentation') 
                $model->presentation=$p2[1];
                else if($p2[0]=='projectreport') 
                $model->projectreport=$p2[1];
                else if($p2[0]=='viva') 
                $model->viva=$p2[1];
                
                
              
                
                
                
                if($p2[0]=='stu_id'){$stutocheck=$p2[1];}
                
                if($p2[0]=='semester'){$semtofetch=$p2[1];}
                
                if($p2[0]=='subject_code'){$codetocheck=$p2[1];
                    $what="subject";
                }
                
                if($p2[0]=='sgpa'){$sgpatocheck=$p2[1];
                    $what="sgpa";
                }
                
                
                }
                if($what=='subject')
                { 
                $checkmodel=AutonomousMarks::find()->andWhere(['stu_id'=>$stutocheck,'semester'=>$semtofetch,'subject_code'=>$codetocheck])->one();
                }
                if($what=='sgpa')
                {
                $checkmodel=AutonomousMarks::find()->andWhere(['stu_id'=>$stutocheck,'semester'=>$semtofetch])->andWhere(['IS NOT','sgpa',NULL])->one();
                }
                if(isset($checkmodel))
                {
                   
               foreach($par as $p)
                {
                $p3= explode(',',$p);
                if($p3[0]=='stu_id') 
                $checkmodel->stu_id=$p3[1];
                else if($p3[0]=='stu_regd') 
                $checkmodel->stu_regd=$p3[1];
                else if($p3[0]=='course') 
                $checkmodel->course=$p3[1];
                else if($p3[0]=='batch') 
                $checkmodel->batch=$p3[1];
                else if($p3[0]=='branch') 
                $checkmodel->branch=$p3[1];
                else if($p3[0]=='semester') 
                $checkmodel->semester=$p3[1];
                else if($p3[0]=='subject_type') 
                $checkmodel->subject_type=$p3[1];
                else if($p3[0]=='subject_code') 
                $checkmodel->subject_code=$p3[1];
                else if($p3[0]=='subject_name') 
                $checkmodel->subject_name=$p3[1];
                else if($p3[0]=='full_mark') 
                $checkmodel->full_mark=$p3[1];
                else if($p3[0]=='internal_fullmark') 
                $checkmodel->internal_fullmark=$p3[1];
                else if($p3[0]=='subject_credit') 
                $checkmodel->subject_credit=$p3[1];
                else if($p3[0]=='credit_index') 
                $checkmodel->credit_index=$p3[1];
                else if($p3[0]=='end_sem') 
                $checkmodel->end_sem=$p3[1];
                else if($p3[0]=='mid_semfullmark') 
                $checkmodel->mid_semfullmark=$p3[1];
                else if($p3[0]=='mid_sem') 
                $checkmodel->mid_sem=$p3[1];
                else if($p3[0]=='sps_fullmark') 
                $checkmodel->sps_fullmark=$p3[1];
                else if($p3[0]=='subject_specific_project') 
                $checkmodel->subject_specific_project=$p3[1];
                else if($p3[0]=='minip_fullmark') 
                $checkmodel->minip_fullmark=$p3[1];
                else if($p3[0]=='mini_project') 
                $checkmodel->mini_project=$p3[1];
                else if($p3[0]=='assignment_fullmark') 
                $checkmodel->assignment_fullmark=$p3[1];
                else if($p3[0]=='assignment') 
                $checkmodel->assignment=$p3[1];
                else if($p3[0]=='sptest_fullmark') 
                $checkmodel->sptest_fullmark=$p3[1];
                else if($p3[0]=='surprise_test') 
                $checkmodel->surprise_test=$p3[1];
                else if($p3[0]=='quiz_fullmark') 
                $checkmodel->quiz_fullmark=$p3[1];
                else if($p3[0]=='quiz') 
                $checkmodel->quiz=$p3[1];
                else if($p3[0]=='attendance_fullmark') 
                $checkmodel->attendance_fullmark=$p3[1];
                else if($p3[0]=='attendance') 
                $checkmodel->attendance=$p3[1];
                else if($p3[0]=='grade') 
                $checkmodel->grade=$p3[1];
                else if($p3[0]=='sgpa') 
                $checkmodel->sgpa=$p3[1];
                else if($p3[0]=='exp1') 
                $checkmodel->exp1=$p3[1];
                else if($p3[0]=='exp2') 
                $checkmodel->exp2=$p3[1];
                else if($p3[0]=='exp3') 
                $checkmodel->exp3=$p3[1];
                else if($p3[0]=='exp4') 
                $checkmodel->exp4=$p3[1];
                else if($p3[0]=='exp5') 
                $checkmodel->exp5=$p3[1];
                else if($p3[0]=='exp6') 
                $checkmodel->exp6=$p3[1];
                else if($p3[0]=='exp7') 
                $checkmodel->exp7=$p3[1];
                else if($p3[0]=='exp8') 
                $checkmodel->exp8=$p3[1];
                else if($p3[0]=='exp9') 
                $checkmodel->exp9=$p3[1];
                else if($p3[0]=='exp10') 
                $checkmodel->exp10=$p3[1];
                else if($p3[0]=='exptotal') 
                $checkmodel->exptotal=$p3[1];
                else if($p3[0]=='labexam') 
                $checkmodel->labexam=$p3[1];
                
                else if($p3[0]=='presentation') 
                $checkmodel->presentation=$p3[1];
                else if($p3[0]=='projectreport') 
                $checkmodel->projectreport=$p3[1];
                else if($p3[0]=='viva') 
                $checkmodel->viva=$p3[1];
                
                }
                $checkmodel->update();
                }
                else
                {
                $model->save();
                }
            }
       }
    }
    
     public function actionIndex()
    {
        $searchModel = new AutonomousStudentBatchSemesterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
	$model = new EvaluatorMaster();

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
	    'model' => $model,
        ]);
    }
    public function actionResultpublish()
    {
        $success=0;
        $failure=0;
        $count=0;
        if(isset($_POST['dem_id']))
    {
        $thedate=date('d/m/Y');
        if($_POST['dem_id'][0]<>'')
        {
            foreach($_POST['dem_id'] as $d)
            {
            $info=explode('^',$d);
            
            for($i=4;$i<count($info);$i++)
            {
                $png=explode('*',$info[$i]);
                $model=new UniversityMarks();
                $model->stu_regno=$info[0];
                $model->stu_semester=$info[1];
                $model->exam_name=$info[2];
                $model->sess=$info[3];
                $model->result_pub=$thedate;
                
                $model->paper_code=$png[0];
                $model->grade=$png[1];
                
                if($model->save())
                {
                    $success++;
                    $count++;
                }
                else
                {
                    $failure++;
                    $count++;
                }
                
            }
            
            }
            
        }
    }
    
        if($count>0)
        {
             if($success>0)
        {
             Yii::$app->session->setFlash('msgsuccess', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Published </strong> for '.count($_POST['dem_id']).' no. of Students and <strong>'.$success.'<strong> no. of rows stored.</div>'
  );    
        }
         if($failure>0)
        {
             Yii::$app->session->setFlash('msgfailure', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Couldn\'t be Stored</strong> for <strong>'.$failure.'<strong> no. of rows.</div>'
  );    
        }
       
        }
        else
        {
             Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Result Couldn\'t be Stored!</strong> Invalid action.</div>'
  );    
        }
   return $this->redirect(['index']);  
    }
    
    public function actionDisplay($b,$s,$offset,$sec,$ty)
    {
       
       $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
    if(!isset($model->markcalcformulae) OR $model->markcalcformulae=='')
    {
        return $this->render('_display', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);
    }
    else if($model->markcalcformulae=='f2')
    {
      return $this->render('_display_f2', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    else if($model->markcalcformulae=='f3')
    {
      return $this->render('_display_f3', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    
     else if($model->markcalcformulae=='f4')
    {
      return $this->render('_display_f4', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    
    }
    
    
    
    public function actionFormulaechange($b,$s,$d_status)
    {
       
       $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
       
     
        if($d_status=='f1')
       {
       $model->markcalcformulae=''; 
       }
       else if($d_status=='f2')
       {
       $model->markcalcformulae='f2'; 
       }
        else if($d_status=='f3')
       {
       $model->markcalcformulae='f3'; 
       }
        else if($d_status=='f4')
       {
       $model->markcalcformulae='f4'; 
       }
       
       if($model->update())
       {
            if($d_status=='f1')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in Old Format.</div>'
  );
       }
       else if($d_status=='f2')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format.</div>'
  );
       }
        else if($d_status=='f3')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format (3 Modular + 6 Quiz).</div>'
  );
       }
       
        else if($d_status=='f4')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Calculation will be done in New Format (2Module + 6Quiz/SSP).</div>'
  );
       }
       
       }
  
          
 
     
        return $this->redirect(['index']);
    }
    
    public function actionPublish($b,$s,$d_status)
    {
       
       $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
       
     
        if($d_status=='PUBLISHED')
       {
       $model->publish_result=1; 
       }
       else if($d_status=='REVOKE')
       {
       $model->publish_result=0; 
       $model->reimprovement_open='N'; 
       }
        else if($d_status=='IMP')
       {
       $model->publish_result=1; 
       $model->reimprovement_open='Y'; 
       }
       else if($d_status=='IMPREVOKE')
       {
       $model->publish_result=1; 
       $model->reimprovement_open='N'; 
       }
       
       if($model->update())
       {
            if($d_status=='PUBLISHED')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status Changed to Published. e-Valuation Report Stopped for the Same.</div>'
  );
       }
       else if($d_status=='REVOKE')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Un Published. e-Valuation Report Will Generate for the Same.</div>'
  );
       }
        else if($d_status=='IMP')
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Improvement Open. e-Valuation Report Will Generate for the Same.</div>'
  );
       }
       else if($d_status=='IMPREVOKE')
       {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Status  Changed to Improvement Closed. e-Valuation Report Stopped for the Same.</div>'
  );   
       }
       }
  
          
 
     
        return $this->redirect(['index']);
    }
    
    public function actionFinalmark($b,$s,$offset,$sec,$ty)
    {
       
        $model=SemesterDefined::findOne(['sem_batch_master_id'=>$b,'semester'=>$s]);
    if(!isset($model->markcalcformulae) OR $model->markcalcformulae=='')
    {
        return $this->render('_markdisplay', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);
    }
    else if($model->markcalcformulae=='f2')
    {
      return $this->render('_markdisplay_f2', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    
     else if($model->markcalcformulae=='f3')
    {
      return $this->render('_markdisplay_f3', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    
     else if($model->markcalcformulae=='f4')
    {
      return $this->render('_markdisplay_f4', [
            'b' => $b,
            's' => $s,
            'off' => $offset,
            'sec' => $sec,
            'ty'=>$ty,
	    
        ]);   
    }
    

    }
    
    
}
