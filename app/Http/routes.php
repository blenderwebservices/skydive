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

        Route::get('/reservaçcion', 'Admin\PaypalController@select')->name('paypal.calendar');
        Route::get('/reservacion/seleccionar-fechas', 'Admin\PaypalController@index')->name('paypal.calendar');
        Route::get('/reservacion/{bookings?}/estado', 'Admin\PaypalController@getPaymentProcessDo')->name('paypal.status');

        Route::get('/reservacion/nueva/{dropzone}/{fecha}/{hora}', 'Admin\PaypalController@create')->name('paypal.form');
        Route::post('/reservacion/nueva', 'Admin\PaypalController@postPaymentProcess')->name('paypal.form.do');

        Route::get('/reservacion/{bookings}/edit', 'Admin\PaypalController@edit')->name('paypal.form.edit');
        Route::post('/reservacion/{bookings}/edit', 'Admin\PaypalController@update')->name('paypal.form.edit.do');
        Route::get('/reservacion/{bookings?}/confirm', 'Admin\PaypalController@ConfirmPlaceholder')->name('paypal.confirm.placeholder');
        Route::get('/reservacion/{bookings}/confirm', 'Admin\PaypalController@Confirm')->name('paypal.confirm');
        Route::post('/reservacion/{bookings?}/payment', 'Admin\PaypalController@confirmPaymentPlaceholder')->name('paypal.confirm.do.placeholder');
        Route::get('/reservacion/{bookings}/payment', 'Admin\PaypalController@confirmPayment')->name('paypal.confirm.do');
        Route::get('/reservacion/{bookings}/payment/mercadopago/{desc}/{qty}/{price}', 'Admin\MpController@sendPaymentRequest')->name('mercadopago.payment.do');
        Route::get('/reservacion/{bookings}/procesar', 'Admin\PaypalController@getPaymentProcess')->name('paypal.proceed');
        Route::get('/reservacion/success', 'Admin\PaypalController@success')->name('paypal.success');
        Route::get('/reservacion/failed', 'Admin\PaypalController@failed')->name('paypal.failed');
        Route::get('/reservacion/{bookings}/info-bancaria', 'Admin\PaypalController@showBankData')->name('paypal.bank.info');

        Route::get('/mi-reserva', 'Admin\PaypalController@showBankData')->name('my.booking.info');
        Route::get('/mi-reserva⁄{bookings}', 'Admin\PaypalController@showBankData')->name('my.booking.info.view');
        Route::get('/mi-reserva⁄{bookings}/actualizar', 'Admin\PaypalController@showBankData')->name('my.booking.info.edit');
        Route::post('/mi-reserva⁄{bookings}/actualizar', 'Admin\PaypalController@showBankData')->name('my.booking.info.update');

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
        Route::get('/api/v1/booking/{code}', 'Admin\RestBookings@getBookingsFromCode')->name('api.get.booking.code');
        Route::get('/api/v1/booking4App/{code}', 'Admin\RestBookings@getBookingsFromCode4App')->name('api.get.booking4app.code');
        Route::get('/api/v1/bookinginvites4App/{code}', 'Admin\RestBookings@getBookingsInvitesFromCode4App')->name('api.get.bookinginvites4app.code');
        Route::get('/api/v1/bookingpayments4App/{code}', 'Admin\RestBookings@getBookingsPaymentsFromCode4App')->name('api.get.bookingpayments4app.code');
        Route::get('/api/v1/bookingtotals4App/{code}', 'Admin\RestBookings@getBookingsTotalsFromCode4App')->name('api.get.bookingtotals4app.code');
        Route::get('/api/v1/bookingtotals4Divers/{code}', 'Admin\RestBookings@getBookingsTotalsFromCode4Divers')->name('api.get.bookingtotals4Divers.code');
        Route::get('/api/v1/bookingpayments4Divers/{code}', 'Admin\RestBookings@getBookingsPaymentsFromCode4Divers')->name('api.get.bookingpayments4Divers.code');
        Route::get('/api/v1/bookingredimidos4Divers/{code}', 'Admin\RestBookings@getBookingsRedimidosFromCode4Divers')->name('api.get.bookingredimidos4Divers.code');
        Route::get('/api/v1/bookingxredimir4Divers/{code}', 'Admin\RestBookings@getBookingsxRedimirFromCode4Divers')->name('api.get.bookingxredimir4Divers.code');

    /* Envio de Mensajes a OneSignal */
        Route::get('/api/v1/notifica4App/{message}/{segments}/{filters}', 'Admin\RestBookings@sendMessage')->name('api.get.sendMessage');

        Route::get('/api/v1/bookings/getAvailability/{dates}/{dz}', 'Admin\Bookings@ajaxGetAvailability')->name('api.bookings.getAvailability');
        Route::get('/api/v1/bookings/availability/{dropzone}/{date}', 'Admin\RestBookings@index')->name('api.bookings.availability');
        Route::get('/api/v1/bookings/availability/{dropzone}/{date}/{people}', 'Admin\RestBookings@indexPeople')->name('api.bookings.availability.people');

    /*
     * Openpay WebHook
     */
        Route::post('webhooks/openpay', 'Admin\OnlineBooking@handleOpenpayWebhook')->name('webhook.openpay');

    /*
     * Mercado Pago WebHook
     */
        Route::post('mercadopago/webhook/skydive-cuautla', 'Admin\OnlineBooking@receivePayment')->name('mercado.pago.web.hook');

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
        Route:: get('/api/v1/metrics', 'Admin\ApiService@apiGetGeneralMetrics')->name('api.get.metrics');
        Route::get('/api/v1/metrics-chart', 'Admin\ApiService@apiMetricsForCharts')->name('api.get.metrics');

    /**
     *
     */
        Route::post('/api/v1/booking-customers', 'Admin\ApiService@apiPostUpdateCustomerStatus')->name('api.post.update.bookings.list');
        Route::get('/api/v1/booking-customers/{dropzone?}/{date?}', 'Admin\ApiService@apiGetBookingsList')->name('api.get.bookings.list');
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
        Route::get('/auth', function () {
            return redirect()->route('login');
        });
        Route::get('/auth/login', 'Admin@auth')->name('login');
        Route::post('/auth/login', 'Admin@authDo')->name('login.do');
        Route::get('/auth/logout', 'Admin@logOutDo')->name('logout');
        Route::get('/mp/payments', 'Admin\MpController@receivePayment')->name('mp.receive.payment');

    /*
     * API
     */

        Route::get('/api/v1/bookings/{dropzone}/jump/{jump}', 'Admin\RestBookings@ajaxDropzoneJumps')->name('api.bookings.jump.get');
        Route::get('/api/v1/bookings/{dropzone}/offer/{offer}', 'Admin\RestBookings@ajaxDropzoneOffers')->name('api.bookings.offer.get');
        Route::get('/api/v1/jumps/{jumps}', 'Admin\RestBookings@getAjaxJump')->name('api.jump.get');

    /*
     * Register

    Route::get('/auth/register','Admin@register')->name('register');
    Route::post('/auth/register','Admin@registerDo')->name('register.do');
     */

    
        Route::group([
        'middleware' => 'SentinelAuth'
        ], function () {
            Route::get('/', 'Admin@main')->name('home');

            /*
             * API
             */
            Route::get('/api/v1/get/bookings/{dropzone}/{date}', 'Admin\RestBookings@indexAdmin')->name('api.bookings.availability');
            /*
             * Reset Password
             */
            Route::get('/reset-pass', 'Admin@resetPass')->name('reset');
            Route::post('/reset-pass', 'Admin@resetPassDo')->name('reset.do');
            /*
            * Users
            */
            Route::get('/partner', 'Admin\Users@indexPartner')->name('users.partner');
            Route::get('/partner/password/{password}', 'Admin\Users@resetPartnersPassword')->name('partner.reset.passwords');
            Route::get('/users/partner', 'Admin\Users@createPartner')->name('users.partner.new');
            Route::post('/users/partner', 'Admin\Users@storePartner')->name('users.partner.do');
            Route::resource('/users', 'Admin\Users');
            Route::post('/users/activate', 'Admin\Users@activateUser')->name('users.activateDo');
            Route::post('/users/deactivate', 'Admin\Users@deactivateUser')->name('users.deactivateDo');
            Route::get('/users/print-list', 'Admin\Users@printList')->name('users.printList');
            Route::get('/users/email/compose', 'Admin\Users@emailComposerForm')->name('users.email.form');
            Route::post('/users/email/compose', 'Admin\Users@emailComposerDo')->name('users.email.form.do');
            Route::get('/users/{users}/attach-role', 'Admin\Users@roleAdd')->name('users.roleAdd');
            Route::post('/users/{users}/attach-role', 'Admin\Users@roleAddDo')->name('users.roleAddDo');
            Route::get('/users/{users}/detach-role', 'Admin\Users@roleSub')->name('users.roleSub');
            Route::post('/users/{users}/detach-role', 'Admin\Users@roleSubDo')->name('users.roleSubDo');


            /*
             * Roles
             */
            Route::resource('/roles', 'Admin\Roles');
            Route::post('/roles/print-list', 'Admin\Roles@printList')->name('roles.printList');
            Route::get('/roles/{roles}/add-permission', 'Admin\Roles@addPermission')->name('roles.addPermission');
            Route::post('/roles/{roles}/add-permission', 'Admin\Roles@addPermissionDo')->name('roles.addPermissionDo');
            Route::get('/roles/{roles}/sub-permission', 'Admin\Roles@subPermission')->name('roles.subPermission');
            Route::post('/roles/{roles}/sub-permission', 'Admin\Roles@subPermissionDo')->name('roles.subPermissionDo');

            /*
             * Dropzones
             */
            Route::get('/dropzones/{dropzone}/bookings', 'Admin\Dropzones@dashboard')->name('dropzones.bookings');
            Route::resource('/dropzones', 'Admin\Dropzones');
            Route::post('/dropzones/{dropzones}/attach-data', 'Admin\Dropzones@attachProperty')->name('dropzones.attach');
            Route::post('/dropzones/{dropzones}/detach-data', 'Admin\Dropzones@detachProperty')->name('dropzones.detach');
            Route::post('/dropzones/{dropzones}/update-schedule', 'Admin\Dropzones@updateSchedules')->name('dropzones.schedule.update');
            /*
             * Bookings
             */

            Route::get('/bookings/new/{dropzones}/{schedules}/{date}', 'Admin\Bookings@newBooking')->name('bookings.new');
            Route::post('/bookings/new/{dropzones}/{schedules}/{date}', 'Admin\Bookings@newBookingTwo')->name('bookings.new.two');

            Route::get('/bookings/all', 'Admin\Bookings@getAllBookings')->name('bookings.ajax.all');
            Route::resource('/bookings', 'Admin\Bookings');

            Route::get('/mybookings', 'Admin\Bookings@myIndex')->name('bookings.index.custom');
            Route::get('/mybookings/{from}/{to}', 'Admin\Bookings@myIndexDate')->name('bookings.index.date');
            Route::get('/bookings/{bookings}/info', 'Admin\Bookings@info')->name('bookings.info');
            Route::get('/bookings/{bookings}/info/payments', 'Admin\Bookings@payments')->name('bookings.info.payments');
            Route::post('/bookings/{bookings}/info/payments', 'Admin\Bookings@paymentsDo')->name('bookings.info.payments.do');
            Route::get('/bookings/{bookings}/info/payments/delete/{payments}', 'Admin\Bookings@paymentsDelete')->name('bookings.info.payments.delete');
            Route::post('/bookings/{bookings}/info/payments/send-mail', 'Admin\Bookings@paymentsSendMail')->name('bookings.info.payments.send-mail');
            Route::post('/bookings/{bookings}/info/payments/confirm', 'Admin\Bookings@onConfirmChange')->name('bookings.info.payments.confirm');
            Route::get('/bookings/{bookings}/info/resend-mail', 'Admin\Bookings@resendMail')->name('bookings.info.send-mail');
            Route::get('/bookings/{bookings}/info/resend-ss-mail', 'Admin\Bookings@sendSecondJumpMail')->name('bookings.info.secondjump.send-mail');
            Route::get('/bookings/{bookings}/destroy', 'Admin\Bookings@destroy')->name('bookings.destroy');
            /*
             * Unconfirmed Bookings
             */
            Route::get('/unconfirmed', 'Admin\Bookings@myIndexUnconfirmedDate')->name('bookings.unconfirmed.date');

            /*
             * MercadoPago Payment
             */
            Route::post('/bookings/{bookings}/info/{payment}/mercadopago', 'Admin\Bookings@paymentDoMercadoPago')
            ->name('bookings.info.payments.mercadopago');

            Route::post('/bookings/{bookings}/info/payments/oxxo', 'Admin\OnlineBooking@mercadoPagoOxxo')
            ->name('bookings.info.payments.oxxo');


            /*
             *
             */

            Route::post('/bookings/create-data', 'Admin\Bookings@createData')->name('bookings.createData');
            Route::post('/bookings/create-data-final', 'Admin\Bookings@createData2')->name('bookings.createData2');

            Route::get('/bookings/{bookings}/customer-sub/{customers}', 'Admin\Bookings@subCustomer')->name('bookings.sub.customer');
            Route::get('/bookings/{bookings}/customer-add/', 'Admin\Bookings@addCustomer')->name('bookings.add.customer');

            Route::post('/bookings/{bookings}/certify', 'Admin\Bookings@certify')->name('bookings.certify');
            Route::post('/bookings/{bookings}/change/{customers}', 'Admin\Bookings@changeCustomerDetails')->name('bookings.change.customer');
            Route::post('/bookings/{bookings}/change-budget', 'Admin\Bookings@changeBudget')->name('bookings.changes.budget');
            Route::post('/bookings/{bookings}/change-promo', 'Admin\Bookings@changePromo')->name('bookings.changes.promo');
            Route::post('/bookings/{bookings}/change-dropzone', 'Admin\Bookings@changeDropzone')->name('bookings.changes.dropzone');
            Route::post('/bookings/{bookings}/change-jump-type', 'Admin\Bookings@changeJumpType')->name('bookings.changes.jump');
            Route::post('/bookings/{bookings}/change-jump-date', 'Admin\Bookings@changeDate')->name('bookings.changes.date');
            Route::post('/bookings/{bookings}/change-jump-time', 'Admin\Bookings@changeTime')->name('bookings.changes.time');
            Route::post('/bookings/{bookings}/change-comments', 'Admin\Bookings@changeComments')->name('bookings.changes.comments');
            Route::post('/bookings/{bookings}/change-organizer', 'Admin\Bookings@changeOrganizer')->name('bookings.changes.organizer');

            Route::get('/bookings/{bookings}/change-schedule', 'Admin\Bookings@changeSchedule')->name('bookings.changes.schedule');
            Route::post('/bookings/{bookings}/change-schedule', 'Admin\Bookings@changeScheduleDo')->name('bookings.changes.schedule.do');

            /*
             * BOOKING ASSOCIATED
             */
            Route::get('/associate/new', 'Admin\OnlineBooking@newBookingFrequentClient')->name('associate.new');
            Route::post('/associate/new', 'Admin\OnlineBooking@newBookingFrequentClientDo')->name('associate.new.do');

            /*
             * Schedules
             */
            Route::resource('/schedules', 'Admin\Schedules');

            /*
             * Exceptions
             */
            Route::resource('/exceptions', 'Admin\Exceptions');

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
            Route::resource('/offers', 'Admin\Offers');

            /*
             * Promotions
             */
            Route::resource('/promotions', 'Admin\PromotionController');
            Route::get('/promotions/{id}/activate', 'Admin\PromotionController@activate')->name('promotions.activate');
            Route::get('/promotions/{id}/deactivate', 'Admin\PromotionController@deactivate')->name('promotions.deactivate');

            /*
             * Payments
             */
            Route::get('/payments/mercado-pago/{verified?}', 'Admin\Payments@indexMP')->name('payments.mercadopago');
            Route::get('/payments/{payment}/conciliate/verify', 'Admin\Payments@verify')->name('payments.conciliate.verify');
            Route::get('/payments/{payment}/conciliate/decline', 'Admin\Payments@decline')->name('payments.conciliate.decline');

            Route::get('/payments/openpay/{verified?}', 'Admin\Payments@openPayPanel')->name('payments.openpay');
            Route::get('/payments/conciliate/openpay/{from?}/{to?}', 'Admin\OnlineBooking@verifyAmountsWithOpenPay')->name('payments.conciliate.openpay.date');
            Route::get('/payments/date/openpay/{from?}/{to?}', 'Admin\Payments@openPayPanelByDate')->name('payments.openpay.date');


            /*
             * Customers
             */
            Route::resource('/customers', 'Admin\Customers');

            /*
             * Logs
             */
            Route::get('/logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index')->name('logs.index');
            /*
             * Jumps
             */
            Route::resource('/app-config', 'Admin\AppConfigs');

            /*
             * Pending
             */
            Route::get('/pending', 'Admin\Bookings@viewPending')->name('bookings.view.pending');
            Route::get('/pending/date/{from?}/{to?}', 'Admin\Bookings@viewPendingByDate')->name('bookings.pending.date');
            Route::get('/pending/create', 'Admin\Bookings@createSecondJump')->name('bookings.create.pending');
            Route::post('/pending/create', 'Admin\Bookings@createSecondJumpDo')->name('bookings.create.pending.do');
            Route::get('/pending/get-by-date', 'Admin\Bookings@getSecondJumpByDate')->name('secondjump.get.form');
            Route::post('/pending/get-by-date', 'Admin\Bookings@getSecondJumpByDateDo')->name('secondjump.get.form.do');

            /*
             * Import Data
             */
            Route::get('/import', 'Admin@getImportExcel')->name('import.get');
            Route::post('/import', 'Admin@postImportExcel')->name('import.post');

            /*
             * Import Second Jumps
             */
            Route::get('/import-sj', 'Admin@getImportExcelSJ')->name('import.sj.get');
            Route::post('/import-sj', 'Admin@postImportExcelSJ')->name('import.sj.post');


            /*
             * Set Schedules
             */
            Route::get('/set-schedules', 'Admin@getSetSchedules')->name('setSchedule.get');
            Route::post('/set-schedules', 'Admin@postSetSchedules')->name('setSchedule.post');
            /*
             * Set Exceptions
            */
            Route::get('/set-exceptions', 'Admin@setExceptionsGet')->name('setException.get');
            Route::post('/set-exceptions', 'Admin@setExceptionsPost')->name('setException.post');
            /*
             * Set Organizer Data
             */
            Route::get('/set-organizer-data', 'Admin@setOrganizerData')->name('set.organizer.data');

            /*
             * Get FREQUENT / DIVER / STAFF DATA
             */
            Route::get('/frequent/get-by-date', 'Admin\Bookings@getFrequentByDate')->name('frequent.get.form');
            Route::post('/frequent/get-by-date', 'Admin\Bookings@getFrequentByDateDo')->name('frequent.get.form.do');
            /*
             * Dashboards
             */
            Route::get('/month/{dropzone?}', 'Admin@mainMonth')->name('month');
            Route::get('/search/{dropzone}/{week?}', 'Admin@mainDz')->name('dz');
            Route::get('/search/{dropzone}/date/{date}', 'Admin@viewDate')->name('bookings.view.date');
            Route::get('/search/{dropzone}/date/{date}/send-reminder', 'Admin\Bookings@sendReminder')->name('bookings.mail.reminder');
            Route::get('/search/{dropzone}/date/{date}/send-sms-reminder', 'Admin\Bookings@sendSmsReminder')->name('bookings.sms.reminder');
            Route::get('/search/{dropzone}/date/{date}/generate-pdf', 'Admin@generateDateFiles')->name('bookings.view.date.generate.files');
            Route::get('/search/{dropzone}/date/{date}/generate-csv', 'Admin@generateDateCsv')->name('bookings.view.date.generate.csv');
            Route::get('/search/{dropzone}/hour/{date}/{hour}', 'Admin@viewHour')->name('bookings.view.time');
            Route::get('/search/{dropzone}/range/{dateStart}/{dateEnds}', 'Admin@viewDateRange')->name('bookings.view.date.range');
            Route::post('/search-booking-code', 'Admin@searchCode')->name('search.booking.code');
            Route::get('/search-booking-name', 'Admin@searchName')->name('search.booking.name');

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
            Route::get('/divers', 'Admin@checkDiverMain')->name('check.diver.main');
            Route::get('/divers/{code}', 'Admin@checkDiverInfo')->name('check.diver.check');
            Route::post('/divers/{code}/add-ticket', 'Admin@checkDiverAdd')->name('check.diver.add');
            Route::post('/divers/{code}/remove-ticket', 'Admin@checkDiverRemove')->name('check.diver.remove');
            Route::get('/divers/{code}/re-sendMail', 'Admin@reSendSJMail')->name('check.diver.email.resend');

            /*
             * OpenPay Receipt Generators
             */
            Route::get('/openpay/receipts/generate/{dropzone}/{date}', 'Admin\OnlineBooking@generatePdfReceipts')->name('openpay.receipts.view');
            Route::get('/openpay/receipts/optain/{dropzone}/{date}', 'Admin\OnlineBooking@generateOpenPayReceiptsByDate')->name('openpay.receipts.get');

            /*
             * File Download Users
             */
            Route::get('/download-files/{dropzone}/{date}', 'Admin@downloadFilesDate')->name('download.files.date');

            /*
             * Frequent Client Panel
             */
            Route::get('/frequents', 'Admin@checkFrequentMain')->name('check.frequent.main');

            /**
             * Management
             */
            Route::get('/management', 'Admin\Management@index')->name('management.portal');
            Route::get('/management/mybookings', 'Admin\Management@myBookingIndex')->name('management.portal.mybooking.main');
            Route::get('/management/mybookings/{seller}/{from}/{to}', 'Admin\Management@myBookingIndexDate')->name('management.portal.mybooking.filtered');
            Route::get('/jump-consolidation', 'Admin\Management@reactJumpConsolidation')->name('management.jump.consolidation');
        });
    });
