<?php

declare(strict_types=1);

use AdOceanSdk\Kernel\Exceptions\MalformedResponseException;
use AdOceanSdk\RequestResponse;
use PHPUnit\Framework\TestCase;

final class ResponseTraitTest extends TestCase
{
    public function testToArrayReturnsRawPayload(): void
    {
        $payload = [
            'code' => 0,
            'message' => 'ok',
            'request_id' => 'raw-request',
            'data' => ['id' => 42],
        ];

        $response = RequestResponse::from($payload);

        self::assertSame($payload, $response->toArray());
    }

    public function testToArrayFallsBackToSerializationWhenRawPayloadIsEmpty(): void
    {
        $response = RequestResponse::from([]);
        $serialized = $response->toArray();

        self::assertNull($serialized['code']);
        self::assertNull($serialized['message']);
        self::assertNull($serialized['request_id']);
        self::assertSame([], $serialized['data']);
    }

    public function testFromJsonStringDecodesValidPayload(): void
    {
        $response = RequestResponse::fromJsonString(json_encode([
            'code' => 0,
            'message' => 'ok',
            'request_id' => 'json-request',
            'data' => ['id' => 42],
        ], JSON_THROW_ON_ERROR));

        self::assertSame(0, $response->getCode());
        self::assertSame('ok', $response->getMessage());
        self::assertSame('json-request', $response->getRequestId());
        self::assertSame(['id' => 42], $response->getData());
    }

    public function testFromJsonStringThrowsMalformedResponseExceptionOnInvalidJson(): void
    {
        $this->expectException(MalformedResponseException::class);

        RequestResponse::fromJsonString('not json {');
    }

    public function testFromJsonStringThrowsMalformedResponseExceptionWhenRequiredFieldsMissing(): void
    {
        $this->expectException(MalformedResponseException::class);

        RequestResponse::fromJsonString('{"data":[]}');
    }

    public function testFromJsonStringThrowsMalformedResponseExceptionOnInvalidDataShape(): void
    {
        $this->expectException(MalformedResponseException::class);

        RequestResponse::fromJsonString(
            '{"code":0,"message":"ok","request_id":"r","data":"invalid"}'
        );
    }
}
