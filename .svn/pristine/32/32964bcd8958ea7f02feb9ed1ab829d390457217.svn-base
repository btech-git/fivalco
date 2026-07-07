
<div class="form">
    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseInvoice->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>

                <?php echo CHtml::error($purchaseInvoice->header, 'date'); ?>          
            </div>


            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($purchaseInvoice->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php //echo CHtml::label('Pembelian #', '');  ?>

                <?php
                //echo isset($purchaseInvoice->header->purchaseHeader)
                //? CHtml::encode($purchaseInvoice->header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT))
                //: ''; 
                ?>

                <?php //if ($purchaseInvoice->header->isNewRecord): ?>
                <?php //echo CHtml::activeTextField($purchaseInvoice->header, 'purchase_header_id', array('readonly' => true, 'onclick' => '$("#receive-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#receive-dialog").dialog("open"); return false; }')); ?>
                <?php //echo CHtml::openTag('span', array('id' => 'purchase_code_number')); ?>
                <?php //echo CHtml::encode(($purchaseInvoice->header->purchaseHeader === null) ? '' : $purchaseInvoice->header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT)); ?>
                <?php //echo CHtml::closeTag('span'); ?>
                <?php //echo CHtml::error($purchaseInvoice->header, 'purchase_header_id');  ?>

                <?php
//                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//                        'id' => 'receive-dialog',
//                        // additional javascript options for the dialog plugin
//                        'options' => array(
//                            'title' => 'Pembelian Barang',
//                            'autoOpen' => false,
//                            'width' => 'auto',
//                            'modal' => true,
//                        ),
//                    ));
                ?>
                <?php
//                    $this->widget('zii.widgets.grid.CGridView', array(
//                        'id' => 'receive-grid',
//                        'dataProvider' => $dataProvider,
//                        'filter' => $purchaseHeader,
//                        'selectionChanged' => 'js:function(id) {
//							$("#' . CHtml::activeId($purchaseInvoice->header, 'purchase_header_id') . '").val($.fn.yiiGridView.getSelection(id));
//							$("#receive-dialog").dialog("close");
//							if ($.fn.yiiGridView.getSelection(id) == "")
//							{
//								$("#purchase_code_number").html("");
//								$("#supplier_company").html("");
//	
//							}
//							else
//							{
//								$.ajax({
//									type: "POST",
//									dataType: "JSON",
//									url: "' . CController::createUrl('ajaxHtmlReturnData', array('id' => $purchaseInvoice->header->id)) . '",
//									data: $("form").serialize(),
//									success: function(data) {
//										$("#purchase_code_number").html(data.purchase_code_number);
//										$("#supplier_company").html(data.supplier_company);
//										
//									},
//								});
//							}
//							$.ajax({
//								type: "POST",
//								url: "' . CController::createUrl('ajaxHtmlAddPurchase', array('id' => $purchaseInvoice->header->id)) . '",
//								data: $("form").serialize(),
//								success: function(html) { $("#detail_div").html(html); },
//							});
//						}',
//                        'columns' => array(
//                            array(
//                                'name' => 'cn_ordinal',
//                                'header' => 'Pembelian #',
//                                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
//                                '<div style="display: inline-block"> &nbsp; /' . PurchaseHeader::CN_CONSTANT . '/ &nbsp; </div>' .
//                                '<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
//                                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
//                                '<div style="display: inline-block">' . CHtml::activeTextField($purchaseHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
//                                'value' => '$data->getCodeNumber(PurchaseHeader::CN_CONSTANT)',
//                                'htmlOptions' => array('style' => 'width: 200px'),
//                            ),
//                            array(
//                                'header' => 'Tanggal',
//                                'name' => 'date',
//                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
//                            ),
//                            array(
//                                'header' => 'Supplier',
//                                'name' => 'supplier_id',
//                                'filter' => CHtml::textField('SupplierCompany', $supplierCompany, array('maxLength' => 60, 'size' => 10)),
//                                'value' => 'CHtml::value($data, "supplier.company")',
//                            ),
//                        ),
//                    ));
                ?>
                <?php //$this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                <?php // else: ?>
                <?php //echo CHtml::activeHiddenField($purchaseInvoice->header, 'purchase_header_id'); ?>
                <?php //echo CHtml::encode($purchaseInvoice->header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT)); ?>
                <?php // endif;  ?>
            </div>

            <div class="row">
                <?php //echo CHtml::label('Supplier', false); ?>
                <?php //echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php //echo CHtml::encode(CHtml::value($purchaseInvoice->header->purchaseHeader, 'supplier.company')); ?>
                <?php //echo CHtml::closeTag('span');  ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('PPN / non-PPN', false); ?>
                <?php
                echo CHtml::activeDropDownList($purchaseInvoice->header, 'is_tax', array(
                    '1' => 'Tax',
                    '0' => 'Non-tax'), array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchaseInvoice->header->id)), //index is any number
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

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $purchaseInvoice->header,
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
                <?php $purchaseInvoiceSupplier = $purchaseInvoice->header->supplier(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseInvoiceSupplier, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>

            <div class="row">
                <?php //echo CHtml::label('Supplier', ''); ?>
                <?php
//                echo CHtml::activeTextField($purchaseInvoice->header, 'supplier_id', array(
//                    'readonly' => true,
//                    'onclick' => '$("#supplier-dialog").dialog("open"); return false;',
//                    'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }'
//                ));
                ?>
                <?php //echo CHtml::error($purchaseInvoice->header, 'supplier_id'); ?>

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
//						$("#' . CHtml::activeId($purchaseInvoice->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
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
//								url: "' . CController::createUrl('ajaxJsonSupplier', array('id' => $purchaseInvoice->header->id)) . '",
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
            <?php //echo CHtml::encode(CHtml::value($purchaseInvoice->header, 'supplier.name'));  ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Perusahaan', ''); ?>
            <?php //echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
            <?php //echo CHtml::encode(CHtml::value($purchaseInvoice->header, 'supplier.company'));  ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>
            
                        <div class="row">
            <?php //echo CHtml::label('Alamat', ''); ?>
            <?php //echo CHtml::openTag('span', array('id' => 'supplier_address')); ?>
            <?php //echo CHtml::encode(CHtml::value($purchaseInvoice->header, 'supplier.address'));  ?>
            <?php //echo CHtml::closeTag('span');  ?>
                        </div>-->

            <div class="row">
                <?php echo CHtml::label('Supplier Faktur Pajak #', false); ?>
                <?php echo CHtml::activeTextField($purchaseInvoice->header, 'tax_invoice_number'); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'tax_invoice_number'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier Invoice #', false); ?>
                <?php echo CHtml::activeTextField($purchaseInvoice->header, 'supplier_invoice'); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'supplier_invoice'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::error($purchaseInvoice->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchaseInvoice' => $purchaseInvoice)); ?>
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
				url: "' . CController::createUrl('ajaxHtmlAddProduct', array('id' => $purchaseInvoice->header->id,)) . '",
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

