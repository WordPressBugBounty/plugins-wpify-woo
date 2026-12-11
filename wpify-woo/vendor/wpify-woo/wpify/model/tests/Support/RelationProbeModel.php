<?php

declare (strict_types=1);
namespace WpifyWooDeps\Wpify\Model\Tests\Support;

use WpifyWooDeps\Wpify\Model\Attributes\AccessorObject;
use WpifyWooDeps\Wpify\Model\Attributes\AliasOf;
use WpifyWooDeps\Wpify\Model\Attributes\ChildPostsRelation;
use WpifyWooDeps\Wpify\Model\Attributes\ChildTermsRelation;
use WpifyWooDeps\Wpify\Model\Attributes\IdsRelation;
use WpifyWooDeps\Wpify\Model\Attributes\ManyToOneRelation;
use WpifyWooDeps\Wpify\Model\Attributes\SourceObject;
use WpifyWooDeps\Wpify\Model\Model;
use WpifyWooDeps\Wpify\Model\Post;
/**
 * Probe model exercising attribute behaviors that no shipped model triggers:
 * failure modes of the relation attributes, AccessorObject, AliasOf,
 * IdsRelation, and dotted SourceObject paths.
 */
class RelationProbeModel extends Model
{
    public int $id = 0;
    public int $ref_id = 0;
    /** Untyped on purpose: ManyToOneRelation must reject it. */
    #[ManyToOneRelation('ref_id')]
    public $ref = null;
    /** The repository lacks find_child_posts_of(). */
    #[ChildPostsRelation]
    public array $child_posts = array();
    /** The repository lacks find_child_terms_of(). */
    #[ChildTermsRelation]
    public array $child_terms = array();
    #[AccessorObject]
    public string $acc = '';
    #[AliasOf('ref_id')]
    public int $ref_alias = 0;
    #[SourceObject('nested.value')]
    public string $nested_value = '';
    public array $ids = array();
    /** @var Post[] */
    #[IdsRelation('ids', Post::class)]
    public array $posts_by_ids = array();
}
