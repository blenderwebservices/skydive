<?php

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use \Rap2hpoutre\LaravelLogViewer\LogViewerController;

/*
|--------------------------------------------------------------------------
| Errors
|--------------------------------------------------------------------------
*/

Route::get('/503', function () {
    return view('errors/503');
})->name('error503');

Route::get('/402', function () {
    return view('errors/402');
});

Route::get('/403', function () {
    return view('errors/403');
});

/*
|--------------------------------------------------------------------------
| Website Routes
|--------------------------------------------------------------------------
*/

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['web','localeSessionRedirect', 'localizationRedirect', 'cors']
    ], function () {

    Route::get('/aviso-privacidad', 'BasicRoutes@avisoPrivacidad')->name('avisoPrivacidad');

    Route::get('/reservaçcion','Admin\PaypalController@select')->name('paypal.calendar');
    Route::get('/reservacion/seleccionar-fechas','Admin\PaypalController@index')->name('paypal.calendar');
    Route::get('/reservacion/{bookings?}/estado','Admin\PaypalController@getPaymentProcessDo')->name('paypal.status');

    Route::get('/reservacion/nueva/{dropzone}/{fecha}/{hora}', 'Admin\PaypalController@create')->name('paypal.form');
    Route::post('/reservacion/nueva','Admin\PaypalController@postPaymentProcess')->name('paypal.form.do');

    Route::get('/reservacion/{bookings}/edit','Admin\PaypalController@edit')->name('paypal.form.edit');
    Route::post('/reservacion/{bookings}/edit','Admin\PaypalController@update')->name('paypal.form.edit.do');
    Route::get('/reservacion/{bookings?}/confirm','Admin\PaypalController@ConfirmPlaceholder')->name('paypal.confirm.placeholder');
    Route::get('/reservacion/{bookings}/confirm','Admin\PaypalController@Confirm')->name('paypal.confirm');
    Route::post('/reservacion/{bookings?}/payment','Admin\PaypalController@confirmPaymentPlaceholder')->name('paypal.confirm.do.placeholder');
    Route::get('/reservacion/{bookings}/payment','Admin\PaypalController@confirmPayment')->name('paypal.confirm.do');
    Route::get('/reservacion/{bookings}/payment/mercadopago/{desc}/{qty}/{price}','Admin\MpController@sendPaymentRequest')->name('mercadopago.payment.do');
    Route::get('/reservacion/{bookings}/procesar','Admin\PaypalController@getPaymentProcess')->name('paypal.proceed');
    Route::get('/reservacion/success','Admin\PaypalController@success')->name('paypal.success');
    Route::get('/reservacion/failed','Admin\PaypalController@failed')->name('paypal.failed');
    Route::get('/reservacion/{bookings}/info-bancaria','Admin\PaypalController@showBankData')->name('paypal.bank.info');

    Route::get('/mi-reserva','Admin\PaypalController@showBankData')->name('my.booking.info');
    Route::get('/mi-reserva⁄{bookings}','Admin\PaypalController@showBankData')->name('my.booking.info.view');
    Route::get('/mi-reserva⁄{bookings}/actualizar','Admin\PaypalController@showBankData')->name('my.booking.info.edit');
    Route::post('/mi-reserva⁄{bookings}/actualizar','Admin\PaypalController@showBankData')->name('my.booking.info.update');

    /*Route::get('/paypal','Admin\PaypalController@getPaymentProcess')->name('paypal.form.do');*/
    /*Route::get('/paypal/status','Admin\PaypalController@getPaymentStatus')->name('paypal.test.2');*/

    //Route::get('/reservaciones/{dropzone}/salto-tandem', 'Admin\ReferralsController@tandemReferral')->name('referral.tandem');
    Route::get('/salto-tandem/tabla-altura-peso', 'Admin\ReferralsController@restrictionsHeightWeight')->name('referral.tandem.restrictions.height');
    Route::get('/salto-tandem/restricciones', 'Admin\ReferralsController@restrictions')->name('referral.tandem.restrictions');
    //Route::get('/referidos/{referral?}/invitacion', 'Admin\ReferralsController@inviteReferral')->name('referral.invite');
    Route::get('/', 'Admin\OnlineBooking@selectionDropzone')->name('online.step.zero');
    Route::get('/{dropzone}/salto/{referral?}', 'Admin\OnlineBooking@selectionJump')->name('online.step.one');
    Route::get('/{dropzone}/pax/{jump}', 'Admin\OnlineBooking@selectionPax')->name('online.step.two');
    Route::post('/{dropzone}/pax/{jump}', 'Admin\OnlineBooking@selectionPaxPost')->name('online.step.two.post');
    Route::get('/{dropzone}/fecha', 'Admin\OnlineBooking@selectionDate')->name('online.step.three');
    Route::get('/{dropzone}/nombres', 'Admin\OnlineBooking@selectionNames')->name('online.step.four');
    Route::get('/{dropzone}/terminos', 'Admin\OnlineBooking@selectionTerms')->name('online.step.five');
    Route::get('/{dropzone}/pago', 'Admin\OnlineBooking@selectionPayment')->name('online.step.six');
    Route::post('/{dropzone}/pago', 'Admin\OnlineBooking@paymentDo')->name('online.step.six.post');
    Route::get('/{dropzone}/{booking}/exito', 'Admin\OnlineBooking@paymentSuccess')->name('online.step.seven');

    /*
     * Referrals
     */
     
    Route::get('/referidos/{referral?}/invitacion', 'Admin\ReferralsController@inviteReferral')->name('referral.invite');
    Route::get('/referidos/salto-tandem/{code?}', 'Admin\ReferralsController@tandemReferral')->name('referral.tandem');

    Route::get('/referidos/{referral?}/zona-de-salto', 'Admin\ReferralsController@selectionDropzone')->name('referral.step.zero');
    Route::get('/referidos/{dropzone}/salto/{referral?}', 'Admin\ReferralsController@selectionJump')->name('referral.step.one');
    Route::get('/referidos/{dropzone}/pax/{jump}', 'Admin\ReferralsController@selectionPax')->name('referral.step.two');
    Route::post('/referidos/{dropzone}/pax/{jump}', 'Admin\ReferralsController@selectionPaxPost')->name('referral.step.two.post');
    Route::get('/referidos/{dropzone}/fecha', 'Admin\ReferralsController@selectionDate')->name('referral.step.three');
    Route::get('/referidos/{dropzone}/nombres', 'Admin\ReferralsController@selectionNames')->name('referral.step.four');
    Route::get('/referidos/{dropzone}/terminos', 'Admin\ReferralsController@selectionTerms')->name('referral.step.five');
    Route::get('/referidos/{dropzone}/pago', 'Admin\ReferralsController@selectionPayment')->name('referral.step.six');
    Route::post('/referidos/{dropzone}/pago', 'Admin\ReferralsController@paymentDo')->name('referral.step.six.post');
    Route::get('/referidos/{dropzone}/{booking}/exito', 'Admin\ReferralsController@paymentSuccess')->name('referral.step.seven');
   
    /*
     * My Booking
     */
    Route::get('/mi-reserva', 'Admin\OnlineBooking@myBooking')->name('my.booking');
    Route::post('/mi-reserva', 'Admin\OnlineBooking@myBookingDo')->name('my.booking.do');
    Route::get('/mi-reserva/{code}', 'Admin\OnlineBooking@myBookingInfo')->name('my.booking.code');
    Route::post('/mi-reserva/{code}/confirmar', 'Admin\OnlineBooking@myBookingInfoConfirm')->name('my.booking.confirm');
    Route::get('/mi-reserva/{code}/web-checkin', 'Admin\OnlineBooking@myBookingWebCheckIn')->name('my.booking.webcheckin');

    Route::get('/mi-reserva/{code}/pagos/{promo?}', 'Admin\OnlineBooking@myBookingPayment')->name('my.booking.payment');
    Route::post('/mi-reserva/{code}/pagos/{promo?}', 'Admin\OnlineBooking@myBookingPaymentDo')->name('my.booking.payment.do');

    /*
     * Rest API
     */
    Route::get('/api/v1/booking/{code}','Admin\RestBookings@getBookingsFromCode')->name('api.get.booking.code');

    Route::get('/api/v1/bookings/getAvailability/{dates}/{dz}','Admin\Bookings@ajaxGetAvailability')->name('admin.api.bookings.getAvailability');
    Route::get('/api/v1/bookings/availability/{dropzone}/{date}','Admin\RestBookings@index')->name('api.bookings.availability');
    Route::get('/api/v1/bookings/availability/{dropzone}/{date}/{people}','Admin\RestBookings@indexPeople')->name('api.bookings.availability.people');

    /*
     * Openpay WebHook
     */
    Route::post('webhooks/openpay','Admin\OnlineBooking@handleOpenpayWebhook')->name('webhook.openpay');

    /*
     * Mercado Pago WebHook
     */
    Route::post('mercadopago/webhook/skydive-cuautla','Admin\OnlineBooking@receivePayment')->name('mercado.pago.web.hook');

    /*
     * Landings
     */
    /*
     * UNAM
     */
    Route::get('/landing/vete-de-pinta', 'BasicRoutes@landingPromoUnam')->name('landing.unam');
    Route::post('/landing/vete-de-pinta', 'BasicRoutes@landingPromoUnamDo')->name('landing.unam.do');

    /**
     * Management Charts Routes
     */
    Route::get('/api/v1/seller-types', 'Admin\ApiService@apiGetSellerTypes')->name('api.get.sellerTypes');
    Route::get('/api/v1/sellers', 'Admin\ApiService@apiGetSellers')->name('api.get.sellers');
    Route::get('/api/v1/dropzones', 'Admin\ApiService@apiGetDropzones')->name('api.get.dropzones');
    Route::get('/api/v1/metrics', 'Admin\ApiService@apiGetGeneralMetrics')->name('api.get.metrics');
    Route::get('/api/v1/metrics-chart', 'Admin\ApiService@apiMetricsForCharts')->name('api.get.metrics');
});

