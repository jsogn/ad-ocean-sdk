<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpAccountCreatePostResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpAccountCreatePostResponseResultsData> $results 处理结果
     */
    public array $results;

}