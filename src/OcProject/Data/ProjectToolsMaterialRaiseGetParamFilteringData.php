<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 过滤器
class ProjectToolsMaterialRaiseGetParamFilteringData extends Data
{

    /**
     * @var int $project_id 项目id
     */
    public int $project_id;

    /**
     * @var string $name 项目名称
     */
    public string $name;

    /**
     * @var string $material_adjust_status_first 素材起量任务一级状态，可选值: ADJUSTING 调控中ALL 不限ALL_INCLUDE_DELETED 不限(包含任务已删除和已终止)DELETED 已删除FINISH 已完成TERMINAL 已终止UNADJUSTED 未生效 默认值: ALL
     */
    public string $material_adjust_status_first;

    /**
     * @var string $material_adjust_status_second 素材起量任务二级状态，可选值: ALL_MATERIALS_DELETED 调控素材均删除LIVE_ROOM_NOT_STARTED 直播间未开播MATERIAL_ADJUST_AUDITING 调控素材审核中MATERIAL_ADJUST_NEW_CREATED_AUDITING 调控素材审核不通过REACHED_REGULATION_BUDGET_UPPER_LIMIT 到达调控预算上限TASK_REACHED_REGULATION_DURATION 任务已达调控时长
     */
    public string $material_adjust_status_second;

    /**
     * @var string $schedule_id 调控任务id
     */
    public string $schedule_id;

}