<?php

declare(strict_types=1);

use AdOceanSdk\Advertiser\Api\AdvertiserAvatarUploadPostApi;
use AdOceanSdk\Advertiser\Params\AdvertiserAvatarUploadPostParams;
use AdOceanSdk\Advertiser\Response\AdvertiserAvatarUploadPostResponse;
use AdOceanSdk\File\Api\FileAudioAdPostApi;
use AdOceanSdk\File\Api\FileImageAdPostApi;
use AdOceanSdk\File\Api\FileVideoAdPostApi;
use AdOceanSdk\File\Params\FileAudioAdPostParams;
use AdOceanSdk\File\Params\FileImageAdPostParams;
use AdOceanSdk\File\Params\FileVideoAdPostParams;
use AdOceanSdk\File\Response\FileAudioAdPostResponse;
use AdOceanSdk\File\Response\FileImageAdPostResponse;
use AdOceanSdk\File\Response\FileVideoAdPostResponse;
use AdOceanSdk\RequestClient;
use AdOceanSdk\Tools\Api\ToolsEbpVideoUploadPostApi;
use AdOceanSdk\Tools\Params\ToolsEbpVideoUploadPostParams;
use AdOceanSdk\Tools\Response\ToolsEbpVideoUploadPostResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class UploadApisTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/ad-ocean-upload-' . uniqid('', true);
        mkdir($this->tempDir, 0777, true);
    }

    protected function tearDown(): void
    {
        if (!is_dir($this->tempDir)) {
            return;
        }

        foreach (scandir($this->tempDir) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = $this->tempDir . '/' . $item;
            if (is_file($path)) {
                unlink($path);
            }
        }

        rmdir($this->tempDir);
    }

    public function testAvatarUploadAcceptsTypedParamsAndUploadsLocalFile(): void
    {
        $path = $this->createTempFile('avatar.png', 'avatar-bytes');
        $history = [];
        $client = $this->makeClient($history, ['image_id' => 'avatar-1']);
        $params = AdvertiserAvatarUploadPostParams::from([
            'advertiser_id' => 10001,
            'image_file' => $path,
        ]);

        $response = AdvertiserAvatarUploadPostApi::make()->setClient($client)->call($params);

        self::assertInstanceOf(AdvertiserAvatarUploadPostResponse::class, $response);
        self::assertSame('avatar-1', $response->getData()->image_id);
        $body = $this->multipartBody($history);
        self::assertMatchesRegularExpression('/name="advertiser_id".*?\r\n\r\n10001\r\n/s', $body);
        self::assertStringContainsString('name="image_file"; filename="avatar.png"', $body);
        self::assertStringContainsString('avatar-bytes', $body);
    }

    public function testImageUploadHandlesNestedImageFileDataAndSkipsNullFields(): void
    {
        $path = $this->createTempFile('creative.png', 'image-bytes');
        $history = [];
        $client = $this->makeClient($history);
        $params = FileImageAdPostParams::from([
            'advertiser_id' => 10001,
            'image_file' => [
                'data' => $path,
                'file_name' => 'creative.png',
            ],
        ]);

        $response = FileImageAdPostApi::make()->setClient($client)->call($params);

        self::assertInstanceOf(FileImageAdPostResponse::class, $response);
        $body = $this->multipartBody($history);
        self::assertStringContainsString('name="image_file"; filename="creative.png"', $body);
        self::assertStringContainsString('image-bytes', $body);
        self::assertStringNotContainsString('name="upload_type"', $body);
        self::assertStringNotContainsString('name="is_aigc"', $body);
    }

    public function testVideoUploadEncodesLabelsAndUploadsLocalFile(): void
    {
        $path = $this->createTempFile('clip.mp4', 'video-bytes');
        $history = [];
        $client = $this->makeClient($history);
        $params = FileVideoAdPostParams::from([
            'advertiser_id' => 10001,
            'upload_type' => 'UPLOAD_BY_FILE',
            'video_file' => $path,
            'labels' => ['IAA', 'TEST'],
        ]);

        $response = FileVideoAdPostApi::make()->setClient($client)->call($params);

        self::assertInstanceOf(FileVideoAdPostResponse::class, $response);
        $body = $this->multipartBody($history);
        self::assertStringContainsString('name="video_file"; filename="clip.mp4"', $body);
        self::assertStringContainsString('video-bytes', $body);
        self::assertStringContainsString('["IAA","TEST"]', $body);
        self::assertStringNotContainsString('name="video_url"', $body);
    }

    public function testAudioUploadUsesMultipartAndUploadsLocalFile(): void
    {
        $path = $this->createTempFile('audio.mp3', 'audio-bytes');
        $history = [];
        $client = $this->makeClient($history);
        $params = FileAudioAdPostParams::from([
            'advertiser_id' => 10001,
            'upload_type' => 'UPLOAD_BY_FILE',
            'audio_file' => $path,
        ]);

        $response = FileAudioAdPostApi::make()->setClient($client)->call($params);

        self::assertInstanceOf(FileAudioAdPostResponse::class, $response);
        $body = $this->multipartBody($history);
        self::assertStringContainsString('name="audio_file"; filename="audio.mp3"', $body);
        self::assertStringContainsString('audio-bytes', $body);
        self::assertStringNotContainsString('name="audio_url"', $body);
    }

    public function testEbpVideoUploadUsesDeclaredFileNameAndEncodesLabels(): void
    {
        $path = $this->createTempFile('source.mp4', 'ebp-video-bytes');
        $history = [];
        $client = $this->makeClient($history);
        $params = ToolsEbpVideoUploadPostParams::from([
            'account_id' => 10001,
            'upload_type' => 'UPLOAD_BY_FILE',
            'video_file' => $path,
            'file_name' => 'ebp.mp4',
            'labels' => ['IAA'],
        ]);

        $response = ToolsEbpVideoUploadPostApi::make()->setClient($client)->call($params);

        self::assertInstanceOf(ToolsEbpVideoUploadPostResponse::class, $response);
        $body = $this->multipartBody($history);
        self::assertStringContainsString('name="video_file"; filename="ebp.mp4"', $body);
        self::assertStringContainsString('name="file_name"', $body);
        self::assertStringContainsString('ebp-video-bytes', $body);
        self::assertStringContainsString('["IAA"]', $body);
        self::assertStringNotContainsString('name="video_url"', $body);
    }

    private function createTempFile(string $name, string $contents): string
    {
        $path = $this->tempDir . '/' . $name;
        file_put_contents($path, $contents);

        return $path;
    }

    private function makeClient(array &$history, array $responseData = []): RequestClient
    {
        $mockHandler = new MockHandler([
            new Response(
                200,
                [],
                json_encode([
                    'code' => 0,
                    'message' => 'ok',
                    'request_id' => 'upload-test',
                    'data' => $responseData,
                ], JSON_THROW_ON_ERROR)
            ),
        ]);
        $handlerStack = HandlerStack::create($mockHandler);
        $handlerStack->push(Middleware::history($history));

        return RequestClient::make()->setHttpClient(new Client([
            'base_uri' => 'https://api.oceanengine.com/',
            'handler' => $handlerStack,
        ]));
    }

    private function multipartBody(array $history): string
    {
        self::assertCount(1, $history);
        $request = $history[0]['request'];
        self::assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));

        return (string) $request->getBody();
    }
}
