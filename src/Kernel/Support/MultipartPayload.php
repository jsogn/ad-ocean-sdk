<?php

declare(strict_types=1);

namespace AdOceanSdk\Kernel\Support;

use AdOceanSdk\Kernel\Data\Data;
use GuzzleHttp\Psr7\Utils;
use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;

final class MultipartPayload
{
    /**
     * @param array<string, mixed> $params
     * @return list<array{name: string, contents: mixed, filename?: string}>
     */
    public static function build(
        array $params,
        string $fileField,
        ?string $filename = null,
        bool $allowRemoteFile = false,
    ): array {
        $parts = [];
        $filename = is_string($filename) && $filename !== '' ? $filename : null;

        foreach ($params as $key => $value) {
            if ($value === null) {
                continue;
            }

            if ($key === $fileField) {
                $file = $value instanceof Data ? $value->toArray() : $value;
                if (is_array($file)) {
                    if (!array_key_exists('data', $file)) {
                        throw new InvalidArgumentException(
                            sprintf('File field "%s" must contain a data value.', $fileField)
                        );
                    }
                    if (
                        $filename === null
                        && isset($file['file_name'])
                        && is_string($file['file_name'])
                        && $file['file_name'] !== ''
                    ) {
                        $filename = $file['file_name'];
                    }
                    $file = $file['data'];
                }

                if ($file === null || $file === '') {
                    continue;
                }

                if (is_string($file)) {
                    if (preg_match('#^https?://#i', $file) === 1 && !$allowRemoteFile) {
                        throw new InvalidArgumentException(
                            sprintf('File field "%s" expects a local file path or stream.', $fileField)
                        );
                    }
                    if ($filename === null) {
                        $path = parse_url($file, PHP_URL_PATH);
                        $filename = basename(is_string($path) && $path !== '' ? $path : $file);
                    }
                    $contents = Utils::tryFopen($file, 'r');
                } elseif (is_resource($file) || $file instanceof StreamInterface) {
                    $contents = $file;
                } else {
                    throw new InvalidArgumentException(
                        sprintf('File field "%s" must be a path, stream, or stream resource.', $fileField)
                    );
                }

                $part = [
                    'name' => $key,
                    'contents' => $contents,
                ];
                if ($filename !== null && $filename !== '') {
                    $part['filename'] = $filename;
                }
                $parts[] = $part;
                continue;
            }

            if (is_array($value)) {
                $value = json_encode(
                    $value,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                );
            } elseif ($value instanceof Data) {
                $value = $value->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            }

            $parts[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        return $parts;
    }

    private function __construct()
    {
    }
}
