<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_created
 * @property string $date_approval
 * @property string $downpayment_percentage
 * @property string $downpayment_value
 * @property string $discount_percentage
 * @property string $discount_value
 * @property string $note
 * @property integer $customer_id
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_tax
 * @property integer $is_approved
 * @property integer $is_inactive
 *
 * @property SaleDetail[] $saleDetails
 * @property Customer $customer
 * @property Admin $admin
 * @property Admin $adminIdApproval
 * @property SaleReturnHeader[] $saleReturnHeaders
 */
class SaleHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblfl_sale_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, customer_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, customer_id, admin_id, admin_id_approval, is_tax, is_approved, is_inactive', 'numerical', 'integerOnly'=>true),
			array('downpayment_percentage, downpayment_value, discount_percentage, discount_value', 'length', 'max'=>18),
			array('date_created, date_approval, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_created, date_approval, downpayment_percentage, downpayment_value, discount_percentage, discount_value, note, customer_id, admin_id, admin_id_approval, is_tax, is_approved, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleDetails' => array(self::HAS_MANY, 'SaleDetail', 'sale_header_id'),
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'adminIdApproval' => array(self::BELONGS_TO, 'Admin', 'admin_id_approval'),
			'saleReturnHeaders' => array(self::HAS_MANY, 'SaleReturnHeader', 'sale_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'date_created' => 'Date Created',
			'date_approval' => 'Date Approval',
			'downpayment_percentage' => 'Downpayment Percentage',
			'downpayment_value' => 'Downpayment Value',
			'discount_percentage' => 'Discount Percentage',
			'discount_value' => 'Discount Value',
			'note' => 'Note',
			'customer_id' => 'Customer',
			'admin_id' => 'Admin',
			'admin_id_approval' => 'Admin Id Approval',
			'is_tax' => 'Is Tax',
			'is_approved' => 'Is Approved',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.date_created', $this->date_created, true);
		$criteria->compare('t.date_approval', $this->date_approval, true);
		$criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
		$criteria->compare('t.downpayment_value', $this->downpayment_value, true);
		$criteria->compare('t.discount_percentage', $this->discount_percentage, true);
		$criteria->compare('t.discount_value', $this->discount_value, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.admin_id_approval', $this->admin_id_approval);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_approved', $this->is_approved);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
