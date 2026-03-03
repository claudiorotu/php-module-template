<?php
namespace ClaudioRotu\Module\Http;

interface HttpClientInterface
{
    public function post(string $url, array $data): array;
}