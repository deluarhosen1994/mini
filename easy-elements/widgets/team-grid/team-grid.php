<?php
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;

defined( 'ABSPATH' ) || die();
class Easyel_Team_Grid__Widget extends \Elementor\Widget_Base {

    public function get_style_depends() {
        $handle = 'eel-team-grid-style';
		$css_relative_path = 'css/team-grid.css';
		$css_path = plugin_dir_path( __FILE__ ) . $css_relative_path;
		$css_url  = plugins_url( $css_relative_path, __FILE__ );	
		if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
			$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : '1.0.0';	
			wp_register_style(
				$handle,
				$css_url,
				[],
				$version
			);
		}	
        return [ $handle ];
    }

    public function get_script_depends() {
        $is_pro = class_exists('Easy_Elements_Pro');
        if ( ! $is_pro ) {
            return [];
        }
        $handle = 'eel-team-grid-script';
		$js_relative_path = 'js/team-grid.js';
		$js_path = plugin_dir_path( __FILE__ ) . $js_relative_path;
		$js_url  = plugins_url( $js_relative_path, __FILE__ );
		if ( ! wp_script_is( $handle, 'registered' ) && file_exists( $js_path ) ) {
			$version = defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $js_path ) : '1.0.0';
			wp_register_script(
				$handle,
				$js_url,
				[ 'jquery' ],
				$version,
				true
			);
		}
        return [ $handle ];
    }

    public function get_name() {
        return 'eel-team-grid';
    }

    public function get_title() {
        return esc_html__( 'Easy Team Grid', 'easy-elements' );
    }

    public function get_icon() {
        return 'easy-elements-icon';
    }

    public function get_categories() {
        return [ 'easyelements_category' ];
    }

    public function get_keywords() {
        return [ 'member', 'team', 'brand', 'partner', 'image' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            '_section_team',
            [
                'label' => esc_html__( 'Team Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'easy-elements'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            '_name',
            [
                'label' => esc_html__( 'Name', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Harry Nelson', 'easy-elements' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'designation',
            [
                'label' => esc_html__('Designation', 'easy-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Head of Operations', 'easy-elements' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'easy-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'description' => esc_html__('You can add a page link here, such as the team member\'s profile page.', 'easy-elements'),
                'condition' => [
                    'action_type' => 'link',
                ],
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label' => esc_html__( 'Title HTML Tag', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'h4',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p'   => 'p',
                ],
            ]
        );

        $this->add_control(
            'details',
            [
                'label' => esc_html__('Details', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '',
                'rows' => 4,
                'placeholder' => esc_html__('Enter team member details here...', 'easy-elements'),
                'label_block' => true,
                'description' => esc_html__('This field is shown in the popup when Action Type is set to Popup.', 'easy-elements'),
            ]
        );


        $is_pro = class_exists('Easy_Elements_Pro');
        $this->add_control(
            'action_type',
            [
                'label' => esc_html__('Action Type', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'link' => esc_html__('Link', 'easy-elements'),
                    'popup' => esc_html__('Popup', 'easy-elements') . ( $is_pro ? '' : ' (' . esc_html__('Pro Only', 'easy-elements') . ')' ),
                ],
                'default' => 'link',
                'description' => $is_pro ? '' : esc_html__('Popup is available in Pro version only.', 'easy-elements'),
                'disabled_options' => $is_pro ? [] : [ 'popup' ],
            ]
        );
        if ( ! $is_pro ) {
            $this->add_control(
                'popup_pro_notice',
                [
                    'type' => \Elementor\Controls_Manager::RAW_HTML,
                    'raw' => '<div class="eel-pro-notice">' . esc_html__('Popup is available in the Pro version only.', 'easy-elements') . '</div>',
                    'condition' => [
                        'action_type' => 'popup',
                    ],
                ]
            );
        }

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image', 
                'default' => 'full',
            ]
        );

        $this->add_control(
            'fetchpriority',
            [
                'label' => __('Image Fetch Priority', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    ''      => __('Default', 'easy-elements'),
                    'high'  => __('High', 'easy-elements'),
                    'low'   => __('Low', 'easy-elements'),
                ],
                'default' => 'low',
            ]
        );

        $this->add_control(
            'image_overlay_note',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => '<div class="eel-popup-note">' . esc_html__('Note: The Image Overlay supports both classic (solid color) and gradient backgrounds.', 'easy-elements') . '</div>',
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'image_overlay',
                'label' => esc_html__('Image Overlay', 'easy-elements'),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .ee--team-img .eel-image-overlay',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_item_per',
            [
                'label' => esc_html__( 'Team Item', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'team_wrap_background_note',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => __( '<strong>Note:</strong> This background will only apply to the area containing the team member\'s name and designation.', 'easy-elements' ),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name'     => 'team_wrap_background',
                'label'    => __( 'Background (Name & Designation Area)', 'easy-elements' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-name-deg-wrap',
            ]
        );

        $this->add_control(
            'item_bdr_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .ee--team-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_item',
            [
                'label' => esc_html__( 'Name & Designation Area', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            '_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee--team-img .eel-name-deg-wrap' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            '_bdr_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .ee--team-img .eel-name-deg-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'wrap_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .ee--team-img .eel-name-deg-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_name',
            [
                'label' => esc_html__( 'Name', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'label' => esc_html__( 'Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-name',
            ]
        );

        $this->add_control(
            'name_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_designation',
            [
                'label' => esc_html__( 'Designation', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'designation_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-designation' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'designation_typography',
                'label' => esc_html__( 'Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-designation',
            ]
        );

        $this->end_controls_section();

        if ( $is_pro ) {
            $this->start_controls_section(
                'section_popup_style',
                [
                    'label' => esc_html__( 'Popup Style', 'easy-elements' ),
                    'tab'   => Controls_Manager::TAB_STYLE,
                    'condition' => [
                        'action_type' => 'popup',
                    ],
                ]
            );

            $this->add_control(
                'popup_bg_color',
                [
                    'label' => esc_html__( 'Background Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-popup-content' => 'background-color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_control(
                'popup_name_color',
                [
                    'label' => esc_html__( 'Name Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-popup-name' => 'color: {{VALUE}};',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'popup_name_typography',
                    'label' => esc_html__( 'Name Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-popup-name',
                ]
            );

            $this->add_control(
                'popup_designation_color',
                [
                    'label' => esc_html__( 'Designation Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-popup-designation' => 'color: {{VALUE}};',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'popup_designation_typography',
                    'label' => esc_html__( 'Designation Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-popup-designation',
                ]
            );

            $this->add_control(
                'popup_details_color',
                [
                    'label' => esc_html__( 'Details Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-popup-details' => 'color: {{VALUE}};',
                    ],
                ]
            );
            $this->add_control(
                'popup_close_color',
                [
                    'label' => esc_html__( 'Close Icon Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-popup-close' => 'color: {{VALUE}};',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'popup_details_typography',
                    'label' => esc_html__( 'Details Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-popup-details',
                ]
            );

            $this->end_controls_section();
        }
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        
        <div class="eel-team-wraps grid-layout">
            <div class="grid-wrap">
                <?php
                $image_id = $settings['image']['id'] ?? '';
                $image_size = $settings['image_size'] ?? 'full';
                if ( $image_id ) {
                    $image_data = wp_get_attachment_image_src( $image_id, $image_size );
                    $alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
                    $title = get_the_title( $image_id );
                } else {
                    $fallback_url = Utils::get_placeholder_image_src();
                    $image_data = [ $fallback_url, 600, 400 ];
                    $alt = esc_attr__( 'Sample Image', 'easy-elements' );
                    $title = esc_attr__( 'Sample Image', 'easy-elements' );
                }

                $action_type = $settings['action_type'] ?? 'link';
                $link     = $settings['link']['url'] ?? '';
                $target   = ! empty( $settings['link']['is_external'] ) ? ' target="_blank"' : '';
                $nofollow = ! empty( $settings['link']['nofollow'] ) ? ' rel="nofollow"' : '';
                $fetchpriority = $settings['fetchpriority'] ?? '';
                $details = $settings['details'] ?? '';
                $unique_id = uniqid('eel_team_');
                $is_pro = class_exists('Easy_Elements_Pro');
                ?>
                <div class="grid-item">
                    <div class="ee--team-img">
                        <?php if ( $action_type === 'link' && $link ) : ?>
                            <a href="<?php echo esc_url( $link ); ?>"
                               <?php if ( $target ) : ?>target="<?php echo esc_attr( $target ); ?>"<?php endif; ?>
                               <?php if ( $nofollow ) : ?>rel="<?php echo esc_attr( $nofollow ); ?>"<?php endif; ?>>
                        <?php elseif ( $action_type === 'popup' ) : ?>
                            <a href="#<?php echo esc_attr($unique_id); ?>" class="eel-popup-trigger" data-popup-id="<?php echo esc_attr($unique_id); ?>">
                        <?php endif; ?>   

                        <?php if ( $image_data ) : ?>
                            <img class="eel-team-img"
                            src="<?php echo esc_url( $image_data[0] ); ?>"
                            width="<?php echo esc_attr( $image_data[1] ); ?>"
                            height="<?php echo esc_attr( $image_data[2] ); ?>"
                            alt="<?php echo esc_attr( $alt ); ?>"
                            title="<?php echo esc_attr( $title ); ?>"
                            loading="lazy"
                            decoding="async" fetchpriority="<?php echo esc_attr( $fetchpriority ); ?>">
                            <div class="eel-image-overlay"></div>
                        <?php endif; ?>   
                        <div class="eel-name-deg-wrap">
                            <?php if ( ! empty( $settings['_name'] ) ) :
                                $title_tag = isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h4'; ?>
                                <<?php echo esc_attr( $title_tag ); ?> class="eel-name">
                                    <?php echo esc_html( $settings['_name'] ); ?>
                                </<?php echo esc_attr( $title_tag ); ?>>
                            <?php endif; ?>
                           
                            <?php if ( ! empty( $settings['designation'] ) ) : ?>
                                <div class="eel-designation"><?php echo esc_html( $settings['designation'] ); ?></div>
                            <?php endif; ?>                   
                        </div>
                        <?php if ( ($action_type === 'link' && $link) || $action_type === 'popup' ) : ?>
                            </a>
                        <?php endif; ?>
                        <?php if ( $action_type === 'popup' && ! empty( $details ) && $is_pro ) : ?>
                            <div id="<?php echo esc_attr($unique_id); ?>" class="eel-popup-modal" style="display:none;">
                                <div class="eel-popup-content">
                                    <span class="eel-popup-close">&times;</span>
                                    <div class="eel-popup-header">
                                        <?php if ( ! empty( $settings['_name'] ) ) : ?>
                                            <div class="eel-popup-name"><?php echo esc_html( $settings['_name'] ); ?></div>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $settings['designation'] ) ) : ?>
                                            <div class="eel-popup-designation"><?php echo esc_html( $settings['designation'] ); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="eel-popup-details">
                                        <?php echo nl2br( esc_html( $details ) ); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
} ?>