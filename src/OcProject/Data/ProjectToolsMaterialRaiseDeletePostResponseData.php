<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectToolsMaterialRaiseDeletePostResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseDeletePostResponseErrorListData> $error_list 更新失败的调控任务ID列表
     */
    public array $error_list;

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseDeletePostResponseDeleteNumberListData> $delete_number_list 项目7日内删除次数
     */
    public array $delete_number_list;

}