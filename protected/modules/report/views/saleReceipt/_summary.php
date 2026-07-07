<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
	.width1-4 { width: 40% }
	
	.width2-1 { width: 20% }
	.width2-2 { width: 20% }
	.width2-3 { width: 20% }
	.width2-4 { width: 60% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Tanda Terima Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Tanggal</th>
        <th class="width1-2" style="text-align: left">Tanda Terima #</th>
        <th class="width1-3" style="text-align: left">Customer</th>
		<th class="width1-4"></th>
    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nomor Faktur</th>
                    <th class="width2-2" style="text-align: left">Tanggal Faktur</th>
                    <th class="width2-3" style="text-align: right">Jumlah</th>
					<th class="width2-4"></th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($saleReceiptSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
			<td class="width1-4"></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php $subTotalQuantity = 0; ?>
                    <?php foreach ($header->saleReceiptDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left"><?php echo CHtml::encode($detail->saleInvoiceHeader->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($detail->saleInvoiceHeader->date))); ?></td>
                                <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoiceHeader.grandTotalAfterDownpayment'))); ?></td>
                                <td class="width2-4" style="text-align: right"></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td class="width2-1"></td>
                        <td class="width2-2" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-3" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalInvoice'))); ?></td>
                        <td class="width2-4"></td>
                    </tr>    

                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->totalInvoice; ?>
    <?php endforeach; ?>

    <tr>
        <td colspan="4">
            <table>
                <tr>
                    <td class="width2-1" style="text-align: left"></td>
                    <td class="width2-2" style="text-align: right;font-weight: bold;">Total</td>
                    <td class="width2-3" style="text-align: right; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
                    <td class="width2-4" style="text-align: right"></td>
                </tr>    
            </table>
        </td>
    </tr>
</table>