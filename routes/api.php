<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public API Routes
Route::get('/v1/booking/{code}', 'Admin\RestBookings@getBookingsFromCode')->name('api.get.booking.code');
Route::get('/v1/booking4App/{code}', 'Admin\RestBookings@getBookingsFromCode4App')->name('api.get.booking4app.code');
Route::get('/v1/bookinginvites4App/{code}', 'Admin\RestBookings@getBookingsInvitesFromCode4App')->name('api.get.bookinginvites4app.code');
Route::get('/v1/bookingpayments4App/{code}', 'Admin\RestBookings@getBookingsPaymentsFromCode4App')->name('api.get.bookingpayments4app.code');
Route::get('/v1/bookingtotals4App/{code}', 'Admin\RestBookings@getBookingsTotalsFromCode4App')->name('api.get.bookingtotals4app.code');
Route::get('/v1/bookingtotals4Divers/{code}', 'Admin\RestBookings@getBookingsTotalsFromCode4Divers')->name('api.get.bookingtotals4Divers.code');
Route::get('/v1/bookingpayments4Divers/{code}', 'Admin\RestBookings@getBookingsPaymentsFromCode4Divers')->name('api.get.bookingpayments4Divers.code');
Route::get('/v1/bookingredimidos4Divers/{code}', 'Admin\RestBookings@getBookingsRedimidosFromCode4Divers')->name('api.get.bookingredimidos4Divers.code');
Route::get('/v1/bookingxredimir4Divers/{code}', 'Admin\RestBookings@getBookingsxRedimirFromCode4Divers')->name('api.get.bookingxredimir4Divers.code');

// OneSignal Notifications
Route::get('/v1/notifica4App/{message}/{segments}/{filters}', 'Admin\RestBookings@sendMessage')->name('api.get.sendMessage');

// Availability
Route::get('/v1/bookings/getAvailability/{dates}/{dz}', 'Admin\Bookings@ajaxGetAvailability')->name('api.bookings.getAvailability');
Route::get('/v1/bookings/availability/{dropzone}/{date}', 'Admin\RestBookings@index')->name('api.bookings.availability');
Route::get('/v1/bookings/availability/{dropzone}/{date}/{people}', 'Admin\RestBookings@indexPeople')->name('api.bookings.availability.people');

// Management API
Route::get('/v1/seller-types', 'Admin\ApiService@apiGetSellerTypes')->name('api.get.sellerTypes');
Route::get('/v1/sellers', 'Admin\ApiService@apiGetSellers')->name('api.get.sellers');
Route::get('/v1/dropzones', 'Admin\ApiService@apiGetDropzones')->name('api.get.dropzones');
Route::get('/v1/metrics', 'Admin\ApiService@apiGetGeneralMetrics')->name('api.get.metrics');
Route::get('/v1/metrics-chart', 'Admin\ApiService@apiMetricsForCharts')->name('api.get.metrics.chart');

// Booking Customers
Route::post('/v1/booking-customers', 'Admin\ApiService@apiPostUpdateCustomerStatus')->name('api.post.update.bookings.list');
Route::get('/v1/booking-customers/{dropzone?}/{date?}', 'Admin\ApiService@apiGetBookingsList')->name('api.get.bookings.list');

// Admin API Routes (require authentication)
Route::middleware('auth:api')->group(function () {
    Route::get('/v1/get/bookings/{dropzone}/{date}', 'Admin\RestBookings@indexAdmin')->name('api.bookings.availability.admin');
    Route::get('/v1/bookings/{dropzone}/jump/{jump}', 'Admin\RestBookings@ajaxDropzoneJumps')->name('api.bookings.jump.get');
    Route::get('/v1/bookings/{dropzone}/offer/{offer}', 'Admin\RestBookings@ajaxDropzoneOffers')->name('api.bookings.offer.get');
    Route::get('/v1/jumps/{jumps}', 'Admin\RestBookings@getAjaxJump')->name('api.jump.get');
});
