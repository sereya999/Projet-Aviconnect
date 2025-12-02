<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function system()
    {
        $systemStats = [
            'serverLoad' => sys_getloadavg(),
            'memoryUsage' => memory_get_usage(true),
            'diskUsage' => disk_free_space('/'),
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version()
        ];

        return view('dashboard.super-admin.system', compact('systemStats'));
    }

    public function performance()
    {
        return view('dashboard.super-admin.performance');
    }
}