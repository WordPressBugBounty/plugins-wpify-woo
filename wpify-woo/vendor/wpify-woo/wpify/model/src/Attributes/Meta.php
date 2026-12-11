<?php

/** @noinspection PhpMultipleClassDeclarationsInspection */
declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Attributes;

use Attribute;
use WpifyWooDeps\Wpify\Model\Order;
use WpifyWooDeps\Wpify\Model\OrderItem;
use WpifyWooDeps\Wpify\Model\Product;
use WpifyWooDeps\Wpify\Model\Interfaces\ModelInterface;
use WpifyWooDeps\Wpify\Model\Comment;
use WpifyWooDeps\Wpify\Model\Interfaces\SourceAttributeInterface;
use WpifyWooDeps\Wpify\Model\Post;
use WpifyWooDeps\Wpify\Model\Site;
use WpifyWooDeps\Wpify\Model\Term;
use WpifyWooDeps\Wpify\Model\User;
#[Attribute(Attribute::TARGET_PROPERTY)]
class Meta implements SourceAttributeInterface
{
    public function __construct(public ?string $meta_key = null, public bool $single = \true)
    {
    }
    public function get(ModelInterface $model, string $key): mixed
    {
        $meta_key = $this->meta_key ?? $key;
        return match ($this->meta_type($model)) {
            'post' => get_post_meta($model->id, $meta_key, $this->single),
            'user' => get_user_meta($model->id, $meta_key, $this->single),
            'term' => get_term_meta($model->id, $meta_key, $this->single),
            'comment' => get_comment_meta($model->id, $meta_key, $this->single),
            'wc' => $model->source()->get_meta($meta_key, $this->single),
            'site' => $this->site_meta_supported() ? get_site_meta($model->id, $meta_key, $this->single) : null,
            default => null,
        };
    }
    public function set(ModelInterface $model, string $key, mixed $value): mixed
    {
        $meta_key = $this->meta_key ?? $key;
        return match ($this->meta_type($model)) {
            'wc' => $model->source()->update_meta_data($meta_key, $value),
            'site' => $this->site_meta_supported() ? update_site_meta($model->id, $meta_key, $value) : null,
            default => null,
        };
    }
    /**
     * Maps the model to the meta storage it reads from and writes to.
     */
    private function meta_type(ModelInterface $model): ?string
    {
        return match (\true) {
            $model instanceof Post => 'post',
            $model instanceof User => 'user',
            $model instanceof Term => 'term',
            $model instanceof Comment => 'comment',
            $model instanceof Product, $model instanceof OrderItem, $model instanceof Order => 'wc',
            $model instanceof Site => 'site',
            default => null,
        };
    }
    private function site_meta_supported(): bool
    {
        return function_exists('is_site_meta_supported') && is_site_meta_supported();
    }
}
