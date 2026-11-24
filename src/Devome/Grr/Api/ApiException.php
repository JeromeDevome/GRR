<?php

namespace Devome\Grr\Api;

/**
 * Erreur métier de l'API, transformée en réponse JSON par ApiExceptionListener :
 * { "error": { "code": "...", "message": "...", "details": {...} } }
 *
 * Le code est stable (destiné aux applications clientes) ; le message est lisible par un humain.
 */
final class ApiException extends \RuntimeException
{
    /**
     * @param array<string, mixed> $details
     * @param array<string, string> $headers
     */
    public function __construct(
        private readonly int $status,
        private readonly string $errorCode,
        string $message,
        private readonly array $details = [],
        private readonly array $headers = [],
    ) {
        parent::__construct($message);
    }

    public static function badRequest(string $code, string $message, array $details = []): self
    {
        return new self(400, $code, $message, $details);
    }

    public static function unauthorized(string $code = 'unauthenticated', string $message = 'Authentification requise.'): self
    {
        return new self(401, $code, $message, [], ['WWW-Authenticate' => 'Bearer realm="GRR"']);
    }

    public static function forbidden(string $code, string $message, array $details = []): self
    {
        return new self(403, $code, $message, $details);
    }

    public static function notFound(string $message = 'Ressource introuvable.'): self
    {
        return new self(404, 'not_found', $message);
    }

    public static function conflict(string $code, string $message, array $details = []): self
    {
        return new self(409, $code, $message, $details);
    }

    public static function unprocessable(string $code, string $message, array $details = []): self
    {
        return new self(422, $code, $message, $details);
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /** @return array<string, mixed> */
    public function getDetails(): array
    {
        return $this->details;
    }

    /** @return array<string, string> */
    public function getHeaders(): array
    {
        return $this->headers;
    }
}
