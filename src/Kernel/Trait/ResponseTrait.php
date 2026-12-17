<?php

namespace AdOceanSdk\Kernel\Trait;

use AdOceanSdk\Kernel\Exceptions\MalformedResponseException;

trait ResponseTrait
{
    public int    $code;
    public string $message;
    public string $request_id;

    private array $_raw = [];

    public static function fromJsonString(string $jsonString): static
    {
        try {
            $response = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new MalformedResponseException(
                'Failed to decode JSON response: ' . $e->getMessage(),
                $jsonString,
                $e,
            );
        }

        if (
            !is_array($response)
            || !isset($response['code'], $response['message'], $response['request_id'])
        ) {
            throw new MalformedResponseException(
                'Decoded response payload is missing required fields: code, message, request_id',
                $jsonString,
            );
        }

        try {
            return static::from([
                'code'       => $response['code'],
                'message'    => $response['message'],
                'data'       => $response['data'] ?? [],
                'request_id' => $response['request_id'],
            ]);
        } catch (\TypeError $e) {
            throw new MalformedResponseException(
                'Failed to hydrate response payload: ' . $e->getMessage(),
                $jsonString,
                $e,
            );
        }
    }

    public static function from(array $data): static
    {
        $obj = parent::from($data);
        $obj->setRaw($data);

        return $obj;
    }

    public function setRaw(array $raw): void
    {
        $this->_raw = $raw;
    }

    public function toArray(): array
    {
        if ($this->_raw !== []) {
            return $this->_raw;
        }

        return parent::toArray();
    }

    public function getCode(): int
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getRequestId(): string
    {
        return $this->request_id;
    }

    public function getRawArray(): array
    {
        return $this->_raw;
    }
}
