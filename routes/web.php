<?php

use App\Http\Controllers\Admin\dasboardController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\AuthGoogle\authgoogleController;
use App\Http\Controllers\User\landingController;
use App\Http\Controllers\User\orderController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\shopController;
use App\Http\Controllers\User\profileController;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Mailer\Transport\RoundRobinTransport;

// صفحات الموقع كلها صارت بـ Next.js، والراوتات بـ api.php
