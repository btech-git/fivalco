<?php

class SqlGenerator extends CComponent {

    public static function localStock() {
        $sql = "SELECT COALESCE(SUM(quantity_in - quantity_out), 0) 
				FROM " . Inventory::model()->tableName() . " 
				WHERE product_color_size_id = :product_color_size_id AND warehouse_id = :warehouse_id";

        return $sql;
    }

    public static function inventoryStock() {
        $sql = "SELECT COALESCE(SUM(quantity_in - quantity_out), 0) AS stock
				FROM " . Inventory::model()->tableName() . " 
				WHERE product_id = :product_id";

        return $sql;
    }
    
    public static function inventoryStockByDate() {
        $sql = "SELECT COALESCE(SUM(quantity_in - quantity_out), 0) AS stock
				FROM " . Inventory::model()->tableName() . " 
				WHERE product_id = :product_id AND
                                date <= :endDate";

        return $sql;
    }

    public static function saleOrderQuantity() {
        $sql = "SELECT COALESCE(SUM(quantity), 0) AS quantity
				FROM " . SaleDetail::model()->tableName() . " saleDetail
				/*manual join to sale header*/
				INNER JOIN " . SaleHeader::model()->tableName() . " saleHeader ON saleHeader.id = saleDetail.sale_header_id
				WHERE saleDetail.product_id = :product_id ";

        return $sql;
    }

    public static function inventoryStockOnHand() {
        $sql = "SELECT inventory.stock - sale_order.quantity AS stock_on_hand
				FROM 
				(
					SELECT COALESCE(SUM(quantity_in - quantity_out), 0) AS stock
					FROM " . Inventory::model()->tableName() . " 
					WHERE product_id = :product_id AND transaction_type <> 3
				) inventory
				CROSS JOIN (" . self::saleOrderQuantity() . ") sale_order";

        return $sql;
    }

    public static function bankBook() {
        $sql = "SELECT dc.date, a.name AS account, dc.debit, dc.credit, dc.detail_account_id, dc.note
				FROM
				(
					" . SqlViewGenerator::balance() . "
				) dc
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = dc.detail_account_id OR a.id = dc.account_id
				WHERE dc.date BETWEEN :start_date AND :end_date AND dc.is_inactive = 0 AND a.is_inactive = 0 AND a.id = :account_id
				ORDER BY date ASC, account ASC";

        return $sql;
    }

    public static function beginningBalance() {
        $sql = "SELECT COALESCE(SUM(dc.debit) - SUM(dc.credit), 0) AS beginning_balance FROM
				(
					" . SqlViewGenerator::balance() . "
				) dc
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = dc.detail_account_id
				WHERE dc.account_id = :account_id AND dc.date < :start_date AND dc.is_inactive = 0 AND a.is_inactive = 0";

        return $sql;
    }

    public static function endingBalance() {
        $sql = "SELECT COALESCE(SUM(dc.debit) - SUM(dc.credit), 0) AS ending_balance FROM
				(
					" . SqlViewGenerator::balance() . "
				) dc
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = dc.detail_account_id OR a.id = dc.account_id
				WHERE a.id = :account_id AND dc.date <= :end_date AND dc.is_inactive = 0 AND a.is_inactive = 0";

        return $sql;
    }

    public static function profitLoss() {
        $sql = "SELECT sale.amount AS sale_amount, 
                            purchase.amount AS purchase_amount, 
                            expense.amount AS expense_amount, 
                            deposit.amount AS deposit_amount, 
                            sale.amount - purchase.amount - expense.amount  + deposit.amount AS profit_loss 
				FROM
				(
                                       SELECT SUM(grand_total)
                                        AS amount
                                        FROM " . SaleInvoiceHeader::model()->tableName() . "
                                       
				) sale
				CROSS JOIN
				( SELECT SUM(grand_total)
                                        AS amount
                                        FROM " . PurchaseInvoiceHeader::model()->tableName() . "
                                       
				) purchase
				CROSS JOIN
				(
					SELECT SUM( detail.amount ) AS amount
                                        FROM " . ExpenseHeader::model()->tableName() . " header
                                        JOIN " . ExpenseDetail::model()->tableName() . " detail ON header.id = detail.expense_header_id
                                        WHERE detail.is_inactive =0
				) expense
				CROSS JOIN
				(
					SELECT SUM( detail.amount ) AS amount
                                        FROM " . DepositHeader::model()->tableName() . " header
                                        JOIN " . DepositDetail::model()->tableName() . " detail ON header.id = detail.deposit_header_id
                                        WHERE detail.is_inactive =0
				) deposit
				";

        return $sql;
    }

    public static function beginningBalanceLedger() {
        $sql = "SELECT (SUM(ja.debit) - SUM(ja.credit)) AS beginning_balance FROM
				
					" . AccountJournal::model()->tableName() . "
				 ja
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
				WHERE a.id = :account_id AND ja.date < :start_date";

        return $sql;
    }

    public static function endBalanceLedger() {
        $sql = "SELECT (SUM(ja.debit) - SUM(ja.credit)) AS beginning_balance FROM
					" . AccountJournal::model()->tableName() . "
				 ja
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
				WHERE a.id = :account_id AND ja.date <= :end_date";

        return $sql;
    }

    public static function endDebitLedger() {
        $sql = "SELECT SUM(ja.debit) AS beginning_debit 
				FROM " . AccountJournal::model()->tableName() . " ja
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
				WHERE a.id = :account_id AND ja.date BETWEEN :start_date AND :end_date";

        return $sql;
    }

    public static function endCreditLedger() {
        $sql = "SELECT SUM(ja.credit) AS beginning_debit FROM
					" . AccountJournal::model()->tableName() . "
				 ja
				INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
				WHERE a.id = :account_id AND ja.date BETWEEN :start_date AND :end_date";

        return $sql;
    }

}
