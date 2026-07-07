<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Kode</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Size</th>
        <th style="text-align: center">Merk</th>
        <th style="text-align: center">Jml Penjualan</th>
        <th style="text-align: center">Jml Retur</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Total</th>
        <th style="text-align: center"></th>
    </tr>
    <?php foreach ($saleReturn->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.product.code')); ?>
            </td>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]sale_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.product.name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.product.size')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.product.brand.name')); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.quantity')); ?>
                <?php echo CHtml::hiddenField("quantity_ordered_{$i}", ($quantityOrdered = $detail->saleDetail->quantity)); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                    'onchange' =>
                    '
                    if (parseInt($(this).val()) > parseInt($("#quantity_ordered_' . $i . '").val())) 
							$(this).val($("#quantity_ordered_' . $i . '").val());' .
                    CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleReturn->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.product.unit.name')); ?>
            </td>
            <td style="text-align: right; width: 10%">
                <span><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->saleDetail->unit_price)); ?></span>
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
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $saleReturn->header->id, 'index' => $i)),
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
        <td></td>
        <td colspan="7" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->getSubTotal())); ?>
            </span>
        </td>
        <td></td>
    </tr>

    <tr style="background-color: aquamarine">
        <td></td>
        <td colspan="7" style="text-align: right">Ongkos Kirim:</td>
        <td style="text-align: right">
            <?php
            echo CHtml::activeTextField($saleReturn->header, 'shipping_fee', array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $saleReturn->header->id)),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));
            ?>
            <?php echo CHtml::error($saleReturn->header, 'shipping_fee'); ?>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td></td>
        <td colspan="7" style="font-weight: bold; text-align: right">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->getGrandTotal())); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>
