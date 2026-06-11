<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class MovieService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('omdb.base_url'),
        ]);

        $this->apiKey = config('omdb.api_key');
    }

    public function search($query, $page = 1)
    {
        if (empty($query)) {
            return [
                'movies' => [],
                'total' => 0,
            ];
        }

        try {

            $response = $this->client->get('/', [
                'query' => [
                    'apikey' => $this->apiKey,
                    's'      => $query,
                    'page'   => $page,
                ]
            ]);

            $data = json_decode(
                $response->getBody()->getContents(),
                true
            );

            return [
                'movies' => $data['Search'] ?? [],
                'total'  => $data['totalResults'] ?? 0,
            ];

        } catch (\Exception $e) {

            Log::error($e->getMessage());

            return [
                'movies' => [],
                'total' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }
}