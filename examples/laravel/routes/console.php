<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('orders:cancel-old --days=3')->dailyAt('01:00');
