<?php

namespace Devome\Grr\Api;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Sous /api/v1 : toute erreur devient une réponse JSON
 * { "error": { "code": "...", "message": "...", "details": {...} } }
 * y compris les 404/405 du routeur et les interruptions du code legacy (fatal_error…).
 *
 * Priorité supérieure à PageInterruptionListener (4096), qui produirait une page HTML.
 */
final class ApiExceptionListener
{
    private const HTTP_CODES = [
        400 => 'bad_request',
        401 => 'unauthenticated',
        403 => 'forbidden',
        404 => 'not_found',
        405 => 'method_not_allowed',
        406 => 'not_acceptable',
        409 => 'conflict',
        415 => 'unsupported_media_type',
        422 => 'unprocessable',
        429 => 'too_many_requests',
    ];

    public function __construct(
        #[Autowire('%kernel.debug%')]
        private readonly bool $debug = false,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public static function isApiRequest(Request $request): bool
    {
        return (bool) preg_match('#(^|/)api/v\d+(/|$)#', $request->getPathInfo());
    }

    #[AsEventListener(event: KernelEvents::EXCEPTION, priority: 8192)]
    public function onException(ExceptionEvent $event): void
    {
        if (!self::isApiRequest($event->getRequest())) {
            return;
        }

        $exception = $event->getThrowable();
        $details = [];
        $headers = [];

        if ($exception instanceof ApiException) {
            $status = $exception->getStatus();
            $code = $exception->getErrorCode();
            $message = $exception->getMessage();
            $details = $exception->getDetails();
            $headers = $exception->getHeaders();
        } elseif ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();
            $code = self::HTTP_CODES[$status] ?? 'http_error';
            $message = $exception->getMessage() !== '' ? $exception->getMessage() : 'Erreur HTTP '.$status.'.';
            $headers = $exception->getHeaders();
        } else {
            $status = 500;
            $code = 'internal_error';
            $message = 'Erreur interne du serveur GRR.';
            $this->logger?->error('GRR API : '.$exception->getMessage(), ['exception' => $exception]);
            if ($this->debug) {
                $details = ['exception' => get_class($exception), 'message' => $exception->getMessage()];
            }
        }

        // Le code legacy a pu poser des en-têtes natifs (cookie de session…) : ils n'ont rien à faire ici
        if (!headers_sent()) {
            header_remove();
        }

        $payload = ['error' => ['code' => $code, 'message' => $message]];
        if ($details !== []) {
            $payload['error']['details'] = $details;
        }

        $response = new JsonResponse($payload, $status, $headers);
        $event->allowCustomResponseCode();
        $event->setResponse($response);
        $event->stopPropagation();
    }

    #[AsEventListener(event: KernelEvents::RESPONSE, priority: -64)]
    public function onResponse(ResponseEvent $event): void
    {
        if (!self::isApiRequest($event->getRequest())) {
            return;
        }

        $headers = $event->getResponse()->headers;
        $headers->set('Cache-Control', 'no-store');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-GRR-API-Version', '1');
    }
}
