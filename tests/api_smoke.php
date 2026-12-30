<?php

/**
 * Tests de l'API REST qui ne nécessitent pas de base de données :
 * routes, format JSON des erreurs, validation des données, lecture du jeton.
 *
 * Lancement : php tests/api_smoke.php
 */

use Devome\Grr\Api\ApiException;
use Devome\Grr\Api\ApiExceptionListener;
use Devome\Grr\Api\ApiInput;
use Devome\Grr\Api\ApiTokenManager;
use Devome\Grr\Api\GrrApiContext;
use Devome\Grr\Kernel;
use Symfony\Component\HttpFoundation\Request;

$projectDir = dirname(__DIR__);
$_SERVER['APP_SECRET'] = 'test-secret';
require $projectDir.'/vendor/autoload.php';

$failures = 0;
function check(bool $condition, string $label): void
{
    global $failures;
    echo ($condition ? '  ok   ' : '  FAIL ').$label.PHP_EOL;
    if (!$condition) {
        $failures++;
    }
}

function expectApiError(callable $callback, string $code, string $label): void
{
    try {
        $callback();
        check(false, $label.' (aucune erreur levée)');
    } catch (ApiException $e) {
        check($e->getErrorCode() === $code, $label.' → '.$e->getErrorCode());
    }
}

// Noyau hors debug (pour vérifier qu'aucun détail interne ne fuit) : son cache n'est pas rafraîchi
// automatiquement, on le reconstruit donc à chaque lancement.
$kernel = new Kernel('test', false);
(new Symfony\Component\Filesystem\Filesystem())->remove($kernel->getCacheDir());
$kernel->boot();
$router = $kernel->getContainer()->get('router');

echo "Routes".PHP_EOL;
foreach ([
    ['POST', '/api/v1/auth/token', 'grr_api_auth_token'],
    ['POST', '/api/v1/auth/token/verify', 'grr_api_auth_token_verify'],
    ['DELETE', '/api/v1/auth/token', 'grr_api_auth_revoke'],
    ['GET', '/api/v1/me/entries', 'grr_api_me_entries'],
    ['GET', '/api/v1/areas/12/rooms', 'grr_api_area_rooms'],
    ['GET', '/api/v1/entries', 'grr_api_entries'],
    ['POST', '/api/v1/entries', 'grr_api_entry_create'],
    ['DELETE', '/api/v1/entries/42', 'grr_api_entry_delete'],
    ['GET', '/GitHub/GRR/api/v1/rooms/3', 'subdir_grr_api_room'],
] as [$method, $path, $expected]) {
    $context = $router->getContext();
    $context->setMethod($method);
    $match = $router->match($path);
    check($match['_route'] === $expected, sprintf('%s %s → %s', $method, $path, $match['_route']));
}
$router->getContext()->setMethod('GET');
check($router->match('/jour')['_route'] === 'grr_page', 'les pages legacy (/jour) ne sont pas captées par l\'API');

echo "Erreurs JSON".PHP_EOL;
$response = $kernel->handle(Request::create('/api/v1/inexistant'));
$json = json_decode((string) $response->getContent(), true);
check($response->getStatusCode() === 404 && ($json['error']['code'] ?? null) === 'not_found', '404 du routeur au format JSON');
check($response->headers->get('Cache-Control') !== null && str_contains((string) $response->headers->get('Cache-Control'), 'no-store'), 'Cache-Control: no-store');

$response = $kernel->handle(Request::create('/api/v1/me', 'PUT'));
$json = json_decode((string) $response->getContent(), true);
check($response->getStatusCode() === 405 && ($json['error']['code'] ?? null) === 'method_not_allowed', '405 au format JSON');

// Sans base de données configurée, le démarrage échoue : l'erreur doit rester du JSON, sans détail interne.
// Sur un poste où GRR est installé et sa base joignable, l'API répond normalement : ce cas de panne ne peut pas être testé.
$response = $kernel->handle(Request::create('/api/v1/status'));
$json = json_decode((string) $response->getContent(), true);
if (is_file($projectDir.'/personnalisation/connect.inc.php')
    && $response->getStatusCode() === 200
    && is_array($json) && !isset($json['error'])
) {
    echo '  ignoré échec du démarrage legacy → JSON : base de données disponible'.PHP_EOL;
} else {
    check(in_array($response->getStatusCode(), [500, 503], true) && isset($json['error']['code']), 'échec du démarrage legacy → JSON ('.$response->getStatusCode().' '.($json['error']['code'] ?? '?').')');
    check(!isset($json['error']['details']), 'pas de détail d\'exception hors mode debug');
}
check(str_starts_with((string) $response->headers->get('Content-Type'), 'application/json'), 'Content-Type JSON');

