<script type="text/javascript">

    $(document).ready(function () {
    $('.dateClass').live("keyup", function (e) {
    var Length=$(this).attr("maxlength");

    if ($(this).val().length >= parseInt(Length)){
    $(this).next('.dateClass').focus();
    }
    });



    }



</script>


<?php //include $_SERVER['DOCUMENT_ROOT'].'/protected/components/Date.php';?>
<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">


            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchase->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php //echo CHtml::textField('Day', $day, array('size' => 2, 'maxlength' => 2,'class' => 'dateClass')); ?>
                <?php //echo CHtml::textField('Month', $month, array('size' => 2, 'maxlength' => 2, 'class' => 'dateClass')); ?>
                <?php //echo CHtml::textField('Year', $year, array('size' => 4, 'maxlength' => 4,'class' => 'dateClass')); ?>
                <?php echo CHtml::error($purchase->header, 'date'); ?>
                <?php //if($purchase->header->date != null) : ?>
                <?php //echo date_dropdown($purchase->header->date);?>
                <?php //else: ?>
                <?php //echo date_dropdown();?>
                <?php // endif; ?>            
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $purchase->header,
                    'attribute' => 'supplier_id',
                    'source' => 'js:function(request, response) {
						$.ajax({
							type: "GET",
							dataType: "JSON",
							url: "' . CController::createUrl('/completion/ajaxJsonSupplier') . '",
							data: {"term": request["term"]},
							success: function(data) {
								response(data);
							},
							error: function(data) {
								response("");
							},
						});
					}',
                    //additional javascript options for the autocomplete plugin
                    'options' => array(
                        'minLength' => '2',
                        'select' => 'js:function(event, ui) {
                            $("#supplier_name").html(ui.item.id);
                        }',
                    )
                ));
                ?>
                <?php $purchaseSupplier = $purchase->header->supplier(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseSupplier, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>

            <div class="row">
                <?php //echo CHtml::label('Supplier', ''); ?>
                <?php
//                echo CHtml::activeTextField($purchase->header, 'supplier_id', array(
//                    'readonly' => true,
//                    'onclick' => '$("#supplier-dialog").dialog("open"); return false;',
//                    'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }'
//                ));
                ?>
                <?php //echo CHtml::error($purchase->header, 'supplier_id');  ?>

                <?php
//                $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//                    'id' => 'supplier-dialog',
//                    // additional javascript options for the dialog plugin
//                    'options' => array(
//                        'title' => 'Supplier',
//                        'autoOpen' => false,
//                        'width' => 'auto',
//                        'modal' => true,
//                    ),
//                ));
                ?>
                <?php
//                $this->widget('zii.widgets.grid.CGridView', array(
//                    'id' => 'supplier-grid',
//                    'dataProvider' => $supplier->search(),
//                    'filter' => $supplier,
//                    'selectionChanged' => 'js:function(id) {
//						$("#' . CHtml::activeId($purchase->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
//						$("#supplier-dialog").dialog("close");
//						if ($.fn.yiiGridView.getSelection(id) == "")
//						{
//							$("#supplier_name").html("");
//							$("#supplier_company").html("");
//							$("#supplier_address").html("");
//
//						}
//						else
//						{
//							$.ajax({
//								type: "POST",
//								dataType: "JSON",
//								url: "' . CController::createUrl('ajaxJsonSupplier', array('id' => $purchase->header->id)) . '",
//								data: $("form").serialize(),
//								success: function(data) {
//									$("#supplier_name").html(data.supplier_name);
//									$("#supplier_company").html(data.supplier_company);
//									$("#supplier_address").html(data.supplier_address);
//								
//								},
//							});
//						}
//					}',
//                    'columns' => array(
//                        'code',
//                        'company',
//                        'address',
//						'city',
//                    ),
//                ));
                ?>
                <?php //$this->endWidget('zii.widgets.jui.CJuiDialog');  ?>
            </div>

            <!--            <div class="row">
            <?php //echo CHtml::label('Nama', ''); ?>
            <?php //echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
            <?php //echo CHtml::encode(CHtml::value($purchase->header, 'supplier.name')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Perusahaan', ''); ?>
            <?php //echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
            <?php //echo CHtml::encode(CHtml::value($purchase->header, 'supplier.company')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Alamat', ''); ?>
            <?php //echo CHtml::openTag('span', array('id' => 'supplier_address')); ?>
            <?php //echo CHtml::encode(CHtml::value($purchase->header, 'supplier.address')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>-->
        </div>

        <div class="row">
            <?php echo CHtml::label('PPN / non-PPN', false); ?>
            <?php
            echo CHtml::activeDropDownList($purchase->header, 'is_tax', array(
                'empty' => '-- PPN/Non-PPN --',
                '1' => 'Tax',
                '0' => 'Non-tax'), array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchase->header->id)), //index is any number
                    'success' => 'function(data) {
							$("#taxPercentage").html(data.taxPercentage);
							$("#taxValue").html(data.taxValue);
							$("#grand_total").html(data.grandTotal);
                                                        $("#downPaymentValue").html(data.$downPaymentValue);
						}',
                )) . 'hideShowTotalAndPpn();',
            ));
            ?>
        </div>


        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchase->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchase->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::error($purchase->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchase' => $purchase)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit & New', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
        <?php echo CHtml::submitButton('Submit & Review', array('name' => 'Review', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'search-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Products',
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
                        var id="product-grid";
                        var inputSelector="#"+id+" .filters input, "+"#"+id+" .filters select";
                        $(inputSelector).each(function(i,o) {
                            $(o).val("");
                        });
                        var data=$.param($(inputSelector));
                        $.fn.yiiGridView.update(id, {data: data});

			$("#search-dialog").dialog("close");
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlAddProduct', array('id' => $purchase->header->id,)) . '",
				data: $("form").serialize(),
				success: function(html) { $("#detail_div").html(html); },
			});
		}',
    'columns' => array(
        'name',
        'size',
        'physical_code',
        array(
            'header' => 'Merk',
            'name' => 'brand_id',
            'filter' => CHtml::listData(Brand::model()->findAll(), 'id', 'name'),
            'value' => 'CHtml::value($data, "brand.name")',
        ),
//        array(
//            'header' => 'Category',
//            'name' => 'product_category_id',
//            'filter' => CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
//            'value' => 'CHtml::value($data, "productCategory.name")',
//        ),
    ),
));
?>

<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
