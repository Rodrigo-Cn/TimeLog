<?php

namespace App\Controllers;

use App\Models\WorkingHour;
use Core\Auth\Authentication;

class HomeController
{
    public function __construct() {}

    public function index()
    {
        $workingHourToday = (new WorkingHour())
            ->select()
            ->where([
                'user_id' => user()->id,
                'work_date' => date('Y-m-d')
            ])
            ->first();
        
        if(empty($workingHourToday)) {
            $workingHourToday = new WorkingHour([
                'user_id' => user()->id,
                'work_date' => date('Y-m-d'),
                ' worked_time' => 0
            ]);
        }

        echo render('home', [
            'workingHourToday' => $workingHourToday
        ]);
    }
}
