<?php

namespace Andyts93\LaravelOvoko\Services;

use Andyts93\LaravelOvoko\Models\OvokoSetting;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class OvokoRestApiService
{
    private Client $client;
    private string $baseUrl;

    public function __construct()
    {
        $this->client = new Client();

        $this->baseUrl = config('ovoko.sandbox')
            ? 'https://api.rrr.lt'
            : 'https://api.rrr.lt';
    }

    public function getManufacturers(): array
    {
        return $this->makeRequest('POST', '/get/car_brands');
    }

    public function getModels(int $brandId): array
    {
        return $this->makeRequest('POST', "/get/car_models/{$brandId}");
    }

    public function getCarStatuses(): array
    {
        return $this->makeRequest('POST', '/get/car_status');
    }

    public function getPartQualities(): array
    {
        return $this->makeRequest('POST', '/get/part_quality');
    }

    public function getPartStatuses(): array
    {
        return $this->makeRequest('POST', '/get/part_status');
    }

    public function importCar(array $params): array
    {
        return $this->makeRequest('POST', '/crm/importCar', $params);
    }

    public function updateCar(int $carId, array $params): array
    {
        return $this->makeRequest('POST', '/crm/importCar', [...$params, 'car_id' => $carId]);
    }

    public function importPart(array $params): array
    {
        return $this->makeRequest('POST', '/crm/importPart', $params);
    }

    public function updatePart(int $partId, $params): array
    {
        return $this->makeRequest('POST', '/crm/updatePart', [...$params, 'part_id' => $partId]);
    }

    public function getOrders(Carbon $dateFrom, Carbon $dateTo): array
    {
        return $this->makeRequest('POST', "/v2/get/orders/{$dateFrom->format('Y-m-d')}/{$dateTo->format('Y-m-d')}");
    }

    public function changePartStatus(int $partId, int $status): array
    {
        return $this->makeRequest('POST', '/crm/changePartStatus', [
            'part_id' => $partId,
            'status' => $status
        ]);
    }

    /**
     * @param $method
     * @param $url
     * @param null $payload
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Exception
     */
    private function makeRequest($method, $endpoint, $payload = []): array
    {
        $headers = [
            'Accept' => 'application/json',
        ];
        $url = $this->baseUrl . $endpoint;

        $options = [
            'headers' => $headers
        ];

        $payload = [
            ...$payload,
            'username' => OvokoSetting::get('username'),
            'password' => OvokoSetting::get('password'),
            'user_token' => OvokoSetting::get('user_token')
        ];

        $options['form_params'] = $payload;

        try {
            $response = $this->client->request($method, $url, $options);

            $body = $response->getBody()->getContents();
            $data = json_decode($body);

            return [
                'success' => $data->msg === "OK",
                'status_code' => $response->getStatusCode(),
                'data' => $data
            ];
        } catch (RequestException $e) {
            $errorBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : '';
            dd($e->getResponse()->getBody()->getContents(), $e->getResponse()->getStatusCode());
            $errorData = json_decode($errorBody);

            throw new \Exception(json_encode($errorData->errors) ?? $e->getMessage(), $e->getCode());
        }
    }
}
