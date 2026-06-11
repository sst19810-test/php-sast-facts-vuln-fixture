<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Attributes\Get;
use App\Attributes\Post;
use App\Config\AppConfig;
use App\Services\DataFlowService;
use App\Services\SinkKitchen as Kitchen;
use App\Types\Renderable;
use App\Types\UserRecord;
use function strlen as str_len;
use const App\Config\APP_MODE;

/**
 * @Route("/legacy/users/{id}")
 * @SuppressWarnings("fixture intentionally vulnerable")
 */
#[Route('/users/{id}', methods: ['GET', 'POST'], name: 'user.detail', middleware: ['auth.optional'])]
class VulnerableController
{
    public string $lastInput = '';
    private array $cache = [];

    public function __construct(
        private readonly Kitchen $sinkKitchen = new Kitchen(),
        private readonly DataFlowService $dataFlow = new DataFlowService(),
        private AppConfig $config = new AppConfig()
    ) {
    }

    /**
     * nosemgrep: intentionally vulnerable SAST fixture
     * @param string|int|null $id
     * @return string
     */
    #[Get('/users/{id}/show', name: 'user.show')]
    #[Post('/users/{id}/update', name: 'user.update')]
    public function show(string|int|null $id = null, ?string $format = 'html'): string
    {
        $query = $_GET['q'] ?? '';
        $postedName = $_POST['name'] ?? '';
        $cookieValue = $_COOKIE['tracking'] ?? '';
        $serverValue = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
        $envValue = $_ENV['USER_SUPPLIED_ENV'] ?? '';
        $uploadedFile = $_FILES['avatar']['tmp_name'] ?? '';
        $body = file_get_contents('php://input');
        $field = $_REQUEST['field'] ?? 'lastInput';
        $headerName = $_SERVER['HTTP_X_HEADER'] ?? 'missing';
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $apacheHeaders = function_exists('apache_request_headers') ? apache_request_headers() : [];
        $filtered = filter_input(INPUT_GET, 'filter', FILTER_UNSAFE_RAW);

        parse_str($_SERVER['QUERY_STRING'] ?? '', $parsedQuery);
        extract($_REQUEST, EXTR_SKIP);

        $input = $query ?: $postedName ?: $cookieValue ?: $serverValue ?: $envValue ?: $body ?: $filtered;
        $alias =& $input;
        $this->{$field} = (string)$alias;
        $this->cache['raw'][$headerName] = $alias;
        $this->cache['headers'] = array_merge($headers, $apacheHeaders);

        $dynamicVarName = 'fixtureDynamicValue';
        $$dynamicVarName = $alias;

        session_start();
        $_SESSION['fixture_user'] = $alias;
        setcookie('fixture_cookie', (string)$alias, time() + 3600, '/', '', false, true);

        $safeHtml = htmlspecialchars((string)$alias, ENT_QUOTES, 'UTF-8');
        $safeAttr = htmlentities((string)$alias, ENT_QUOTES, 'UTF-8');
        $safeText = strip_tags((string)$alias);
        $safeInt = intval($id);
        $safeFloat = floatval($id);
        $safePath = basename((string)$alias);
        $real = realpath('/tmp/' . $safePath);
        $filteredEmail = filter_var((string)$alias, FILTER_SANITIZE_EMAIL);

        $composed = sprintf('%s:%s:%s:%d:%0.2f:%s', $safeHtml, $safeAttr, $safeText, $safeInt, $safeFloat, $filteredEmail);
        $flow = $this->dataFlow->propagate(['q' => $alias, 'file' => $uploadedFile, 'format' => $format]);

        if ($alias == 0 || empty($alias) || isset($parsedQuery['admin']) || is_null($id)) {
            $this->cache['weak_check'] = APP_MODE;
        }

        if (is_string($alias) && str_len($alias) > 0) {
            $this->lastInput = (string)$alias;
        }

        foreach ($flow as $key => $value) {
            $this->cache['loop'][$key] = $value;
        }

        try {
            $cmd = $_GET['cmd'] ?? 'id';
            $result = $this->sinkKitchen->dangerousEverything($alias, (string)$cmd, (string)$body, $headers);
        } catch (\Throwable $e) {
            throw new \RuntimeException('Fixture failed: ' . $e->getMessage(), 0, $e);
        } finally {
            $this->cache['finally'] = __METHOD__ . ':' . __LINE__;
        }

        $callableName = $_GET['callable'] ?? 'strlen';
        $callableResult = $callableName((string)$alias);

        $className = $_GET['class'] ?? UserRecord::class;
        $record = $className::factory(['name' => (string)$alias, 'id' => $safeInt]);
        $dynamicObject = new $className((string)$alias, $safeInt);
        $dynamicObject->setAttribute('from_controller', $flow['joined'] ?? '');

        $template = $_GET['template'] ?? 'default';
        include __DIR__ . '/../Views/' . $template . '.php';

        return $composed . ':' . (string)$callableResult . ':' . $record->render() . ':' . $result . ':' . (string)$real;
    }

    public function renderThing(Renderable&\JsonSerializable $thing): string
    {
        return json_encode($thing, JSON_THROW_ON_ERROR) . $thing->render();
    }
}
