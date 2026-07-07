<?php

function date_dropdown($date = NULL) {

    if ($date != null) {
        $dateNow = Yii::app()->dateFormatter->format('d', strtotime($date));
        $monthNow = Yii::app()->dateFormatter->format('M', strtotime($date));
        $yearNow = Yii::app()->dateFormatter->format('y', strtotime($date));
    } else {
        $dateNow = date("d");
        $monthNow = date("m");
        $yearNow = date("Y");
    }

    $html_output = '<div id="date_select" >' . "\n";

    /* days */

    $html_output .= '<select name="date_day" id="date_day">' . "\n";
    for ($day = 1; $day <= 31; $day++) {

        if ($day == $dateNow)
            $html_output .= ' <option selected  value="' . $day . '">' . $day . '</option>' . "\n";
        else
            $html_output .= ' <option value="' . $day . '">' . $day . '</option>' . "\n";
    }
    $html_output .= '</select>' . "\n";



    /* months */
    $html_output .= ' <select name="date_month" id="date_month" >' . "\n";
    $months = array("", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");

    for ($month = 1; $month <= 12; $month++) {
        if ($month == $monthNow)
            $html_output .= '<option selected value="' . $month . '">' . $months[$month] . '</option>' . "\n";
        else
            $html_output .= '<option value="' . $month . '">' . $months[$month] . '</option>' . "\n";
    }
    $html_output .= '</select>' . "\n";


    /* years */

    $html_output .= ' <select name="date_year" id="date_year">' . "\n";
    for ($year = date("Y") - 5; $year <= (date("Y")); $year++) {
        if ($year == $yearNow)
            $html_output .= ' <option selected value="' . $year . '">' . $year . '</option>' . "\n";
        else
            $html_output .= ' <option value="' . $year . '">' . $year . '</option>' . "\n";
    }

    $html_output .= ' </select>' . "\n";

    $html_output .= '   </div>' . "\n";
    return $html_output;
}

?>