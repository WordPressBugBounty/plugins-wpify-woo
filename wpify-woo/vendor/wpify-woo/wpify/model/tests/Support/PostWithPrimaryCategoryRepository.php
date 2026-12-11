<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\PostRepository;
class PostWithPrimaryCategoryRepository extends PostRepository
{
    public function model(): string
    {
        return PostWithPrimaryCategory::class;
    }
}
