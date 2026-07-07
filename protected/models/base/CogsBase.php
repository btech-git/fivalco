<?php

/**
 * @property integer $id
 * @property integer $quantity_receive
 * @property integer $quantity_sale
 * @property string $price
 * @property integer $product_id
 * @property integer $purchase_invoice_detail_id
 * @property integer $sale_invoice_detail_id
 * @property integer $is_inactive
 *
 * @property SaleInvoiceDetail $saleInvoiceDetail
 * @property Product $product
 * @property PurchaseInvoiceDetail $purchaseInvoiceDetail
 */
class CogsBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_cogs';
	}

	public function rules()
	{
		return array(
			array('product_id, purchase_invoice_detail_id', 'required'),
			array('quantity_receive, quantity_sale, product_id, purchase_invoice_detail_id, sale_invoice_detail_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity_receive, quantity_sale, price, product_id, purchase_invoice_detail_id, sale_invoice_detail_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleInvoiceDetail' => array(self::BELONGS_TO, 'SaleInvoiceDetail', 'sale_invoice_detail_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'purchaseInvoiceDetail' => array(self::BELONGS_TO, 'PurchaseInvoiceDetail', 'purchase_invoice_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity_receive' => 'Quantity Receive',
			'quantity_sale' => 'Quantity Sale',
			'price' => 'Price',
			'product_id' => 'Product',
			'purchase_invoice_detail_id' => 'Purchase Invoice Detail',
			'sale_invoice_detail_id' => 'Sale Invoice Detail',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity_receive', $this->quantity_receive);
		$criteria->compare('t.quantity_sale', $this->quantity_sale);
		$criteria->compare('t.price', $this->price, true);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.purchase_invoice_detail_id', $this->purchase_invoice_detail_id);
		$criteria->compare('t.sale_invoice_detail_id', $this->sale_invoice_detail_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
