<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	
	$("#PageSize").val("' . $stockCheckSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($stockCheckSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>

        <div class="row">
            Jumlah per Halaman
            <?php echo CHtml::textField('PageSize', '', array('size' => 3)); ?>

            Halaman saat ini
            <?php echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
        </div>

        

    </div>

    <hr />

    <div class="right"><?php echo ReportHelper::summaryText($stockCheckSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($stockCheckSummary->dataProvider->sort, array('Nama', 'Merk', 'Size')); ?> <?php echo CHtml::submitButton('Stock', array('name' => 'Stock', 'class' => 'btn-sort')); ?></div>
    <div class="clear"></div>
</div>
<?php echo CHtml::endForm(); ?>
<div>
    <?php $this->renderPartial('_summary', array('stockCheckSummary' => $stockCheckSummary)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php
        $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $stockCheckSummary->dataProvider->pagination->itemCount,
            'pageSize' => $stockCheckSummary->dataProvider->pagination->pageSize,
            'currentPage' => $stockCheckSummary->dataProvider->pagination->getCurrentPage(false),
        ));
        ?>
    </div>
    <div class="clear"></div>
</div>