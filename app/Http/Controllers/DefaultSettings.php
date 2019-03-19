<?php
namespace App\Http\Controllers;

class DefaultSettings
{
    const ONLINE_PAYMENT_MIN_AMOUNT = 1000;
    const ONLINE_PAYMENT_MAX_AMOUNT = 10000;

    public static function onlineMsiOptions()
    {
        return [
        (object) array(
        "cardType" => "visa-master",
        "paymentType" => array(
          (object) array(
            "payments" => 1,
            "extraFeePercentage" => 0
          )
        )
        ),
        (object) array(
        "cardType" => "amex",
        "paymentType" => array(
          (object) array(
            "payments" => 1,
            "extraFeePercentage" => 0
          )
        )
        )
        ];
    }
}
