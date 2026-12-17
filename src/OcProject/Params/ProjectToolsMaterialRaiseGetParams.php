<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectToolsMaterialRaiseGetParams extends RequestParams
{

    /**
     * @var int $advertiser_id 投放账户id
     */
    public int $advertiser_id;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetParamFilteringData $filtering 过滤器
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetParamFilteringData $filtering;

    /**
     * @var int $page 页码
     */
    public int $page;

    /**
     * @var int $page_size 页面大小
     */
    public int $page_size;

}