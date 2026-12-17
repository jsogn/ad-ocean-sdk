<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 项目下可建定向调控任务
class ProjectStdProjectToolsGetResponseProjectAdjustInfoAudienceAdjustInfoData extends Data
{

    /**
     * @var bool $if_audience 是否支持
     */
    public bool $if_audience;

    /**
     * @var int $quota 剩余可建调控任务数量
     */
    public int $quota;

}