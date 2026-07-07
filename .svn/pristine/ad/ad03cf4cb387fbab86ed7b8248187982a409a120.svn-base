<?php

class AccountingJournalHelper extends CComponent
{
	const RECEIVE = 1;
	const PURCHASE_INVOICE = 2;
	const PURCHASE_PAYMENT = 3;
	const PURCHASE_RETURN = 4;
	const SALE_INVOICE = 5;
	const SALE_PAYMENT = 6;
	const SALE_RETURN = 7;
	const ADJUSTMENT_STOK = 8;
	const DEPOSIT = 9;
	const EXPENSE = 10;
	const JOURNAL_VOUCHER = 11;

	public static function make($type, $transactionNumber, $transactionType, $accountId, $total, $transactionSubject, $transactionNote, $transactionDate, $transactionAdmin)
	{
		$accountingJournal = new AccountJournal();
		$accountingJournal->transaction_number = $transactionNumber;
		$accountingJournal->transaction_type = $transactionType;
		$accountingJournal->transaction_subject = $transactionSubject;
		$accountingJournal->note = $transactionNote;
		$accountingJournal->account_id = $accountId;
		$accountingJournal->date = $transactionDate; 
		$accountingJournal->admin_id = $transactionAdmin;

		$accountingJournal->$type = $total;
              
		return $accountingJournal;
	}
}