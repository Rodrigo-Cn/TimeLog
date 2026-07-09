<?php

declare(strict_types=1);

namespace Core\Bootstrap;

class Timezone
{
    public function handle(): void
    {
        date_default_timezone_set('America/Sao_Paulo');
        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'portuguese');
    }
}