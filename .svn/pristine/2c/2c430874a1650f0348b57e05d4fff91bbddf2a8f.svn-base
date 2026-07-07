<?php
Yii::app()->clientScript->registerScript('report', '
        $("#header").addClass("hide");
        $("#mainmenu").addClass("hide");
        $(".breadcrumbs").addClass("hide");
        $("#footer").addClass("hide");
        

');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>



<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">LAPORAN LABA / RUGI</div>
</div> 

<br /><br />

<div id="data_div">
    <?php
    $this->renderPartial('_summary', array(
        'accounts' => $accounts,
        'row' => $row,
    ));
    ?>
</div>
