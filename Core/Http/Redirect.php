<?php

namespace Core\Http;

class Redirect extends Response
{
    public function __construct(string $url, int $statusCode = self::FOUND, array $headers = [])
    {
        parent::__construct('', $statusCode, $headers);

        $this->header('Location', $url);
    }
}
