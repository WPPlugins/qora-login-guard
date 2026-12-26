<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Self-contained pure PHP QR Code SVG generator (ISO/IEC 18004, Byte mode, ECC Level L, Versions 1-10).
 */
class Qora_LG_QR {

	private static $gf_exp = array();
	private static $gf_log = array();

	private static function init_gf() {
		if ( ! empty( self::$gf_exp ) ) {
			return;
		}
		$x = 1;
		for ( $i = 0; $i < 255; $i++ ) {
			self::$gf_exp[ $i ] = $x;
			self::$gf_log[ $x ] = $i;
			$x                 <<= 1;
			if ( $x & 0x100 ) {
				$x ^= 0x11D;
			}
		}
		for ( $i = 255; $i < 512; $i++ ) {
			self::$gf_exp[ $i ] = self::$gf_exp[ $i - 255 ];
		}
	}

	private static function gf_mul( $a, $b ) {
		if ( 0 === $a || 0 === $b ) {
			return 0;
		}
		return self::$gf_exp[ self::$gf_log[ $a ] + self::$gf_log[ $b ] ];
	}

	private static function rs_poly( $degree ) {
		self::init_gf();
		$poly = array( 1 );
		for ( $i = 0; $i < $degree; $i++ ) {
			$next = array_fill( 0, count( $poly ) + 1, 0 );
			$root = self::$gf_exp[ $i ];
			foreach ( $poly as $j => $coef ) {
				$next[ $j ]     ^= $coef;
				$next[ $j + 1 ] ^= self::gf_mul( $coef, $root );
			}
			$poly = $next;
		}
		return $poly;
	}

	private static function rs_encode( $data, $ecc_len ) {
		$gen = self::rs_poly( $ecc_len );
		$res = array_merge( $data, array_fill( 0, $ecc_len, 0 ) );
		$n   = count( $data );
		for ( $i = 0; $i < $n; $i++ ) {
			$coef = $res[ $i ];
			if ( 0 !== $coef ) {
				for ( $j = 0; $j <= $ecc_len; $j++ ) {
					$res[ $i + $j ] ^= self::gf_mul( $gen[ $j ], $coef );
				}
			}
		}
		return array_slice( $res, $n );
	}

