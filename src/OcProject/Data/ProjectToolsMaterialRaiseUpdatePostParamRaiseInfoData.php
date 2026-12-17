<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 起量信息，至少传入一个要修改的字段
class ProjectToolsMaterialRaiseUpdatePostParamRaiseInfoData extends Data
{

    /**
     * @var array<int> $material_ids 素材 ID 全量列表，仅支持在原列表上新增素材，数量范围[1,100]
     */
    public array $material_ids;

    /**
     * @var float $raise_budget 起量预算，单位：元，允许小数点后两位，数值范围 [300, 999999]
     */
    public float $raise_budget;

    /**
     * @var string $adjust_duration 调控时长，单位：小时，允许小数点后一位，数值范围 [3, 168]
     */
    public string $adjust_duration;

    /**
     * @var string $schedule_name 调控任务名称
     */
    public string $schedule_name;

}