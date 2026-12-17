<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 调控任务列表
class ProjectToolsMaterialRaiseGetResponseListData extends Data
{

    /**
     * @var int $project_id 项目ID
     */
    public int $project_id;

    /**
     * @var int $schedule_id 调控任务id
     */
    public int $schedule_id;

    /**
     * @var string $materials_type 素材类型，可选值: LIVE_MATERIALS PROJECT_MATERIALS SPECIFY_MATERIALS
     */
    public string $materials_type;

    /**
     * @var array<int> $material_ids 素材id
     */
    public array $material_ids;

    /**
     * @var string $material_adjust_status_first 素材起量任务一级状态，可选值: ADJUSTING 调控中DELETED 已删除FINISH 已完成TERMINAL 已终止UNADJUSTED 未生效
     */
    public string $material_adjust_status_first;

    /**
     * @var array<string> $material_adjust_status_second 素材起量任务二级状态 可选值: ACCOUNT_AVATAR_NOT_AVAILABLE_FOR_DELIVERY 账户头像不可投放ADJUST_DELETED 任务已删除ADJUST_TERMINATED 任务已终止ALL_MATERIALS_DELETED 调控素材均删除APP_NOT_AVAILABLE_FOR_DELIVERY 应用不可投放LACK_BASIC_MATERIAL_STATUS 项目素材待补充LIVE_ROOM_NOT_AVAILABLE_FOR_DELIVERY 直播间不可投放LIVE_ROOM_NOT_STARTED 直播间未开播MATERIAL_ADJUST_AUDITING 调控素材审核中MATERIAL_ADJUST_NEW_CREATED_AUDITING 调控素材审核不通过MATERIAL_STATUS_AWEME_ACCOUNT_OFFLINE 抖音账户不可投放MATERIAL_STATUS_NO_SCHEDULE 项目不在投放时段MATERIAL_STATUS_OFFLINE_BALANCE 账户余额不足MATERIAL_STATUS_OFFLINE_BUDGET 账户超出预算MATERIAL_STATUS_PRODUCT_OFFLINE 商品不可投放MATERIAL_STATUS_PROJECT_OFFLINE_BUDGET 项目超出预算MATERIAL_STATUS_TIME_NO_REACH 项目未达投放时间PROJECT_AUDIT_REJECTED 项目审核不通过PROJECT_COMPLETED 项目已完成PROJECT_DELETED 项目已删除PROJECT_PAUSED 项目已暂停PROJECT_REACHED_DELIVERY_DURATION 项目已达投放时长PROJECT_STATUS_AUDIT 项目新建审核中PROJECT_STATUS_REAUDIT 项目修改审核中PROJECT_TERMINATED 项目已终止REACHED_REGULATION_BUDGET_UPPER_LIMIT 到达调控预算上限SHARED_WALLET_EXCEEDS_BUDGET 共享钱包超出预算TASK_REACHED_REGULATION_DURATION 任务已达调控时长TASK_OFFLINE_BUDGET任务超出预算
     */
    public array $material_adjust_status_second;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseListRaiseInfoData $raise_info 起量信息
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseGetResponseListRaiseInfoData $raise_info;

}