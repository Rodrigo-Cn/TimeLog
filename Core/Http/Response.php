<?php

namespace Core\Http;

class Response
{
    public const CONTINUE = 100;
    public const SWITCHING_PROTOCOLS = 101;

    public const OK = 200;
    public const CREATED = 201;
    public const ACCEPTED = 202;
    public const NO_CONTENT = 204;

    public const MOVED_PERMANENTLY = 301;
    public const FOUND = 302;
    public const SEE_OTHER = 303;
    public const NOT_MODIFIED = 304;

    public const BAD_REQUEST = 400;
    public const UNAUTHORIZED = 401;
    public const FORBIDDEN = 403;
    public const NOT_FOUND = 404;
    public const METHOD_NOT_ALLOWED = 405;
    public const CONFLICT = 409;
    public const UNPROCESSABLE_ENTITY = 422;
    public const TOO_MANY_REQUESTS = 429;

    public const INTERNAL_SERVER_ERROR = 500;
    public const NOT_IMPLEMENTED = 501;
    public const BAD_GATEWAY = 502;
    public const SERVICE_UNAVAILABLE = 503;

    public const STATUS_TEXT = [
        self::CONTINUE => 'Continue',
        self::SWITCHING_PROTOCOLS => 'Switching Protocols',
        self::OK => 'OK',
        self::CREATED => 'Created',
        self::ACCEPTED => 'Accepted',
        self::NO_CONTENT => 'No Content',
        self::MOVED_PERMANENTLY => 'Moved Permanently',
        self::FOUND => 'Found',
        self::SEE_OTHER => 'See Other',
        self::NOT_MODIFIED => 'Not Modified',
        self::BAD_REQUEST => 'Bad Request',
        self::UNAUTHORIZED => 'Unauthorized',
        self::FORBIDDEN => 'Forbidden',
        self::NOT_FOUND => 'Not Found',
        self::METHOD_NOT_ALLOWED => 'Method Not Allowed',
        self::CONFLICT => 'Conflict',
        self::UNPROCESSABLE_ENTITY => 'Unprocessable Entity',
        self::TOO_MANY_REQUESTS => 'Too Many Requests',
        self::INTERNAL_SERVER_ERROR => 'Internal Server Error',
        self::NOT_IMPLEMENTED => 'Not Implemented',
        self::BAD_GATEWAY => 'Bad Gateway',
        self::SERVICE_UNAVAILABLE => 'Service Unavailable',
    ];

    private array $headers = [];

    private string $content = '';

    private int $statusCode = self::OK;

    private string $statusText = 'OK';

    private string $protocolVersion = '1.0';

    public function __construct(mixed $content = '', int $statusCode = self::OK, array $headers = [])
    {
        $this->setContent($content);
        $this->setStatusCode($statusCode);

        foreach ($headers as $name => $value) {
            if (is_int($name)) {
                $this->headers[] = $value;
                continue;
            }

            $this->header((string) $name, (string) $value);
        }
    }

    public function setContent(mixed $content): self
    {
        $this->content = (string) $content;

        return $this;
    }

    public function header(string $name, string $value): self
    {
        $this->headers[] = "{$name}: {$value}";

        return $this;
    }

    public function setStatusCode(int $statusCode): self
    {
        $this->statusCode = $statusCode;
        $this->statusText = self::setStatusText($statusCode);

        return $this;
    }

    public static function setStatusText(int $statusCode): string
    {
        return self::STATUS_TEXT[$statusCode] ?? 'Unknown Status';
    }

    public function send() 
    {
        $this->sendHeaders();
        $this->sendContent();
    }

    public function sendHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        foreach ($this->headers as $header) {
            header($header, false, $this->statusCode);
        }
    }

    public function sendContent(): void
    {
        echo $this->content;
    }
}
