<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $size
 * @property string $physical_code
 * @property integer $product_category_id
 * @property integer $unit_id
 * @property integer $brand_id
 * @property integer $is_inactive
 *
 * @property Inventory[] $inventories
 * @property ProductCategory $productCategory
 * @property Unit $unit
 * @property Brand $brand
 * @property PurchaseDetail[] $purchaseDetails
 * @property PurchaseInvoiceDetail[] $purchaseInvoiceDetails
 * @property SaleDetail[] $saleDetails
 * @property SaleInvoiceDetail[] $saleInvoiceDetails
 */
class ProductBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_product';
	}

	public function rules()
	{
		return array(
			array('name, product_category_id, unit_id', 'required'),
			array('product_category_id, unit_id, brand_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, physical_code', 'length', 'max'=>60),
			array('name', 'length', 'max'=>200),
			array('size', 'safe'),
			// The following rule is used by search().
			array('id, code, name, size, physical_code, product_category_id, unit_id, brand_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'inventories' => array(self::HAS_MANY, 'Inventory', 'product_id'),
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'brand' => array(self::BELONGS_TO, 'Brand', 'brand_id'),
			'purchaseDetails' => array(self::HAS_MANY, 'PurchaseDetail', 'product_id'),
			'purchaseInvoiceDetails' => array(self::HAS_MANY, 'PurchaseInvoiceDetail', 'product_id'),
			'saleDetails' => array(self::HAS_MANY, 'SaleDetail', 'product_id'),
			'saleInvoiceDetails' => array(self::HAS_MANY, 'SaleInvoiceDetail', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'size' => 'Size',
			'physical_code' => 'Physical Code',
			'product_category_id' => 'Product Category',
			'unit_id' => 'Unit',
			'brand_id' => 'Brand',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.size', $this->size, true);
		$criteria->compare('t.physical_code', $this->physical_code, true);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.brand_id', $this->brand_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
