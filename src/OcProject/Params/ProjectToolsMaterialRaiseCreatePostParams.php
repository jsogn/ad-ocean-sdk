<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectToolsMaterialRaiseCreatePostParams extends RequestParams
{

    /**
     * @var int $advertiser_id 客户ID
     */
    public int $advertiser_id;

    /**
     * @var int $project_id 项目ID
     */
    public int $project_id;

    /**
     * @var string $materials_type 素材类型，允许值：LIVE_MATERIALS 直播素材PROJECT_MATERIALS 项目下全部素材（12月7日起逐步下线）可通过【查询白名单能力】接口，查询账户是否命中gray_keys=material_activation_nobid ，version = OLD_VERSION 名单，命中后无法使用PROJECT_MATERIALSSPECIFY_MATERIALS 项目下指定素材
     */
    public string $materials_type;

    /**
     * @var array<int> $material_ids 素材ID列表，当materials_type=SPECIFY_MATERIALS时有效且必填，数量范围[1,50]命中material_activation_nobid名单时，上限提升至100
     */
    public array $material_ids;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostParamRaiseInfoData $raise_info 起量信息
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseCreatePostParamRaiseInfoData $raise_info;

}