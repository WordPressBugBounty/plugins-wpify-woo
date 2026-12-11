<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\CustomTableRepository;
class NoPkRecordRepository extends CustomTableRepository
{
    public function model(): string
    {
        return NoPkRecord::class;
    }
    public function table_name(): string
    {
        return 'wpify_test_no_pk';
    }
}
