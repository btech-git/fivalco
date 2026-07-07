<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Faktur Pajak #</th>
        <th style="text-align: center; width: 15%">Tanggal</th>
        <th style="text-align: center; width: 15%">Jumlah</th>
        <th style="text-align: center">Memo</th>
        <th></th>
    </tr>
    <?php foreach ($purchaseReceipt->details as $i => $detail): ?>

        <?php $purchaseInvoiceHeader = $detail->purchaseInvoiceHeader; ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]purchase_invoice_header_id"); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseInvoiceHeader, 'tax_invoice_number')); ?>
            </td>
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoiceHeader, 'date')))); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceHeader, 'grandTotalAfterDownpayment'))); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 60, 'maxlength' => 60)); ?>
                <?php echo CHtml::error($detail, 'memo'); ?>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $purchaseReceipt->header->id, 'index' => $i)),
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
        <td colspan="2" style="font-weight: bold; text-align: right">TOTAL</td>
        <td style="font-weight: bold; text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReceipt->totalInvoice)); ?>
        </td>
        <td colspan="2"></td>
    </tr>
</table>
