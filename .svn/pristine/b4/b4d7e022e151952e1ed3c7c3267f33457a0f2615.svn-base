
<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $sale->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>

                <?php echo CHtml::error($sale->header, 'date'); ?>           
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $sale->header,
                    'attribute' => 'customer_id',
                    'source' => 'js:function(request, response) {
						$.ajax({
							type: "GET",
							dataType: "JSON",
							url: "' . CController::createUrl('/completion/ajaxJsonCustomer') . '",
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
                            $("#customer_name").html(ui.item.id);
                        }',
                    )
                ));
                ?>
                <?php $saleCustomer = $sale->header->customer(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($saleCustomer, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>

            <div class="row">
                <?php //echo CHtml::label('Customer', '');   ?>
                <?php
//                echo CHtml::activeTextField($sale->header, 'customer_id', array(
//                    'readonly' => true,
//                    'onclick' => '$("#customer-dialog").dialog("open"); return false;',
//                    'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }'
//                ));
                ?>
                <?php //echo CHtml::error($sale->header, 'customer_id'); ?>

                <?php
//                $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//                    'id' => 'customer-dialog',
//                    // additional javascript options for the dialog plugin
//                    'options' => array(
//                        'title' => 'Customer',
//                        'autoOpen' => false,
//                        'width' => 'auto',
//                        'modal' => true,
//                    ),
//                ));
                ?>
                <?php
//                $this->widget('zii.widgets.grid.CGridView', array(
//                    'id' => 'customer-grid',
//                    'dataProvider' => $customer->search(),
//                    'filter' => $customer,
//                    'selectionChanged' => 'js:function(id) {
//						$("#' . CHtml::activeId($sale->header, 'customer_id') . '").val($.fn.yiiGridView.getSelection(id));
//						$("#customer-dialog").dialog("close");
//						if ($.fn.yiiGridView.getSelection(id) == "")
//						{
//							$("#customer_name").html("");
//							$("#customer_company").html("");
//							$("#customer_address").html("");
//
//						}
//						else
//						{
//							$.ajax({
//								type: "POST",
//								dataType: "JSON",
//								url: "' . CController::createUrl('ajaxJsonCustomer', array('id' => $sale->header->id)) . '",
//								data: $("form").serialize(),
//								success: function(data) {
//									$("#customer_name").html(data.customer_name);
//									$("#customer_company").html(data.customer_company);
//									$("#customer_address").html(data.customer_address);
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
                <?php //$this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
            </div>

            <!--            <div class="row">
            <?php //echo CHtml::label('Nama', '');   ?>
            <?php //echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
            <?php //echo CHtml::encode(CHtml::value($sale->header, 'customer.name')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Perusahaan', '');   ?>
            <?php //echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
            <?php //echo CHtml::encode(CHtml::value($sale->header, 'customer.company')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Alamat', '');   ?>
            <?php //echo CHtml::openTag('span', array('id' => 'customer_address')); ?>
            <?php //echo CHtml::encode(CHtml::value($sale->header, 'customer.address')); ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>-->
        </div>

        <div class="row">
            <?php echo CHtml::label('PPN / non-PPN', false); ?>
            <?php
            echo CHtml::activeDropDownList($sale->header, 'is_tax', array(
                'empty' => '-- PPN/Non-PPN --',
                '1' => 'Tax',
                '0' => 'Non-tax'), array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $sale->header->id)), //index is any number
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
                <?php echo CHtml::activeTextArea($sale->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($sale->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::error($sale->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('sale' => $sale)); ?>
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
				url: "' . CController::createUrl('ajaxHtmlAddProduct', array('id' => $sale->header->id,)) . '",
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
//            'header' => 'Satuan',
//            'name' => 'unit_id',
//            'filter' => CHtml::listData(Unit::model()->findAll(), 'id', 'name'),
//            'value' => 'CHtml::value($data, "unit.name")',
//        ),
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
