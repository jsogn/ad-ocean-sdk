<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 素材校验失败时返回的错误明细
class ProjectToolsMaterialRaiseUpdatePostResponseMaterialErrorMessageListData extends Data
{

    /**
     * @var int $error_material_id 失败素材 ID
     */
    public int $error_material_id;

    /**
     * @var string $material_error_message 素材失败信息
     */
    public string $material_error_message;

}