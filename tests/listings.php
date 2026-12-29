<?php
// Run listing methods without a WordPress installation or a database.
require __DIR__ . '/../plugins/cherry-team/public/includes/class-cherry-team-data.php';
require __DIR__ . '/../plugins/cherry-testimonials/public/includes/class-cherry-testimonials-data.php';

function add_action() {}
function do_action() {}
function apply_filters( $hook, $value ) { return $value; }
function wp_parse_args( $args, $defaults ) { return $args + $defaults; }
function is_wp_error( $value ) { return $value instanceof Exception; }
function esc_attr( $value ) { return $value; }
function wp_reset_query() { $GLOBALS['wp_query'] = $GLOBALS['wp_the_query']; }
function wp_reset_postdata() {}
function get_the_posts_pagination() { return $GLOBALS['wp_query']->label; }

trait ListingFixture {
	public $fail = false;
	public $nested = false;

	function listing( $query, $args ) {
		if ( 'throw' === $this->fail ) {
			throw new RuntimeException( 'template failed' );
		}
		if ( $this->nested ) {
			$this->nested = false;
			$this->render( $args );
		}
		if ( $query !== $GLOBALS['wp_query'] ) {
			throw new LogicException( 'Lost the active listing query' );
		}
		return 'listing';
	}
}

class TeamFixture extends Cherry_Team_Data {
	use ListingFixture;
	function render( $args ) { return $this->the_team( $args ); }
	function get_team( $args = '' ) { return true === $this->fail ? new Exception() : (object) array( 'label' => 'pager' ); }
	function get_team_loop( $query, $args ) { return $this->listing( $query, $args ); }
}
class TestimonialsFixture extends Cherry_Testimonials_Data {
	use ListingFixture;
	function render( $args ) { return $this->the_testimonials( $args ); }
	function get_testimonials( $args = '' ) { return true === $this->fail ? new Exception() : (object) array( 'label' => 'pager' ); }
	function get_testimonials_loop( $query, $args ) { return $this->listing( $query, $args ); }
}

$wp_the_query = new stdClass();
$errors = 0;
foreach ( array( new TeamFixture(), new TestimonialsFixture() ) as $fixture ) {
	foreach ( array( 'containerless', 'nested', 'error', 'exception' ) as $case ) {
		$wp_query = $parent = new stdClass();
		$fixture->nested = 'nested' === $case;
		$fixture->fail = 'exception' === $case ? 'throw' : 'error' === $case;
		try {
			$html = $fixture->render( array( 'echo' => false, 'template' => '', 'container' => false, 'pager' => true ) );
			if ( $fixture->fail ? 'error' !== $case || null !== $html : ! str_contains( $html, 'listing</div>pager' ) ) {
				throw new LogicException( 'Unexpected output' );
			}
		} catch ( Throwable $e ) {
			if ( 'exception' !== $case || 'template failed' !== $e->getMessage() ) {
				echo get_class( $fixture ), " $case ", $e->getMessage(), PHP_EOL;
				++$errors;
			}
		}
		if ( $wp_query !== $parent ) {
			echo get_class( $fixture ), " $case lost parent query", PHP_EOL;
			++$errors;
		}
	}
}
exit( $errors ? 1 : 0 );
