<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectStdProjectToolsGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoData> $project_adjust_info 项目调控信息
     */
    public array $project_adjust_info;

}