<h1>Kelola Data Faktur Penjualan Barang</h1>

<div id="link">
    <?php echo CHtml::link('Create', array('create'), array('target' => '_blank')); ?>
</div>
<br />

<?php if (Yii::app()->user->hasFlash('message')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('message'); ?>
    </div>
<?php endif; ?>

<br/>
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

    <div class="page-size-wrap">
        <span>Display by:</span><?php echo $pageSizeDropDown; ?>
    </div>
</center>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'return-grid',
    'ajaxUpdate' => false,
    'dataProvider' => $dataProvider,
    'filter' => $saleInvoice,
    'selectableRows' => 1,
    'selectionChanged' => 'function(id){ location.href = "' . $this->createUrl('view') . '/id/"+$.fn.yiiGridView.getSelection(id);}',
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Faktur Penjualan #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleInvoice, 'cn_ordinal', array('maxLength' => 5, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . SaleInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($saleInvoice, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($saleInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => CHtml::textField('Date', $date),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
        ),
        'reference: Customer PO#',
        array(
            'header' => 'Customer',
            'filter' => CHtml::textField('CustomerCompany', $customerCompany),
            'value' => 'CHtml::encode(CHtml::value($data, "customer.company"))',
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
            'value' => '($data->is_approved == 0) ? "Need Approval" : CHtml::encode(CHtml::value($data, "adminIdApproval.name"))',
        ),
        array(
            'header' => 'Approve Date',
            'name' => 'date',
            'filter' => CHtml::textField('DateApprove', $dateApprove),
            'value' => '($data->is_approved == 0) ? "Need Approval" : CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_approval))'
        ),
        
        array(
            'header' => 'Invoice Printed',
            'name' => 'date',
            'filter' => array( ActiveRecord::ACTIVE => 'No', ActiveRecord::INACTIVE => 'Yes' ),
            'value' => '($data->is_invoice_printed == 0) ? "No" : "Yes"'
        ),
        
        array(
            'header' => 'Delivery Invoice Printed',
            'name' => 'date',
            'filter' => array( ActiveRecord::ACTIVE => 'No', ActiveRecord::INACTIVE => 'Yes' ),
            'value' => '($data->is_delivery_printed == 0) ? "No" : "Yes"'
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
