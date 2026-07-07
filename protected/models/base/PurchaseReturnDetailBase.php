<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property integer $purchase_return_header_id
 * @property integer $purchase_detail_id
 * @property integer $is_inactive
 *
 * @property PurchaseReturnHeader $purchaseReturnHeader
 * @property PurchaseDetail $purchaseDetail
 */
class PurchaseReturnDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_purchase_return_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, purchase_return_header_id, purchase_detail_id', 'required'),
			array('quantity, purchase_return_header_id, purchase_detail_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, quantity, purchase_return_header_id, purchase_detail_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseReturnHeader' => array(self::BELONGS_TO, 'PurchaseReturnHeader', 'purchase_return_header_id'),
			'purchaseDetail' => array(self::BELONGS_TO, 'PurchaseDetail', 'purchase_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'purchase_return_header_id' => 'Purchase Return Header',
			'purchase_detail_id' => 'Purchase Detail',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.purchase_return_header_id', $this->purchase_return_header_id);
		$criteria->compare('t.purchase_detail_id', $this->purchase_detail_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
