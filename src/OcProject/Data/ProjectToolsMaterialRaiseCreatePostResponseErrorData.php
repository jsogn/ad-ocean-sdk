<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 起量失败原因
class ProjectToolsMaterialRaiseCreatePostResponseErrorData extends Data
{

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostResponseErrorMaterialErrorMessageListData> $material_error_message_list 素材起量任务新建失败原因
     */
    public array $material_error_message_list;

    /**
     * @var string $error_message 失败原因
     */
    public string $error_message;

}