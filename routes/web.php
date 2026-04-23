<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get("/", [AuthController::class, "ShowLoginPage"])->name("LoginPage");
Route::post('login', [AuthController::class, "loginUser"])->name("LoginUser");
Route::get("/register", [AuthController::class, "showRegisterPage"])->name("RegisterPage");
Route::post('register/user', [AuthController::class, "registerUser"])->name("RegisterUser");
Route::get("homepage", [AuthController::class, "showDashboardPage"])->name("DashboardPage");
Route::get('logout', [AuthController::class, "logoutUser"])->name("LogoutUser");

Route::get("/personal-info", [ApplicationController::class, "showInfoPage"])->name("PersonalInfo");
Route::post("/save-info", [ApplicationController::class, "SavePersonalInfo"])->name("SaveInfo");

