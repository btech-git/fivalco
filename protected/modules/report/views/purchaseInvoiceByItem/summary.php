<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $purchaseInvoiceByItemSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($purchaseInvoiceByItemSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>

        <div class="row">
            <?php echo CHtml::label('Product', ''); ?>
            <?php echo CHtml::textField('ProductId', $productId, array('readonly' => true, 'onclick' => '$("#product-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#product-dialog").dialog("open"); return false; }')); ?>

            <?php
            $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                'id' => 'product-dialog',
                // additional javascript options for the dialog plugin
                'options' => array(
                    'title' => 'Product',
                    'autoOpen' => false,
                    'width' => 'auto',
                    'modal' => true,
                ),
            ));
            ?>


            <?php
            $this->widget('zii.widgets.grid.CGridView', array(
                'id' => 'product-grid',
                'dataProvider' => $productDataProvider,
                'filter' => $product,
                'selectionChanged' => 'js:function(id) {
						$("#ProductId").val($.fn.yiiGridView.getSelection(id));
						$("#product-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#product_name").html("");
							$("#product_size").html("");
							$("#product_brand").html("");
							$("#product_category").html("");
						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonProduct') . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#product_name").html(data.product_name);
									$("#product_size").html(data.product_size);
									$("#product_brand").html(data.product_brand);
									$("#product_category").html(data.product_category);
									
								},
							});
						}
					}',
                'columns' => array(
                    'name',
                    'size',
                    array(
                        'header' => 'Merk',
                        'name' => 'brand_id',
                        'filter' => CHtml::listData(Brand::model()->findAll(), 'id', 'name'),
                        'value' => 'CHtml::value($data, "brand.name")',
                    ),
                    array(
                        'header' => 'Category',
                        'name' => 'product_category_id',
                        'filter' => CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
                        'value' => 'CHtml::value($data, "productCategory.name")',
                    ),
                ),
            ));
            ?>

            <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>



        </div>

        <div class="row">
            <?php echo CHtml::openTag('span', array('id' => 'product_name')); ?>
            <?php echo CHtml::closeTag('span'); ?>
            <?php echo CHtml::openTag('span', array('id' => 'product_size')); ?>
            <?php echo CHtml::closeTag('span'); ?>
            <?php echo CHtml::openTag('span', array('id' => 'product_brand')); ?>
            <?php echo CHtml::closeTag('span'); ?>
            <?php echo CHtml::openTag('span', array('id' => 'product_category')); ?>
            <?php echo CHtml::closeTag('span'); ?>
        </div>

        <!--        <div class="row" style="background-color: #DFDFDF">
                    Name
        <?php //echo CHtml::textField('ProductName', $productName); ?>
                </div>
                <div class="row" style="background-color: #DFDFDF">
                    Merk
        <?php //echo CHtml::dropDownlist('BrandId', $brandId, CHtml::listData(Brand::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array('empty' => '-- Semua Merk --')); ?>
        
                </div>    
                <div class="row" style="background-color: #DFDFDF">
                    Size
        <?php //echo CHtml::textField('Size', $size); ?>
        
                </div> 
                <div class="row" style="background-color: #DFDFDF">
                    Category
        <?php //echo CHtml::dropDownlist('ProductCategoryId', $productCategoryId, CHtml::listData(ProductCategory::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array('empty' => '-- Semua Kategori --')); ?>
                </div>-->
        <div class="row">
            Jumlah per Halaman
            <?php echo CHtml::textField('PageSize', '', array('size' => 3)); ?>

            Halaman saat ini
            <?php echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?>
        </div>

        <div class="row">
            Tanggal Mulai
            <?php
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            ));
            ?>

            Sampai
            <?php
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            ));
            ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div>

    <hr />

    <div class="right"><?php echo ReportHelper::summaryText($purchaseInvoiceByItemSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($purchaseInvoiceByItemSummary->dataProvider->sort, array('Name')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('purchaseInvoiceByItemSummary' => $purchaseInvoiceByItemSummary, 'startDate' => $startDate, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php
        $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $purchaseInvoiceByItemSummary->dataProvider->pagination->itemCount,
            'pageSize' => $purchaseInvoiceByItemSummary->dataProvider->pagination->pageSize,
            'currentPage' => $purchaseInvoiceByItemSummary->dataProvider->pagination->getCurrentPage(false),
        ));
        ?>
    </div>
    <div class="clear"></div>
</div>