<?php
Yii::app()->clientScript->registerScript('memo', '
        $("#header").addClass("hide");
        $("#mainmenu").addClass("hide");
        $(".breadcrumbs").addClass("hide");
        $("#footer").addClass("hide");
');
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
        
       table.memo {
            border-bottom: 0px solid;
            border-right: 0px solid;
        }
    
        .hcolumn1 { width: 50% }
        .hcolumn2 { width: 50% }
        
        .hcolumn1header { width: 35% }
        .hcolumn1value { width: 65% }
        .hcolumn2header { width: 45% }
        .hcolumn2value { width: 55% }
        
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
                  <span style="font-size: 24px;font-weight: bold;">PT. FIVALCO INDONESIA</span>
                
                </div>
                 <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">&nbsp;</div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur Pembelian No</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseInvoice->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></div>
                </div>
                
              
            </div>
        </div>
         <div class="divtablecell hcolumn1">
            <div class="divtable">
                 <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn1value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoice, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'supplier.company')); ?></div>
                </div>
                 <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"> </div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'supplier.address')); ?></div>
                </div>
<!--                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur Pajak #</div>
                    <div class="divtablecell info hcolumn1value"><?php //echo CHtml::encode(CHtml::value($purchaseInvoice, 'tax_invoice_number')); ?></div>
                </div>-->
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th  style="font-size:12px;border-right: 0px;">NAMA BARANG</th>
        <th  style="font-size:12px;border-right: 0px;border-left: 0px;">MERK</th>
        <th  style="font-size:12px;text-align: right;border-right: 0px;border-left: 0px;">QTY</th>
        <th  style="font-size:12px;text-align: right;border-right: 0px;border-left: 0px;">SAT</th>
        <th  style="font-size:12px;text-align: right;border-right: 0px;border-left: 0px;">HARGA </th>
        <th  style="font-size:12px;text-align: right;border-left: 0px;border-right: 2px solid;">JUMLAH</th>
    </tr>
    <?php foreach ($purchaseInvoice->purchaseInvoiceDetails as $i => $detail): ?>
    <?php if($detail->is_inactive == 0):?>
        <tr class="titems">
            <td style="text-align: left;border-right: 0px;">
				<?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?> - 
				<?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
			</td>
            <td style="text-align: center; font-size:12px; width: 15%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?></td>
            <td style="text-align: right; font-size:12px; width: 10%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', (CHtml::value($detail, 'quantity')))); ?></td>
            <td style="text-align: right; font-size:12px; width: 5%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
            <td style="text-align: right; font-size:12px; width: 10%;border-right: 0px;border-left: 0px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
            <td style="text-align: right; font-size:12px; width: 15%;border-left: 0px;border-right: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
        </tr>
    <?php endif; ?>
    <?php endforeach; ?>
    <?php for ($j = 5, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td style="border-right: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-right: 0px;border-left: 0px;">&nbsp;</td>
            <td style="border-left: 0px;border-right: 2px solid;">&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td colspan ="4" style="border-top: 2px solid;border-left: 1px solid;;border-right: 1px solid;text-align: left">Pembayaran melalui giro dan cek atas nama <span style="font-weight: bold;">PT.Fivalco Indonesia.</span></td>
        <td style="border-top: 2px solid;border-left: 1px solid;font-weight:bold; text-align: left;">JUMLAH</td>
        <td style="border-top: 2px solid; text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'subTotal')))); ?></td>
    </tr>
    <?php if ($purchaseInvoice->discount_value > 0): ?>
        <tr>
            <td colspan ="4" style="border-left: 1px solid;;border-right: 1px solid;text-align: left"></td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">DISKON <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($purchaseInvoice, 'discount_percentage')))); ?>%</td>
            <td style="text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'discount_value')))); ?></td>
        </tr>
    
    <?php endif; ?>
    <?php if ($purchaseInvoice->shipping_fee > 0): ?>
         <tr>
            <td colspan ="4" style="border-left: 1px solid;;border-right: 1px solid;text-align: left"></td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">ONGKOS KIRIM </td>
            <td style="text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'shipping_fee')))); ?></td>
        </tr>
  
    <?php endif; ?>
    <?php if ($purchaseInvoice->is_tax): ?>
        
        <tr>
            <td colspan ="4" style="border-left: 1px solid;;border-right: 1px solid;text-align: left"></td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">PPN (10 %) </td>
            <td style="text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'calculatedTax')))); ?></td>
        </tr>
      
    <?php endif; ?>
          <tr>
            <td colspan ="4" style="border-left: 1px solid;;border-right: 1px solid;text-align: left;border-bottom: 2px solid;">PERHATIAN : Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan</td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">TOTAL</td>
            <td style="text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'grandTotal')))); ?></td>
        </tr>

    
    <?php if ($purchaseInvoice->downpayment_value > 0): ?>
         <tr>
            <td colspan ="4" style="border-left: 1px solid;;border-right: 1px solid;text-align: left"></td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">UANG MUKA <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($purchaseInvoice, 'downpayment_percentage')))); ?>%</td>
            <td style="text-align: right;border-right: 0px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseInvoice, 'downpayment_value')))); ?></td>
        </tr>
      
    <?php endif; ?>
    
</table>

<!--<div>
    Catatan:
    <?php //echo CHtml::encode(CHtml::value($purchaseInvoice, 'note')); ?>
</div>

<br />

<div style="text-transform: capitalize">
    Terbilang:
    <?php //echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($purchaseInvoice, 'grandTotal')))); ?>
    rupiah
</div>

<br />-->

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Diterima Oleh,</div>
        </div>
        <div class="divtablecell sig2">
            &nbsp;
        </div>
        <div class="divtablecell sig3">
            <div>Hormat Kami,</div>
        </div>
    </div>
</div>