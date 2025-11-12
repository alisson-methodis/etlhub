<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;

/**
 * Cronicle component
 */
class CronicleComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    protected string $apiKey = '';

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->apiKey = $config['api_key'] ?? $this->apiKey;
    }

    /**
     * Generic API request helper. Adds api_key to params and calls localhost api for a given app.
     * Expects $params['app'] to be set for the /api/app/<app>/v1 base path.
     * Also accepts 'endpoint' (string) and 'method' (GET|POST|PUT|DELETE). Other params become query or body.
     */
    protected function apiRequest(string $method, string $endpoint, array $params = [], array $queryParams = []): array
    {
        
        $method = strtoupper($method);
        // ensure api_key included
        if ($this->apiKey !== '') {
            $params['api_key'] = $this->apiKey;
        }        

        $url = 'http://localhost:3012/api/app/' . $endpoint . '/v1' . (!empty($queryParams) ? ' ?' . http_build_query($queryParams) : '');

        $client = new \Cake\Http\Client();

        try {
            
            if ($method === 'GET' || $method === 'DELETE') {
                $response = $client->get($url, ['query' => $params]);
            } else {
                // POST or PUT: send JSON body
                $response = $client->post($url, $params, ['headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json']]);
            }

            $body = (string)$response->getBody();
            $data = json_decode($body, true);
            if ($response->isOk()) {
                return ['success' => true, 'data' => $data];
            }
            return ['success' => false, 'status' => $response->getStatusCode(), 'data' => $data];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /* API convenience methods - all accept an array $params */

    /** GET /schedule */
    public function get_schedule(array $params = []): array
    {
        return $this->apiRequest('POST', '/schedule', $params);
    }

    /** GET /events or /events/{id} */
    public function get_event(array $params = []): array
    {
        $id = $params['id'] ?? null;
        $endpoint = $id ? "/events/{$id}" : '/events';
        return $this->apiRequest('POST', $endpoint, $params);
    }

    /** POST /events */
    public function create_event(array $params = []): array
    {
        return $this->apiRequest('POST', 'create_event', $params);
    }

    /** PUT /events/{id} */
    public function update_event(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/events/{$params['id']}";
        return $this->apiRequest('PUT', $endpoint, $params);
    }

    /** DELETE /events/{id} */
    public function delete_event(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/events/{$params['id']}";
        return $this->apiRequest('DELETE', $endpoint, $params);
    }

    /** GET /events/{id}/history */
    public function get_event_history(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }

        $endpoint = 'get_event_history';
        return $this->apiRequest('POST', $endpoint, $params);
    }

    /** GET /history */
    public function get_history(array $params = []): array
    {
        return $this->apiRequest('POST', '/history', $params);
    }

    /** POST /events/{id}/run */
    public function run_event(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/events/{$params['id']}/run";
        return $this->apiRequest('POST', $endpoint, $params);
    }

    /** GET /jobs/{id} */
    public function get_job_status(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/jobs/{$params['id']}";
        return $this->apiRequest('POST', $endpoint, $params);
    }

    /** GET /jobs/active */
    public function get_active_jobs(array $params = []): array
    {
        return $this->apiRequest('POST', '/jobs/active', $params);
    }

    /** PUT /jobs/{id} */
    public function update_job(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/jobs/{$params['id']}";
        return $this->apiRequest('PUT', $endpoint, $params);
    }

    /** POST /jobs/{id}/abort */
    public function abort_job(array $params = []): array
    {
        if (empty($params['id'])) {
            return ['success' => false, 'error' => 'id is required'];
        }
        $endpoint = "/jobs/{$params['id']}/abort";
        return $this->apiRequest('POST', $endpoint, $params);
    }

    /** GET /master/state */
    public function get_master_state(array $params = []): array
    {
        return $this->apiRequest('POST', '/master/state', $params);
    }

    /** PUT /master/state */
    public function update_master_state(array $params = []): array
    {
        return $this->apiRequest('PUT', '/master/state', $params);
    }

    /** GET /categories */
    public function get_categories(array $params = []): array
    {
        return $this->apiRequest('POST', 'get_categories', $params);
    }

    /** GET /plugins */
    public function get_plugins(array $params = []): array
    {
        return $this->apiRequest('POST', 'get_plugins', $params);
    }

    /**
     * A general method to access a REST API at /api/app/<item>/v1.
     * Expects:
     *  - 'app' => the item from the list to place in the path
     *  - 'endpoint' => endpoint under /v1 (optional, default '/')
     *  - 'method' => HTTP verb (optional, default 'POST')
     * Other keys are used as query/body and api_key will be appended automatically.
     */
    public function call_app_api(array $params = []): array
    {
        $endpoint = $params['endpoint'] ?? '/';
        $method = $params['method'] ?? 'POST';
        return $this->apiRequest($method, $endpoint, $params);
    }
}
