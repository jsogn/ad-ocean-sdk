<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 项目下可建关键词调控任务
class ProjectStdProjectToolsGetResponseProjectAdjustInfoKeywordsAdjustInfoData extends Data
{

    /**
     * @var bool $if_keywords 是否支持
     */
    public bool $if_keywords;

    /**
     * @var int $quota 剩余可建调控任务数量
     */
    public int $quota;

}