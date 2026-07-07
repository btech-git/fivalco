<?php

class Account extends AccountBase {

	public static function model($className = __CLASS__) {
		return parent::model($className);
	}

	public $accountBalance;

//	public function searchWithPaging() {
//		$criteria = new CDbCriteria;
//
//		$criteria->compare('t.id', $this->id);
//		$criteria->compare('t.code', $this->code, true);
//		$criteria->compare('t.name', $this->name, true);
//		$criteria->compare('t.account_category_id', $this->account_category_id);
//		$criteria->compare('t.is_inactive', $this->is_inactive);
//
//		return new CActiveDataProvider($this, array(
//			'pagination' => array(
//				'pageSize' => 50,
//			),
//			'criteria' => $criteria,
//		));
//	}

	public function getBeginningBalance($accountId, $startDate) {
		$sql = SqlGenerator::beginningBalance();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':start_date' => $startDate,
		));

		return ($value === false) ? 0 : $value;
	}

	public function getEndingBalance($accountId, $endDate) {
		$sql = SqlGenerator::endingBalance();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':end_date' => $endDate,
		));

		return ($value === false) ? 0 : $value;
	}

	public function getBalanceTotal() {
		$balanceTotal = 0.00;

		$accountingJournals = $this->getRelated('accountJournals', false, array());

		if ($accountingJournals != null) {

			foreach ($accountingJournals as $accountingJournal)
				$balanceTotal += $accountingJournal->credit - $accountingJournal->debit;
		}

		return $balanceTotal;
	}

	public function getBeginningBalanceLedger($accountId, $startDate) {
		$sql = SqlGenerator::beginningBalanceLedger();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':start_date' => $startDate,
		));

		$this->accountBalance = $value;

		return ($value === false) ? 0 : $value;
	}

	public function getEndBalanceLedger($accountId, $endDate) {
		$sql = SqlGenerator::endBalanceLedger();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':end_date' => $endDate,
		));

		$this->accountBalance = $value;

		return ($value === false) ? 0 : $value;
	}

	public function getEndDebitLedger($accountId, $startDate, $endDate) {
		$sql = SqlGenerator::endDebitLedger();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':end_date' => $endDate,
			':start_date' => $startDate,
		));

		return ($value === false) ? 0 : $value;
	}

	public function getEndCreditLedger($accountId, $startDate, $endDate) {
		$sql = SqlGenerator::endCreditLedger();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':account_id' => $accountId,
			':end_date' => $endDate,
			':start_date' => $startDate,
		));

		return ($value === false) ? 0 : $value;
	}

	public function searchWithPaging() {
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.account_category_id', $this->account_category_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
			),
		));
	}

}
