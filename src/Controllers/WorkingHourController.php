<?php

namespace App\Controllers;

use App\Models\WorkingHour;
use Core\Session\Session;
use Exception;
use Throwable;

class WorkingHourController
{
    public function __construct(
        private Session $session
    ) {}

    public function store()
    {
        try {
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
                    'worked_time' => 0,
                    'time1' => date('H:i:s')
                ]);

                $workingHourToday->insert();
            } else {
                $newWorkedTime = $workingHourToday->verifyWorkedTime();

                $workingHourToday->worked_time = $workingHourToday->getWorkedSeconds();;

                $workingHourToday->$newWorkedTime = date('H:i:s');

                $workingHourToday->update();
            }

            $this->session->flash('success', 'Ponto registrado com sucesso!');
        } catch (Exception $e) {
            $this->session->flash('error', 'Ocorreu um erro ao registrar ponto!');
        }

        require redirect('/');
    }
}