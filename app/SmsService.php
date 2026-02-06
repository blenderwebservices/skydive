<?php

namespace App;

use Httpful\Request as ApiRequest;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;

use Illuminate\Support\Facades\Log;

// const SMS_API_URI = 'http://localhost:3000/service/sms'; // For development only
const SMS_API_URI = 'http://35.192.78.135/service/sms';

class SmsService
{

    public static function sendSms($message, $mobile_phone)
    {
        $jsonApiRequestBody = '{"message":"'.$message.'", "to": "'.$mobile_phone.'"}';

        ApiRequest::post(SMS_API_URI)->body($jsonApiRequestBody)->sendsJson()->send();
    }

    public static function formatMobilePhone($mobile_phone)
    {
        $phoneUtil = PhoneNumberUtil::getInstance();

        $mobile_phone_proto = $phoneUtil->getExampleNumber('MX');

        try {
            $mobile_phone_proto = $phoneUtil->parse($mobile_phone, "MX");
        } catch (NumberParseException $e) {
            Log::error($e);
        }

        try {
            self::validateMobilePhoneProto($mobile_phone_proto);
        } catch (\Exception $e) {
            Log::error($e);
        }

        return $phoneUtil->format($mobile_phone_proto, PhoneNumberFormat::E164);
    }

    public static function validateMobilePhoneProto($mobile_phone_proto)
    {
        $phoneUtil = PhoneNumberUtil::getInstance();

        if (!$phoneUtil->isValidNumber($mobile_phone_proto)) {
            throw new \Exception("Invalid Phone Number", 1);
        }
    }
}