/*
|--------------------------------------------------------------------------
| Administrator CMS Routes
|--------------------------------------------------------------------------
*/

Route::group([
    'prefix' => 'admin',
    'middleware' => ['web'],
    ], function () {
    /*
     * Login
     */
    Route::get('/auth', function(){ return redirect()->route('admin.login'); });
    Route::get('/auth/login', 'Admin@auth')->name('admin.login');
    Route::post('/auth/login', 'Admin@authDo')->name('admin.login.do');
    Route::get('/auth/logout', 'Admin@logOutDo')->name('admin.logout');
    Route::get('/mp/payments', 'Admin\MpController@receivePayment')->name('mp.receive.payment');

    /*
     * API
     */

    Route::get('/api/v1/bookings/{dropzone}/jump/{jump}','Admin\RestBookings@ajaxDropzoneJumps')->name('api.bookings.jump.get');
    Route::get('/api/v1/bookings/{dropzone}/offer/{offer}','Admin\RestBookings@ajaxDropzoneOffers')->name('api.bookings.offer.get');
    Route::get('/api/v1/jumps/{jumps}','Admin\RestBookings@getAjaxJump')->name('api.jump.get');

    /*
     * Register

    Route::get('/auth/register','Admin@register')->name('admin.register');
    Route::post('/auth/register','Admin@registerDo')->name('admin.register.do');
     */

    Route::group([
        'middleware' => 'SentinelAuth'
    ],function() {
        Route::get('/', 'Admin@main')->name('admin.home');

        /*
         * API
         */
        Route::get('/api/v1/get/bookings/{dropzone}/{date}','Admin\RestBookings@indexAdmin')->name('api.bookings.availability');
        /*
         * Reset Password
         */
        Route::get('/reset-pass', 'Admin@resetPass')->name('admin.reset');
        Route::post('/reset-pass', 'Admin@resetPassDo')->name('admin.reset.do');
        /*
        * Users
        */
        Route::get('/partner', 'Admin\Users@indexPartner')->name('admin.users.partner');
        Route::get('/partner/password/{password}', 'Admin\Users@resetPartnersPassword')->name('admin.partner.reset.passwords');
        Route::get('/users/partner', 'Admin\Users@createPartner')->name('admin.users.partner.new');
        Route::post('/users/partner', 'Admin\Users@storePartner')->name('admin.users.partner.do');
        Route::resource('/users', 'Admin\Users');
        Route::post('/users/activate', 'Admin\Users@activateUser')->name('admin.users.activateDo');
        Route::post('/users/deactivate', 'Admin\Users@deactivateUser')->name('admin.users.deactivateDo');
        Route::get('/users/print-list', 'Admin\Users@printList')->name('admin.users.printList');
        Route::get('/users/email/compose','Admin\Users@emailComposerForm')->name('admin.users.email.form');
        Route::post('/users/email/compose','Admin\Users@emailComposerDo')->name('admin.users.email.form.do');
        Route::get('/users/{users}/attach-role', 'Admin\Users@roleAdd')->name('admin.users.roleAdd');
        Route::post('/users/{users}/attach-role', 'Admin\Users@roleAddDo')->name('admin.users.roleAddDo');
        Route::get('/users/{users}/detach-role', 'Admin\Users@roleSub')->name('admin.users.roleSub');
        Route::post('/users/{users}/detach-role', 'Admin\Users@roleSubDo')->name('admin.users.roleSubDo');


        /*
         * Roles
         */
        Route::resource('/roles', 'Admin\Roles');
        Route::post('/roles/print-list', 'Admin\Roles@printList')->name('admin.roles.printList');
        Route::get('/roles/{roles}/add-permission', 'Admin\Roles@addPermission')->name('admin.roles.addPermission');
        Route::post('/roles/{roles}/add-permission', 'Admin\Roles@addPermissionDo')->name('admin.roles.addPermissionDo');
        Route::get('/roles/{roles}/sub-permission', 'Admin\Roles@subPermission')->name('admin.roles.subPermission');
        Route::post('/roles/{roles}/sub-permission', 'Admin\Roles@subPermissionDo')->name('admin.roles.subPermissionDo');

        /*
         * Dropzones
         */
        Route::get('/dropzones/{dropzone}/bookings','Admin\Dropzones@dashboard')->name('admin.dropzones.bookings');
        Route::resource('/dropzones', 'Admin\Dropzones');
        Route::post('/dropzones/{dropzones}/attach-data', 'Admin\Dropzones@attachProperty')->name('admin.dropzones.attach');
        Route::post('/dropzones/{dropzones}/detach-data', 'Admin\Dropzones@detachProperty')->name('admin.dropzones.detach');
        Route::post('/dropzones/{dropzones}/update-schedule', 'Admin\Dropzones@updateSchedules')->name('admin.dropzones.schedule.update');
        /*
         * Bookings
         */

        Route::get('/bookings/new/{dropzones}/{schedules}/{date}', 'Admin\Bookings@newBooking')->name('admin.bookings.new');
        Route::post('/bookings/new/{dropzones}/{schedules}/{date}', 'Admin\Bookings@newBookingTwo')->name('admin.bookings.new.two');

        Route::get('/bookings/all', 'Admin\Bookings@getAllBookings')->name('admin.bookings.ajax.all');
        Route::resource('/bookings', 'Admin\Bookings');

        Route::get('/mybookings', 'Admin\Bookings@myIndex')->name('admin.bookings.index.custom');
        Route::get('/mybookings/{from}/{to}', 'Admin\Bookings@myIndexDate')->name('admin.bookings.index.date');
        Route::get('/bookings/{bookings}/info', 'Admin\Bookings@info')->name('admin.bookings.info');
        Route::get('/bookings/{bookings}/info/payments', 'Admin\Bookings@payments')->name('admin.bookings.info.payments');
        Route::post('/bookings/{bookings}/info/payments', 'Admin\Bookings@paymentsDo')->name('admin.bookings.info.payments.do');
        Route::get('/bookings/{bookings}/info/payments/delete/{payments}', 'Admin\Bookings@paymentsDelete')->name('admin.bookings.info.payments.delete');
        Route::post('/bookings/{bookings}/info/payments/send-mail', 'Admin\Bookings@paymentsSendMail')->name('admin.bookings.info.payments.send-mail');
        Route::post('/bookings/{bookings}/info/payments/confirm', 'Admin\Bookings@onConfirmChange')->name('admin.bookings.info.payments.confirm');
        Route::get('/bookings/{bookings}/info/resend-mail', 'Admin\Bookings@resendMail')->name('admin.bookings.info.send-mail');
        Route::get('/bookings/{bookings}/info/resend-ss-mail', 'Admin\Bookings@sendSecondJumpMail')->name('admin.bookings.info.secondjump.send-mail');
        Route::get('/bookings/{bookings}/destroy', 'Admin\Bookings@destroy')->name('admin.bookings.destroy');
        /*
         * Unconfirmed Bookings
         */
        Route::get('/unconfirmed', 'Admin\Bookings@myIndexUnconfirmedDate')->name('admin.bookings.unconfirmed.date');

        /*
         * MercadoPago Payment
         */
        Route::post('/bookings/{bookings}/info/{payment}/mercadopago', 'Admin\Bookings@paymentDoMercadoPago')
            ->name('admin.bookings.info.payments.mercadopago');

        Route::post('/bookings/{bookings}/info/payments/oxxo', 'Admin\OnlineBooking@mercadoPagoOxxo')
            ->name('admin.bookings.info.payments.oxxo');


        /*
         *
         */

        Route::post('/bookings/create-data', 'Admin\Bookings@createData')->name('admin.bookings.createData');
        Route::post('/bookings/create-data-final', 'Admin\Bookings@createData2')->name('admin.bookings.createData2');

        Route::get('/bookings/{bookings}/customer-sub/{customers}', 'Admin\Bookings@subCustomer')->name('admin.bookings.sub.customer');
        Route::get('/bookings/{bookings}/customer-add/', 'Admin\Bookings@addCustomer')->name('admin.bookings.add.customer');

        Route::post('/bookings/{bookings}/certify', 'Admin\Bookings@certify')->name('admin.bookings.certify');
        Route::post('/bookings/{bookings}/change/{customers}', 'Admin\Bookings@changeCustomerDetails')->name('admin.bookings.change.customer');
        Route::post('/bookings/{bookings}/change-budget', 'Admin\Bookings@changeBudget')->name('admin.bookings.changes.budget');
        Route::post('/bookings/{bookings}/change-promo', 'Admin\Bookings@changePromo')->name('admin.bookings.changes.promo');
        Route::post('/bookings/{bookings}/change-dropzone', 'Admin\Bookings@changeDropzone')->name('admin.bookings.changes.dropzone');
        Route::post('/bookings/{bookings}/change-jump-type', 'Admin\Bookings@changeJumpType')->name('admin.bookings.changes.jump');
        Route::post('/bookings/{bookings}/change-jump-date', 'Admin\Bookings@changeDate')->name('admin.bookings.changes.date');
        Route::post('/bookings/{bookings}/change-jump-time', 'Admin\Bookings@changeTime')->name('admin.bookings.changes.time');
        Route::post('/bookings/{bookings}/change-comments', 'Admin\Bookings@changeComments')->name('admin.bookings.changes.comments');
        Route::post('/bookings/{bookings}/change-organizer', 'Admin\Bookings@changeOrganizer')->name('admin.bookings.changes.organizer');

        Route::get('/bookings/{bookings}/change-schedule', 'Admin\Bookings@changeSchedule')->name('admin.bookings.changes.schedule');
        Route::post('/bookings/{bookings}/change-schedule', 'Admin\Bookings@changeScheduleDo')->name('admin.bookings.changes.schedule.do');

        /*
         * BOOKING ASSOCIATED
         */
        Route::get('/associate/new', 'Admin\OnlineBooking@newBookingFrequentClient')->name('admin.associate.new');
        Route::post('/associate/new', 'Admin\OnlineBooking@newBookingFrequentClientDo')->name('admin.associate.new.do');

        /*
         * Schedules
         */
        Route::resource('/schedules', 'Admin\Schedules');

        /*
         * Exceptions
         */
        Route::resource('/exceptions','Admin\Exceptions');

        /*
         * Jumps
         */
        Route::resource('/jumps', 'Admin\Jumps');
        /*
         * Multimedia
         */
        Route::resource('/multimedia', 'Admin\MultimediaController');

        /*
         * Offers
         */
        Route::resource('/offers','Admin\Offers');

        /*
         * Promotions
         */
        Route::resource('/promotions','Admin\PromotionController');
        Route::get('/promotions/{id}/activate','Admin\PromotionController@activate')->name('admin.promotions.activate');
        Route::get('/promotions/{id}/deactivate','Admin\PromotionController@deactivate')->name('admin.promotions.deactivate');

        /*
         * Payments
         */
        Route::get('/payments/mercado-pago/{verified?}','Admin\Payments@indexMP')->name('admin.payments.mercadopago');
        Route::get('/payments/{payment}/conciliate/verify','Admin\Payments@verify')->name('admin.payments.conciliate.verify');
        Route::get('/payments/{payment}/conciliate/decline','Admin\Payments@decline')->name('admin.payments.conciliate.decline');

        Route::get('/payments/openpay/{verified?}','Admin\Payments@openPayPanel')->name('admin.payments.openpay');
        Route::get('/payments/conciliate/openpay/{from?}/{to?}','Admin\OnlineBooking@verifyAmountsWithOpenPay')->name('admin.payments.conciliate.openpay.date');
        Route::get('/payments/date/openpay/{from?}/{to?}','Admin\Payments@openPayPanelByDate')->name('admin.payments.openpay.date');


        /*
         * Customers
         */
        Route::resource('/customers', 'Admin\Customers');

        /*
         * Logs
         */
        Route::resource('/logs','\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');

        /*
         * Pending
         */
        Route::get('/pending','Admin\Bookings@viewPending')->name('admin.bookings.view.pending');
        Route::get('/pending/date/{from?}/{to?}','Admin\Bookings@viewPendingByDate')->name('admin.bookings.pending.date');
        Route::get('/pending/create','Admin\Bookings@createSecondJump')->name('admin.bookings.create.pending');
        Route::post('/pending/create','Admin\Bookings@createSecondJumpDo')->name('admin.bookings.create.pending.do');
        Route::get('/pending/get-by-date','Admin\Bookings@getSecondJumpByDate')->name('admin.secondjump.get.form');
        Route::post('/pending/get-by-date','Admin\Bookings@getSecondJumpByDateDo')->name('admin.secondjump.get.form.do');

        /*
         * Import Data
         */
        Route::get('/import', 'Admin@getImportExcel')->name('admin.import.get');
        Route::post('/import', 'Admin@postImportExcel')->name('admin.import.post');

        /*
         * Import Second Jumps
         */
        Route::get('/import-sj', 'Admin@getImportExcelSJ')->name('admin.import.sj.get');
        Route::post('/import-sj', 'Admin@postImportExcelSJ')->name('admin.import.sj.post');


        /*
         * Set Schedules
         */
        Route::get('/set-schedules', 'Admin@getSetSchedules')->name('admin.setSchedule.get');
        Route::post('/set-schedules', 'Admin@postSetSchedules')->name('admin.setSchedule.post');
        /*
         * Set Exceptions
        */
        Route::get('/set-exceptions', 'Admin@setExceptionsGet')->name('admin.setException.get');
        Route::post('/set-exceptions', 'Admin@setExceptionsPost')->name('admin.setException.post');
        /*
         * Set Organizer Data
         */
        Route::get('/set-organizer-data', 'Admin@setOrganizerData')->name('admin.set.organizer.data');

        /*
         * Get FREQUENT / DIVER / STAFF DATA
         */
        Route::get('/frequent/get-by-date','Admin\Bookings@getFrequentByDate')->name('admin.frequent.get.form');
        Route::post('/frequent/get-by-date','Admin\Bookings@getFrequentByDateDo')->name('admin.frequent.get.form.do');
        /*
         * Dashboards
         */
        Route::get('/month/{dropzone?}', 'Admin@mainMonth')->name('admin.month');
        Route::get('/search/{dropzone}/{week?}', 'Admin@mainDz')->name('admin.dz');
        Route::get('/search/{dropzone}/date/{date}', 'Admin@viewDate')->name('admin.bookings.view.date');
        Route::get('/search/{dropzone}/date/{date}/send-reminder', 'Admin\Bookings@sendReminder')->name('admin.bookings.mail.reminder');
        Route::get('/search/{dropzone}/date/{date}/send-sms-reminder', 'Admin\Bookings@sendSmsReminder')->name('admin.bookings.sms.reminder');
        Route::get('/search/{dropzone}/date/{date}/generate-pdf', 'Admin@generateDateFiles')->name('admin.bookings.view.date.generate.files');
        Route::get('/search/{dropzone}/date/{date}/generate-csv', 'Admin@generateDateCsv')->name('admin.bookings.view.date.generate.csv');
        Route::get('/search/{dropzone}/hour/{date}/{hour}', 'Admin@viewHour')->name('admin.bookings.view.time');
        Route::get('/search/{dropzone}/range/{dateStart}/{dateEnds}', 'Admin@viewDateRange')->name('admin.bookings.view.date.range');
        Route::post('/search-booking-code', 'Admin@searchCode')->name('admin.search.booking.code');
        Route::get('/search-booking-name', 'Admin@searchName')->name('admin.search.booking.name');

        /*
         * Agency Dashboard
         */
        Route::get('/agency/{dropzone?}', 'Admin@agencyMonth')->name('agency.month');
        Route::get('/agency/new/{dropzones}/{schedules}/{date}', 'Admin@agencyNewBooking')->name('agency.bookings.new');
        Route::post('/agency/new/{dropzones}/{schedules}/{date}', 'Admin@agencyNewBookingTwo')->name('agency.bookings.new.two');
        Route::post('/agency/create-data-final', 'Admin@agencyNewBookingThree')->name('agency.bookings.create');

        /*
         * Partners Dashboard
         */
        Route::get('/partner/{dropzone?}/{week?}', 'Admin@partnersMonth')->name('partner.month');
        Route::get('/partner/new/{dropzones}/{schedules}/{date}', 'Admin@partnersNewBooking')->name('partner.bookings.new');
        Route::post('/partner/new/{dropzones}/{schedules}/{date}', 'Admin@partnersNewBookingTwo')->name('partner.bookings.new.two');
        Route::post('/partner/create-data-final', 'Admin@partnersNewBookingThree')->name('partner.bookings.create');


        /*
         * Second Jump Dashboard
         */
        Route::get('/second-jump', 'Admin@sjMain')->name('secondjump.main');
        Route::post('/second-jump', 'Admin@sjMainDo')->name('secondjump.main.do');

        /*
         * Diver Check Status Dashboard
         */
        Route::get('/divers','Admin@checkDiverMain')->name('check.diver.main');
        Route::get('/divers/{code}','Admin@checkDiverInfo')->name('check.diver.check');
        Route::post('/divers/{code}/add-ticket','Admin@checkDiverAdd')->name('check.diver.add');
        Route::post('/divers/{code}/remove-ticket','Admin@checkDiverRemove')->name('check.diver.remove');
        Route::get('/divers/{code}/re-sendMail','Admin@reSendSJMail')->name('check.diver.email.resend');

        /*
         * OpenPay Receipt Generators
         */
        Route::get('/openpay/receipts/generate/{dropzone}/{date}','Admin\OnlineBooking@generatePdfReceipts')->name('openpay.receipts.view');
        Route::get('/openpay/receipts/optain/{dropzone}/{date}','Admin\OnlineBooking@generateOpenPayReceiptsByDate')->name('openpay.receipts.get');

        /*
         * File Download Users
         */
        Route::get('/download-files/{dropzone}/{date}', 'Admin@downloadFilesDate')->name('admin.download.files.date');

        /*
         * Frequent Client Panel
         */
        Route::get('/frequents','Admin@checkFrequentMain')->name('check.frequent.main');

        /**
         * Management
         */
        Route::get('/management', 'Admin\Management@index')->name('management.portal');
        Route::get('/management/mybookings', 'Admin\Management@myBookingIndex')->name('management.portal.mybooking.main');
        Route::get('/management/mybookings/{seller}/{from}/{to}', 'Admin\Management@myBookingIndexDate')->name('management.portal.mybooking.filtered');
        Route::get('/jump-consolidation', 'Admin\Management@reactJumpConsolidation')->name('management.jump.consolidation');

        /**
         * Admin API
         */
        
        Route::post('/api/v1/booking-customers', 'Admin\ApiService@apiPostUpdateCustomerStatus')->name('api.post.update.bookings.list');
        Route::get('/api/v1/booking-customers/{dropzone?}/{date?}', 'Admin\ApiService@apiGetBookingsList')->name('api.get.bookings.list');
        
    });

});
