<?php
// =======================================================
// TOÀN BỘ ĐƯỜNG DẪN PHÂN HỆ QUẢN TRỊ
// =======================================================

// 1. Tuyến đường cho Dashboard & Báo cáo Report
Route::get('/admin/dashboard', 'DashboardController@index');
Route::get('/admin/dashboard/maintenance-detail', 'DashboardController@getMaintenanceRoomsDetail');

// 2. Tuyến đường CRUD thành viên
Route::get('/admin/users', 'AdminController@listUsers');
Route::get('/admin/users/delete/{id}', 'AdminController@deleteUser');

// 3. Tuyến đường CRUD Homestay
Route::post('/admin/homestays/create', 'AdminController@createHomestay');
Route::post('/admin/homestays/edit/{id}', 'AdminController@updateHomestay');

// 4. Tuyến đường xử lý phê duyệt đơn đặt phòng
Route::get('/admin/bookings/approve/{id}', 'AdminController@approveBooking');
Route::get('/admin/bookings/cancel/{id}', 'AdminController@cancelBooking');