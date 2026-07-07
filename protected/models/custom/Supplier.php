<?php

class Supplier extends SupplierBase {
    const SP_CONSTANT = 'SP';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getCodeSupplier() {
        return Supplier::SP_CONSTANT . sprintf('%04d', $this->id);
    }

    public function getAging1() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 - $time2) / 3600 / 24;
                if (floor($diff) >= 0 && floor($diff) <= 30)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging2() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 - $time2) / 3600 / 24;
                if (floor($diff) >= 31 && floor($diff) <= 60)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging3() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 - $time2) / 3600 / 24;
                if (floor($diff) >= 61)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

	public function getTotalInvoiceByDate($startDate)
	{
		$amountTotal = 0.00;

        $purchaseInvoiceHeaders = $this->getRelated('purchaseInvoiceHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($purchaseInvoiceHeaders != null) {
			foreach ($purchaseInvoiceHeaders as $purchaseInvoiceHeader)
				$amountTotal += $purchaseInvoiceHeader->grandTotalAfterDownpayment;
		}
		
		return $amountTotal;
	}
	
	public function getTotalPaymentByDate($startDate)
	{
		$amountTotal = 0.00;

        $purchasePaymentHeaders = $this->getRelated('purchasePaymentHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($purchasePaymentHeaders != null) {
			foreach ($purchasePaymentHeaders as $purchasePaymentHeader)
				$amountTotal += $purchasePaymentHeader->totalPayment;
		}
		
		return $amountTotal;
	}
	
	public function getPurchaseDebtByDate($startDate)
	{
		return $this->getTotalInvoiceByDate($startDate) - $this->getTotalPaymentByDate($startDate);
	}

    public function searchForDebtPurchase() {
        $criteria = new CDbCriteria;

        $criteria->join = 'JOIN tblfl_purchase_invoice_header AS pih ON pih.supplier_id = t.id';
        $criteria->condition = "
            (purchaseInvoiceHeaders.grand_total - purchaseInvoiceHeaders.downpayment_value - purchaseInvoiceHeaders.total_payment) > 0  AND purchaseInvoiceHeaders.is_approved = 1
		";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.phone', $this->phone, true);
        $criteria->compare('t.fax', $this->fax, true);
        $criteria->compare('t.email', $this->email, true);
        $criteria->compare('t.tax_number', $this->tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.phone', $this->phone, true);
        $criteria->compare('t.fax', $this->fax, true);
        $criteria->compare('t.email', $this->email, true);
        $criteria->compare('t.tax_number', $this->tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', 0);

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