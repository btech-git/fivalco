<?php
//Yii::app()->clientScript->registerScript('memo', '
//        $("#header").addClass("hide");
//        $("#mainmenu").addClass("hide");
//        $(".breadcrumbs").addClass("hide");
//        $("#footer").addClass("hide");
//');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
         @page {
            size:auto;
            margin: 0px 0px 0px 0px;
        }
        
        div.memonote {
            width: 100%;
            margin: 0 auto;
            font-size: 12px;
        }

        .hcolumn1 { width: 45% }
        .hcolumn2 { width: 55% }
        
        .hcolumn1header { width: 35% }
        .hcolumn1value { width: 65% }
        .hcolumn2header { width: 20% }
        .hcolumn2value { width: 80% }
        
        .sig1 { width: 25% }
        .sig2 { width: 50% }
        .sig3 { width: 25% }
');
?>

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div style="display: table-caption;">
                    <span style="font-size: 20px;font-weight: bold;">PT. FIVALCO INDONESIA</span>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">&nbsp;</div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">SURAT JALAN NO</div>
                    <div class="divtablecell info hcolumn1value" style="font-size: 16px; font-weight: bold"><?php echo CHtml::encode($saleInvoice->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)); ?></div>
                </div>


            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div style="display: table-caption;">
                        <div style="width: 20%; float:left">&nbsp;</div>
                        <div class="divtablecell info hcolumn2value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleInvoice, 'date')))); ?></div>
                        <div class="clear"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($saleInvoice, 'customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold"> </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($saleInvoice, 'customer.address')); ?></div>
                </div>
                <!--                <div class="divtablerow">
                                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur Pajak #</div>
                                    <div class="divtablecell info hcolumn1value"><?php //echo CHtml::encode(CHtml::value($purchaseInvoice, 'tax_invoice_number'));    ?></div>
                                </div>-->
            </div>
        </div>
    </div>
</div>

<table class="memo">
    <tr id="theader">
        <th  style="font-size:12px;border-right: 0px;">NO</th>
        <th  style="font-size:12px;border-right: 0px;border-left: 0px;">NAMA BARANG</th>
        <th  style="font-size:12px;border-right: 0px;border-left: 0px;">MERK</th>
        <th  style="font-size:12px;border-right: 0px;border-left: 0px;">QTY</th>
        <th  style="font-size:12px;border-left: 0px;">SAT</th>

    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($saleInvoice->saleInvoiceDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center; width: 3%;border-right: 0px;"><?php echo $nomor; ?></td> 
                <td style="text-align: left;border-right: 0px;border-left: 0px; padding-left: 20px;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product_name')); ?> - 
                    <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
                </td>
                <td style="text-align: center; font-size:12px; width: 15%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?></td>
                <td style="text-align: center; font-size:12px; width: 10%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', (CHtml::value($detail, 'quantity')))); ?></td>
                <td style="text-align: center; font-size:12px; width: 5%;border-left: 0px;"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
    <?php endforeach; ?>
   <?php for ($j = 11, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td style="border-right: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-left: 0px;">&nbsp;</td>
        </tr>
    <?php endfor; ?>

</table>

<!--<div>
    Catatan:
<?php //echo CHtml::encode(CHtml::value($saleInvoice, 'note')); ?>
</div>

<br />-->



<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Diterima Oleh,</div>
        </div>
        <div class="divtablecell sig2">
            <div>Diperiksa Oleh,</div>
        </div>
        <div class="divtablecell sig3">
            <div>Hormat Kami,</div>
        </div>
    </div>
</div>
