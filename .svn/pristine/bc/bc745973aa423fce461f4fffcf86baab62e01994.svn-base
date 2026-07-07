<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_created
 * @property string $date_approval
 * @property string $tax_invoice_constant
 * @property integer $tax_invoice_ordinal
 * @property string $reference
 * @property string $downpayment_percentage
 * @property string $downpayment_value
 * @property string $discount_percentage
 * @property string $discount_value
 * @property string $shipping_fee
 * @property string $grand_total
 * @property string $total_payment
 * @property string $note
 * @property integer $customer_id
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_approved
 * @property integer $is_tax
 * @property integer $is_invoice_printed
 * @property integer $is_delivery_printed
 * @property integer $is_inactive
 *
 * @property SaleInvoiceDetail[] $saleInvoiceDetails
 * @property Admin $admin
 * @property Customer $customer
 * @property Admin $adminIdApproval
 * @property SalePaymentDetail[] $salePaymentDetails
 * @property SaleReceiptDetail[] $saleReceiptDetails
 */
class SaleInvoiceHeaderBase extends MonthlyTransactionActiveRecord {

	public function tableName() {
		return 'tblfl_sale_invoice_header';
	}

	public function rules() {
		return array(
			array('cn_ordinal, cn_month, cn_year, date, customer_id, admin_id', 'required'),
			array('cn_ordinal', 'uniqueValidator', 'attributeName' => array(
					'cn_ordinal', 'cn_month', 'cn_year'), 'on' => 'insert'
			),
			array('cn_ordinal, cn_month, cn_year, tax_invoice_ordinal, customer_id, admin_id, admin_id_approval, is_approved, is_tax, is_invoice_printed, is_delivery_printed, is_inactive', 'numerical', 'integerOnly' => true),
			array('tax_invoice_constant', 'length', 'max' => 20),
			array('reference', 'length', 'max' => 60),
			array('downpayment_percentage, downpayment_value, discount_percentage, discount_value, shipping_fee, grand_total, total_payment', 'length', 'max' => 18),
			array('date_created, date_approval,note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_created, date_approval, tax_invoice_constant, tax_invoice_ordinal, reference, downpayment_percentage, downpayment_value, discount_percentage, discount_value, shipping_fee, grand_total, total_payment, note, customer_id, admin_id, admin_id_approval, is_approved, is_tax, is_inactive', 'safe', 'on' => 'search'),
		);
	}

	public function relations() {
		return array(
			'saleInvoiceDetails' => array(self::HAS_MANY, 'SaleInvoiceDetail', 'sale_invoice_header_id', 'condition' => 'is_inactive = 0'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'adminIdApproval' => array(self::BELONGS_TO, 'Admin', 'admin_id_approval'),
			'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'sale_invoice_header_id'),
			'saleReceiptDetails' => array(self::HAS_MANY, 'SaleReceiptDetail', 'sale_invoice_header_id'),
		);
	}

	public function attributeLabels() {
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'date_created' => 'Date Created',
			'date_approval' => 'Date Approval',
			'tax_invoice_constant' => 'Tax Invoice Constant',
			'tax_invoice_ordinal' => 'Tax Invoice Ordinal',
			'reference' => 'Reference',
			'downpayment_percentage' => 'Downpayment Percentage',
			'downpayment_value' => 'Downpayment Value',
			'discount_percentage' => 'Discount Percentage',
			'discount_value' => 'Discount Value',
			'shipping_fee' => 'Shipping Fee',
			'grand_total' => 'Grand Total',
			'total_payment' => 'Total Payment',
			'note' => 'Note',
			'customer_id' => 'Customer',
			'admin_id' => 'Admin',
			'admin_id_approval' => 'Admin Id Approval',
			'is_approved' => 'Is Approved',
			'is_tax' => 'Is Tax',
			'is_invoice_printed' => 'Is Invoice Printed',
			'is_delivery_printed' => 'Is Delivery Printed',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search() {
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.date_created', $this->date_created, true);
		$criteria->compare('t.date_approval', $this->date_approval, true);
		$criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
		$criteria->compare('t.tax_invoice_ordinal', $this->tax_invoice_ordinal);
		$criteria->compare('t.reference', $this->reference, true);
		$criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
		$criteria->compare('t.downpayment_value', $this->downpayment_value, true);
		$criteria->compare('t.discount_percentage', $this->discount_percentage, true);
		$criteria->compare('t.discount_value', $this->discount_value, true);
		$criteria->compare('t.shipping_fee', $this->shipping_fee, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.total_payment', $this->total_payment, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.admin_id_approval', $this->admin_id_approval);
		$criteria->compare('t.is_approved', $this->is_approved);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_invoice_printed', $this->is_invoice_printed);
		$criteria->compare('t.is_delivery_printed', $this->is_delivery_printed);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

}