	public static function svg( $text, $size = 180 ) {
		$bytes = array_values( unpack( 'C*', (string) $text ) );
		$len   = count( $bytes );

		// Version => [ data_cap, blocks: [ [count, data_cw, ecc_cw], ... ], align_coords, version_bits ]
		$specs = array(
			1  => array( 17, array( array( 1, 19, 7 ) ), array(), 0 ),
			2  => array( 32, array( array( 1, 34, 10 ) ), array( 6, 18 ), 0 ),
			3  => array( 53, array( array( 1, 55, 15 ) ), array( 6, 22 ), 0 ),
			4  => array( 78, array( array( 1, 80, 20 ) ), array( 6, 26 ), 0 ),
			5  => array( 106, array( array( 1, 108, 26 ) ), array( 6, 30 ), 0 ),
			6  => array( 134, array( array( 2, 68, 18 ) ), array( 6, 34 ), 0 ),
			7  => array( 154, array( array( 2, 78, 20 ) ), array( 6, 22, 38 ), 0x07C94 ),
			8  => array( 192, array( array( 2, 97, 24 ) ), array( 6, 24, 42 ), 0x085BC ),
			9  => array( 230, array( array( 2, 116, 30 ) ), array( 6, 26, 46 ), 0x09A99 ),
			10 => array( 271, array( array( 2, 68, 18 ), array( 2, 69, 18 ) ), array( 6, 28, 50 ), 0x0A4D3 ),
		);

		$ver = 0;
		foreach ( $specs as $v => $sp ) {
			if ( $len <= $sp[0] ) {
				$ver = $v;
				break;
			}
		}
		if ( 0 === $ver ) {
			return '';
		}

		$spec       = $specs[ $ver ];
		$dim        = 17 + 4 * $ver;
		$cc_bits    = $ver >= 10 ? 16 : 8;
		$total_data = 0;
		foreach ( $spec[1] as $blk ) {
			$total_data += $blk[0] * $blk[1];
		}

		// Build bit stream: Byte mode (0100), length, data, terminator, padding.
		$bits = array( 0, 1, 0, 0 );
		for ( $i = $cc_bits - 1; $i >= 0; $i-- ) {
			$bits[] = ( $len >> $i ) & 1;
		}
		foreach ( $bytes as $b ) {
			for ( $i = 7; $i >= 0; $i-- ) {
				$bits[] = ( $b >> $i ) & 1;
			}
		}
		$max_bits = $total_data * 8;
		for ( $i = 0; $i < 4 && count( $bits ) < $max_bits; $i++ ) {
			$bits[] = 0;
		}
		while ( count( $bits ) % 8 !== 0 ) {
			$bits[] = 0;
		}
		$pad_bytes = array( 0xEC, 0x11 );
		$pi        = 0;
		while ( count( $bits ) < $max_bits ) {
			$pb = $pad_bytes[ $pi % 2 ];
			for ( $i = 7; $i >= 0; $i-- ) {
				$bits[] = ( $pb >> $i ) & 1;
			}
			++$pi;
		}

		$data_cw = array();
		for ( $i = 0; $i < $max_bits; $i += 8 ) {
			$val = 0;
			for ( $j = 0; $j < 8; $j++ ) {
				$val = ( $val << 1 ) | $bits[ $i + $j ];
			}
			$data_cw[] = $val;
		}

		// Split into RS blocks and interleave.
		$data_blocks = array();
		$ecc_blocks  = array();
		$offset      = 0;
		$max_d       = 0;
		$max_e       = 0;
		foreach ( $spec[1] as $grp ) {
			for ( $k = 0; $k < $grp[0]; $k++ ) {
				$blk           = array_slice( $data_cw, $offset, $grp[1] );
				$offset       += $grp[1];
				$ecc           = self::rs_encode( $blk, $grp[2] );
				$data_blocks[] = $blk;
				$ecc_blocks[]  = $ecc;
				$max_d         = max( $max_d, $grp[1] );
				$max_e         = max( $max_e, $grp[2] );
			}
		}

		$final_cw = array();
		for ( $i = 0; $i < $max_d; $i++ ) {
			foreach ( $data_blocks as $blk ) {
				if ( isset( $blk[ $i ] ) ) {
					$final_cw[] = $blk[ $i ];
				}
			}
		}
		for ( $i = 0; $i < $max_e; $i++ ) {
			foreach ( $ecc_blocks as $ecc ) {
				if ( isset( $ecc[ $i ] ) ) {
					$final_cw[] = $ecc[ $i ];
				}
			}
		}

		// Build matrix: -1 = empty, 0 = light, 1 = dark; $fn = function module flag.
		$mat = array_fill( 0, $dim, array_fill( 0, $dim, -1 ) );
		$fn  = array_fill( 0, $dim, array_fill( 0, $dim, false ) );

		$set_fn = static function ( $r, $c, $v ) use ( &$mat, &$fn, $dim ) {
			if ( $r >= 0 && $r < $dim && $c >= 0 && $c < $dim ) {
				$mat[ $r ][ $c ] = $v ? 1 : 0;
				$fn[ $r ][ $c ]  = true;
			}
		};

		// Finder patterns + separators.
		$draw_finder = static function ( $r0, $c0 ) use ( $set_fn ) {
			for ( $dr = -1; $dr <= 7; $dr++ ) {
				for ( $dc = -1; $dc <= 7; $dc++ ) {
					if ( $dr < 0 || $dr > 6 || $dc < 0 || $dc > 6 ) {
						$set_fn( $r0 + $dr, $c0 + $dc, 0 );
					} else {
						$dark = ( 0 === $dr || 6 === $dr || 0 === $dc || 6 === $dc || ( $dr >= 2 && $dr <= 4 && $dc >= 2 && $dc <= 4 ) );
						$set_fn( $r0 + $dr, $c0 + $dc, $dark ? 1 : 0 );
					}
				}
			}
		};
		$draw_finder( 0, 0 );
		$draw_finder( 0, $dim - 7 );
		$draw_finder( $dim - 7, 0 );

		// Alignment patterns.
		$align = $spec[2];
		foreach ( $align as $ar ) {
			foreach ( $align as $ac ) {
				if ( $fn[ $ar ][ $ac ] ) {
					continue;
				}
				for ( $dr = -2; $dr <= 2; $dr++ ) {
					for ( $dc = -2; $dc <= 2; $dc++ ) {
						$dark = ( 2 === abs( $dr ) || 2 === abs( $dc ) || ( 0 === $dr && 0 === $dc ) );
						$set_fn( $ar + $dr, $ac + $dc, $dark ? 1 : 0 );
					}
				}
			}
		}

		// Timing patterns.
		for ( $i = 8; $i < $dim - 8; $i++ ) {
			if ( ! $fn[6][ $i ] ) {
				$set_fn( 6, $i, 0 === $i % 2 ? 1 : 0 );
			}
			if ( ! $fn[ $i ][6] ) {
				$set_fn( $i, 6, 0 === $i % 2 ? 1 : 0 );
			}
		}

		// Dark module & reserve format info areas.
		$set_fn( $dim - 8, 8, 1 );
		for ( $i = 0; $i < 9; $i++ ) {
			if ( ! $fn[8][ $i ] ) {
				$set_fn( 8, $i, 0 );
			}
			if ( ! $fn[ $i ][8] ) {
				$set_fn( $i, 8, 0 );
			}
		}
		for ( $i = 0; $i < 8; $i++ ) {
			if ( ! $fn[8][ $dim - 1 - $i ] ) {
				$set_fn( 8, $dim - 1 - $i, 0 );
			}
			if ( ! $fn[ $dim - 1 - $i ][8] ) {
				$set_fn( $dim - 1 - $i, 8, 0 );
			}
		}

		// Version info for V7+.
		if ( $spec[3] ) {
			$vb = $spec[3];
			for ( $i = 0; $i < 18; $i++ ) {
				$bit = ( $vb >> $i ) & 1;
				$set_fn( (int) floor( $i / 3 ), $dim - 11 + ( $i % 3 ), $bit );
				$set_fn( $dim - 11 + ( $i % 3 ), (int) floor( $i / 3 ), $bit );
			}
		}

		// Place data bits in zigzag.
		$cw_bits = array();
		foreach ( $final_cw as $cw ) {
			for ( $i = 7; $i >= 0; $i-- ) {
				$cw_bits[] = ( $cw >> $i ) & 1;
			}
		}
		$bi  = 0;
		$up  = true;
		$col = $dim - 1;
		while ( $col > 0 ) {
			if ( 6 === $col ) {
				--$col;
			}
			for ( $step = 0; $step < $dim; $step++ ) {
				$r = $up ? ( $dim - 1 - $step ) : $step;
				for ( $dc = 0; $dc < 2; $dc++ ) {
					$c = $col - $dc;
					if ( ! $fn[ $r ][ $c ] ) {
						$mat[ $r ][ $c ] = $cw_bits[ $bi ] ?? 0;
						++$bi;
					}
				}
			}
			$up   = ! $up;
			$col -= 2;
		}

		// Apply mask 0 ((r + c) % 2 === 0) and write format info (Level L + mask 0 = 0x77C4).
		for ( $r = 0; $r < $dim; $r++ ) {
			for ( $c = 0; $c < $dim; $c++ ) {
				if ( ! $fn[ $r ][ $c ] && 0 === ( ( $r + $c ) % 2 ) ) {
					$mat[ $r ][ $c ] ^= 1;
				}
			}
		}

		$fmt = 0x77C4;
		for ( $i = 0; $i < 15; $i++ ) {
			$bit = ( $fmt >> $i ) & 1;
			if ( $i < 6 ) {
				$mat[ $i ][8] = $bit;
			} elseif ( $i < 8 ) {
				$mat[ $i + 1 ][8] = $bit;
			} else {
				$mat[ $dim - 15 + $i ][8] = $bit;
			}

			if ( $i < 8 ) {
				$mat[8][ $dim - 1 - $i ] = $bit;
			} elseif ( $i < 9 ) {
				$mat[8][ 15 - $i ] = $bit;
			} else {
				$mat[8][ 14 - $i ] = $bit;
			}
		}

		// Render SVG with 2-module quiet zone.
		$q     = 2;
		$total = $dim + 2 * $q;
		$paths = array();
		for ( $r = 0; $r < $dim; $r++ ) {
			for ( $c = 0; $c < $dim; $c++ ) {
				if ( 1 === $mat[ $r ][ $c ] ) {
					$x       = $c + $q;
					$y       = $r + $q;
					$paths[] = "M{$x},{$y}h1v1h-1z";
				}
			}
		}

		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $total . '" width="' . (int) $size . '" height="' . (int) $size . '" shape-rendering="crispEdges" style="background:#ffffff;border:1px solid #e5e7eb;border-radius:6px;display:block;"><path fill="#111827" d="' . implode( '', $paths ) . '"/></svg>';
	}
}
