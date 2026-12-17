<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 更新失败的调控任务ID列表
class ProjectToolsMaterialRaiseDeletePostResponseErrorListData extends Data
{

    /**
     * @var int $schedule_id 任务ID
     */
    public int $schedule_id;

    /**
     * @var string $error_message 错误信息
     */
    public string $error_message;

}