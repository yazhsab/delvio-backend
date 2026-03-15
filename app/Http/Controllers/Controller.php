<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;

abstract class Controller
{
    public $perPage = 10;

    public function readalbeError($validator)
    {
        return Arr::first(Arr::flatten($validator->messages()->get('*')));
    }
}
