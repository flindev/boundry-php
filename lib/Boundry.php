<?php

declare(strict_types=1);

namespace Boundry;

use Boundry\Api\DefaultApi;
use InvalidArgumentException;

/** The official Boundry client. */
final class Boundry
{
    public DefaultApi $api;
    public Emails $emails;

    public function __construct(
        ?string $apiKey = null,
        ?string $baseUrl = null,
        ?DefaultApi $api = null
    ) {
        $resolvedApiKey = $apiKey ?: getenv('BOUNDRY_API_KEY');
        if (!$resolvedApiKey) {
            throw new InvalidArgumentException(
                'Missing Boundry API key. Pass apiKey or set BOUNDRY_API_KEY.'
            );
        }

        if ($api) {
            $this->api = $api;
        } else {
            $configuration = (new Configuration())->setAccessToken($resolvedApiKey);
            if ($baseUrl) {
                $configuration->setHost(rtrim($baseUrl, '/'));
            }
            $this->api = new DefaultApi(null, $configuration);
        }

        $this->emails = new Emails($this->api);
    }
}
