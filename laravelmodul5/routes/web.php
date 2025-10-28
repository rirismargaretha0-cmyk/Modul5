<?php

use App\Http\Controllers\TicketController; 

Route::get('/tickets', [TicketController::class, 'index']);