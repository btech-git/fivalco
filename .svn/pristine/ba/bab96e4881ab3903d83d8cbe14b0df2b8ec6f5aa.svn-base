<?php

class Product extends ProductBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchStock() {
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
                    'pagination' => array(
                        'pageSize' => 50,
                    ),
                    'criteria' => $criteria,
                ));
    }

    public function searchForReport() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id IN 
                (
                        SELECT product_id
                        FROM tblfl_inventory
                        WHERE product_id = t.id
                        HAVING SUM( quantity_in - quantity_out ) <> 0
                )
                AND t.is_inactive = 0
         ";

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
                    'pagination' => array(
                        'pageSize' => 50,
                    ),
                    'criteria' => $criteria,
                ));
    }

    public function searchForReportByDate($endDate) {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id IN 
                (
                        SELECT product_id
                        FROM tblfl_inventory
                        WHERE product_id = t.id
                        AND date <= :endDate
                        HAVING SUM( quantity_in - quantity_out ) <> 0
                )
                AND t.is_inactive = 0
         ";

        $criteria->params = array(
            ':endDate' => $endDate
        );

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
                    'pagination' => array(
                        'pageSize' => 50,
                    ),
                    'criteria' => $criteria,
                ));
    }

    public function searchForReportMinimum() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id IN 
                (
                        SELECT product_id
                        FROM tblfl_inventory
                        WHERE product_id = t.id
                        HAVING SUM( quantity_in - quantity_out ) < minimum_stock 
                        AND SUM( quantity_in - quantity_out ) <>0
                )
                AND t.is_inactive = 0
         ";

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
                    'pagination' => array(
                        'pageSize' => 50,
                    ),
                    'criteria' => $criteria,
                ));
    }

    public function searchForSaleInvoiceByItem($startDate, $endDate) {
        $criteria = new CDbCriteria();
        $criteria->addCondition(
                'EXISTS (
                            SELECT sid.product_id
                            FROM `tblfl_sale_invoice_detail` sid
                            
                            JOIN `tblfl_sale_invoice_header` sih 
                            ON sid.sale_invoice_header_id = sih.id 
                            
                            WHERE t.id = sid.product_id
                                    AND sih.date BETWEEN :startDate AND :endDate
                            GROUP BY sid.product_id)'
        );

        $criteria->params = array(
            ':startDate' => $startDate,
            ':endDate' => $endDate
        );

        return new CActiveDataProvider(new Product(), array(
                    'criteria' => $criteria
                ));
    }

    public function searchForPurchaseInvoiceByItem($startDate, $endDate) {
        $criteria = new CDbCriteria();
        $criteria->addCondition(
                'EXISTS (
                            SELECT pid.product_id
                            FROM `tblfl_purchase_invoice_detail` pid
                            
                            JOIN `tblfl_purchase_invoice_header` pih 
                            ON pid.purchase_invoice_header_id = pih.id 
                            
                            WHERE t.id = pid.product_id
                                    AND pih.date BETWEEN :startDate AND :endDate
                            GROUP BY pid.product_id)'
        );

        $criteria->params = array(
            ':startDate' => $startDate,
            ':endDate' => $endDate
        );

        return new CActiveDataProvider(new Product(), array(
                    'criteria' => $criteria
                ));
    }

    public function getInventoryStock($warehouseId = null) {

        $sql = SqlGenerator::inventoryStock();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }

    public function getInventoryStockByDate($warehouseId = null, $endDate) {

        $sql = SqlGenerator::inventoryStockByDate();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id, ':endDate' => $endDate));

        return ($value === false) ? 0 : $value;
    }

    public function getInventoryStockOnHand() {
        $sql = SqlGenerator::inventoryStockOnHand();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }

    public function searchWithPaging() {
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
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
                    ),
                ));
    }

    public function searchForPopUp() {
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
                    'criteria' => $criteria,
                ));
    }

}