<?php

namespace AdOceanSdk\File\Api;

use AdOceanSdk\Kernel\Interface\RequestParamInterface;
use AdOceanSdk\Kernel\Support\MultipartPayload;
use AdOceanSdk\RequestApi;
use AdOceanSdk\RequestFormatEnum;
use AdOceanSdk\RequestMethodEnum;

/**
 * @desc 上传广告图片
 * @doc  https://open.oceanengine.com/labels/7/docs/1696710600176640
 */
class FileImageAdPostApi extends RequestApi
{
    protected string $address = 'open_api/2/file/image/ad/';

    protected RequestMethodEnum $method = RequestMethodEnum::POST;

    protected ?RequestFormatEnum $requestFormat = RequestFormatEnum::MULTIPART;

    public function call(\AdOceanSdk\File\Params\FileImageAdPostParams|RequestParamInterface|array $params = []): \AdOceanSdk\File\Response\FileImageAdPostResponse
    {
        $params = is_array($params) ? $params : $params->toArray();
        $filename = isset($params['filename']) && is_string($params['filename']) ? $params['filename'] : null;
        $formParams = MultipartPayload::build($params, 'image_file', $filename);

        $response = parent::call($formParams);

        return \AdOceanSdk\File\Response\FileImageAdPostResponse::from($response->toArray());
    }
}
