<?php
$this->pageTitle = Yii::app()->name . ' - Accounting';
$this->breadcrumbs = array(
    'Fivalco',
);
?>

<h1>Modul Accounting</h1>

<div class="form">
    
    <?php
    if (Yii::app()->user->checkAccess('purchaseInvoiceCreate') ||
            Yii::app()->user->checkAccess('purchasePaymentCreate') ||
            Yii::app()->user->checkAccess('purchaseReceiptCreate') || 
            Yii::app()->user->checkAccess('supplier')
    ):
        ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('supplier')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Supplier', array('/admin/supplier/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian', array('/accounting/purchaseInvoice/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchaseReceiptCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian', array('/accounting/purchaseReceipt/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchasePaymentCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian', array('/accounting/purchasePayment/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('saleInvoiceCreate') ||
            Yii::app()->user->checkAccess('salePaymentCreate') ||
            Yii::app()->user->checkAccess('saleReceiptCreate') ||
            Yii::app()->user->checkAccess('customer')
    ):
        ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('customer')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleInvoiceCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan', array('/accounting/saleInvoice/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleReceiptCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan', array('/accounting/saleReceipt/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan', array('/accounting/salePayment/create')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('depositCreate') ||
            Yii::app()->user->checkAccess('expenseCreate') ||
            Yii::app()->user->checkAccess('journalVoucherCreate')
    ):
        ?>
        <fieldset>
            <legend>Kas / Bank</legend>
            <ul id="accounting-ul" style="display: table-cell">
                <?php if (Yii::app()->user->checkAccess('depositCreate')): ?>
                    <li><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/create')); ?><br/><br/></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('expenseCreate')): ?>
                    <li><?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/create')); ?><br/><br/></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('journalVoucherCreate')): ?>
                    <li><?php echo CHtml::link('Jurnal Umum', array('/accounting/journalVoucher/create')); ?><br/><br/></li>
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
	<?php if (Yii::app()->user->checkAccess('stockCheckCreate')): ?>
        <fieldset>
            <legend>Stock</legend>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php echo CHtml::link('Cek Stok', array('/transaction/stock/check'));    ?></li>
                <br class="clear" />
            </ul>
        </fieldset>
	<?php endif; ?>
</div>
