<?php
$this->breadcrumbs = array(
    'Sale Return' => array('/transaction/saleReturn/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleReturn,
    'attributes' => array(
        array(
            'label' => 'Retur #',
            'value' => $saleReturn->getCodeNumber(SaleReturnHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleReturn->date),
        ),
        array(
            'label' => 'Customer',
            'value' => $saleReturn->saleHeader->customer->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => $saleReturn->note,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'saleDetail.product.name: Nama Barang',
        'saleDetail.product.size: Size',
        'saleDetail.product.brand.name: Merk',
        array(
            'header' => 'Jumlah Retur',
            'value' => 'number_format($data->quantity, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'saleDetail.product.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->saleDetail->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleReturn->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleReturn->id), array('target' => '_blank')); ?>
</div>