$html = $kernel->handle(Request::create('/page-inconnue-hors-api'));
check(!str_starts_with((string) $html->headers->get('Content-Type'), 'application/json'), 'les erreurs hors API ne sont pas converties en JSON');

check(ApiExceptionListener::isApiRequest(Request::create('/GRR/api/v1/me')), 'détection API en sous-dossier');
check(!ApiExceptionListener::isApiRequest(Request::create('/apiculture/v1')), 'pas de faux positif');

echo "Jeton".PHP_EOL;
$token = ApiTokenManager::PREFIX.str_repeat('ab', 32);
check(ApiTokenManager::looksLikeToken($token), 'format de jeton accepté');
check(!ApiTokenManager::looksLikeToken('grr_xyz'), 'format de jeton refusé');
check(strlen(ApiTokenManager::hash($token)) === 64, 'empreinte SHA-256');
$request = Request::create('/api/v1/me', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer '.$token]);
check(GrrApiContext::extractBearer($request) === $token, 'en-tête Authorization: Bearer');
$request = Request::create('/api/v1/me', 'GET', [], [], [], ['REDIRECT_HTTP_AUTHORIZATION' => 'Bearer '.$token]);
check(GrrApiContext::extractBearer($request) === $token, 'REDIRECT_HTTP_AUTHORIZATION (Apache + PHP-FPM)');
$request = Request::create('/api/v1/me', 'GET', [], [], [], ['HTTP_X_GRR_TOKEN' => $token]);
check(GrrApiContext::extractBearer($request) === $token, 'repli X-GRR-Token');
check(GrrApiContext::extractBearer(Request::create('/api/v1/me')) === null, 'pas de jeton');

echo "Validation des réservations".PHP_EOL;
date_default_timezone_set('Europe/Paris');
$valid = ApiInput::newEntry([
    'room_id' => '3',
    'start' => '2026-11-24T09:00',
    'end' => '2026-11-24T10:30:00+01:00',
    'name' => '  Réunion  ',
    'extra_fields' => ['5' => 'Vidéoprojecteur'],
]);
check($valid['room_id'] === 3 && $valid['name'] === 'Réunion', 'champs normalisés');
check($valid['end'] - $valid['start'] === 5400, 'dates ISO 8601 avec et sans fuseau');
check($valid['extra_fields'] === [5 => 'Vidéoprojecteur'] && $valid['notify'] === true && $valid['type'] === null, 'valeurs par défaut');

try {
    ApiInput::newEntry(['room_id' => 'x', 'start' => 'demain', 'end' => '2026-11-24T08:00', 'name' => str_repeat('a', 81), 'type' => 'ABC', 'notify' => 'non']);
    check(false, 'données invalides refusées');
} catch (ApiException $e) {
    $fields = array_keys($e->getDetails()['fields'] ?? []);
    sort($fields);
    check($e->getStatus() === 422 && $fields === ['name', 'notify', 'room_id', 'start', 'type'], 'erreurs par champ : '.implode(', ', $fields));
}
expectApiError(static fn () => ApiInput::newEntry(['room_id' => 1, 'start' => '2026-11-24T10:00', 'end' => '2026-11-24T09:00', 'name' => 'x']), 'validation_failed', 'fin avant début');
expectApiError(static fn () => ApiInput::dateTime('2026-02-30T10:00', 'start'), 'invalid_field', 'date impossible refusée');

expectApiError(static fn () => ApiInput::body(Request::create('/', 'POST', [], [], [], [], '{"login": ')), 'invalid_json', 'JSON invalide');
expectApiError(static fn () => ApiInput::body(Request::create('/', 'POST', [], [], [], [], '[1,2]')), 'invalid_json', 'JSON non objet');
check(ApiInput::body(Request::create('/', 'POST', [], [], [], [], '{"a":1}')) === ['a' => 1], 'JSON objet');

$period = Request::create('/api/v1/entries', 'GET', ['from' => '2026-11-24', 'to' => '2026-11-25']);
[$from, $to] = ApiInput::period($period);
check($to - $from === 86400, 'période from/to');
expectApiError(static fn () => ApiInput::period(Request::create('/', 'GET', ['from' => '2026-01-01', 'to' => '2027-06-01'])), 'invalid_period', 'période trop longue');

echo PHP_EOL.($failures === 0 ? 'API : tous les tests passent.' : "API : $failures échec(s).").PHP_EOL;
exit($failures === 0 ? 0 : 1);
