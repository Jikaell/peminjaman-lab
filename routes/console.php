<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('peminjaman:check-overdue')->hourly();
