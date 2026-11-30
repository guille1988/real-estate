<?php

declare(strict_types=1);

use App\Data\AbstractData;
use Illuminate\Foundation\Http\FormRequest;

arch('every data object extends AbstractData, which gives it from() and toArray().')
    ->expect('App\Data')
    ->classes()
    ->toExtend(AbstractData::class)
    ->ignoring(AbstractData::class);

arch('neither a data object nor a form request authorizes.')
    ->expect(['App\Data', 'App\Http\Requests'])
    ->not->toHaveMethod('authorize');

arch('a form request only validates and builds its data object.')
    ->expect('App\Http\Requests')
    ->toExtend(FormRequest::class)
    ->toHaveSuffix('Request');
