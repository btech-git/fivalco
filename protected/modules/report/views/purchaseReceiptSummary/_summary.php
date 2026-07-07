<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 25% }
	.width1-2 { width: 25% }
	.width1-3 { width: 30% }
        .width1-4 { width: 20% }
	
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Tanda Terima Pembelian (Summary)</div>
   <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-2" style="text-align: left;border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;">Tanda Terima #</th>
        <th class="width1-3" style="text-align: left;border-bottom: 2px solid;">Supplier</th>
        <th class="width1-4" style="text-align: right;border-bottom: 2px solid;">Jumlah</th>

    </tr>	

    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($purchaseReceiptSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalInvoice'))); ?></td>
        </tr>
        <?php $grandTotal += $header->totalInvoice; ?>
    <?php endforeach; ?>
    <tr class="items1">
        <td class="width1-2" style="border-top: 2px solid;"</td>
        <td class="width1-1" style="border-top: 2px solid;"></td>
        <td class="width1-3" style="text-align: right;border-top: 2px solid;font-weight: bold;">TOTAL </td>
        <td class="width2-4" style="text-align: right;border-top: 2px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
    </tr>


</table>