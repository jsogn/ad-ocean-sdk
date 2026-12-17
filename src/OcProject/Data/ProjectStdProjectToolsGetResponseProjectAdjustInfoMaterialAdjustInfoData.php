<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 项目下可建素材起量调控任务
class ProjectStdProjectToolsGetResponseProjectAdjustInfoMaterialAdjustInfoData extends Data
{

    /**
     * @var string $material_adjust_type 允许使用的素材起量调控任务类型，允许值：LIVE_MATERIALS直播素材PROJECT_MATERIALS 项目下全部素材SPECIFY_MATERIALS  项目下指定素材
     */
    public string $material_adjust_type;

    /**
     * @var bool $if_material 该素材起量任务是否支持新建，允许值TRUE支持FALSE不支持
     */
    public bool $if_material;

    /**
     * @var string $false_reason 不支持理由
     */
    public string $false_reason;

    /**
     * @var int $quota 剩余可建调控任务数量
     */
    public int $quota;

    /**
     * @var string $adjust_mode 当adjust_material_switch设置为ON时的调控模式，可选值：EXPLORE_VOLUME 放量探索RAISE_INTENSITY 提高起量力度
     */
    public string $adjust_mode;

}