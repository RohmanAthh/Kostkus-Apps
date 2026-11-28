<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('kostkus:generate-invoices')->dailyAt('00:10');
Schedule::command('kostkus:apply-late-fees')->dailyAt('00:20');
Schedule::command('kostkus:daily-reminders')->dailyAt('08:00');
Schedule::command('kostkus:daily-reminders --purge-ktp')->weeklyOn(1, '02:00');
Schedule::command('sanctum:prune-expired --hours=24')->dailyAt('03:00');
