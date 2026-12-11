<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\Attributes\TermPostsRelation;
use WpifyWooDeps\Wpify\Model\Category;
use WpifyWooDeps\Wpify\Model\Post;
/**
 * Category subtype exposing its posts (no shipped model uses TermPostsRelation).
 */
class CategoryWithPosts extends Category
{
    /** @var Post[] */
    #[TermPostsRelation(Post::class)]
    public array $posts = array();
}
