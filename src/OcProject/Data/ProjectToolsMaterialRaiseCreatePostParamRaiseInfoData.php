<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 起量信息
class ProjectToolsMaterialRaiseCreatePostParamRaiseInfoData extends Data
{

    /**
     * @var string $schedule_name 任务名称
     */
    public string $schedule_name;

    /**
     * @var string $adjust_material_switch 加速放量开关，允许值：ON 开启OFF 关闭（默认值）可通过【获取项目下剩余可建调控任务数量】接口查询指定项目adjust_material_switch设置为ON后，对应的adjust_mode调控放量模式
     */
    public string $adjust_material_switch;

    /**
     * @var float $raise_budget 起量预算，单位：元，允许小数点后两位，范围[100,999999]当adjust_material_switch=ON，且adjust_mode=EXPLORE_VOLUME时，日预算类型预算下限为300，总预算类型下限：1500元
     */
    public float $raise_budget;

    /**
     * @var string $adjust_duration 调控时长，单位：小时，限制范围：[0.5,24]，支持小数点后一位当adjust_material_switch=ON，且adjust_mode=EXPLORE_VOLUME时，限制范围[3,168]
     */
    public string $adjust_duration;

}