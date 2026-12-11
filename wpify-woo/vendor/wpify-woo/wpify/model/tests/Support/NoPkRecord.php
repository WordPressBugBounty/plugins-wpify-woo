<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\Attributes\Column;
use WpifyWooDeps\Wpify\Model\Model;
/**
 * Invalid custom-table model: no primary key column.
 */
class NoPkRecord extends Model
{
    #[Column(type: Column::VARCHAR)]
    public string $title = '';
}
