<?php

use App\Http\Controllers\QuestionController;

Route::get('/questionnaire', [QuestionController::class, 'index'])->name('questionnaire.index');
Route::post('/questionnaire', [QuestionController::class, 'store'])->name('questionnaire.store');

