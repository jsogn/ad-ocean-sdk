<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectToolsMaterialRaiseCreatePostResponseData extends Data
{

    /**
     * @var int $schedule_id 调控任务id
     */
    public int $schedule_id;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseErrorData $error 起量失败原因
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseErrorData $error;

}