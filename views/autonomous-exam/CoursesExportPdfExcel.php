<?php
use yii\helpers\Html;
use yii\grid\GridView;
use app\modules\student\models\StuGuardians;
?>
<div class="courses-index">
    <?php  
	$org = app\models\Organization::find()->asArray()->one();
	$model->sort = false; 
	$dispColumn = false;
	if($type == 'Excel') {
		$dispColumn = true;
		echo "<meta http-equiv=\"Content-type\" content=\"text/html;charset=utf-8\" />";
		echo "<table><tr> <th colspan='8'><h3>".$org['org_name']."</h3> </th> </tr> </table>";
	}
    ?>
    <?= GridView::widget([
        'dataProvider' => $model,
	'layout' => '{items}',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
        ['label' => Yii::t('academics', 'Registration No.'),
          'attribute'=>'stu_unique_id',
          'value' => function($model)
          {
           return $model->stuInfos->stu_unique_id;
          }
          
          ], 
          
         ['label' => Yii::t('academics', 'Student Name'),
          'attribute'=>'studentname',
          'value' => function($model)
          {
           return $model->stuInfos->stu_first_name.' '.$model->stuInfos->stu_middle_name.' '.$model->stuInfos->stu_last_name;
          }
          
          ],
        
	    [
	      'attribute' => 'student_marks_present_absent',
	      'format'=>'raw',
              'value' => function($model)
          {
              if($model->student_marks_present_absent=='1')
              {
               return "<font color='blue'>PRESENT</font>";   
              }
              else
              {
              return "<font color='red'>ABSENT</font>";    
              }
           
          },
			'visible'=>$dispColumn,
            ],
	   'rem',
	   ['label' => Yii::t('academics', 'Student Mobile No.'),
          
          'value' => function($model)
          {
           return $model->stuInfos->stu_mobile_no;
          },
          'visible'=>$dispColumn,
          
          ],
	   
	   ['label' => Yii::t('academics', 'Student WhatsApp No.'),
          
          'value' => function($model)
          {
           return $model->stuInfos->stu_whatsapp_no;
          },
          'visible'=>$dispColumn,
          
          ],
          ['label' => Yii::t('academics', 'Student e-Mail'),
          
          'value' => function($model)
          {
           return $model->stuInfos->stu_domain_email_id;
          },
          'visible'=>$dispColumn,
          
          ],
          
           ['label' => Yii::t('academics', 'Father\'s No.'),
          
          'value' => function($model)
          {
           return StuGuardians::findOne(['guardia_stu_master_id'=>$model->stu_id,'guardian_relation'=>'Father'])->guardian_mobile_no;
          },
          'visible'=>$dispColumn,
          
          ],
          
           ['label' => Yii::t('academics', 'Mother\'s No.'),
          
          'value' => function($model)
          {
           return StuGuardians::findOne(['guardia_stu_master_id'=>$model->stu_id,'guardian_relation'=>'Mother'])->guardian_mobile_no;
          },
          'visible'=>$dispColumn,
          
          ],
	   
        ],
    ]); ?>
</div>
