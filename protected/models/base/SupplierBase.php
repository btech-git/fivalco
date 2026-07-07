<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $tax_number
 * @property string $note
 * @property integer $account_id
 * @property integer $is_inactive
 *
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property PurchasePaymentHeader[] $purchasePaymentHeaders
 * @property PurchaseReceiptHeader[] $purchaseReceiptHeaders
 * @property Account $account
 */
class SupplierBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_supplier';
	}

	public function rules()
	{
		return array(
			array('company', 'required'),
			array('email', 'email'),
			array('account_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, name, company, email, tax_number', 'length', 'max'=>60),
			array('phone, fax', 'length', 'max'=>20),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, company, address, phone, fax, email, tax_number, note, account_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'supplier_id'),
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'supplier_id'),
			'purchasePaymentHeaders' => array(self::HAS_MANY, 'PurchasePaymentHeader', 'supplier_id'),
			'purchaseReceiptHeaders' => array(self::HAS_MANY, 'PurchaseReceiptHeader', 'supplier_id'),
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'tax_number' => 'Tax Number',
			'note' => 'Note',
			'account_id' => 'Account',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.fax', $this->fax, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.tax_number', $this->tax_number, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.account_id', $this->account_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
