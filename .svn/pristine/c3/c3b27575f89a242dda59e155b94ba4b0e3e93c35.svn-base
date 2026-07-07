<?php

class CogsComponent extends CComponent {

    public $currentHeader = null;
    public $currentDetail = null;

    public function processCogs($quantitySaleCounter) {
        $repeat = false;
        do {
            if (!$repeat) {
                $cogsSaleTransfer = Cogs::model()->find(array(
                    'condition' => 'product_id = :product_id AND quantity_receive > 0 AND (sale_invoice_detail_id IS NOT NULL)',
                    'params' => array(':product_id' => $this->currentDetail->product_id),
                    'order' => 'id DESC',
                        ));
                $cogsTransaction = $cogsSaleTransfer;

                $purchaseInvoiceDetailId = ($cogsSaleTransfer === null) ? 0 : $cogsSaleTransfer->purchase_invoice_detail_id;
            }
            else
                $cogsSaleTransfer = null;

            if ($cogsSaleTransfer === null || $cogsSaleTransfer->quantity_receive === 0) {
                $cogsReceive = Cogs::model()->find(array(
                    'condition' => 'product_id = :product_id AND sale_invoice_detail_id IS NULL AND purchase_invoice_detail_id > :purchase_invoice_detail_id',
                    'params' => array(':product_id' => $this->currentDetail->product_id, ':purchase_invoice_detail_id' => $purchaseInvoiceDetailId),
                    'order' => 'purchase_invoice_detail_id ASC',
                        ));
                $cogsTransaction = $cogsReceive;
            }

            $valid = true;
            if ($cogsTransaction !== null) {
                if ($quantitySaleCounter > $cogsTransaction->quantity_receive) {
                    $quantityReceive = 0;
                    $quantitySale = $cogsTransaction->quantity_receive;
                    $quantitySaleCounter -= $cogsTransaction->quantity_receive;
                    $purchaseInvoiceDetailId = $cogsTransaction->purchase_invoice_detail_id;
                    $repeat = true;
                } else {
                    $quantityReceive = $cogsTransaction->quantity_receive - $quantitySaleCounter;
                    $quantitySale = $quantitySaleCounter;
                    $repeat = false;
                }

                $valid = $this->saveCogs($cogsTransaction, $quantityReceive, $quantitySale) && $valid;
            }
            else
                $repeat = false;
        }
        while ($repeat);

        return $valid;
    }

}