<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\CategoryRepository;
class CategoryWithPostsRepository extends CategoryRepository
{
    public function model(): string
    {
        return CategoryWithPosts::class;
    }
}
