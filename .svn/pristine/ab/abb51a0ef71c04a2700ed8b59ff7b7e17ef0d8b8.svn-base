<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $sale_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property SaleHeader $saleHeader
 * @property Product $product
 * @property SaleReturnDetail[] $saleReturnDetails
 */
class SaleDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_sale_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, unit_price, discount, sale_header_id, product_id', 'required'),
			array('quantity, sale_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price, discount', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity, unit_price, discount, sale_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleHeader' => array(self::BELONGS_TO, 'SaleHeader', 'sale_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'saleReturnDetails' => array(self::HAS_MANY, 'SaleReturnDetail', 'sale_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'sale_header_id' => 'Sale Header',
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
		$criteria->compare('t.sale_header_id', $this->sale_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
