<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 项目调控信息
class ProjectStdProjectToolsGetResponseProjectAdjustInfoData extends Data
{

    /**
     * @var int $project_id 项目id
     */
    public int $project_id;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoAudienceAdjustInfoData $audience_adjust_info 项目下可建定向调控任务
     */
    public \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoAudienceAdjustInfoData $audience_adjust_info;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoKeywordsAdjustInfoData $keywords_adjust_info 项目下可建关键词调控任务
     */
    public \AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoKeywordsAdjustInfoData $keywords_adjust_info;

    /**
     * @var array<\AdOceanSdk\OcProject\Data\ProjectStdProjectToolsGetResponseProjectAdjustInfoMaterialAdjustInfoData> $material_adjust_info 项目下可建素材起量调控任务
     */
    public array $material_adjust_info;

}