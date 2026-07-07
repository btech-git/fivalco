<style>
    .account {
        font-size: 8pt;
    }

    .summary {
        font-weight: bold;
    }

    .number {
        text-align: right;
    }
</style>

<table style="margin: 0 auto; width: 70%; font-size: larger">
    <!--sale-->

    <tr>
        <td>&nbsp</td>
        <td>Penjualan</td>       
        <td></td>
        <td class="number"><?php echo Yii::app()->numberFormatter->format('#,##0.00', $row['sale_amount']); ?></td>
    </tr>

    <tr><td></td><td></td><td></td></tr>

    <!--purchase-->

    <tr>
        <td>&nbsp</td>
        <td>Pembelian</td> 
        <td></td>
        <td  class="number"><?php echo Yii::app()->numberFormatter->format('#,##0.00', $row['purchase_amount']); ?></td>
    </tr>

    <tr><td></td><td></td><td></td></tr>

    <tr>
        <td>&nbsp</td>
        <td>Pengeluaran</td>
        <td></td>
        <td class="number"><?php echo Yii::app()->numberFormatter->format('#,##0.00', $row['expense_amount']); ?></td>
    </tr>

    <tr><td></td><td></td><td></td></tr>

    <tr>
        <td>&nbsp</td>
        <td>Pemasukan</td>
        <td></td>
        <td class="number"><?php echo Yii::app()->numberFormatter->format('#,##0.00', $row['deposit_amount']); ?></td>
    </tr>

    <tr><td></td><td></td><td></td></tr>

    <tr>
        <td></td>
        <td style="border-top: 1px solid;" class="summary">Laba / Rugi</td>
        <td style="border-top: 1px solid;"></td>
        <td style="border-top: 1px solid;" class="summary number"><?php echo Yii::app()->numberFormatter->format('#,##0.00', $row['profit_loss']); ?></td>
    </tr>
</table>
