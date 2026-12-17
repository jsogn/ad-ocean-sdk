<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 起量信息
class ProjectToolsMaterialRaiseGetResponseListRaiseInfoData extends Data
{

    /**
     * @var string $adjust_duration 调控时长单位：小时限制范围：[0.5,24]，支持小数点后一位当adjust_material_switch=ON，且adjust_duration=EXPLORE_VOLUME时，限制范围：[3,168]。
     */
    public string $adjust_duration;

    /**
     * @var float $raise_budget 起量预算
     */
    public float $raise_budget;

    /**
     * @var string $adjust_material_switch 加速放量开关，可选值: OFF ON
     */
    public string $adjust_material_switch;

    /**
     * @var string $start_time 实际开始起量时间
     */
    public string $start_time;

    /**
     * @var string $plan_end_time 计划结束时间
     */
    public string $plan_end_time;

    /**
     * @var string $real_end_time 实际结束时间
     */
    public string $real_end_time;

    /**
     * @var string $schedule_name 任务名称
     */
    public string $schedule_name;

    /**
     * @var string $adjust_mode 当adjust_material_switch设置为ON时的调控模式，可选值：EXPLORE_VOLUME 放量探索RAISE_INTENSITY 提高起量力度
     */
    public string $adjust_mode;

}