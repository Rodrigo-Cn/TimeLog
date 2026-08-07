<?php

namespace App\Models;

use DateTime;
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

    private function getPeriodSeconds(?string $start, ?string $end): int
    {
        if (empty($start)) {
            return 0;
        }

        $startTime = new DateTime($start);

        $endTime = $end
            ? new DateTime($end)
            : new DateTime();

        return $endTime->getTimestamp() - $startTime->getTimestamp();
    }

    public function getWorkedTime(): string
    {
        $seconds =
            $this->getPeriodSeconds($this->time1, $this->time2) +
            $this->getPeriodSeconds($this->time3, $this->time4);

        return gmdate('H:i:s', $seconds);
    }

    public function getWorkedSeconds(): int
    {
        $seconds =
            $this->getPeriodSeconds($this->time1, $this->time2) +
            $this->getPeriodSeconds($this->time3, $this->time4);

        return $seconds;
    }

    public function getLunchTime(): string
    {
        $seconds = $this->getPeriodSeconds($this->time2, $this->time3);

        return gmdate('H:i:s', $seconds);
    }

    public function getExitTime(): string
    {
        if(empty($this->time1)) {
            return '00:00:00';
        }

        $time = DateTime::createFromFormat('H:i:s', $this->time1);

        if ($this->time3) {
            $time->modify('+8 hours');

            $time->modify('+' . $this->getPeriodSeconds($this->time2, $this->time3) . ' seconds');
        } else {
            $time->modify('+9 hours');
        }

        return $time->format('H:i:s');
    }
}