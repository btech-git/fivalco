<?php

class PurchaseHeader extends PurchaseHeaderBase {
    const CN_CONSTANT = 'PRC';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->purchaseDetails(array(
            'condition' => 'purchaseDetails.is_inactive = 0'
        )) as $purchaseDetail)
            $total += $purchaseDetail->total;

        return $total;
    }

    public function getDiscountAmount() {
        return $this->discount_percentage / 100 * self::getSubTotal();
    }

    public function getTaxPercentage() {
        return ((int) $this->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->subTotal - $this->discountAmount) * ($this->taxPercentage / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->discount_value + $this->getCalculatedTax();
    }

    public function getPurchaseQuantityTotal() {
        $total = 0;
        foreach ($this->purchaseDetails(array(
            'condition' => 'purchaseDetails.is_inactive = 0'
        )) as $purchaseDetail) {
            $total += $purchaseDetail->quantity;
        }

        return $total;
    }

    public function searchForPurchaseInvoice() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition('t.id NOT IN (
			SELECT purchase_header_id FROM tblfl_purchase_invoice_header
		)');
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }

    public function searchForPurchaseReturn() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition('t.id NOT IN (
			SELECT purchase_header_id FROM tblfl_purchase_return_header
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
        $criteria->compare('t.supplier_id', $this->supplier_id);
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

}