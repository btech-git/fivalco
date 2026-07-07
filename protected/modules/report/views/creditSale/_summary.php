<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 25% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-7 { width: 5% }
	.width1-5 { width: 15% }
	.width1-6 { width: 25% }
        
        @page {
            size:auto;
            margin: 0px 0px 0px 0px;
        }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Piutang Penjualan</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
    <div>per Tanggal <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(date('Y-m-d')))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;">Customer</th>
        <th class="width1-2" style="text-align: left;border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="text-align: left;border-bottom: 2px solid;">Faktur #</th>
<!--        <th class="width1-4" style="text-align: right;border-bottom: 2px solid;">Jumlah</th>-->
        <th class="width1-5" style="text-align: right;border-bottom: 2px solid;">Jumlah</th>
        <th class="width1-7" style="text-align: left;border-bottom: 2px solid;"></th>
        <th class="width1-6" style="text-align: left;border-bottom: 2px solid;">Lama Piutang (hari)</th>
    </tr>

    <?php
    $totalSaleInvoice = 0;
    $grandTotalQuantity = 0;
    $grandTotalRemaining = 0;
    ?>
    <?php foreach ($creditSaleSummary->dataProvider->data as $header): ?>
        <?php $currentCustomer = null; ?>

        <?php
        $totalPerCustomer = 0;
        $totalRemanining = 0;
        $totalQuantity = 0;
        ?>
        <?php
        $saleInvoiceHeaders = $header->saleInvoiceHeaders;
        usort($saleInvoiceHeaders, function($a, $b) {
                    return strtotime($a['date']) - strtotime($b['date']);
                });
        ?>
        <?php foreach ($saleInvoiceHeaders as $saleInvoiceHeader): ?>
            <?php if ($saleInvoiceHeader->is_inactive == 0): ?>

                <?php
                $checkStartDate = TRUE;
                if ($startDate) {
                    if ($saleInvoiceHeader->date >= $startDate)
                        $checkStartDate = TRUE;
                    else
                        $checkStartDate = FALSE;
                }
                ?>

                <?php
                $checkEndDate = TRUE;
                if ($endDate) {
                    if ($saleInvoiceHeader->date <= $endDate)
                        $checkEndDate = TRUE;
                    else
                        $checkEndDate = FALSE;
                }
                ?>

                <?php if ($checkStartDate && $checkEndDate) : ?>
                    <?php if ($saleInvoiceHeader->totalRemaining > 0): ?>
                        <tr class="items1">
                            <td class="width1-1">
                                <?php if ($currentCustomer == null || $currentCustomer != $header->id): ?>
                                    <?php echo CHtml::encode(CHtml::value($header, 'company')); ?>
                                <?php endif; ?>
                            </td>
                            <td class="width1-2" style="text-align: left;">
                                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($saleInvoiceHeader, 'date'))); ?>
                            </td>
                            <td class="width1-3"> <?php echo CHtml::encode($saleInvoiceHeader->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)); ?></td>
                    <!--                    <td class="width1-4" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleInvoiceHeader->getQuantityTotal()));               ?></td>-->
                            <td class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleInvoiceHeader, 'totalRemaining'))); ?></td>
                            <td class="width1-7"></td>
                            <td class="width1-6" style="text-align: left;"> <?php echo CHtml::encode(CHtml::value($saleInvoiceHeader, 'outstandingDays')); ?> days </td>
                        </tr>   
                        <?php $currentCustomer = $header->id; ?>
                        <?php $totalPerCustomer += $saleInvoiceHeader->grandTotal; ?>
                        <?php $totalRemanining += $saleInvoiceHeader->totalRemaining; ?>
                        <?php $totalQuantity += $saleInvoiceHeader->getQuantityTotal(); ?>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <tr class="items1">
            <td class="width1-1" style="border-bottom: 1px dotted"></td>
            <td class="width1-2" style="text-align: left;border-bottom: 1px dotted"></td>
            <td class="width1-3" style="text-align: right;border-bottom: 1px dotted">Total</td>
            <td class="width1-5" style="text-align: right;border-top:1px solid;border-bottom: 1px dotted"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalRemanining)); ?></td>
            <td class="width1-7" style="text-align: left;border-bottom: 1px dotted"></td>
            <td class="width1-6" style="text-align: left;border-bottom: 1px dotted"></td>
        </tr>   
        <?php $totalSaleInvoice += $totalPerCustomer; ?>
        <?php $grandTotalQuantity += $totalQuantity; ?>
        <?php $grandTotalRemaining += $totalRemanining; ?>
    <?php endforeach; ?>
    <tr id="header1">
        <th class="width1-1" style="text-align: left"></th>
        <th class="width1-2" style="text-align: left"></th>
        <th class="width1-3" style="text-align: right">Grand Total</th>
<!--        <th class="width1-4" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalQuantity));               ?></th>-->
        <th class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?></th>
        <th class="width1-7" style="text-align: left"></th>
        <th class="width1-6" style="text-align: left"></th>
    </tr>

</table>
