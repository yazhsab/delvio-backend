<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('order:dispatch')->everyTenMinutes();
