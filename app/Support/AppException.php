<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;
use Throwable;

final class AppException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly int $statusCode = 400,
        private readonly mixed $details = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getDetails(): mixed
    {
        return $this->details;
    }

    public static function badRequest(string $message, mixed $details = null): self
    {
        return new self($message, 400, $details);
    }

    public static function unauthorized(string $message = 'Unauthorized'): self
    {
        return new self($message, 401);
    }

    public static function forbidden(string $message = 'Forbidden'): self
    {
        return new self($message, 403);
    }

    public static function notFound(string $message = 'Resource not found'): self
    {
        return new self($message, 404);
    }

    public static function conflict(string $message, mixed $details = null): self
    {
        return new self($message, 409, $details);
    }
}
