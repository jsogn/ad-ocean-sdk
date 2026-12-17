<?php

declare(strict_types=1);

namespace AdOceanSdk\OcProject\Data;

use AdOceanSdk\Kernel\Data\Data;

// 
class ProjectToolsCompensateHistoryListGetResponseCompensateHistoryListData extends Data
{

    /**
     * @var string $date 
     */
    public string $date;

    /**
     * @var string $compensate_status 可选值: CONFIRMING 成本保障确认中DEFAULT 无状态，不展示保障标ENDED 成本保障已结束FAILED 成本保障获取失败INVALID 成本保障已失效IN_EFFECT 成本保障生效中PAID 成本保障已到账UNSUPPORTED 查询失败，传入参数project信息有误
     */
    public string $compensate_status;

    /**
     * @var array<string> $compensate_invalid_reasons 可选值: ANTI_SPAM 命中反作弊AUD_BID_CHANGES 单日修改定向/出价超过2次AUD_CHANGES 单日修改定向超过2次AUD_ROI_CHANGES 单日修改定向/ROI目标超过2次BID_CHANGES 单日修改出价超过2次BID_TYPE_EXPIRED 选择的出价产品暂不支持成本保障MANUAL_JUDGE_SPAM 有异常的作弊行为ROI_CHANGES 单日修改roi_goal超过2次STOP_REJECT_DELETE 投放期间出现暂停、拒审或删除操作TRANSFER_ACCOUNT 申请转户
     */
    public array $compensate_invalid_reasons;

    /**
     * @var array<string> $compensate_end_reasons 可选值: CONVERT_UNDER_THRESHOLD 转化数没有达到门槛CONVERT_ZERO_OR_COST 转化数为0或无消耗CURRENCY_PRECISION 赔付金额小于0.01元ROI_REAL_EXPECTED 实际roi大于目标roi的80%UN_OBERCOST 超成本比例没有达到1.2倍
     */
    public array $compensate_end_reasons;

    /**
     * @var float $compensate_amount 
     */
    public float $compensate_amount;

    /**
     * @var string $compensate_url 
     */
    public string $compensate_url;

}