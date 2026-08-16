<?php

declare(strict_types=1);

namespace Boundry;

use Boundry\Api\DefaultApi;
use Boundry\Model\Id;
use Boundry\Model\SendEmailRequest;

/** Send and manage regional email. */
final class Emails
{
    public function __construct(private DefaultApi $api)
    {
    }

    /** @param array<string, mixed>|SendEmailRequest $params */
    public function send(
        array|SendEmailRequest $params,
        ?string $idempotencyKey = null
    ): Id {
        if (is_array($params)) {
            if (array_key_exists('replyTo', $params)) {
                $params['reply_to'] = $params['replyTo'];
                unset($params['replyTo']);
            }
            $params = new SendEmailRequest($params);
        }

        return $this->api->sendEmail($params, $idempotencyKey);
    }
}
