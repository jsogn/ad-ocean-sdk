<?php

namespace AdOceanSdk\File\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\Kernel\Support\MultipartPayload;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestFormatEnum;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 上传视频
 * @doc  https://open.oceanengine.com/labels/7/docs/1696710600730639
 */
class FileVideoAdPostApi extends RequestApi
{
    protected string $address = 'open_api/2/file/video/ad/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    protected ?RequestFormatEnum $requestFormat = RequestFormatEnum::MULTIPART;

    public function call(\AdOceanSdk\File\Params\FileVideoAdPostParams|RequestParamInterface|array $params = []): \AdOceanSdk\File\Response\FileVideoAdPostResponse
    {
        $params = is_array($params) ? $params : $params->toArray();
        $filename = isset($params['filename']) && is_string($params['filename']) ? $params['filename'] : null;
        $formParams = MultipartPayload::build($params, 'video_file', $filename);

        $response = parent::call($formParams);

        return \AdOceanSdk\File\Response\FileVideoAdPostResponse::from($response->toArray());
    }
}
