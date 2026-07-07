<?php

class PurchasePaymentHeader extends PurchasePaymentHeaderBase {
    const CN_CONSTANT = 'PPAY';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->purchasePaymentDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->purchaseInvoiceHeader->grandTotalAfterDownpayment;

        return $total;
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->purchasePaymentDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->amount;

        return $total;
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.admin_id', $this->admin_id);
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
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.payment_type_id', $this->payment_type_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_inactive', 0);

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                ));
    }

}