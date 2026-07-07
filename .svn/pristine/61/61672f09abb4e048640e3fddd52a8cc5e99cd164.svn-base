<?php

class SaleHeader extends SaleHeaderBase {
    const CN_CONSTANT = 'SLE';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->saleDetails(array(
            'condition' => 'saleDetails.is_inactive = 0'
        )) as $saleDetail)
            $total += $saleDetail->total;

        return $total;
    }

    public function getDiscountAmount() {
        return $this->discount_percentage / 100 * self::getSubTotal();
    }

    public function getTaxPercentage() {
        return ((int) $this->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->subTotal - $this->discount_value) * ($this->taxPercentage / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->discount_value + $this->getCalculatedTax();
    }

    public function getSaleQuantityTotal() {
        $total = 0;
        foreach ($this->saleDetails(array(
            'condition' => 'saleDetails.is_inactive = 0'
        )) as $saleDetail) {
            $total += $saleDetail->quantity;
        }

        return $total;
    }

    public function searchForSaleInvoice() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition('t.id NOT IN (
			SELECT sale_header_id FROM tblfl_sale_invoice_header
		)');
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }

    public function searchForSaleReturn() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition('t.id NOT IN (
			SELECT sale_header_id FROM tblfl_sale_return_header
		)');
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
        $criteria->compare('t.downpayment_value', $this->downpayment_value, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_approved', $this->is_approved);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
                    ),
                    'sort' => array(
                        'defaultOrder' => 't.id DESC',
                    ),
                ));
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
        $criteria->compare('t.is_inactive', 0);

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                ));
    }

}