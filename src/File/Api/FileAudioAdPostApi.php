<?php

namespace AdOceanSdk\File\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\Kernel\Support\MultipartPayload;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestFormatEnum;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 上传图文内的音频素材
 * @doc  https://open.oceanengine.com/labels/7/docs/1780005237921792
 */
class FileAudioAdPostApi extends RequestApi
{
    protected string $address = 'open_api/2/file/audio/ad/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    protected ?RequestFormatEnum $requestFormat = RequestFormatEnum::MULTIPART;

    public function call(\AdOceanSdk\File\Params\FileAudioAdPostParams|RequestParamInterface|array $params = []): \AdOceanSdk\File\Response\FileAudioAdPostResponse
    {
        $params = is_array($params) ? $params : $params->toArray();
        $formParams = MultipartPayload::build($params, 'audio_file');

        $response = parent::call($formParams);

        return \AdOceanSdk\File\Response\FileAudioAdPostResponse::from($response->toArray());
    }
}
