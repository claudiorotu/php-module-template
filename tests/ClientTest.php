<?php
use PHPUnit\Framework\TestCase;
use ClaudioRotu\Module\Auth\RsaSignatureGenerator;
use ClaudioRotu\Module\Http\FakeHttpClient;
use ClaudioRotu\Module\Client\Client;

class ClientTest extends TestCase
{
    public function testGetToken()
    {
        $signer = new RsaSignatureGenerator('PRIVATE-KEY');
        $http = new FakeHttpClient();

        $client = new Client($signer, $http);
        $token = $client->getToken(['sub'=>'CLIENT-ID']);

        $this->assertEquals('FAKE-TOKEN-1234', $token['access_token']);
    }
}