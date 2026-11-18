<?php

use Illuminate\Support\Facades\Route;

Route::fallback(fn() => redirect('/admin/dashboard'));

include 'admin.php';
include 'cashier.php';

