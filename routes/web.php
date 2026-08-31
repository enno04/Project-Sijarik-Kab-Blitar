<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\QuestionnaireForm;

Route::get('/', QuestionnaireForm::class)->name('home');
