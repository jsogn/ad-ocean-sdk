<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class ProjectToolsMaterialRaiseUpdatePostResponseData extends Data
{

    /**
     * @var int $schedule_id 调控任务ID
     */
    public int $schedule_id;

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostResponseMaterialErrorMessageListData> $material_error_message_list 素材校验失败时返回的错误明细
     */
    public array $material_error_message_list;

}