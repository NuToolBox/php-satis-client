<?php

namespace NuToolBox\Satis;

use NuToolBox\Satis\Http\GitlabHttpClient;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

class Client
{
    private GitlabHttpClient $httpClient;

    public function __construct(
        ClientInterface $psrHttpClient,
        RequestFactoryInterface $requestFactory,
        AuthenticationStrategy $authentication,
        string $baseUrl,
    ) {
        $this->httpClient = new GitlabHttpClient(
            httpClient: $psrHttpClient,
            requestFactory: $requestFactory,
            authentication: $authentication,
            baseUrl: $baseUrl,
        );
    }

    public function getHttpClient(): GitlabHttpClient
    {
        return $this->httpClient;
    }
}
