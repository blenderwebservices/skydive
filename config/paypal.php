<?php
return array(
    // set your paypal credential
    'client_id' => 'AekPr80Q8BvFBvbCap5Gwa7u9DNy-ob0-epk2SUt9DRLSj3inAazj09l0Jamt_qvX8WFdghDVlWgQ1WY',
    'secret' => 'EIZpvQ83uzUE28PY2kp6l_VIQtXdaRdkcd3Ugekllhp_EZhdLM2Ld7KJMNRhsrtKOt86ZAMJd81HpRcg',

    /**
     * SDK configuration
     */
    'settings' => array(
        /**
         * Available option 'sandbox' or 'live'
         */
        'mode' => 'sandbox',

        /**
         * Specify the max request time in seconds
         */
        'http.ConnectionTimeOut' => 30,

        /**
         * Whether want to log to a file
         */
        'log.LogEnabled' => true,

        /**
         * Specify the file that want to write on
         */
        'log.FileName' => storage_path() . '/logs/paypal.log',

        /**
         * Available option 'FINE', 'INFO', 'WARN' or 'ERROR'
         *
         * Logging is most verbose in the 'FINE' level and decreases as you
         * proceed towards ERROR
         */
        'log.LogLevel' => 'FINE'
    ),
);
