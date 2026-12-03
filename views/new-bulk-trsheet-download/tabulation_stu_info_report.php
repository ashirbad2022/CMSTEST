<?php
ini_set('max_execution_time',0);

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\student\models\StuInfo;
use app\modules\course\models\Batches;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\academics\models\TabulationRegistrar;

$this->title=Yii::t('report','Tabulation Register (Student wise)');

$batchModel=Batches::findOne($batch);
$sectionModel=SectionDefined::findOne($section);

$this->params['breadcrumbs'][]=$this->title;
$this->params['breadcrumbs'][]=$batchModel?$batchModel->batch_name:'';
$this->params['breadcrumbs'][]=$sectionModel?$sectionModel->section_name:'';

$ea=$sectionModel?$sectionModel->section_name:'';

$tab=Yii::$app->request->get('tab','normal');
if(!in_array($tab,['normal','backlog'],true)){$tab='normal';}

$page=max(1,(int)Yii::$app->request->get('page',1));
$pageSize=20;
?>

<style>
.tr-wrap{background:#fff;border:1px solid #e7eaf0;border-radius:10px;padding:15px;box-shadow:0 2px 10px rgba(0,0,0,.05);}
.tr-tabs{border-bottom:0;margin-bottom:18px;}
.tr-tabs>li{margin-right:8px;}
.tr-tabs>li>a{border:1px solid #e1e5ea!important;border-radius:7px!important;background:#f7f8fa;color:#444;padding:9px 15px;font-weight:600;}
.tr-tabs>li>a:hover{background:#fff;}
.tr-tabs>li.active>a,.tr-tabs>li.active>a:hover,.tr-tabs>li.active>a:focus{background:#fff;border-color:#3c8dbc!important;color:#2b6f9f;box-shadow:0 2px 7px rgba(0,0,0,.06);}
.tr-tabs .badge{margin-left:5px;background:#e4e8ed;color:#444;}
.tr-tabs>li.active .badge{background:#3c8dbc;color:#fff;}

.tr-title-box{display:flex;align-items:center;justify-content:space-between;background:#f6f8fa;border:1px solid #e3e7eb;padding:10px 14px;margin-bottom:12px;border-radius:7px;}
.tr-title-box.backlog{background:#fff6f6;border-color:#efcccc;color:#a94442;}
.tr-title-main{font-size:15px;font-weight:600;}
.tr-title-count{font-size:12px;font-weight:600;}

.tr-table{margin-bottom:8px;border:1px solid #e4e7eb;}
.tr-table>tbody>tr:first-child>th{background:#f4f6f8;color:#333;font-size:12px;font-weight:600;vertical-align:middle!important;padding:10px 7px!important;white-space:nowrap;}
.tr-table td,.tr-table th{vertical-align:middle!important;padding:8px!important;}
.tr-table tbody tr:hover{background:#fafcff!important;}
.tr-table .tr-name{text-align:left;font-weight:600;color:#333;}
.tr-table .tr-reg{font-family:monospace;font-size:12px;}
.tr-table .tr-branch{font-size:12px;}
.tr-table .btn{min-width:31px;border-radius:5px;box-shadow:none;}
.tr-table .btn:hover{transform:translateY(-1px);}

/* FINAL TR ROW */
.tr-table tbody tr.tr-final-row,
.tr-table tbody tr.tr-final-row:hover{
    background:#e9f7ec!important;
}
.tr-summary{
    display:flex;
    gap:10px;
    margin-bottom:15px;
}

.tr-summary-box{
    flex:1;
    background:#f7f8fa;
    border:1px solid #e1e5ea;
    border-radius:7px;
    padding:12px 15px;
    text-align:center;
}

.tr-summary-number{
    font-size:22px;
    font-weight:700;
    color:#333;
    line-height:1.2;
}

.tr-summary-label{
    margin-top:4px;
    font-size:12px;
    font-weight:600;
    color:#666;
}

.tr-summary-completed{
    background:#e9f7ec;
    border-color:#c9e8cf;
}

.tr-summary-completed .tr-summary-number,
.tr-summary-completed .tr-summary-label{
    color:#3c763d;
}

.tr-summary-pending{
    background:#fff8e8;
    border-color:#f1dfb4;
}

.tr-summary-pending .tr-summary-number,
.tr-summary-pending .tr-summary-label{
    color:#8a6d3b;
}

@media(max-width:767px){
    .tr-summary{
        display:block;
    }

    .tr-summary-box{
        margin-bottom:8px;
    }
}
.tr-final-badge{
    display:inline-block;
    margin-right:5px;
    font-size:10px;
    color:#3c763d;
    font-weight:600;
}

.tr-pagination-wrap{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-top:12px;padding-top:10px;border-top:1px solid #eee;}
.tr-count{color:#777;font-size:12px;}
.tr-pagination-wrap .pagination{margin:0;}
.tr-pagination-wrap .pagination>li>a,.tr-pagination-wrap .pagination>li>span{border-radius:4px!important;margin-left:2px;margin-right:2px;}

@media(max-width:767px){
    .tr-wrap{padding:8px;}
    .tr-tabs>li{float:none;margin-right:0;margin-bottom:6px;}
    .tr-tabs>li>a{display:block;}
    .tr-title-box{display:block;}
    .tr-title-count{margin-top:5px;}
    .tr-pagination-wrap{display:block;text-align:center;}
    .tr-count{margin-bottom:10px;}
}
</style>


<div class="row">
<div class="col-xs-12">
<div class="box box-primary">

<div class="box-header">

    <h3 class="box-title">
        <i class="fa fa-info-circle"></i>
        <?= Html::encode(
            $this->title.' / '.
            ($batchModel?$batchModel->batch_name:'').' / '.
            $ea
        ) ?>
    </h3>

    <div class="box-tools <?= Yii::$app->language=='ar'?'pull-left':'pull-right' ?>">
        <?= Html::a(
            '<i class="fa fa-arrow-circle-left"></i> '.Yii::t('report','Back'),
            ['bulk-trsheet-download/tabulation'],
            ['class'=>'btn btn-back','style'=>'color:#fff']
        ) ?>
    </div>

</div>


<div class="box-body">
<div class="tr-wrap">

<?php

if(!empty($student_data) && !empty($selected_list))
{
    /*
     * ============================================================
     * ALL STUDENT MASTER IDS
     * ============================================================
     */
    $stuMasterIds=array_column($student_data,'stu_master_id');


    /*
     * ============================================================
     * FINAL TR STUDENTS
     *
     * Load only once.
     * No query inside student foreach.
     * ============================================================
     */
    $finalTrIds=[];

    if(!empty($stuMasterIds))
    {
        $finalRows=TabulationRegistrar::find()
            ->select('tr_stu_master_id')
            ->distinct()
            ->where([
                'tr_stu_master_id'=>$stuMasterIds,
                'tr_is_status'=>0,
                'tr_is_final'=>1,
                'tr_is_locked'=>1
            ])
            ->column();

        foreach($finalRows as $finalId){
            $finalTrIds[(int)$finalId]=true;
        }
    }

    /*
     * ============================================================
     * LOAD STUDENT INFO ONCE
     * ============================================================
     */
    $stuInfoRows=StuInfo::find()
        ->where(['stu_info_stu_master_id'=>$stuMasterIds])
        ->all();

    $stuInfoByMaster=[];
    $regToMaster=[];

    foreach($stuInfoRows as $info)
    {
        $masterId=(int)$info->stu_info_stu_master_id;
        $regno=trim((string)$info->stu_unique_id);

        $stuInfoByMaster[$masterId]=$info;

        if($regno!==''){
            $regToMaster[$regno]=$masterId;
        }
    }


    /*
     * ============================================================
     * BACKLOG STUDENTS
     *
     * Latest UniversityMarks publication only.
     * ============================================================
     */
    $backlogMasterIds=[];

    if(!empty($regToMaster))
    {
        $quotedRegs=[];

        foreach(array_keys($regToMaster) as $reg){
            $quotedRegs[]=Yii::$app->db->quoteValue($reg);
        }

        $regSql=implode(',',$quotedRegs);

        $sql="
            SELECT DISTINCT um.stu_regno
            FROM university_marks um

            INNER JOIN
            (
                SELECT stu_regno,stu_semester,paper_code,MAX(sl_no) AS last_sl
                FROM university_marks
                WHERE status='0'
                AND stu_regno IN ($regSql)
                AND paper_code NOT IN ('SGPA','CGPA')
                GROUP BY stu_regno,stu_semester,paper_code
            ) latest

            ON latest.stu_regno=um.stu_regno
            AND latest.stu_semester=um.stu_semester
            AND latest.paper_code=um.paper_code
            AND latest.last_sl=um.sl_no

            WHERE um.status='0'
            AND
            (
                UPPER(TRIM(um.grade)) IN ('F','S','M')
                OR UPPER(TRIM(um.grade)) LIKE 'F(%'
                OR UPPER(TRIM(um.grade)) LIKE 'F (%'
            )
        ";

        $backlogRegs=Yii::$app->db
            ->createCommand($sql)
            ->queryColumn();

        foreach($backlogRegs as $reg)
        {
            $reg=trim((string)$reg);

            if(isset($regToMaster[$reg])){
                $backlogMasterIds[$regToMaster[$reg]]=true;
            }
        }
    }


    /*
     * ============================================================
     * NORMAL / BACKLOG ARRAY
     * ============================================================
     */
    $normalStudents=[];
    $backlogStudents=[];

    foreach($student_data as $studentRow)
    {
        $masterId=(int)$studentRow['stu_master_id'];

        if(isset($backlogMasterIds[$masterId])){
            $backlogStudents[]=$studentRow;
        }else{
            $normalStudents[]=$studentRow;
        }
    }


    /*
     * ============================================================
     * ALPHABETICAL SORT
     * ============================================================
     */
    $sortByName=function(&$students) use($stuInfoByMaster)
    {
        usort($students,function($a,$b) use($stuInfoByMaster)
        {
            $idA=(int)$a['stu_master_id'];
            $idB=(int)$b['stu_master_id'];

            $nameA='';
            $nameB='';

            if(isset($stuInfoByMaster[$idA])){
                $s=$stuInfoByMaster[$idA];
                $nameA=trim($s->stu_first_name.' '.$s->stu_middle_name.' '.$s->stu_last_name);
            }

            if(isset($stuInfoByMaster[$idB])){
                $s=$stuInfoByMaster[$idB];
                $nameB=trim($s->stu_first_name.' '.$s->stu_middle_name.' '.$s->stu_last_name);
            }

            return strcasecmp($nameA,$nameB);
        });
    };

    $sortByName($normalStudents);
    $sortByName($backlogStudents);


    /*
     * ============================================================
     * COUNTS
     * ============================================================
     */
    $normalCount=count($normalStudents);
    $backlogCount=count($backlogStudents);


$totalTrStudents=$normalCount;
$completedTrStudents=0;

foreach($normalStudents as $studentRow){
    if(isset($finalTrIds[(int)$studentRow['stu_master_id']])){
        $completedTrStudents++;
    }
}

$pendingTrStudents=$totalTrStudents-$completedTrStudents;
    /*
     * ============================================================
     * CURRENT TAB
     * ============================================================
     */
    if($tab==='backlog'){
        $currentStudents=$backlogStudents;
        $totalRecords=$backlogCount;
    }else{
        $currentStudents=$normalStudents;
        $totalRecords=$normalCount;
    }


    /*
     * ============================================================
     * PAGINATION
     * ============================================================
     */
    $totalPages=max(1,(int)ceil($totalRecords/$pageSize));

    if($page>$totalPages){
        $page=$totalPages;
    }

    $offset=($page-1)*$pageSize;

    $pagedStudents=array_slice(
        $currentStudents,
        $offset,
        $pageSize
    );


    /*
     * ============================================================
     * CURRENT PAGE BRANCHES
     * ============================================================
     */
    $branchIds=[];

    foreach($pagedStudents as $sd)
    {
        if(!empty($sd['stu_master_branch_id'])){
            $branchIds[]=$sd['stu_master_branch_id'];
        }
    }

    $branchIds=array_unique($branchIds);
    $branchById=[];

    if(!empty($branchIds))
    {
        $branchRows=SectionMaster::find()
            ->where(['section_master_id'=>$branchIds])
            ->all();

        foreach($branchRows as $branch){
            $branchById[$branch->section_master_id]=$branch->section_master_name;
        }
    }

?>
<div class="tr-summary">

    <div class="tr-summary-box">
        <div class="tr-summary-number"><?= $totalTrStudents ?></div>
        <div class="tr-summary-label">Eligible Students</div>
    </div>

    <div class="tr-summary-box tr-summary-completed">
        <div class="tr-summary-number"><?= $completedTrStudents ?></div>
        <div class="tr-summary-label">
            <i class="fa fa-check-circle"></i> TR Completed
        </div>
    </div>

    <div class="tr-summary-box tr-summary-pending">
        <div class="tr-summary-number"><?= $pendingTrStudents ?></div>
        <div class="tr-summary-label">
            <i class="fa fa-clock-o"></i> TR Pending
        </div>
    </div>

</div>

<!-- ============================================================
     TABS
     ============================================================ -->

<ul class="nav nav-tabs tr-tabs">

    <li class="<?= $tab==='normal'?'active':'' ?>">
        <a href="<?= Url::current(['tab'=>'normal','page'=>1]) ?>">
            <i class="fa fa-users"></i>
            Normal Students
            <span class="badge"><?= $normalCount ?></span>
        </a>
    </li>

    <li class="<?= $tab==='backlog'?'active':'' ?>">
        <a href="<?= Url::current(['tab'=>'backlog','page'=>1]) ?>">
            <i class="fa fa-exclamation-triangle"></i>
            Students Having Backlogs
            <span class="badge"><?= $backlogCount ?></span>
        </a>
    </li>

</ul>


<!-- ============================================================
     TITLE
     ============================================================ -->

<?php if($tab==='backlog'): ?>

<div class="tr-title-box backlog">

    <div class="tr-title-main">
        <i class="fa fa-exclamation-circle"></i>
        Students Having Backlogs
    </div>

    <div class="tr-title-count">
        <?= $backlogCount ?> Students
    </div>

</div>

<?php else: ?>

<div class="tr-title-box">

    <div class="tr-title-main">
        <i class="fa fa-users"></i>
        Normal Students
    </div>

    <div class="tr-title-count">
        <?= $normalCount ?> Students
    </div>

</div>

<?php endif; ?>


<?php

/*
 * ============================================================
 * TABLE
 * ============================================================
 */
if(!empty($pagedStudents))
{
    $first=reset($pagedStudents);

    echo "<div class='table-responsive'>";
    echo "<table class='table table-bordered table-striped tr-table' id='tbl'>";

    /*
     * HEADER
     */
    echo "<tr>";
    echo "<th class='text-center'>SI No.</th>";
    echo "<th class='text-center'>Branch</th>";
    echo "<th class='text-center'>Registration No.</th>";
    echo "<th class='text-center'>Student Name</th>";
    echo "<th class='text-center'>Tabulation Register</th>";
    echo "<th class='text-center'>Final TR</th>";

    /*
     * Keep existing additional columns.
     */
    $showThirdYear=(
        $first['stu_master_course_id']==1
        ||
        $first['stu_master_branch_id']==6
    );

    $showFourthYear=(
        $first['stu_master_course_id']==1
    );

    if($showThirdYear){
        echo "<th class='text-center'>3<sup>rd</sup> Yr</th>";
    }

    if($showFourthYear){
        echo "<th class='text-center'>4<sup>th</sup> Yr</th>";
    }

    echo "</tr>";


    /*
     * ============================================================
     * STUDENT ROWS
     * ============================================================
     */
    $i=$offset+1;

    foreach($pagedStudents as $sd)
    {
        $masterId=(int)$sd['stu_master_id'];

        if(!isset($stuInfoByMaster[$masterId])){
            continue;
        }

        $stu=$stuInfoByMaster[$masterId];

        $branchId=isset($sd['stu_master_branch_id'])
            ? $sd['stu_master_branch_id']
            : null;

        $branchName=isset($branchById[$branchId])
            ? $branchById[$branchId]
            : '';

        $studentName=trim(
            $stu->stu_first_name.' '.
            $stu->stu_middle_name.' '.
            $stu->stu_last_name
        );


        /*
         * ========================================================
         * FINAL STATUS FOR THIS EXACT STUDENT
         * ========================================================
         */
        $isFinalTr=isset($finalTrIds[$masterId]);


        /*
         * LIGHT GREEN WHEN FINAL
         */
        echo "<tr class='".($isFinalTr?'tr-final-row':'')."'>";


        /*
         * SI
         */
        echo "<th class='text-center'>".$i++."</th>";


        /*
         * BRANCH
         */
        echo "<td class='text-center tr-branch'>".
            Html::encode($branchName).
        "</td>";


        /*
         * REGISTRATION
         */
        echo "<td class='text-center tr-reg'>".
            Html::encode($stu->stu_unique_id).
        "</td>";


        /*
         * NAME
         */
        echo "<td class='tr-name'>".
            Html::encode($studentName).
        "</td>";


        /*
         * ========================================================
         * EXISTING TABULATION REGISTER
         * ========================================================
         */
        echo "<td class='text-center'>".

            Html::a(
                '<i class="fa fa-file-pdf-o"></i>',
                ['tabulation-pdf'],
                [
                    'class'=>'btn-sm btn btn-warning',
                    'title'=>'Tabulation Register',
                    'target'=>'_blank',
                    'data'=>[
                        'method'=>'post',
                        'params'=>[
                            'stu'=>$masterId,
                            'instname'=>$instname
                        ]
                    ]
                ]
            ).

        "</td>";


        /*
         * ========================================================
         * FINAL TR
         * ========================================================
         */
        if($isFinalTr)
        {
            echo "<td class='text-center'>".

                "<span class='tr-final-badge'>
                    <i class='fa fa-check-circle'></i> Final
                </span> ".

                Html::a(
                    '<i class="fa fa-download"></i>',
                    [
                        'download-registrar-tr',
                        'studentId'=>$masterId
                    ],
                    [
                        'class'=>'btn btn-sm btn-success',
                        'title'=>'Download Final TR',
                        'target'=>'_blank'
                    ]
                ).

            "</td>";
        }
        else
        {
            echo "<td class='text-center'>
                    <span style='color:#aaa;'>-</span>
                  </td>";
        }


        /*
         * ========================================================
         * KEEP TABLE COLUMN ALIGNMENT
         *
         * If you have old 3rd/4th-year buttons,
         * paste them inside these cells later.
         * ========================================================
         */
        if($showThirdYear){
            echo "<td class='text-center'>-</td>";
        }

        if($showFourthYear){
            echo "<td class='text-center'>-</td>";
        }


        echo "</tr>";
    }


    echo "</table>";
    echo "</div>";


    /*
     * ============================================================
     * COUNT
     * ============================================================
     */
    $from=$totalRecords>0?$offset+1:0;
    $to=min($offset+$pageSize,$totalRecords);


    /*
     * ============================================================
     * PAGINATION
     * ============================================================
     */
    echo "<div class='tr-pagination-wrap'>";

    echo "<div class='tr-count'>
            Showing ".$from." - ".$to." of ".$totalRecords." students
          </div>";

    echo "<div>";


    if($totalPages>1)
    {
        echo "<ul class='pagination pagination-sm'>";


        /*
         * PREVIOUS
         */
        if($page>1)
        {
            $prevUrl=Url::current([
                'tab'=>$tab,
                'page'=>$page-1
            ]);

            echo "<li>
                    <a href='".$prevUrl."'>&laquo;</a>
                  </li>";
        }


        /*
         * RANGE
         */
        $startPage=max(1,$page-3);
        $endPage=min($totalPages,$page+3);


        /*
         * FIRST PAGE
         */
        if($startPage>1)
        {
            $firstUrl=Url::current([
                'tab'=>$tab,
                'page'=>1
            ]);

            echo "<li>
                    <a href='".$firstUrl."'>1</a>
                  </li>";

            if($startPage>2){
                echo "<li class='disabled'><span>...</span></li>";
            }
        }


        /*
         * PAGE NUMBERS
         */
        for($p=$startPage;$p<=$endPage;$p++)
        {
            $pageUrl=Url::current([
                'tab'=>$tab,
                'page'=>$p
            ]);

            echo "<li class='".($p==$page?'active':'')."'>
                    <a href='".$pageUrl."'>".$p."</a>
                  </li>";
        }


        /*
         * LAST PAGE
         */
        if($endPage<$totalPages)
        {
            if($endPage<$totalPages-1){
                echo "<li class='disabled'><span>...</span></li>";
            }

            $lastUrl=Url::current([
                'tab'=>$tab,
                'page'=>$totalPages
            ]);

            echo "<li>
                    <a href='".$lastUrl."'>".$totalPages."</a>
                  </li>";
        }


        /*
         * NEXT
         */
        if($page<$totalPages)
        {
            $nextUrl=Url::current([
                'tab'=>$tab,
                'page'=>$page+1
            ]);

            echo "<li>
                    <a href='".$nextUrl."'>&raquo;</a>
                  </li>";
        }


        echo "</ul>";
    }


    echo "</div>";
    echo "</div>";
}
else
{
    echo "<div class='alert alert-info'>
            <i class='fa fa-info-circle'></i>
            No students found in this tab.
          </div>";
}

}
else
{
    echo "<div class='alert alert-info'>
            <i class='fa fa-info-circle'></i>
            No student data found.
          </div>";
}

?>

</div>
</div>
</div>
</div>
</div>