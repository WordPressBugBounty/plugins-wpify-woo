<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\Attributes\PostTermRelation;
use WpifyWooDeps\Wpify\Model\Category;
use WpifyWooDeps\Wpify\Model\Post;
/**
 * Post subtype with a single-term relation (no shipped model uses PostTermRelation).
 */
class PostWithPrimaryCategory extends Post
{
    #[PostTermRelation(Category::class)]
    public ?Category $primary_category = null;
}
