<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $purchase_invoice_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property Cogs[] $cogs
 * @property PurchaseInvoiceHeader $purchaseInvoiceHeader
 * @property Product $product
 */
class PurchaseInvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_purchase_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, unit_price, discount, purchase_invoice_header_id, product_id', 'required'),
			array('quantity, purchase_invoice_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price, discount', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity, unit_price, discount, purchase_invoice_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'cogs' => array(self::HAS_MANY, 'Cogs', 'purchase_invoice_detail_id'),
			'purchaseInvoiceHeader' => array(self::BELONGS_TO, 'PurchaseInvoiceHeader', 'purchase_invoice_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'purchase_invoice_header_id' => 'Purchase Invoice Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.purchase_invoice_header_id', $this->purchase_invoice_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
