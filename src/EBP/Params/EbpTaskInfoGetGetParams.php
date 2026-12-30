<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Params;

use AdOceanSdk\RequestParams;

class EbpTaskInfoGetGetParams extends RequestParams
{

    /**
     * @var int $enterprise_organization_id 工作台组织ID
     */
    public int $enterprise_organization_id;

    /**
     * @var int $task_id 任务ID
     */
    public int $task_id;

    /**
     * @var \AdOceanSdk\EBP\Data\EbpTaskInfoGetGetParamFilterData $filter 过滤器
     */
    public \AdOceanSdk\EBP\Data\EbpTaskInfoGetGetParamFilterData $filter;

    /**
     * @var int $page 页码，默认值1，控制应答返回account_rows大小
     */
    public int $page;

    /**
     * @var int $page_size 页面大小，默认值10，数值范围[1,1000]
     */
    public int $page_size;

}