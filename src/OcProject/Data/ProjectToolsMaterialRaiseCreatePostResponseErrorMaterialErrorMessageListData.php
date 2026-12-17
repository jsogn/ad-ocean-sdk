<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 素材起量任务新建失败原因
class ProjectToolsMaterialRaiseCreatePostResponseErrorMaterialErrorMessageListData extends Data
{

    /**
     * @var int $error_material_id 添加起量失败的素材list
     */
    public int $error_material_id;

    /**
     * @var string $material_error_message 添加起量失败的素材id
     */
    public string $material_error_message;

}