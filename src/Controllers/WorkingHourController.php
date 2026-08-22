<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\WorkingHour;
use Core\Validation\Validator;
use Core\Session\Session;
use Carbon\Carbon;
use Exception;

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

    public function monthReport()
    {
        $rules = [];

        if (!empty($_GET['user_id'])) {
            $rules['user_id'] = ['string'];
        }

        if (!empty($_GET['date'])) {
            $rules['date'] = ['string'];
        }

        $validator = new Validator($rules, $_GET);

        if (!empty($rules) && $validator->fails()) {
            $this->session->flash('error', 'Filtro aplicado está no formato incorreto!');
            redirect('/month/report');
        } else if (!empty($_GET) && $validator->passes()) {
            $workingHoursReport = (new WorkingHour())
                ->select()
                ->where(!empty($_GET['user_id']) ? ['user_id' => $_GET['user_id']] : [])
                ->between(
                    'work_date',
                    !empty($_GET['date']) ? [
                        "{$_GET['date']}-01",
                        date('Y-m-t', strtotime("{$_GET['date']}-01"))
                    ] : [
                        date('Y-m-01'),
                        date('Y-m-t')
                    ]
                )
                ->get();
        } else {
            $workingHoursReport = (new WorkingHour())
                ->select()
                ->where(!empty($_GET['user_id']) ? ['user_id' => $_GET['user_id']] : [])
                ->between(
                    'work_date',
                    !empty($_GET['date']) ? [
                        "{$_GET['date']}-01",
                        date('Y-m-t', strtotime("{$_GET['date']}-01"))
                    ] : [
                        date('Y-m-01'),
                        date('Y-m-t')
                    ]
                )
                ->get();
        }

        $users = (new User())
            ->select('id, name')
            ->where([
                'is_Admin' => 0
            ])
            ->get();

        foreach ($workingHoursReport as $workingHour) {
            $dateForm = Carbon::parse($workingHour->work_date)
                ->locale('pt_BR');
            $workingHour->work_date = $dateForm->translatedFormat('d \d\e F \d\e Y');

            $workingHour->worked_time = $workingHour->worked_time
                ? gmdate('H:i:s', $workingHour->worked_time)
                : '00:00:00';
        }

        response(render('month_report', [
            'workingHoursReport' => $workingHoursReport,
            'users' => $users,
        ]))->send();
    }

    public function manageReport()
    {
        $employees = (new User())
            ->select('id, name')
            ->where(['is_admin' => 0])
            ->get();

        $monthWorkingHours = (new WorkingHour())
            ->select()
            ->between('work_date', [date('Y-m-01'), date('Y-m-t')])
            ->get();

        $todayWorkingHours = (new WorkingHour())
            ->select()
            ->where(['work_date' => date('Y-m-d')])
            ->get();

        $employeesWithClockIn = array_flip(array_map(
            fn(WorkingHour $workingHour) => $workingHour->user_id,
            $todayWorkingHours
        ));

        $absentEmployees = array_values(array_filter(
            $employees,
            fn(User $employee) => !isset($employeesWithClockIn[$employee->id])
        ));

        $monthWorkedSeconds = array_sum(array_map(
            fn(WorkingHour $workingHour) => (int) $workingHour->worked_time,
            $monthWorkingHours
        ));

        response(render('manage_report', [
            'employees' => $employees,
            'absentEmployees' => $absentEmployees,
            'monthWorkedSeconds' => $monthWorkedSeconds,
        ]))->send();
    }
}
