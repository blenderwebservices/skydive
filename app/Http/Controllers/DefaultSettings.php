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

    public static function budgetPriceOptions()
    {
        return array(
        (object) array('budgetType' => 'ONLINE', 'customPrice' => 2400),
        (object) array('budgetType' => 'ONLINE BOOKING', 'customPrice' => 2400),
        (object) array('budgetType' => 'STAFF', 'customPrice' => 2600),
        (object) array('budgetType' => 'DIVER', 'customPrice' => 2600),
        (object) array('budgetType' => 'FREQUENT', 'customPrice' => 2600),
        (object) array('budgetType' => 'SS', 'customPrice' => 2600),
        (object) array('budgetType' => 'ONLINE BOOKING MSI', 'customPrice' => 2600),
        // (object) array('budgetType' => 'PAREJA', 'customPrice' => 2000),
        // (object) array('budgetType' => 'GRUPO10+', 'customPrice' => 2000),
        // (object) array('budgetType' => 'BUEN FIN', 'customPrice' => 2000),
        // (object) array('budgetType' => 'RECOMENDACION', 'customPrice' => 2000),
        // (object) array('budgetType' => '#TJUMPFACEBOOK', 'customPrice' => 2000),
        // (object) array('budgetType' => '#SITIO', 'customPrice' => 2000),
        // (object) array('budgetType' => '#CUMPLEAÑOSFACEBOOK', 'customPrice' => 2000),
        // (object) array('budgetType' => '#WEBSITE', 'customPrice' => 2000),
        // (object) array('budgetType' => '#PROMOTJUMP', 'customPrice' => 2000),
        // (object) array('budgetType' => '#RECOMENDADOS', 'customPrice' => 2000),
        // (object) array('budgetType' => '#GOOGLE', 'customPrice' => 2000),
        // (object) array('budgetType' => '#CHATENLINEA', 'customPrice' => 2000),
        // (object) array('budgetType' => '#ZENDESK', 'customPrice' => 2000),
        // (object) array('budgetType' => '#PROMOCUMPLEAÑOSFACEBOOK', 'customPrice' => 2000),
        );
    }
}
