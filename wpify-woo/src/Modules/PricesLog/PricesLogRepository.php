<?php

namespace WpifyWoo\Modules\PricesLog;


defined( 'ABSPATH' ) || exit;

use WpifyWooDeps\Wpify\Model\CustomTableRepository;

/**
 * @method PricesLogModel[] find( array $args = array() )
 * @method PricesLogModel create()
 */
class PricesLogRepository extends CustomTableRepository {
	public function table_name(): string {
		return 'prices_log';
	}

	public function model(): string {
		return PricesLogModel::class;
	}


	public function find_by_product_id( $product_id ): array {
		return $this->find( [
			'where' => [
				'product_id' => $product_id,
			],
		] );
	}

	public function get_last_by_product_id( $product_id ): ?PricesLogModel {
		$items = $this->find( [
			'where'    => [
				'product_id' => $product_id,
			],
			'order_by' => 'created_at DESC',
		] );


		return $items[0] ?? null;
	}

	/**
	 * Lowest price of the last 30 days. For a product on sale the 30 days end where the
	 * current sale price started, so the result is the price before the discount (EU Omnibus).
	 *
	 * @param int $product_id Product or variation ID.
	 *
	 * @return float|null Null when the log has no price for the period.
	 */
	public function find_lowest_price( $product_id ) {
		if ( ! $product_id ) {
			return null;
		}

		$items = $this->find(
			array(
				'where'    => array(
					'product_id' => $product_id,
				),
				'order_by' => 'created_at ASC',
			)
		);

		if ( empty( $items ) ) {
			return null;
		}

		$effective = static function ( PricesLogModel $item ): float {
			return (float) ( $item->sale_price ?: $item->regular_price );
		};

		$last    = $items[ count( $items ) - 1 ];
		$current = $effective( $last );
		$since   = strtotime( $last->created_at );

		// The current price started with the oldest entry of the trailing run of the same price.
		for ( $i = count( $items ) - 1; $i >= 0 && $effective( $items[ $i ] ) === $current; $i-- ) {
			$since = strtotime( $items[ $i ]->created_at );
		}

		$period_end   = $last->sale_price ? $since : strtotime( current_time( 'mysql' ) );
		$period_start = strtotime( '-30 days', $period_end );
		$prices       = array();
		$before       = null;

		foreach ( $items as $item ) {
			$time = strtotime( $item->created_at );

			if ( $time >= $period_end ) {
				break;
			}

			if ( $time < $period_start ) {
				$before = $item;
				continue;
			}

			$prices[] = $effective( $item );
		}

		// The price valid when the period started counts as well.
		if ( $before ) {
			$prices[] = $effective( $before );
		}

		return $prices ? min( $prices ) : null;
	}
}
