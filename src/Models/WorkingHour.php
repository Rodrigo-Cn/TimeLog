<?php

namespace App\Models;

use Exception;

class WorkingHour extends Model
{
    protected static string $table = 'working_hours';

    protected static array $fillable = [
        'id', 
        'user_id',
        'work_date',
        'time1',
        'time2',
        'time3',
        'time4',
        'worked_time',
    ];

    public function verifyWorkedTime(): ?string
    {
        for ($i = 1; $i <= 4; $i++) {
            if (empty($this->values["time{$i}"])) {
                return "time{$i}";
            }
        }

        throw new Exception('O limite de 4 registros de ponto já foi atingido.');
    }
}