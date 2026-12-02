<?php

use App\Http\Controllers\Api\Marketing\CampaignLifecycleController;
use App\Http\Controllers\Api\Marketing\CampaignPickerOptionsController;
use Illuminate\Support\Facades\Route;


Route::post('campaigns/{campaign}/transition', [CampaignLifecycleController::class, 'transition'])
    ->whereNumber('campaign')
    ->middleware('throttle:30,1');


Route::get('campaigns/segment-options', [CampaignPickerOptionsController::class, 'segments'])
    ->middleware('throttle:60,1');

Route::get('campaigns/template-options', [CampaignPickerOptionsController::class, 'templates'])
    ->middleware('throttle:60,1');
