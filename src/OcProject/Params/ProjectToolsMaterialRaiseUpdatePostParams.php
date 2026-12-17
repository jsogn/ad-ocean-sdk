<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Params;

use AdOceanSdk\RequestParams;

class ProjectToolsMaterialRaiseUpdatePostParams extends RequestParams
{

    /**
     * @var int $advertiser_id 客户 ID
     */
    public int $advertiser_id;

    /**
     * @var int $schedule_id 调控任务ID仅支持djust_material_switch=ON，且adjust_mode=EXPLORE_VOLUME的任务仅支持调控中/未生效的调控任务不支持短剧项目下编辑素材起量调控任务
     */
    public int $schedule_id;

    /**
     * @var \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostParamRaiseInfoData $raise_info 起量信息，至少传入一个要修改的字段
     */
    public \AdOceanSdk\OcProject\Data\ProjectToolsMaterialRaiseUpdatePostParamRaiseInfoData $raise_info;

}