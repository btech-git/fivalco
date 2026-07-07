<h1>Kelola Data Faktur Pembelian Barang</h1>
<center>
    <?php echo CHtml::beginForm(array(''), 'get'); ?>
    <div class="row">
        Tanggal Mulai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'StartDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>

        Sampai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'EndDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>
    </div>
    <div class="row button">
        <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;', 'name' => 'Submit')); ?>
        <?php echo CHtml::resetButton('Clear'); ?>
    </div>
    <?php
    $pageSize = Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']);
    $pageSizeDropDown = CHtml::dropDownList(
                    'pageSize', $pageSize, array(10 => 10, 25 => 25, 50 => 50, 100 => 100), array(
                'class' => 'change-pagesize',
                'onchange' => "$.fn.yiiGridView.update('return-grid',{data:{pageSize:$(this).val()}});",
                    )
    );
    ?>
    <br/>
    <div class="page-size-wrap">
        <span>Display by:</span><?php echo $pageSizeDropDown; ?>
    </div>
</center>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'return-grid',
    'dataProvider' => $dataProvider,
    'filter' => $purchaseInvoice,
    'selectableRows' => 1,
    'selectionChanged' => 'function(id){ location.href = "' . $this->createUrl('view') . '/id/"+$.fn.yiiGridView.getSelection(id);}',
    'columns' => array(
//        array(
//            'name' => 'cn_ordinal',
//            'header' => 'Faktur Pembelian #',
//            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
//            '<div style="display: inline-block"> &nbsp; /' . PurchaseInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
//            '<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseInvoice, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
//            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
//            '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
//            'value' => '$data->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)',
//            'htmlOptions' => array('style' => 'width: 200px'),
//        ),
        array(
            'header' => 'Supplier Invoice #',
            'name' => 'supplier_invoice',
            'value' => 'CHtml::encode(CHtml::value($data, "supplier_invoice"))',
        ),
        array(
            'header' => 'Tanggal',
            'filter' => CHtml::textField('Date', $date),
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
        ),
        array(
            'header' => 'Supplier Faktur Pajak #',
            'name' => 'tax_invoice_number',
            'value' => 'CHtml::encode(CHtml::value($data, "tax_invoice_number"))',
        ),
        array(
            'header' => 'Supplier',
            'filter' => CHtml::textField('SupplierCompany', $supplierCompany),
            'value' => 'CHtml::encode(CHtml::value($data, "supplier.company"))',
        ),
        array(
            'header' => 'Grand Total',
            'value' => 'number_format($data->grand_total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Pembuat',
            'filter' => CHtml::dropDownList('AdminId', $adminId, CHtml::listData(Admin::model()->findAll(array('order' => 'name')), 'id', 'name'), array('empty' => '')),
            'value' => 'CHtml::encode(CHtml::value($data, "admin.name"))',
        ),
        array(
            'header' => 'Date Created',
            'name' => 'date',
            'filter' => CHtml::textField('DateCreated', $dateCreated),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_created)'
        ),
        array(
            'header' => 'Approved By',
            'filter' => CHtml::dropDownList('AdminIdApproval', $adminIdApproval, CHtml::listData(Admin::model()->findAll(array('order' => 'name')), 'id', 'name'), array('empty' => '')),
            'value' => 'CHtml::encode(CHtml::value($data, "adminIdApproval.name"))',
        ),
        array(
            'header' => 'Approve Date',
            'name' => 'date',
            'filter' => CHtml::textField('DateApprove', $dateApprove),
            'value' => '($data->is_approved == 0) ? "Need Approval" : CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_approval))'
        ),
        array(
            'class' => 'CButtonColumn',
            'template' => '{view}{update}{delete}',
            'buttons' => array
                (
                'update' => array
                    (
                    'label' => 'Edit',
                ),
            ),
        ),
    ),
));
?>

<?php echo CHtml::endForm(); ?>
