<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GWP_Page_URL_Exporter_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'gwp_add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'gwp_enqueue' ) );
		add_action( 'admin_post_gwp_export_txt', array( $this, 'gwp_handle_export_txt' ) );
		add_action( 'admin_post_gwp_export_selected_txt', array( $this, 'gwp_handle_export_selected_txt' ) );
	}

	public function gwp_add_menu() {
		add_menu_page(
			__( 'GWP Page Exporter', 'gwp-page-url-exporter' ),
			__( 'GWP Page Exporter', 'gwp-page-url-exporter' ),
			'manage_options',
			'gwp-page-exporter',
			array( $this, 'gwp_render_page' ),
			'dashicons-download',
			80
		);
	}

	public function gwp_enqueue( $hook ) {
		if ( $hook !== 'toplevel_page_gwp-page-exporter' ) {
			return;
		}
		wp_enqueue_style( 'gwp-admin', GWP_PUE_PLUGIN_URL . 'assets/css/admin.css', array(), GWP_PUE_VERSION );
		wp_enqueue_script( 'gwp-admin', GWP_PUE_PLUGIN_URL . 'assets/js/admin.js', array(), GWP_PUE_VERSION, true );
	}

	protected function gwp_get_options() {
		$defaults = array(
			'include_home_url' => 1,
			'posts_per_page'   => 20,
			'include_parent_slugs' => 1,
		);
		$opts = get_option( 'gwp_pue_options', array() );
		return wp_parse_args( is_array( $opts ) ? $opts : array(), $defaults );
	}

	protected function gwp_normalize_path_from_permalink( $permalink ) {
		$path = wp_parse_url( $permalink, PHP_URL_PATH );
		if ( empty( $path ) ) {
			$path = '/';
		}
		if ( $path !== '/' ) {
			$path = '/' . ltrim( rtrim( $path, '/' ), '/' );
		}
		return $path;
	}

	protected function gwp_get_items( $search = '', $paged = 1, $per_page = 20, $post_type = 'page' ) {
		$args = array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'posts_per_page' => ( (int) $per_page === -1 ? -1 : max( 1, (int) $per_page ) ),
			'paged'          => max( 1, (int) $paged ),
			'fields'         => 'all',
			's'              => $search,
		);
		$q = new WP_Query( $args );

		$items = array();
		$opts = $this->gwp_get_options();
		$include_full_path = ! empty( $opts['include_parent_slugs'] );
		if ( $q->have_posts() ) {
			foreach ( $q->posts as $post ) {
				if ( $include_full_path ) {
					$permalink = get_permalink( $post );
					$path      = $this->gwp_normalize_path_from_permalink( $permalink );
				} else {
					$path = '/' . ltrim( sanitize_title( $post->post_name ), '/' );
				}
				$code      = "<?php echo esc_url( home_url( '" . $path . "' ) ); ?>";
				$items[]   = array(
					'id'    => (int) $post->ID,
					'title' => get_the_title( $post ),
					'slug'  => $post->post_name,
					'path'  => $path,
					'code'  => $code,
				);
			}
		}
		return array(
			'items'          => $items,
			'found_posts'    => (int) $q->found_posts,
			'max_num_pages'  => (int) $q->max_num_pages,
			'current_page'   => (int) $args['paged'],
			'posts_per_page' => (int) $args['posts_per_page'],
			'search'         => $search,
		);
	}

	public function gwp_handle_export_txt() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'gwp-page-url-exporter' ) );
		}
		check_admin_referer( 'gwp_export_txt', 'gwp_nonce' );

		$opts   = $this->gwp_get_options();
		// Fetch all pages ignoring pagination for export
		$post_type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : 'page';
		$all    = $this->gwp_get_items( '', 1, -1, $post_type );
		$items  = $all['items'];
		$lines  = array();
		if ( ! empty( $opts['include_home_url'] ) ) {
			$lines[] = "<?php echo esc_url( home_url( '/' ) ); ?>";
		}
		foreach ( $items as $item ) {
			$lines[] = $item['code'];
		}
		$output = implode( "\n", $lines ) . "\n";

		nocache_headers();
		header( 'Content-Type: text/plain; charset=' . get_option( 'blog_charset' ) );
		header( 'Content-Disposition: attachment; filename="gwp-page-urls.txt"' );
		header( 'Content-Length: ' . strlen( $output ) );
		echo $output;
		exit;
	}

	public function gwp_handle_export_selected_txt() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'gwp-page-url-exporter' ) );
		}
		check_admin_referer( 'gwp_export_selected_txt', 'gwp_selected_nonce' );

		$ids = isset( $_POST['gwp_selected'] ) ? (array) $_POST['gwp_selected'] : array();
		$ids = array_map( 'absint', $ids );
		$ids = array_filter( $ids );

		$opts  = $this->gwp_get_options();
		$lines = array();
		if ( ! empty( $opts['include_home_url'] ) ) {
			$lines[] = "<?php echo esc_url( home_url( '/' ) ); ?>";
		}
		if ( ! empty( $ids ) ) {
			$posts = get_posts( array(
				'post_type'      => 'any',
				'post__in'       => $ids,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
			) );
			foreach ( $posts as $post ) {
				if ( ! empty( $opts['include_parent_slugs'] ) ) {
					$path = $this->gwp_normalize_path_from_permalink( get_permalink( $post ) );
				} else {
					$path = '/' . ltrim( sanitize_title( $post->post_name ), '/' );
				}
				$lines[] = "<?php echo esc_url( home_url( '" . $path . "' ) ); ?>";
			}
		}
		$output = implode( "\n", $lines ) . "\n";

		nocache_headers();
		header( 'Content-Type: text/plain; charset=' . get_option( 'blog_charset' ) );
		header( 'Content-Disposition: attachment; filename="gwp-selected-page-urls.txt"' );
		header( 'Content-Length: ' . strlen( $output ) );
		echo $output;
		exit;
	}

	public function gwp_render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$opts       = $this->gwp_get_options();
		$search     = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		$paged      = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$per_page   = isset( $opts['posts_per_page'] ) ? absint( $opts['posts_per_page'] ) : 20;
		$selected_pt = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : 'page';
		$data       = $this->gwp_get_items( $search, $paged, $per_page, $selected_pt );
		$items      = $data['items'];
		$export_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'    => 'gwp_export_txt',
					'post_type' => $selected_pt,
				),
				admin_url( 'admin-post.php' )
			),
			'gwp_export_txt',
			'gwp_nonce'
		);

		echo '<div class="wrap gwp-wrap">';
		echo '<h1>' . esc_html__( 'GWP Page Exporter', 'gwp-page-url-exporter' ) . '</h1>';

		echo '<p class="gwp-desc">' . esc_html__( 'Export WordPress pages as PHP snippets using esc_url and home_url.', 'gwp-page-url-exporter' ) . '</p>';

		echo '<div class="gwp-actions">';
		echo '<a class="button button-primary gwp-export-txt" href="' . esc_url( $export_url ) . '">' . esc_html__( 'Export All Pages (TXT)', 'gwp-page-url-exporter' ) . '</a> ';
		echo '<button type="button" class="button gwp-copy-all" data-target="#gwp-code-preview">' . esc_html__( 'Copy All', 'gwp-page-url-exporter' ) . '</button>';
		echo '</div>';

		echo '<form method="get" class="gwp-search-form">';
		echo '<input type="hidden" name="page" value="gwp-page-exporter" />';
		echo '<p>';
		echo '<label for="gwp-post-type">' . esc_html__( 'Post Type', 'gwp-page-url-exporter' ) . '</label> ';
		echo '<select id="gwp-post-type" name="post_type">';
		$types = get_post_types( array( 'public' => true ), 'objects' );
		foreach ( $types as $type ) {
			$sel = selected( $selected_pt, $type->name, false );
			echo '<option value="' . esc_attr( $type->name ) . '" ' . $sel . '>' . esc_html( $type->labels->singular_name ) . '</option>';
		}
		echo '</select> ';
		echo '<input type="search" class="regular-text" name="s" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr__( 'Search…', 'gwp-page-url-exporter' ) . '" /> ';
		echo '<button type="submit" class="button">' . esc_html__( 'Search', 'gwp-page-url-exporter' ) . '</button></p>';
		echo '</form>';

		echo '<h2>' . esc_html__( 'Items', 'gwp-page-url-exporter' ) . '</h2>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'gwp_export_selected_txt', 'gwp_selected_nonce' );
		echo '<input type="hidden" name="action" value="gwp_export_selected_txt" />';
		echo '<table class="widefat fixed striped gwp-table">';
		echo '<thead><tr>';
		echo '<th class="check-column"><input type="checkbox" class="gwp-select-all" /></th>';
		echo '<th>' . esc_html__( 'Title', 'gwp-page-url-exporter' ) . '</th>';
		echo '<th>' . esc_html__( 'Slug', 'gwp-page-url-exporter' ) . '</th>';
		echo '<th>' . esc_html__( 'Generated PHP Code', 'gwp-page-url-exporter' ) . '</th>';
		echo '</tr></thead><tbody>';

		$all_codes = array();
		foreach ( $items as $item ) {
			$all_codes[] = $item['code'];
			echo '<tr>';
			echo '<th class="check-column"><input type="checkbox" class="gwp-select" name="gwp_selected[]" value="' . esc_attr( (string) $item['id'] ) . '" data-code="' . esc_attr( $item['code'] ) . '" data-title="' . esc_attr( $item['title'] ) . '" /></th>';
			echo '<td>';
			echo '<div class="gwp-code-row">';
			echo '<span class="gwp-title" data-title="' . esc_attr( $item['title'] ) . '">' . esc_html( $item['title'] ) . '</span>';
			echo '<button type="button" class="button gwp-copy-title" data-title="' . esc_attr( $item['title'] ) . '">' . esc_html__( 'Copy Title', 'gwp-page-url-exporter' ) . '</button>';
			echo '</div>';
			echo '</td>';
			echo '<td>';
			echo '<div class="gwp-code-row">';
			echo '<code class="gwp-slug" data-slug="' . esc_attr( $item['slug'] ) . '" title="' . esc_attr__( 'Click to copy slug', 'gwp-page-url-exporter' ) . '">' . esc_html( $item['slug'] ) . '</code>';
			echo '<button type="button" class="button gwp-copy-slug" data-slug="' . esc_attr( $item['slug'] ) . '">' . esc_html__( 'Copy Slug', 'gwp-page-url-exporter' ) . '</button>';
			echo '</div>';
			echo '</td>';
			$code_html = esc_html( $item['code'] );
			echo '<td>';
			echo '<div class="gwp-code-row">';
			echo '<textarea readonly class="gwp-code" rows="2">' . $code_html . '</textarea>';
			echo '<button type="button" class="button gwp-copy" data-code="' . esc_attr( $item['code'] ) . '">' . esc_html__( 'Copy', 'gwp-page-url-exporter' ) . '</button>';
			echo '</div>';
			echo '</td>';
			echo '</tr>';
		}
		echo '</tbody></table>';

		$pagination = paginate_links( array(
			'base'      => add_query_arg( array( 'paged' => '%#%', 's' => rawurlencode( $search ), 'page' => 'gwp-page-exporter', 'post_type' => rawurlencode( $selected_pt ) ), admin_url( 'admin.php' ) ),
			'format'    => '',
			'current'   => max( 1, $paged ),
			'total'     => max( 1, (int) $data['max_num_pages'] ),
			'type'      => 'array',
		) );
		if ( ! empty( $pagination ) && is_array( $pagination ) ) {
			echo '<div class="tablenav"><div class="tablenav-pages">';
			foreach ( $pagination as $link ) {
				echo '<span class="pagination-links">' . $link . '</span> ';
			}
			echo '</div></div>';
		}

		echo '<p>';
		echo '<button type="button" class="button gwp-copy-selected">' . esc_html__( 'Copy Selected', 'gwp-page-url-exporter' ) . '</button> ';
		echo '<button type="button" class="button gwp-copy-selected-titles">' . esc_html__( 'Copy Selected Titles', 'gwp-page-url-exporter' ) . '</button> ';
		echo '<button type="submit" class="button button-secondary">' . esc_html__( 'Export Selected (TXT)', 'gwp-page-url-exporter' ) . '</button>';
		echo '</p>';

		echo '</form>';

		$preview = implode( "\n", $all_codes );
		if ( ! empty( $opts['include_home_url'] ) ) {
			$preview = "<?php echo esc_url( home_url( '/' ) ); ?>\n" . $preview;
		}
		echo '<h2>' . esc_html__( 'Code Preview', 'gwp-page-url-exporter' ) . '</h2>';
		echo '<textarea id="gwp-code-preview" class="gwp-code-preview" rows="12" readonly>' . esc_textarea( $preview ) . '</textarea>';

		echo '</div>';
	}
}
