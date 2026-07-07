<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Kode</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Size</th>
        <th style="text-align: center">Merk</th>
        <th style="text-align: center">Jumlah</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Diskon (%)</th>
        <th style="text-align: center">Total</th>
        <th style="text-align: center"></th>
    </tr>
    <?php foreach ($saleInvoice->details as $i => $detail): ?>
            <tr style="background-color: azure">
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.code')); ?>
            </td>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                 <?php echo CHtml::activeTextField($detail, "[$i]product_name", array('size' => 30, 'maxLength' => 100));
                    ?>
                  <?php echo CHtml::error($detail, 'product_name'); ?>
                <?php //echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
            </td>
          
            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
            </td>
            
            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?>
            </td>
			
            <td style="text-align:center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                   'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleInvoice->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                            $("#downPaymentValue").html(data.downPaymentValue);
                        }',
                    )),
                     
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
            </td>
             <td style="text-align:center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 15, 'maxLength' => 20,
                   'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleInvoice->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                            $("#downPaymentValue").html(data.downPaymentValue);
                        }',
                    )),
                     
                ));
                ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
             <td style="text-align:center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]discount", array('size' => 3, 'maxLength' => 5,
                   'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleInvoice->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                            $("#downPaymentValue").html(data.downPaymentValue);
                        }',
                    )),
                     
                ));
                ?>
                <?php echo CHtml::error($detail, 'discount'); ?>
            </td>
            <td style="text-align: right; width: 15%">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->total)); ?>
                </span>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $saleInvoice->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    ));
                    ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleInvoice->getSubTotal())); ?>
            </span>
        </td>
        <td></td>
    </tr>
<!--     <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            Discount 
			<span id="discountPercentage">
				<?php /*
					echo CHtml::activeTextField($saleInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
					   'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleInvoice->header->id)),
							'success' => 'function(data) {

								$("#discountValue").html(data.discountValue);
								$("#taxValue").html(data.taxValue);
								$("#grand_total").html(data.grandTotal);
							}',
						)),
					));
				?>
			</span>
			%
        </td>
        <td style="text-align: right">
            <span id="discountValue">
               <?php
					echo CHtml::activeTextField($saleInvoice->header, "discount_value", array('size' => 10, 'maxLength' => 20,
					   'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $saleInvoice->header->id)),
							'success' => 'function(data) {
								$("#discountPercentage").html(data.discountPercentage);
								$("#taxValue").html(data.taxValue);
								$("#grand_total").html(data.grandTotal);
							}',
						)),
					));
				*/?>
            </span>
        </td>
		<td></td>
    </tr>-->
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align: right">Ongkos Kirim:</td>
        <td style="text-align: right">
            <?php
				echo CHtml::activeTextField($saleInvoice->header, 'shipping_fee', array('size' => 10, 'maxLength' => 20,
					'onchange' => CHtml::ajax(array(
						'type' => 'POST',
						'dataType' => 'JSON',
						'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $saleInvoice->header->id)),
						'success' => 'function(data) {
							$("#grand_total").html(data.grandTotal);
							$("#taxValue").html(data.taxValue);
						}',
					)),
				));
            ?>
            <?php echo CHtml::error($saleInvoice->header, 'shipping_fee'); ?>
        </td>
        <td></td>
    </tr>
     <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            PPN 
			<span id="taxPercentage">
				<?php echo CHtml::encode(CHtml::value($saleInvoice, 'taxPercentage')); ?>
			</span>
			%
        </td>
        <td style="text-align: right">
            <span id="taxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->calculatedTax)); ?>
            </span>
        </td>
		<td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="font-weight: bold; text-align: right">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleInvoice->getGrandTotal())); ?>
            </span>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            Uang Muka 
			<span id="downPaymentPercentage">
				<?php
					echo CHtml::activeTextField($saleInvoice->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
					   'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonDownPaymentValue', array('id' => $saleInvoice->header->id)),
							'success' => 'function(data) {
								$("#downPaymentValue").html(data.downPaymentValue);
							}',
						)),
					));
				?>
			</span>
			%
        </td>
        <td style="text-align: right">
            <span id="downPaymentValue">
               <?php
					echo CHtml::activeTextField($saleInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
					   'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $saleInvoice->header->id)),
							'success' => 'function(data) {
								$("#downPaymentPercentage").html(data.downPaymentPercentage);
							}',
						)),
					));
				?>
            </span>
        </td>
		<td></td>
    </tr>
</table>

<script>
	//hide total and ppn when page starts. Since the default value is non-tax, it will always hide the total and ppn.
	window.onload = hideShowTotalAndPpn();
	
	function hideShowTotalAndPpn()
	{
		var isTax = document.getElementById('SaleInvoiceHeader_is_tax').value;
		
		if (isTax == 0){
			//document.getElementById('total_tr').style.display = 'none';
			document.getElementById('tax_tr').style.display = 'none';
		}
		else{
			//document.getElementById('total_tr').style.display = '';
			document.getElementById('tax_tr').style.display = '';
		}
	}
</script>

