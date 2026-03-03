<?php
namespace ClaudioRotu\Module\Http;

class FakeHttpClient implements HttpClientInterface
{
    public function post(string $url, array $data): array
    {
        return ['access_token' => 'FAKE-TOKEN-1234'];
    }
}