<?php

class PurchaseReturnHeader extends PurchaseReturnHeaderBase {
    const CN_CONSTANT = 'PRE';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->purchaseReturnDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->total;

        return $total;
    }

    public function getCalculatedTax() {
        return 0;
    }

    public function getGrandTotal() {
        return $this->subTotal + $this->calculatedTax + $this->shipping_fee;
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.shipping_fee', $this->shipping_fee, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.purchase_header_id', $this->purchase_header_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_tax', $this->is_tax);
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
        $criteria->compare('t.shipping_fee', $this->shipping_fee, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.purchase_header_id', $this->purchase_header_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_inactive', 0);

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                ));
    }

}