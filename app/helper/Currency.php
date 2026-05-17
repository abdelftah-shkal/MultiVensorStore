<?php
namespace App\Helper;

use NumberFormatter;

class Currency{
public function  format($amount,$currency = null) {

    $formmater = new NumberFormatter(config('app.locale','en'),NumberFormatter::CURRENCY);

    if($currency===null)
    {
        $currency = config('app.currency','USD');
     
    }

    return $formmater->formatCurrency($amount,$currency);


}

}
