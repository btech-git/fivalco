<?php

class JournalVoucherController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('journalVoucherCreate')))
                $this->redirect(array('/site/login'));
        }
//        if ($filterChain->action->id === 'delete') {
//            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
//                $this->redirect(array('/site/login'));
//        }

        $filterChain->run();
    }

    public function actionCreate() {
        $journalVoucher = $this->instantiate(null);

        $journalVoucher->header->admin_id = Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $dataProvider = $account->search();
        $dataProvider->criteria->with = array(
            'accountCategory:resetScope' => array(
            ),
        );

        $journalVoucher->generateCodeNumber(date('m'), date('y'));

        if (isset($_POST['Submit'])) {
            $journalVoucher->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($journalVoucher->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($journalVoucher->header->date)));

            $this->loadState($journalVoucher);

            if ($journalVoucher->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $journalVoucher->header->id));
        }

        $this->render('create', array(
            'journalVoucher' => $journalVoucher,
            'account' => $account,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionView($id) {
        $journalVoucher = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('journal_voucher_header_id', $journalVoucher->id);
        $detailsDataProvider = new CActiveDataProvider('JournalVoucherDetail', array(
                    'criteria' => $criteria,
                ));

        $detailsDataProvider->criteria->with = array(
            'account:resetScope' => array(
                'with' => array(
                    'accountCategory:resetScope'
                ),
                ));

        $this->render('view', array(
            'journalVoucher' => $journalVoucher,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionAjaxHtmlAddAccount($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $journalVoucher = $this->instantiate($id);

            $this->loadState($journalVoucher);

            if (isset($_POST['AccountId']))
                $journalVoucher->addDetail($_POST['AccountId']);

            $this->renderPartial('_detail', array(
                'journalVoucher' => $journalVoucher,
            ));
        }
    }

    public function actionAjaxHtmlRemoveAccount($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $journalVoucher = $this->instantiate($id);

            $this->loadState($journalVoucher);

            $journalVoucher->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'journalVoucher' => $journalVoucher,
            ));
        }
    }

    public function actionAjaxJsonTotalDebit($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $journalVoucher = $this->instantiate($id);

            $this->loadState($journalVoucher);

            $debit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($journalVoucher->details[$index], 'debit')));
            $totalDebit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $journalVoucher->totalDebit));

            echo CJSON::encode(array(
                'debit' => $debit,
                'totalDebit' => $totalDebit,
            ));
        }
    }

    public function actionAjaxJsonTotalCredit($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $journalVoucher = $this->instantiate($id);

            $this->loadState($journalVoucher);

            $credit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($journalVoucher->details[$index], 'credit')));
            $totalCredit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $journalVoucher->totalCredit));

            echo CJSON::encode(array(
                'credit' => $credit,
                'totalCredit' => $totalCredit,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $journalVoucher = new JournalVoucher(new JournalVoucherHeader(), array());
        else {
            $journalVoucherHeader = $this->loadModel($id);
            $journalVoucher = new JournalVoucher($journalVoucherHeader, $journalVoucherHeader->journalVoucherDetails);
        }

        return $journalVoucher;
    }

    public function loadModel($id) {
        $model = JournalVoucherHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($journalVoucher) {
        if (isset($_POST['JournalVoucherHeader'])) {
            $journalVoucher->header->attributes = $_POST['JournalVoucherHeader'];
        }
        if (isset($_POST['JournalVoucherDetail'])) {
            foreach ($_POST['JournalVoucherDetail'] as $item) {
                $detail = new JournalVoucherDetail();
                $detail->attributes = $item;
                $journalVoucher->details[] = $detail;
            }
        }
        else
            $journalVoucher->details = array();
    }

}
