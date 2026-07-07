<?php

class SaleInvoiceHeader extends SaleInvoiceHeaderBase {
    const CN_CONSTANT = 'INV';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->saleInvoiceDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->total;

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
        return $this->getSubTotal() - $this->discount_value + $this->getCalculatedTax() + $this->shipping_fee;
    }

    public function getGrandTotalAfterDownpayment() {
        return $this->grand_total - $this->downpayment_value;
    }

    public function searchBySaleReceipt() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id NOT IN (
            SELECT sale_invoice_header_id 
            FROM " . SaleReceiptDetail::model()->tableName() . "
            WHERE is_inactive = 0)

            AND t.is_inactive = 0
            AND t.is_approved = 1
            ";


        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);

        return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
    }

    public function searchBySalePayment() {
        $criteria = new CDbCriteria;

        $criteria->condition = "
            (grand_total - downpayment_value - total_payment) > 0 AND t.is_approved = 1
            ";
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);

        return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->saleInvoiceDetails(array(
            'condition' => 'saleInvoiceDetails.is_inactive = 0'
        )) as $detail)
            $total += $detail->total;

        return $total;
    }

    public function getTotalRemaining() {
        return $this->grandTotalAfterDownpayment - $this->total_payment;
    }

    public function getTotalPayment() {
        $total = 0.00;
		
		foreach ($this->salePaymentDetails as $salePaymentDetail) {
			if ((int)$salePaymentDetail->is_inactive === 0)
				$total += $salePaymentDetail->amount;
		}

        return $total;
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.date_created', $this->date_created, true);
        $criteria->compare('t.date_approval', $this->date_approval, true);
        $criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
        $criteria->compare('t.tax_invoice_ordinal', $this->tax_invoice_ordinal);
        $criteria->compare('t.reference', $this->reference, true);
        $criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
        $criteria->compare('t.downpayment_value', $this->downpayment_value, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.shipping_fee', $this->shipping_fee, true);
        $criteria->compare('t.grand_total', $this->grand_total, true);
        $criteria->compare('t.total_payment', $this->total_payment, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.admin_id_approval', $this->admin_id_approval);
        $criteria->compare('t.is_approved', $this->is_approved);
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

    public function getQuantityTotal() {
        $total = 0;
        foreach ($this->saleInvoiceDetails(array(
            'condition' => 'saleInvoiceDetails.is_inactive = 0'
        )) as $saleInvoiceDetail) {
            $total = $total + $saleInvoiceDetail->quantity;
        }

        return $total;
    }

    public function getOutstandingDays() {

        $date = date('Y-m-d');
        
        $time1 = strtotime($date);
        $time2 = strtotime($this->date);

        $diff = ($time1 / 86400) - ($time2/86400)  ;
                
//        $time1 = new DateTime($date);
//        $time2 = new DateTime($this->date);
//
//        $diff = $time2->diff($time1)->format("%a");

        return floor($diff);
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
        $criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
        $criteria->compare('t.tax_invoice_ordinal', $this->tax_invoice_ordinal);
        $criteria->compare('t.reference', $this->reference, true);
        $criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
        $criteria->compare('t.downpayment_value', $this->downpayment_value, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.shipping_fee', $this->shipping_fee, true);
        $criteria->compare('t.grand_total', $this->grand_total, true);
        $criteria->compare('t.total_payment', $this->total_payment, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.admin_id_approval', $this->admin_id_approval);
        $criteria->compare('t.is_approved', $this->is_approved);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_inactive', 0);

        return new CActiveDataProvider(SaleInvoiceHeader::model()->resetScope(), array(
			'criteria' => $criteria,
			'sort' => array(
				'defaultOrder' => 't.cn_ordinal ASC',
			)
		));
    }

}