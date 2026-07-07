<?php

/**
 * @property integer $id
 * @property string $product_name
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $sale_invoice_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property SaleInvoiceHeader $saleInvoiceHeader
 * @property Product $product
 */
class SaleInvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_sale_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('product_name, quantity, unit_price, discount, sale_invoice_header_id, product_id', 'required'),
			array('quantity, sale_invoice_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('product_name', 'length', 'max'=>100),
			array('unit_price', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, product_name, quantity, unit_price, discount, sale_invoice_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleInvoiceHeader' => array(self::BELONGS_TO, 'SaleInvoiceHeader', 'sale_invoice_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'product_name' => 'Product Name',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'sale_invoice_header_id' => 'Sale Invoice Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.product_name', $this->product_name, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.sale_invoice_header_id', $this->sale_invoice_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
