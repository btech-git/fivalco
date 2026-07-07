<?php

class PurchaseDetail extends PurchaseDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotal() {
        return $this->quantity * $this->unit_price;
    }

}