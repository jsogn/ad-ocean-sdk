<?php

declare(strict_types=1);

namespace AdOceanSdk\EBP\Data;

use AdOceanSdk\Kernel\Data\Data;

// json返回值
class EbpAdvertiserAllListGetResponseData extends Data
{

    /**
     * @var array<\AdOceanSdk\EBP\Data\EbpAdvertiserAllListGetResponseAccountsData> $accounts 
     */
    public array $accounts;

    /**
     * @var string $cursor 下批次的游标信息，如果该值不为空，说明还有值，该值为空，说明已经查完数据
     */
    public string $cursor;

}