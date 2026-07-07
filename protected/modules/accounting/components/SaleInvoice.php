<?php

class SaleInvoice extends CogsComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

//    public function generateCodeNumber($currentMonth, $currentYear) {
//        $saleInvoiceHeader = SaleInvoiceHeader::model()->find(array(
//            'order' => 'cn_month DESC, cn_ordinal DESC',
//            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
//            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
//                ));
//
//        if ($saleInvoiceHeader !== null)
//            $this->header->setCodeNumber($saleInvoiceHeader->cn_ordinal, $saleInvoiceHeader->cn_month, $saleInvoiceHeader->cn_year);
//
//        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
//    }

    public function addDetail($id) {
        $product = Product::model()->findByPk($id);

        if ($product) {
//            $exist = false;
//            foreach ($this->details as $i => $detail) {
//                if ($product->id === $detail->product_id) {
//                    $exist = true;
//                    break;
//                }
//            }
//            if (!$exist) {

            $count = count($this->details);
            if ($count < 11) {
                $saleInvoiceDetail = new SaleInvoiceDetail();
                $saleInvoiceDetail->product_id = $product->id;
                $saleInvoiceDetail->product_name = $product->name;
                $this->details[] = $saleInvoiceDetail;
            }

//            }
        }
    }

//    public function addSale($id) {
//
//        $this->details = array();
//        $saleHeader = SaleHeader::model()->findByPk($id);
//
//        if ($saleHeader) {
//            foreach ($saleHeader->saleDetails as $saleDetail) 
//            {
//                $detail = new SaleInvoiceDetail();
//                $detail->sale_detail_id = $saleDetail->id;
//				$detail->quantity = $saleDetail->quantity;
//				$detail->unit_price = $saleDetail->unit_price;
//                $this->details[] = $detail;
//            }
//        }
//    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {

//        $this->header->setScenario('update');
//        if ($this->header->isNewRecord)
//        {
//            $this->header->cn_month = date('n',strtotime($this->header->date));
//            $this->header->cn_year = date('y',strtotime($this->header->date));
//            $fields = array('cn_ordinal, date, customer_id, admin_id, admin_id_approval');
//        }
//         else {
//             $fields = array('date, customer_id, admin_id, admin_id_approval');
//        }

        if (!$this->header->isNewRecord)
            $this->header->setScenario("update");

        $valid = $this->header->validate();
        $valid = $this->validateDetailsCount() && $valid;

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'product_id');
                $valid = $detail->validate($fields) && $valid;
            }
        }
        else
            $valid = false;

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();
            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function flush() {

        Inventory::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal,
            'transaction_month' => $this->header->cn_month,
            'transaction_year' => $this->header->cn_year,
            'transaction_type' => 1,
        ));


        $taxNumber = TaxNumber::model()->find();
        $taxInvoiceConstantStart = $taxNumber->cn_constant_start;
//        $taxInvoiceOrdinalStart = $taxNumber->cn_ordinal_start;
//        $taxInvoiceConstantEnd  = NULL;
//        $saleInvoiceLast = SaleInvoiceHeader::model()->find(array('order' => 'id DESC'));
//        if ($saleInvoiceLast) {
//            $taxInvoiceConstantEnd = $saleInvoiceLast->tax_invoice_constant;
//            $taxInvoiceOrdinalEnd = $saleInvoiceLast->tax_invoice_ordinal;
//        }
//        if ($taxInvoiceConstantStart == $taxInvoiceConstantEnd) {
//            $this->header->tax_invoice_constant = $taxInvoiceConstantStart;
//            $this->header->tax_invoice_ordinal = $taxInvoiceOrdinalEnd + 1;
//        } else {
//            $this->header->tax_invoice_constant = $taxInvoiceConstantStart;
//            $this->header->tax_invoice_ordinal = $taxInvoiceOrdinalStart;
//        }

        $this->header->tax_invoice_constant = $taxInvoiceConstantStart;
        $this->header->grand_total = $this->getGrandTotal();

        if (!$this->header->isNewRecord)
            $this->header->setScenario("update");

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;

            if ($detail->isNewRecord)
                $detail->sale_invoice_header_id = $this->header->id;

            $valid = $detail->save(false) && $valid;

            $this->currentDetail = $detail;
            $valid = $this->processCogs($detail->quantity) && $valid;

            $cogs = Cogs::model()->findByAttributes(array('sale_invoice_detail_id' => $detail->id));
            $price = ($cogs === null) ? 0 : $cogs->price;
            $cogsAmount = $detail->quantity * $price;
            $customer = ($this->header->customer === null) ? $this->header->customer->company : $this->header->customer->company;

            $accountingJournalDebit = AccountingJournalHelper::make('debit', $this->header->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT), AccountingJournalHelper::SALE_INVOICE, 11, $cogsAmount, $customer, $this->header->note, $this->header->date, $this->header->admin_id);
            $valid = $accountingJournalDebit->save() && $valid;

            $accountingJournalCredit = AccountingJournalHelper::make('credit', $this->header->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT), AccountingJournalHelper::SALE_INVOICE, 14, $cogsAmount, $customer, $this->header->note, $this->header->date, $this->header->admin_id);
            $valid = $accountingJournalCredit->save() && $valid;

            if (!$detail->is_inactive) {
                $inventory = new Inventory();
                $inventory->transaction_ordinal = $this->header->cn_ordinal;
                $inventory->transaction_month = $this->header->cn_month;
                $inventory->transaction_year = $this->header->cn_year;
                $inventory->transaction_type = 1;
                $inventory->transaction_subject = $this->header->customer->company;
                $inventory->product_id = $detail->product_id;
                $inventory->admin_id = $this->header->admin_id;
                $inventory->date = $this->header->date;
                $inventory->quantity_out = $detail->quantity;
                $inventory->price = $detail->unit_price;

                $valid = $valid && $inventory->save(false);
            }
        }

        $accountingJournalDebit = AccountingJournalHelper::make('debit', $this->header->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT), AccountingJournalHelper::SALE_INVOICE, 11, $this->header->grandTotal, $customer, $this->header->note, $this->header->date, $this->header->admin_id);
        $valid = $accountingJournalDebit->save() && $valid;

        $accountingJournalCredit = AccountingJournalHelper::make('credit', $this->header->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT), AccountingJournalHelper::SALE_INVOICE, 14, $this->header->grandTotal, $customer, $this->header->note, $this->header->date, $this->header->admin_id);
        $valid = $accountingJournalCredit->save() && $valid;

        return $valid;
    }

    public function saveCogs($cogsTransaction, $quantityReceive, $quantitySale) {
        $valid = true;

        $cogs = new Cogs();
        $cogs->quantity_receive = $quantityReceive;
        $cogs->quantity_sale = $quantitySale;
        $cogs->price = $cogsTransaction->price;
        $cogs->product_id = $this->currentDetail->product_id;
        $cogs->purchase_invoice_detail_id = $cogsTransaction->purchase_invoice_detail_id;
        $cogs->sale_invoice_detail_id = $this->currentDetail->id;

        $valid = $cogs->save(false) && $valid;

        return $valid;
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->total;

        return $total;
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->header->discount_value + $this->header->shipping_fee + $this->getCalculatedTax();
    }

    public function getTaxPercentage() {
        return ((int) $this->header->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() - $this->header->discount_value) * ($this->getTaxPercentage() / 100);
    }

}
