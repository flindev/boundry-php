<?php

declare(strict_types=1);

namespace Boundry\Test;

use Boundry\Api\DefaultApi;
use Boundry\Boundry;
use Boundry\Model\Id;
use Boundry\Model\SendEmailRequest;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testEmailsSendUsesPublicResourceApi(): void
    {
        $api = $this->createMock(DefaultApi::class);
        $api->expects(self::once())
            ->method('sendEmail')
            ->with(self::callback(function (SendEmailRequest $request): bool {
                return $request->getFrom() === 'hello@example.com'
                    && $request->getSubject() === 'Hello';
            }))
            ->willReturn(new Id(['id' => 'email_123']));

        $client = new Boundry(apiKey: 'bnd_test_secret', api: $api);
        $email = $client->emails->send([
            'from' => 'hello@example.com',
            'to' => 'person@example.net',
            'subject' => 'Hello',
            'text' => 'Hello',
        ]);

        self::assertSame('email_123', $email->getId());
    }
}
