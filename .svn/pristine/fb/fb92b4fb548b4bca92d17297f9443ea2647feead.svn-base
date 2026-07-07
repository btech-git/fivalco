<?php

class GeneralLedgerController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('accounting')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $journalAccounting = Search::bind(new AccountJournal('search'), isset($_GET['AccountJournal']) ? $_GET['AccountJournal'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $number = (isset($_GET['Number'])) ? $_GET['Number'] : '';

        $startAccount = (isset($_GET['StartAccount'])) ? $_GET['StartAccount'] : '';
        $endAccount = (isset($_GET['EndAccount'])) ? $_GET['EndAccount'] : '';


        $accounts = Account::model()->findAll(
                array(
                    'order' => 'code ASC',
                )
        );

        $generalLedgerSummary = new GeneralLedgerSummary($account->search(), $journalAccounting->search());
        $generalLedgerSummary->setupLoading($startDate, $endDate, $startAccount, $endAccount);
        $generalLedgerSummary->setupPaging($pageSize, $currentPage);
        $generalLedgerSummary->setupSorting();
        $generalLedgerSummary->setupFilter($startDate, $endDate, $startAccount, $endAccount);
        $generalLedgerSummary->getSaldo($startDate);


        $this->render('summary', array(
            'account' => $account,
            'journalAccounting' => $journalAccounting,
            'generalLedgerSummary' => $generalLedgerSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'number' => $number,
            'accounts' => $accounts,
            'startAccount' => $startAccount,
            'endAccount' => $endAccount,
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->amountPaid;

        return $grandTotal;
    }

    public function actionAjaxHtmlAccount() {
        if (Yii::app()->request->isAjaxRequest) {

            $startAccount = (isset($_GET['StartAccount'])) ? $_GET['StartAccount'] : '';
            $endAccount = (isset($_GET['EndAccount'])) ? $_GET['EndAccount'] : '';

            $accounts = Account::model()->findAllByAttributes(
                    array(
                'branch_id' => $_POST['BranchId'],
                    ), array(
                'order' => 'code ASC',
                    )
            );

            $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());

            $this->renderPartial('_account', array(
                'account' => $account,
                'accounts' => $accounts,
                'startAccount' => $startAccount,
                'endAccount' => $endAccount,
            ));
        }
    }

    protected function saveToExcel($generalLedgerSummary, $branch, $dataProvider, array $options = array()) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Lanusa');
        $documentProperties->setTitle('Laporan Buku Besar');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Buku Besar');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);


        $worksheet->mergeCells('A1:E1');
        $worksheet->mergeCells('A2:E2');
        $worksheet->mergeCells('A3:E3');

        $worksheet->getStyle('A1:E6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:E6')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', CHtml::encode(CHtml::value($branch, 'name')));
        $worksheet->setCellValue('A2', 'Laporan Buku Besar');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:E5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Akun');
        $worksheet->setCellValue('B5', 'Total Debit');
        $worksheet->setCellValue('C5', 'Total Kredit');
        $worksheet->mergeCells('D5:E5');
        $worksheet->setCellValue('D5', 'Saldo Akhir');


        $worksheet->setCellValue('A6', 'Memo');
        $worksheet->setCellValue('B6', 'Tanggal');
        $worksheet->setCellValue('C6', 'Debit');
        $worksheet->setCellValue('D6', 'Kredit');
        $worksheet->setCellValue('E6', 'Saldo');

        $worksheet->getStyle('A6:E6')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 7;

        foreach ($dataProvider->data as $header) {
            $worksheet->getStyle("A{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle("B{$counter}:E{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            $worksheet->setCellValue("A{$counter}", CHtml::encode(CHtml::value($header, 'code')) . '-' . CHtml::encode(CHtml::value($header, 'name')));
            $worksheet->setCellValue("B{$counter}", $header->getEndDebitLedger($header->id, $options['startDate'], $options['endDate']));
            $worksheet->setCellValue("C{$counter}", $header->getEndCreditLedger($header->id, $options['startDate'], $options['endDate']));
            $worksheet->mergeCells("D{$counter}:E{$counter}");
            $worksheet->setCellValue("D{$counter}", $header->getEndBalanceLedger($header->id, $options['endDate']));
            $counter++;

            $worksheet->getStyle("A{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle("D{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle("B{$counter}:C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            $worksheet->setCellValue("C{$counter}", 'SALDO AWAL');
            $worksheet->mergeCells("D{$counter}:E{$counter}");
            $worksheet->setCellValue("D{$counter}", $header->getBeginningBalanceLedger($header->id, $options['startDate']));
            $counter++;


            foreach ($header->journalAccountings as $detail) {
                $worksheet->getStyle("A{$counter}:B{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                $worksheet->getStyle("C{$counter}:E{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

                $worksheet->setCellValue("A{$counter}", CHtml::encode(CHtml::value($detail, 'memo')));
                $worksheet->setCellValue("B{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->date))));
                $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->debit)));
                $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->credit)));
                $worksheet->setCellValue("E{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->currentSaldo)));

                $counter++;
            }
        }

        for ($col = 'A'; $col !== 'F'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Buku Besar.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
