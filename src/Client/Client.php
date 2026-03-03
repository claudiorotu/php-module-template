<?php
namespace ClaudioRotu\Module\Client;

use ClaudioRotu\Module\Auth\SignatureGeneratorInterface;
use ClaudioRotu\Module\Http\HttpClientInterface;

class Client
{
    public function __construct(
        private SignatureGeneratorInterface $signer,
        private HttpClientInterface $http
    ) {}

    public function getToken(array $claims): array
    {
        $assertion = $this->signer->generate($claims);

        return $this->http->post('/oauth2/token', [
            'grant_type' => 'client_credentials',
            'client_assertion_type' => 'urn:ietf:params:oauth:client-assertion-type:jwt-bearer',
            'client_assertion' => $assertion,
        ]);
    }
}