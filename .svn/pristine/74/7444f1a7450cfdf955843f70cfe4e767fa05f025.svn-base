<?php
$this->pageTitle = Yii::app()->name . ' - Management';
$this->breadcrumbs = array(
    'Fivalco',
);
?>

<h1>Modul Management</h1>

<div class="form">

    <?php /*
    if (Yii::app()->user->checkAccess('purchaseEdit') ||
            Yii::app()->user->checkAccess('purchaseReturnEdit')):
        ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Pembelian', array('/transaction/purchase/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchaseReturnEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Retur Pembelian', array('/transaction/purchaseReturn/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>


    <?php
    if (Yii::app()->user->checkAccess('saleEdit') ||
            Yii::app()->user->checkAccess('saleReturnEdit')):
        ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('saleEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Penjualan', array('/transaction/sale/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleReturnEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; */?>

    <?php
    if (Yii::app()->user->checkAccess('purchaseInvoiceEdit') ||
            Yii::app()->user->checkAccess('purchasePaymentEdit') ||
            Yii::app()->user->checkAccess('purchaseReceiptEdit') ||
            Yii::app()->user->checkAccess('saleInvoiceEdit') ||
            Yii::app()->user->checkAccess('salePaymentEdit') ||
            Yii::app()->user->checkAccess('saleReceiptEdit')
    ):
        ?>
        <fieldset>
            <legend>Accounting</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Faktur Pembelian', array('/accounting/purchaseInvoice/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleInvoiceEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Faktur Penjualan', array('/accounting/saleInvoice/admin')); ?></li>
                <?php endif; ?>
				
                <br class="clear" /><br class="clear" />
                <?php if (Yii::app()->user->checkAccess('purchaseReceiptEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian', array('/accounting/purchaseReceipt/admin')); ?></li>
                <?php endif; ?>                
                <?php if (Yii::app()->user->checkAccess('saleReceiptEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan', array('/accounting/saleReceipt/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
                <?php if (Yii::app()->user->checkAccess('purchasePaymentEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian', array('/accounting/purchasePayment/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan', array('/accounting/salePayment/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
				<?php if (Yii::app()->user->checkAccess('saleInvoiceEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Faktur Pajak', array('/accounting/saleInvoice/adminExcel')); ?></li>
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('depositEdit') ||
            Yii::app()->user->checkAccess('expenseEdit')
    ):
        ?>
        <fieldset>
            <legend>Kas / Bank</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('expenseEdit')): ?>
                <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/admin')); ?></li>
                <br class="clear" />
                  <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositEdit')): ?>
                <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/admin')); ?></li>
                <br class="clear" />
                  <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

</div>
