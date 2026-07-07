<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 20% }
	.width1-4 { width: 10% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 10% }
	.width1-9 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid;">Tanggal Faktur</th>
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid;">Faktur Supplier #</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid;">Supplier</th>
<!--        <th class="width1-4" style="text-align: right; border-bottom: 2px solid;">Sub Total</th>-->
<!--        <th class="width1-5" style="text-align: right; border-bottom: 2px solid;">Diskon</th>
        <th class="width1-6" style="text-align: right; border-bottom: 2px solid;">Ongkos Kirim</th>-->
<!--        <th class="width1-7" style="text-align: right; border-bottom: 2px solid;">PPN</th>-->
        <th class="width1-8" style="text-align: right; border-bottom: 2px solid;">Grand Total</th>
<!--        <th class="width1-9" style="text-align: right; border-bottom: 2px solid;">Uang Muka</th>-->
    </tr>	

    <?php $grandTotal = 0; $grandSubTotal = 0; $grandDiskon = 0; $grandShipping = 0; $grandTax = 0; $grandDownPayment = 0; ?>
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        
    <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'supplier_invoice')); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
<!--            <td class="width1-4" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'subTotal'))); ?></td>-->
<!--            <td class="width1-5" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'discount_value'))); ?></td>
            <td class="width1-6" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'shipping_fee'))); ?></td>-->
<!--            <td class="width1-7" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'calculatedTax'))); ?></td>-->
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grandTotal'))); ?></td>
<!--            <td class="width1-9" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_value'))); ?></td>-->
        </tr>
        <?php $grandTotal += $header->grandTotal; ?>
        <?php $grandSubTotal += $header->subTotal; ?>
        <?php $grandDiskon += $header->discount_value; ?>
        <?php $grandShipping += $header->shipping_fee; ?>
        <?php $grandTax += $header->calculatedTax; ?>
        <?php $grandDownPayment += $header->downpayment_value; ?>
    <?php endforeach; ?>

    <tr>
        <th class="width1-1" style="text-align: left; border-top: 2px solid;"></th>
        <th class="width1-2" style="text-align: left; border-top: 2px solid;"></th>
        <th class="width1-3" style="text-align: right; border-top: 2px solid;">Total</th>
<!--        <th class="width1-4" style="text-align: right; border-top: 2px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandSubTotal)); ?></th>-->
<!--        <th class="width1-5" style="text-align: right; border-top: 2px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandDiskon)); ?></th>
        <th class="width1-6" style="text-align: right; border-top: 2px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandShipping)); ?></th>-->
<!--        <th class="width1-7" style="text-align: right; border-top: 2px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTax)); ?></th>-->
        <th class="width1-8" style="text-align: right; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
<!--        <th class="width1-9" style="text-align: right; border-top: 2px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandDownPayment)); ?></th>-->
    </tr>
</table>