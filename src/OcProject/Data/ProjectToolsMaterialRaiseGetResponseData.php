<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectToolsMaterialRaiseGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseListData> $list 调控任务列表
     */
    public array $list;

    /**
     * @var \AdOceanSdk\ResponsePageInfoData $page_info 分页信息
     */
    public \AdOceanSdk\ResponsePageInfoData $page_info;

}