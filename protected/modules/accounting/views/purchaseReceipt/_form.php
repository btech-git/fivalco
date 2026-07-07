<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($purchaseReceipt->header); ?>
    <div class="container">
        <div class="span-12">


            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseReceipt->header,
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
                <?php echo CHtml::error($purchaseReceipt->header, 'date'); ?>            
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($purchaseReceipt->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseReceipt->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'id' => 'supplierId',
                    'model' => $purchaseReceipt->header,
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
                            $("#supplierId").val(ui.item.value);
                            $.ajax({
                                    type: "POST",
                                    url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $purchaseReceipt->header->id)) . '",
                                    data: $("form").serialize(),
                                    success: function(html) { $("#detail_div").html(html); },
                            });
                            $.fn.yiiGridView.update("purchaseInvoice-grid", {
                                    data: $("form").serialize()
                            }); 
                        }',
                    )
                ));
                ?>
                <?php $purchaseReceiptSupplier = $purchaseReceipt->header->supplier(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseReceiptSupplier, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>

            <div class="row">
                <?php //echo CHtml::label('Supplier', ''); ?>
                <?php //if ($purchaseReceipt->header->isNewRecord): ?>
                <?php //echo CHtml::activeTextField($purchaseReceipt->header, 'supplier_id', array('readonly' => true, 'onclick' => '$("#supplier-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }')); ?>
                <?php //echo CHtml::openTag('span', array('id' => 'supplier_id')); ?>
                <?php //echo CHtml::encode(CHtml::value($purchaseReceipt->header, 'supplier.company')); ?>
                <?php //echo CHtml::closeTag('span'); ?>
                <?php //echo CHtml::error($purchaseReceipt->header, 'supplier_id');  ?>

                <?php
//                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//                        'id' => 'supplier-dialog',
//                        // additional javascript options for the dialog plugin
//                        'options' => array(
//                            'title' => 'Supplier',
//                            'autoOpen' => false,
//                            'width' => 'auto',
//                            'modal' => true,
//                        ),
//                    ));
                ?>
                <?php
//                    $this->widget('zii.widgets.grid.CGridView', array(
//                        'id' => 'supplier-grid',
//                        'dataProvider' => $supplierDataProvider,
//                        'filter' => $supplier,
//                        'selectionChanged' => 'js:function(id) {
//							$("#' . CHtml::activeId($purchaseReceipt->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
//							$("#supplier-dialog").dialog("close");
//							if ($.fn.yiiGridView.getSelection(id) == "")
//							{
//								$("#supplier_id").html("");
//								$("#supplier_name").html("");
//								$("#supplier_address").html("");
//							}
//							else
//							{
//								$.ajax({
//									type: "POST",
//									dataType: "JSON",
//									url: "' . CController::createUrl('AjaxJsonSupplier', array('id' => $purchaseReceipt->header->id)) . '",
//									data: $("form").serialize(),
//									success: function(data) {
//										$("#supplier_id").html(data.supplier_id);
//										$("#supplier_name").html(data.supplier_name);
//										$("#supplier_address").html(data.supplier_address);
//									},
//								});
//							}
//							$.ajax({
//								type: "POST",
//								url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $purchaseReceipt->header->id)) . '",
//								data: $("form").serialize(),
//								success: function(html) { $("#detail_div").html(html); },
//							});
//							$.fn.yiiGridView.update("purchaseInvoice-grid", {
//								data: $("form").serialize()
//							});
//						}',
//                        'columns' => array(
//                            'code',
//                            'company',
//                            'address',
//							'city',
//                        ),
//                    ));
                ?>
                <?php //$this->endWidget('zii.widgets.jui.CJuiDialog');  ?>
            </div>
            <?php //else: ?>
            <?php //echo CHtml::encode(CHtml::value($purchaseReceipt->header, 'supplier.company')); ?>
            <?php //endif;  ?>

            <?php //$purchaseReceiptSupplier = $purchaseReceipt->header->supplier(array('scopes' => 'resetScope'));  ?>

            <div class="row">
                <?php //echo CHtml::label('Nama Supplier', ''); ?>
                <?php // echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php //echo CHtml::encode(CHtml::value($purchaseReceiptSupplier, 'name')); ?>
                <?php //echo CHtml::closeTag('span');  ?>
            </div>

            <div class="row">
                <?php //echo CHtml::label('Alamat Supplier', ''); ?>
                <?php //echo CHtml::openTag('span', array('id' => 'supplier_address')); ?>
                <?php //echo CHtml::encode(CHtml::value($purchaseReceiptSupplier, 'address')); ?>
                <?php //echo CHtml::closeTag('span');  ?>
            </div>
        </div>
    </div>

    <hr />

    <?php if ($purchaseReceipt->header->isNewRecord): ?>
        <div class="row">
            <?php echo CHtml::button('Tambah Faktur', array('name' => 'Search', 'onclick' => '$("#purchaseInvoice-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#purchaseInvoice-dialog").dialog("open"); return false; }')); ?>
            <?php echo CHtml::hiddenField('PurchaseInvoiceId'); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php echo CHtml::error($purchaseReceipt->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchaseReceipt' => $purchaseReceipt)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit & New', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
        <?php echo CHtml::submitButton('Submit & Review', array('name' => 'Review', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>


    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php if ($purchaseReceipt->header->isNewRecord): ?>
    <div>
        <?php
        $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
            'id' => 'purchaseInvoice-dialog',
            // additional javascript options for the dialog plugin
            'options' => array(
                'title' => 'Purchase Invoice',
                'autoOpen' => false,
                'width' => 'auto',
                'modal' => true,
            ),
        ));
        ?>
        <?php echo CHtml::beginForm('', 'post'); ?>
        <?php
        $this->widget('zii.widgets.grid.CGridView', array(
            'id' => 'purchaseInvoice-grid',
            'dataProvider' => $purchaseInvoiceDataProvider,
            'filter' => $purchaseInvoice,
            'selectionChanged' => 'js:function(id) {
			$("#PurchaseInvoiceId").val($.fn.yiiGridView.getSelection(id));
                        var id="purchaseInvoice-grid";
                        var inputSelector="#"+id+" .filters input, "+"#"+id+" .filters select";
                        $(inputSelector).each(function(i,o) {
                            $(o).val("");
                        });
                        var data=$.param($(inputSelector));
                        $.fn.yiiGridView.update(id, {data: data});
			$("#purchaseInvoice-dialog").dialog("close");
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlAddPurchaseInvoice', array('id' => $purchaseReceipt->header->id)) . '",
				data: $("form").serialize(),
				success: function(html) { $("#detail_div").html(html); },
			});
		}',
            'columns' => array(
//                array(
//                    'name' => 'cn_ordinal',
//                    'header' => 'Faktur Pembelian #',
//                    'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
//                    '<div style="display: inline-block"> &nbsp; /' . PurchaseInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
//                    '<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseInvoice, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
//                    '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
//                    '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
//                    'value' => 'CHtml::encode($data->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT))',
//                    'htmlOptions' => array('style' => 'width: 200px'),
//                ),
                array(
                    'id' => 'selectedIds',
                    'class' => 'CCheckBoxColumn',
                    'selectableRows' => '50',
                ),
                'tax_invoice_number: Faktur Pajak #',
                array(
                    'header' => 'Tanggal',
                    'name' => 'date',
                    'filter' => false,
                    'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
                ),
                array(
                    'name' => 'supplier_id',
                    'header' => 'Supplier',
                    'filter' => false, //CHtml::listData(Supplier::model()->findAll(), 'id', 'company'),
                    'value' => 'CHtml::value($data, "supplier.company")',
                ),
                array(
                    'header' => 'Grand Total',
                    'filter' => false,
                    'value' => 'number_format($data->grand_total, 2)',
                    'htmlOptions' => array('style' => 'text-align: right'),
                ),
                array(
                    'header' => 'DP',
                    'filter' => false,
                    'value' => 'number_format($data->downpayment_value, 2)',
                    'htmlOptions' => array('style' => 'text-align: right'),
                ),
                array(
                    'header' => 'Net Total',
                    'filter' => false,
                    'value' => 'number_format($data->getGrandTotalAfterDownpayment(), 2)',
                    'htmlOptions' => array('style' => 'text-align: right'),
                ),
            ),
        ));
        ?>
        <?php
        echo CHtml::ajaxSubmitButton('Add', CController::createUrl('ajaxHtmlAddInvoices', array('id' => $purchaseReceipt->header->id)), array(
            'type' => 'POST',
            'data' => 'js:$("form").serialize()',
            'success' => 'js:function(html) {
					$("#detail_div").html(html);
					$("#purchaseInvoice-dialog").dialog("close");
				}'
        ));
        ?>
        <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
    </div>
<?php endif; ?>