<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Migration {

	public function __construct() {
		add_action( 'admin_init', [$this, 'bulk_migration_hooks'] );
		add_action( 'admin_notices', [$this, 'admin_notices_1_2'] );

		add_action( 'admin_notices', [$this, 'admin_notices_1_0'] );
		// add_action( 'admin_notices', [$this, 'admin_notices_0_9'] );

		// Run actions after theme update
		add_action( 'upgrader_process_complete',  [$this, 'after_theme_update'], 10, 2 );
	}

	/**
	 * Needed for the migration to Bricks 1.2
	 */
	public function bulk_migration_hooks() {
		$post_types = get_post_types( ['public' => true] );
		$post_types[] = BRICKS_DB_TEMPLATE_SLUG;

		foreach ( $post_types as $type ) {
			if ( $type === 'attachment' ) {
				continue;
			}

			add_filter( "handle_bulk_actions-edit-{$type}", [$this, 'handle_migration_action'], 10, 3 );
		}
	}

	/**
	 * Migration to Bricks 1.2
	 *
	 * Convert Bricks data to new container data.
	 *
	 * @return void
	 */
	public function admin_notices_1_2() {
		$this->migration_1_2_new_layout_structure();

		if ( isset( $_GET['bricks_bulk_action'] ) && $_GET['bricks_bulk_action'] === 'migration_container' ) {
			echo Admin::admin_notice_html( 'success', esc_html__( 'Success: Your Bricks data was converted to the new container layout structure.', 'bricks' ) );
		}
	}

	/**
	 * Admin notice to migrate Bricks data via Bulk action
	 *
	 * NOTE: Not in use. Migrate all posts, pages, etc. to new layout data structure with one click.
	 *
	 * @return void
	 */
	public function migration_1_2_new_layout_structure() {
		$screen = get_current_screen();

		if ( empty( $screen->post_type ) || $screen->post_type === 'attachment' || empty( $screen->base ) || $screen->base !== 'edit' ) {
			return;
		}

		if ( $screen->post_type === BRICKS_DB_TEMPLATE_SLUG ) {
			$old_keys = ['_bricks_page_header', '_bricks_page_content', '_bricks_page_footer'];
			$new_keys = ['_bricks_page_header_2', '_bricks_page_content_2', '_bricks_page_footer_2'];
		} else {
			$old_keys = ['_bricks_page_content'];
			$new_keys = ['_bricks_page_content_2'];
		}

		// Check if we have old section/row/column data
		$old_section_data = self::get_query_bricks_data_posts( $old_keys, 1, $screen->post_type );

		if ( ! $old_section_data->have_posts() ) {
			return;
		}

		// Set the migration bulk action (display it on the bulk actions dropdown)
		add_filter( "bulk_actions-edit-{$screen->post_type}", [$this, 'add_migration_action'] );

		$new_container_data = self::get_query_bricks_data_posts( $new_keys, 1, $screen->post_type );

		if ( $new_container_data->have_posts() ) {
			return;
		}

		// Admin notice
		echo Admin::admin_notice_html(
			'info',
			sprintf(
				esc_html__( 'Bricks action required: Please migrate your existing Bricks data to the new container layout structure (%s).', 'bricks' ),
				Helpers::article_link( 'container-element#migrate', esc_html__( 'Learn more', 'bricks' ) )
			),
			false
		);

		// NOTE Not in use. Migrate data one by one via the Bulk action
		// if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'new_container_layout' ) {
		// 	self::migrate_all_bricks_data();

		// 	echo Admin::admin_notice_html(
		// 		'success',
		// 		sprintf(
		// 			esc_html__( 'Success: Your Bricks data was converted to the new container layout structure. %s', 'bricks' ),
		// 			Helpers::article_link( 'container-element', esc_html__( 'Learn more', 'bricks' ) )
		// 		)
		// 	);
		// }
	}

	/**
	 * Queries the entire site and converts old bricks data into the new layout structure
	 *
	 * @return void
	 */
	public static function migrate_all_bricks_data() {
		// Keep old section post meta data on the old keys to revert back, re-migrate, etc.
		$old_structure_keys = [
			'_bricks_page_header'  => BRICKS_DB_PAGE_HEADER,
			'_bricks_page_content' => BRICKS_DB_PAGE_CONTENT,
			'_bricks_page_footer'  => BRICKS_DB_PAGE_FOOTER,
		];

		foreach ( $old_structure_keys as $old_key => $new_key ) {
			$query = self::get_query_bricks_data_posts( $old_key );

			foreach ( $query->posts as $post_id ) {
				$old_content = get_post_meta( $post_id, $old_key, true );

				$new_content = self::convert_bricks_data( $old_content );

				if ( !empty( $new_content ) ) {
					update_post_meta( $post_id, $new_key, $new_content );
				}
			}
		}
	}

	public static function get_query_bricks_data_posts( $data_keys, $per_page = -1, $post_type = 'any' ) {
		$data_keys = (array) $data_keys;

		$query_args = [
			'post_type'              => $post_type,
			'posts_per_page'         => $per_page,
			'fields'                 => 'ids',
			'update_post_term_cache' => false,
			'no_found_rows'          => true,
			'meta_query'             => [],
		];

		foreach ( $data_keys as $data_key ) {
			$query_args['meta_query'][] = [
				'key'     => $data_key,
				'value' 	=> '',
				'compare' => '!=',
			];
		}

		if ( count( $query_args['meta_query'] ) > 1 ) {
			$query_args['meta_query']['relation'] = 'OR';
		}

		return new \WP_Query( $query_args );
	}

	/**
	 * Convert an array of dynamic content with the old structure data into the new layout structure
	 *
	 * @param array $old_list Dynamic content old structure data
	 * @return void
	 */
	public static function convert_bricks_data( $old_list ) {
		if ( ! is_array( $old_list ) || empty( $old_list ) ) {
			return [];
		}

		// Return: Data is already using the new flat list
		if ( isset( $old_list[0]['parent'] ) ) {
			return $old_list;
		}

		$flat_list = [];
		$text_align = false;

		// Sections
		foreach ( $old_list as $section_index => $section ) {
			$row_count = count( $section['rows'] );
			$new_section = ! empty( $section['settings'] ) ? self::convert_element( $section, 0 ) : false;
			$section_id = ! empty( $new_section['id'] ) ? $new_section['id'] : 0;

			if ( ! empty( $section['settings']['_typography']['text-align'] ) ) {
				$text_align = $section['settings']['_typography']['text-align'];
			}

			// Rows
			foreach ( $section['rows'] as $row_index => $row ) {
				$column_count = count( $row['columns'] );

				// Full width content section: Stretch row
				if ( isset( $section['settings']['_fullWidthContent'] ) && ! isset( $row['settings']['_width'] ) ) {
					if ( ! isset( $row['settings'] ) ) {
						$row['settings'] = [];
					}

					$row['settings']['_alignSelf'] = 'stretch';
				}

				$new_row = ! empty( $row['settings'] ) || $row_count > 1 || $column_count > 1 ? self::convert_element( $row, $section_id, $section ) : false;

				// Full width section: Add new row to make sure elements have a container with default container width (1100px)
				if ( ! $new_row && isset( $section['settings']['_fullWidthSection'] ) && ! isset( $section['settings']['_fullWidthContent'] ) ) {
					$new_row = [
						'id' 				=> Helpers::generate_random_id( false ),
						'name' 			=> 'container',
						'settings' 	=> [],
						'parent'		=> $section_id,
						'children'	=> [],
					];

					// Set container padding to default column padding
					if ( count( $row['columns'] ) === 1 && ! isset( $row['columns'][0]['settings']['_padding'] ) ) {
						$new_row['settings']['_padding'] = [
							'top'    => 15,
							'right'  => 15,
							'bottom' => 15,
							'left'   => 15,
						];
					}
				}

				$row_id = ! empty( $new_row['id'] ) ? $new_row['id'] : $section_id;

				// Columns
				foreach ( $row['columns'] as $column_index => $column ) {
					$new_column = ! empty( $column['settings'] ) || ! empty( $column['elements'] ) ? self::convert_element( $column, $row_id, $row ) : false;
					$column_id = ! empty( $new_column['id'] ) ? $new_column['id'] : $row_id;

					if ( ! empty( $column['elements'] ) ) {
						foreach ( $column['elements'] as $element ) {
							$new_element = self::convert_element( $element, $column_id, $column );

							if ( $text_align === 'center' ) {
								if ( ! isset( $new_element['settings'] ) ) {
									$new_element['settings'] = [];
								}

								$new_element['settings']['_alignSelf'] = 'center';
							}

							$flat_list[] = $new_element;

							// Column is element parent
							if ( $new_column ) {
								$new_column['children'][] = $new_element['id'];
							}

							// Row is element parent
							else if ( $new_row ) {
								$new_row['children'][] = $new_element['id'];
							}

							// Section is element parent
							else if ( $new_section ) {
								$new_section['children'][] = $new_element['id'];
							}
						}
					} // _element

					// Add column to flat list
					if ( $new_column ) {
						if ( empty( $new_row['new_column'] ) ) {
							$new_column['label'] = 'Column #' . ($column_index + 1);
						}

						$flat_list[] = $new_column;

						// Row is parent container
						if ( $new_row ) {
							$new_row['children'][] = $new_column['id'];
						}

						// Section is parent container
						else if ( $new_section ) {
							$new_section['children'][] = $new_column['id'];
						}
					}
				} // _column

				// Add row to flat list
				if ( $new_row ) {
					if ( empty( $new_row['label'] ) ) {
						$new_row['label'] = 'Row #' . ($row_index + 1);
					}

					$flat_list[] = $new_row;

					if ( $new_section ) {
						$new_section['children'][] = $new_row['id'];
					}
				}
			} // _row

			// Add section to flat list
			if ( $new_section ) {
				if ( empty( $new_section['label'] ) ) {
					$new_section['label'] = 'Section #' . ($section_index + 1);
				}

				$flat_list[] = $new_section;
			}
		} // _section

		return $flat_list;
	}

	/**
	 * Convert elements from old format to new one, including the settings
	 *
	 * @param array $element
	 * @param mixed $parent_id
	 * @param array $wrapper_element The old section/row/column element
	 * @return void
	 */
	public static function convert_element( $element, $parent_id = 0, $wrapper_element = [] ) {
		$name = in_array( $element['name'], ['section', 'row', 'column', 'container'] ) ? 'container' : $element['name'];
		$old_element_id = $element['id'];
		$new_element_id = Helpers::generate_random_id( false );

		$new_element = [
			'id' 				=> $new_element_id,
			'name' 			=> $name,
			'parent'		=> $parent_id,
		];

		// Check if element is global element: Set 'global' property with element ID
		if ( $name !== 'container' ) {
			$global_elements = get_option( BRICKS_DB_GLOBAL_ELEMENTS, [] );

			foreach ( $global_elements as $global_element ) {
				if ( ! empty( $global_element['global'] ) && $global_element['global'] === $old_element_id ) {
					$new_element['global'] = $old_element_id;
				}

				else if ( ! empty( $global_element['id'] ) && $global_element['id'] === $old_element_id ) {
					$new_element['global'] = $old_element_id;
				}
			}
		}

		if ( $name === 'container' ) {
			$new_element['children'] = [];
		}

		if ( isset( $element['label'] ) ) {
			$new_element['label'] = $element['label'];
		}

		$settings = isset( $element['settings'] ) ? $element['settings'] : [];

		$new_element['settings'] = self::convert_settings( $element['name'], $settings, $wrapper_element, $old_element_id, $new_element_id );

		return $new_element;
	}

	/**
	 * Convert element settings to the new format
	 *
	 * @param array $old_name Element old name
	 * @param array $settings Element settings
	 * @param array $wrapper Wrapper element if exists
	 * @param string $old_element_id Old element ID
	 * @param string $new_element_id New element ID
	 *
	 * @return void
	 */
	public static function convert_settings( $old_name, $settings = [], $wrapper = [], $old_element_id = '', $new_element_id = '' ) {
		$wrapper_settings = isset( $wrapper['settings'] ) ? $wrapper['settings'] : [];

		// Section settings
		if ( isset( $settings['_fullWidthSection'] ) ) {
			$settings['_alignSelf'] = 'stretch';

			unset( $settings['_fullWidthSection'] );

			if ( ! isset( $settings['_justifyContent'] ) ) {
				$settings['_justifyContent'] = 'center';
			}

			if ( ! isset( $settings['_alignItems'] ) ) {
				$settings['_alignItems'] = 'center';
			}
		}

		unset( $settings['_fullWidthContent'] );

		// "section" _rowsWidth -> "container" _width (for inner container)
		$settings = self::convert_properties_breakpoints( $settings, $wrapper_settings, '_width', '_rowsWidth' );

		if ( isset( $settings['_rowsDirection'] ) ) {
			$settings['_direction'] = $settings['_rowsDirection'];
			unset( $settings['_rowsDirection'] );
		}

		if ( isset( $settings['_rowsWrap'] ) ) {
			$settings['_flexWrap'] = $settings['_rowsWrap'];
			unset( $settings['_rowsWrap'] );
		}

		// Row settings
		// "row" _columnsWidth -> "container" _width (for inner container)
		$settings = self::convert_properties_breakpoints( $settings, $wrapper_settings, '_width', '_columnsWidth' );
		$settings = self::convert_properties_breakpoints( $settings, $wrapper_settings, '_margin', '_columnsMargin' );
		$settings = self::convert_properties_breakpoints( $settings, $wrapper_settings, '_padding', '_columnsPadding' );

		if ( isset( $settings['_columnsDirection'] ) ) {
			$settings['_direction'] = $settings['_columnsDirection'];
			unset( $settings['_columnsDirection'] );
		}

		else if ( $old_name === 'row' ) {
			$settings['_direction'] = 'row';

			// Set row direction in mobile landscape to 'column' (to show column below each other as we did up to v1.1.3)
			$settings['_direction_mobile_landscape'] = 'column';
		}

		if ( isset( $settings['_columnsWrap'] ) ) {
			$settings['_flexWrap'] = $settings['_columnsWrap'];
			unset( $settings['_columnsWrap'] );
		}

		// Column settings
		unset( $settings['_elementsWidthAuto'] );
		unset( $settings['_elementsWidthEqual'] );
		unset( $settings['_stretchColumn'] );

		// NOTE Set dolumn diretion to 'row', if justify content is set (e.g. most header templates)
		if ( $old_name == 'column' && ! empty( $settings['_justifyContent'] ) ) {
			if ( strpos( $settings['_justifyContent'], 'space' ) !== false ) {
				$settings['_direction'] = 'row';
			}

			// Column direction is 'column': Set align items instead of justifyContent
			else {
				$settings['_alignItems'] = $settings['_justifyContent'];
				unset( $settings['_justifyContent'] );
			}
		}

		// Column without padding: Add previous version default padding (15px)
		if ( $old_name == 'column' && ! isset( $settings['_padding'] ) ) {
			$settings['_padding'] = [
				'top'    => 15,
				'right'  => 15,
				'bottom' => 15,
				'left'   => 15,
			];
		}

		// Column text-align 'center' is now align-items 'center'
		if ( $old_name == 'column' && isset( $settings['_typography']['text-align'] ) ) {
			$column_text_align = $settings['_typography']['text-align'];

			switch ( $column_text_align ) {
				case 'center':
					$settings['_alignItems'] = 'center';
			}
		}

		// "column" _elementsMargin -> "elements" _margin
		if ( $old_name == 'column' ) {
			$settings = self::convert_properties_breakpoints( $settings, $wrapper_settings, '_margin', '_elementsMargin' );
		}

		if ( isset( $settings['_elementsDirection'] ) ) {
			$settings['_direction'] = $settings['_elementsDirection'];
			unset( $settings['_elementsDirection'] );
		}

		if ( isset( $settings['_elementsWrap'] ) ) {
			$settings['_flexWrap'] = $settings['_elementsWrap'];
			unset( $settings['_elementsWrap'] );
		}

		// Custom CSS selector
		if ( ! empty( $settings['_cssCustom'] ) ) {
			$settings['_cssCustom'] = str_replace( ".bricks-element-$old_element_id", "#bricks-element-$new_element_id", $settings['_cssCustom'] );
		}

		// Carousel element: Convert to new dynamic data
		if ( $old_name === 'carousel' && isset( $settings['fields'] ) && ! isset( $settings['fields'][0]['dynamicData'] ) && ! empty( $settings['type'] ) && $settings['type'] === 'posts' ) {
			foreach ( $settings['fields'] as $field_index => $field ) {
				if ( ! isset( $field['type'] ) ) {
					continue;
				}

				switch ( $field['type'] ) {
					case 'taxonomy':
						$settings['fields'][$field_index]['dynamicData'] = '{post_terms_category}';
					break;

					case 'excerpt':
						$settings['fields'][$field_index]['dynamicData'] = '{post_excerpt}';
					break;

					case 'meta':
						$settings['fields'][$field_index]['dynamicData'] = '{post_modified}';
					break;

					case 'readmore':
						$settings['fields'][$field_index]['dynamicData'] = '{read_more}';
					break;

					case 'title':
					case 'default':
						$settings['fields'][$field_index]['dynamicData'] = '{post_title:link}';
						$settings['fields'][$field_index]['tag'] = 'h3';
					break;
				}
			}
		}

		// Posts element: Convert to new dynamic data
		if ( $old_name === 'posts' && isset( $settings['fields'] ) && ! isset( $settings['fields'][0]['dynamicData'] ) ) {
			foreach ( $settings['fields'] as $field_index => $field ) {
				if ( ! isset( $field['type'] ) ) {
					continue;
				}

				switch ( $field['type'] ) {
					case 'taxonomy':
						$settings['fields'][$field_index]['dynamicData'] = '{post_terms_category}';
					break;

					case 'excerpt':
						$settings['fields'][$field_index]['dynamicData'] = '{post_excerpt}';
					break;

					case 'meta':
						$settings['fields'][$field_index]['dynamicData'] = '{post_modified}';
					break;

					case 'readmore':
						$settings['fields'][$field_index]['dynamicData'] = '{read_more}';
					break;

					case 'title':
					case 'default':
						$settings['fields'][$field_index]['dynamicData'] = '{post_title:link}';
						$settings['fields'][$field_index]['tag'] = 'h3';
					break;
				}
			}
		}

		// Related Posts element: Convert to new dynamic data
		if ( $old_name === 'related-posts' && isset( $settings['content'] ) && ! isset( $settings['content'][0]['dynamicData'] ) ) {
			foreach ( $settings['content'] as $field_index => $field ) {
				if ( ! isset( $field['type'] ) ) {
					continue;
				}

				switch ( $field['type'] ) {
					case 'taxonomy':
						$settings['content'][$field_index]['dynamicData'] = '{post_terms_category}';
					break;

					case 'excerpt':
						$settings['content'][$field_index]['dynamicData'] = '{post_excerpt}';
					break;

					case 'meta':
						$settings['content'][$field_index]['dynamicData'] = '{post_modified}';
					break;

					case 'readmore':
						$settings['content'][$field_index]['dynamicData'] = '{read_more}';
					break;

					case 'title':
					case 'default':
						$settings['content'][$field_index]['dynamicData'] = '{post_title:link}';
						$settings['content'][$field_index]['tag'] = 'h3';
					break;
				}
			}
		}

		// Post Meta element: Convert to new dynamic data
		if ( $old_name === 'post-meta' && ! isset( $settings['meta'][0]['dynamicData'] ) ) {
			foreach ( $settings['meta'] as $field_index => $field ) {
				if ( ! isset( $field['key'] ) ) {
					continue;
				}

				switch ( $field['key'] ) {
					case 'post_author':
						$settings['meta'][$field_index]['dynamicData'] = '{author_name}';
					break;

					case 'post_date':
					case 'post_modified':
						$settings['meta'][$field_index]['dynamicData'] = '{post_modified}';
					break;

					case 'comment_count':
						$settings['meta'][$field_index]['dynamicData'] = '{post_comments}';
					break;

					case 'default':
						$settings['meta'][$field_index]['dynamicData'] = '{post_title:link}';
						$settings['meta'][$field_index]['tag'] = 'h3';
					break;
				}
			}
		}

		// General elements
		unset( $settings['_widthAuto'] );

		return $settings;
	}

	/**
	 * Convert a setting property for the 4 breakpoints
	 *
	 * @param array $new_settings The new settings array
	 * @param array $old_settings The old settings array (or the wrapper settings when property preceeds child setting)
	 * @param string $new_property  e.g. '_width'
	 * @param string $old_property e.g. '_rowsWidth'
	 * @return void
	 */
	public static function convert_properties_breakpoints( $new_settings = [], $old_settings = [], $new_property = '', $old_property = '' ) {
		$breakpoints = array_keys( Setup::$breakpoints );
		$breakpoints[] = 'desktop';

		foreach ( $breakpoints as $breakpoint ) {
			$old_key = $breakpoint == 'desktop' ? $old_property : $old_property . '_' . $breakpoint;
			$new_key = $breakpoint == 'desktop' ? $new_property : $new_property . '_' . $breakpoint;

			if ( isset( $old_settings[$old_key] ) ) {
				$new_settings[$new_key] = $old_settings[$old_key];
			}

			unset( $new_settings[$old_key] );
		}

		return $new_settings;
	}

	/**
	 * Add bulk action "Migration"
	 */
	public function add_migration_action( $actions ) {
		$actions['migration_container'] = esc_html__( 'Migrate Bricks Data', 'bricks' );

		return $actions;
	}

	/**
	 * Handle bulk action "Migration"
	 *
	 * @param string $redirect_url Redirect URL.
	 * @param string $doaction     Action to run.
	 * @param array  $items        Items to run action on (post ids)
	 *
	 * @since 1.0
	 */
	public function handle_migration_action( $redirect_url, $doaction, $items ) {
		$old_structure_keys = [
			'_bricks_page_header'  => BRICKS_DB_PAGE_HEADER,
			'_bricks_page_content' => BRICKS_DB_PAGE_CONTENT,
			'_bricks_page_footer'  => BRICKS_DB_PAGE_FOOTER,
		];

		if ( $doaction === 'migration_container' ) {
			foreach ( $items as $post_id ) {
				foreach ( $old_structure_keys as $old_key => $new_key ) {
					$old_content = get_post_meta( $post_id, $old_key, true );

					$new_content = self::convert_bricks_data( $old_content );

					if ( !empty( $new_content ) ) {
						update_post_meta( $post_id, $new_key, $new_content );
					}
				}
			}
		}

		// Add notice feedback
		return add_query_arg( [
			'bricks_bulk_action' => 'migration_container',
		], $redirect_url );
	}

	/**
	 * Migration to 1.0
	 *
	 * 1. Convert user roles from settings to user capabilities
	 * 2. Convert user color palette to a multiple color palettes
	 *
	 * @return void
	 */
	public static function admin_notices_1_0() {
		self::migration_1_0_user_roles();
		self::migration_1_0_color_palettes();
	}

	public static function migration_1_0_user_roles() {
		// Migrate old user role settings to new Bricks user capabilities
		$settings = Database::get_global_settings();

		if ( ! isset( $settings['userRoles'] ) ) {
			return;
		}

		if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'migrate_user_roles' ) {
			// Set user fole to "Full Access"
			foreach ( $settings['userRoles'] as $role ) {
				wp_roles()->add_cap( $role, Capabilities::FULL_ACCESS );
			}

			unset( $settings['userRoles'] );

			$updated = update_option( BRICKS_DB_GLOBAL_SETTINGS, $settings );

			if ( $updated ) {
				echo Admin::admin_notice_html( 'success', sprintf( esc_html__( 'Success: User roles updated. Visit the new %sBuilder access%s settings tab', 'bricks' ), '<a href="'. menu_page_url( 'bricks-settings', false ) .'#tab-builder-access">','</a>'));
			}
		}

		// Admin notice
		else {
			echo Admin::admin_notice_html(
				'info',
				sprintf(
					esc_html__( 'Bricks action required: %s', 'bricks' ),
					'<a href="' . Helpers::settings_url( '&bricks_upgrade=migrate_user_roles' ) . '">' . esc_html__( 'Update user roles for improved builder access', 'bricks' ) . '</a>'
				),
				false
			);
		}
	}

	public static function migration_1_0_color_palettes() {
		$colors = get_option( BRICKS_DB_COLOR_PALETTE, [] );

		if ( empty( $colors ) || isset( $colors[0]['name'] ) ) {
			return;
		}

		if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'migrate_color_palettes' ) {
			foreach ( $colors as $key => $color ) {
				$colors[$key]['id'] = Helpers::generate_random_id( false );
				$colors[$key]['name'] = sprintf( esc_html__( 'Color #%s', 'bricks' ), $key + 1 );
			}

			$palettes[] = [
				'id' => Helpers::generate_random_id( false ),
				'name' => esc_html__( 'Default', 'bricks' ),
				'colors' => $colors
			];

			$updated = update_option( BRICKS_DB_COLOR_PALETTE, $palettes );

			if ( $updated ) {
				echo Admin::admin_notice_html(
					'success',
					esc_html__( 'Your colors were successfully converted to the new color palette.', 'bricks' )
				);
			}
		}

		// Admin notice
		else {
			echo Admin::admin_notice_html(
				'info',
				sprintf(
					esc_html__( 'Bricks action required: %s', 'bricks' ),
					'<a href="' . Helpers::settings_url( '&bricks_upgrade=migrate_color_palettes' ) . '">' . esc_html__( 'Convert colors to new color palette', 'bricks' ) . '</a>'
				),
				false
			);
		}
	}

	/**
	 * Migration version 0.9
	 *
	 * 1. Merge admin settings into global settings (All global settings are now located in WP dashboard
	 * 2. Rename db options 'presets' to 'theme_styles'
	 * 3. Rename '_mobile' settings to '_mobile_landscape'
	 *
	 * @since 1.0
	 */
	public static function admin_notices_0_9() {
		$admin_settings = get_option( 'bricks_admin_settings', [] );

		// STEP: Merge admin settings into global settings (now all available under Bricks > Settings)
		if ( is_array( $admin_settings ) && count( $admin_settings ) ) {
			self::migration_0_9_merge_admin_settings( $admin_settings );
		}

		// STEP: Store presets as theme styles
		$presets = get_option( 'bricks_presets', [] );

		if ( is_array( $presets ) && count( $presets ) ) {
			self::migration_0_9_store_presets_as_theme_styles( $presets );
		}

		// STEP: Rename '_mobile' settings to '_mobile_landscape'
		$post_ids_with_old_mobile_control_keys = get_posts( [
			'post_type'      => get_post_types(),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'order'          => 'ASC', // NOTE: Important to update newest revision last to update parent post!
			'meta_query'     => [
				'relation' => 'OR',
				[
					'key'     => BRICKS_DB_PAGE_HEADER,
					'value'   => '_mobile"',
					'compare' => 'LIKE',
				],
				[
					'key'     => BRICKS_DB_PAGE_CONTENT,
					'value'   => '_mobile"',
					'compare' => 'LIKE',
				],
				[
					'key'     => BRICKS_DB_PAGE_FOOTER,
					'value'   => '_mobile"',
					'compare' => 'LIKE',
				],
			],
		] );

		if ( count( $post_ids_with_old_mobile_control_keys ) ) {
			self::migration_0_9_rename_mobile_controls_to_mobile_landscape( $post_ids_with_old_mobile_control_keys );
		}
	}

	public static function migration_0_9_rename_mobile_controls_to_mobile_landscape( $post_ids_with_old_mobile_control_keys ) {
		// Rename '_mobile' setting keys to '_mobile_landscape'
		if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'rename_mobile_settings' ) {
			$mobile_settings_renamed_count = 0;

			// Loop through all bricks content type (header, content, footer) to find '_mobile"' settings
			foreach ( $post_ids_with_old_mobile_control_keys as $post_id ) {
				$content_types = [
					BRICKS_DB_PAGE_HEADER,
					BRICKS_DB_PAGE_CONTENT,
					BRICKS_DB_PAGE_FOOTER,
				];

				foreach ( $content_types as $content_type ) {
					$bricks_data = get_post_meta( $post_id, $content_type, true );

					if ( ! $bricks_data || ! is_array( $bricks_data ) ) {
						continue;
					}

					// Rename old '_mobile' setting key to '_mobile_landscape'
					if ( strpos( serialize( $bricks_data ), '_mobile"' ) !== false ) {
						$bricks_data = json_encode( $bricks_data, JSON_UNESCAPED_UNICODE );
						$bricks_data = str_replace( '_mobile"', '_mobile_landscape"', $bricks_data );
						$bricks_data = json_decode( $bricks_data, true );

						// Use 'update_metadata' instead of 'update_post_meta' to update post type revision
						$mobile_setting_updated = update_metadata( 'post', $post_id, $content_type, $bricks_data );

						if ( $mobile_setting_updated ) {
							$mobile_settings_renamed_count++;
						}
					}
				}
			}

			if ( $mobile_settings_renamed_count > 0 ) {
				echo Admin::admin_notice_html( 'success', sprintf( esc_html__( 'Success: %s mobile settings renamed.', 'bricks' ), $mobile_settings_renamed_count ) );
			}
		}

		// Admin notice
		else {
			echo Admin::admin_notice_html(
				'info',
				sprintf(
					esc_html__( 'Bricks action required: %s', 'bricks' ),
					'<a href="' . Helpers::settings_url( '&bricks_upgrade=rename_mobile_settings' ) . '">' . sprintf( esc_html__( 'Rename mobile settings (%s)', 'bricks' ), count( $post_ids_with_old_mobile_control_keys ) ) . '</a>'
				),
				false
			);
		}
	}

	public static function migration_0_9_store_presets_as_theme_styles( $presets ) {
		// Store presets as theme styles
		if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'presets_to_theme_styles' ) {
			$presets_migrated = update_option( BRICKS_DB_THEME_STYLES, $presets ); // Don't check (can return false if presets and theme styles entry are identical)
			$presets_deleted = delete_option( 'bricks_presets' );

			if ( $presets_deleted ) {
				echo Admin::admin_notice_html( 'success', esc_html__( 'Success: Presets migrated to Theme Styles.', 'bricks' ) );
			} else {
				echo Admin::admin_notice_html( 'error', esc_html__( 'Error: Presets to Theme Styles migration failed. Please get in touch via help@bricksbuilder.io', 'bricks' ) );
			}
		}

		// Admin notice
		else {
			echo Admin::admin_notice_html(
				'info',
				sprintf(
					esc_html__( 'Bricks action required: %s', 'bricks' ),
					'<a href="' . Helpers::settings_url( '&bricks_upgrade=presets_to_theme_styles' ) . '">' . esc_html__( 'Convert presets to theme styles', 'bricks' ) . '</a>'
				),
				false
			);
		}
	}

	public static function migration_0_9_merge_admin_settings( $admin_settings ) {
		// Merge admin settings into global settings, then delete admin settings
		if ( isset( $_GET['bricks_upgrade'] ) && $_GET['bricks_upgrade'] === 'merge_admin_settings' ) {
			$global_settings = get_option( BRICKS_DB_GLOBAL_SETTINGS, [] );
			$merged_settings = array_merge( $admin_settings, $global_settings );
			$global_settings_updated = update_option( BRICKS_DB_GLOBAL_SETTINGS, $merged_settings );
			$admin_settings_deleted = delete_option( 'bricks_admin_settings' );

			if ( $global_settings_updated && $admin_settings_deleted ) {
				echo Admin::admin_notice_html( 'success', esc_html__( 'Success: In-builder Global Settings have been migrated and are now available in your WordPress dashboard under: Bricks > Settings', 'bricks' ) );
			} else {
				echo Admin::admin_notice_html( 'error', esc_html__( 'Error: Global Settings migration failed. Please get in touch via help@bricksbuilder.io', 'bricks' ) );
			}
		}

		// Admin notice
		else {
			echo Admin::admin_notice_html(
				'info',
				sprintf(
					esc_html__( 'Bricks action required: %s', 'bricks' ),
					'<a href="' . Helpers::settings_url( '&bricks_upgrade=merge_admin_settings' ) . '">' . esc_html__( 'Merge global and admin settings', 'bricks' ) . '</a>'
				),
				false
			);
		}
	}

	public function after_theme_update( $upgrader, $hook_extra ) {
		if ( $hook_extra['action'] !== 'update' || $hook_extra['type'] !== 'theme' || ! isset( $hook_extra['themes'] ) ) {
			return;
		}

		foreach ( $hook_extra['themes'] as $theme ) {
			if ( $theme === 'bricks' ) {
				flush_rewrite_rules();
			}
		}
	}

}
