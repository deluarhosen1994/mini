<?php
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Social_Share_Widget extends \Elementor\Widget_Base {
	
	public function get_style_depends() {
	    $handle = 'eel-social-share';
	    $css_path = plugin_dir_path( __FILE__ ) . 'css/social-share.css';

	    if ( class_exists( 'Easy_Elements_CSS_Loader_Helper' ) ) {
	        Easy_Elements_CSS_Loader_Helper::easy_elements_load_minified_inline_css( $handle, $css_path );
	    }

	    return [ $handle ];
	}

	public function get_name() {
		return 'eel-social-share';
	}

	public function get_title() {
		return __( 'Easy Social Share', 'easy-elements' );
	}

	public function get_icon() {
		return 'easy-elements-icon';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	protected function register_controls() {

	    $this->start_controls_section(
	        'content_section',
	        [
	            'label' => esc_html__('Social Share Settings', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_CONTENT,
	        ]
	    );
	    

	    $this->add_control(
	        'social_platforms',
	        [
	            'label' => esc_html__('Social Platforms', 'easy-elements'),
	            'type' => Controls_Manager::REPEATER,
	            'fields' => [
	                [
	                    'name' => 'platform',
	                    'label' => esc_html__('Platform', 'easy-elements'),
	                    'type' => Controls_Manager::SELECT,
	                    'default' => 'facebook',
	                    'options' => [
	                        'facebook' => esc_html__('Facebook', 'easy-elements'),
	                        'twitter' => esc_html__('Twitter/X', 'easy-elements'),
	                        'linkedin' => esc_html__('LinkedIn', 'easy-elements'),
	                        'pinterest' => esc_html__('Pinterest', 'easy-elements'),
	                        'whatsapp' => esc_html__('WhatsApp', 'easy-elements'),
	                        'telegram' => esc_html__('Telegram', 'easy-elements'),
	                        'instagram' => esc_html__('Instagram', 'easy-elements'),
	                        'youtube' => esc_html__('YouTube', 'easy-elements'),
	                        'tiktok' => esc_html__('TikTok', 'easy-elements'),
	                        'snapchat' => esc_html__('Snapchat', 'easy-elements'),
	                        'reddit' => esc_html__('Reddit', 'easy-elements'),
	                        'discord' => esc_html__('Discord', 'easy-elements'),
	                        'twitch' => esc_html__('Twitch', 'easy-elements'),
	                        'spotify' => esc_html__('Spotify', 'easy-elements'),
	                        'apple-music' => esc_html__('Apple Music', 'easy-elements'),
	                        'soundcloud' => esc_html__('SoundCloud', 'easy-elements'),
	                        'medium' => esc_html__('Medium', 'easy-elements'),
	                        'tumblr' => esc_html__('Tumblr', 'easy-elements'),
	                        'vimeo' => esc_html__('Vimeo', 'easy-elements'),
	                        'dribbble' => esc_html__('Dribbble', 'easy-elements'),
	                        'behance' => esc_html__('Behance', 'easy-elements'),
	                        'github' => esc_html__('GitHub', 'easy-elements'),
	                        'stack-overflow' => esc_html__('Stack Overflow', 'easy-elements'),
	                        'quora' => esc_html__('Quora', 'easy-elements'),
	                        'yelp' => esc_html__('Yelp', 'easy-elements'),
	                        'tripadvisor' => esc_html__('TripAdvisor', 'easy-elements'),
	                        'airbnb' => esc_html__('Airbnb', 'easy-elements'),
	                        'uber' => esc_html__('Uber', 'easy-elements'),
	                        'lyft' => esc_html__('Lyft', 'easy-elements'),
	                        'paypal' => esc_html__('PayPal', 'easy-elements'),
	                        'stripe' => esc_html__('Stripe', 'easy-elements'),
	                        'amazon' => esc_html__('Amazon', 'easy-elements'),
	                        'ebay' => esc_html__('eBay', 'easy-elements'),
	                        'etsy' => esc_html__('Etsy', 'easy-elements'),
	                        'shopify' => esc_html__('Shopify', 'easy-elements'),
	                        'woocommerce' => esc_html__('WooCommerce', 'easy-elements'),
	                        'wordpress' => esc_html__('WordPress', 'easy-elements'),
	                        'joomla' => esc_html__('Joomla', 'easy-elements'),
	                        'drupal' => esc_html__('Drupal', 'easy-elements'),
	                        'magento' => esc_html__('Magento', 'easy-elements'),
	                        'prestashop' => esc_html__('PrestaShop', 'easy-elements'),
	                        'opencart' => esc_html__('OpenCart', 'easy-elements'),
	                        'bigcommerce' => esc_html__('BigCommerce', 'easy-elements'),
	                        'squarespace' => esc_html__('Squarespace', 'easy-elements'),
	                        'wix' => esc_html__('Wix', 'easy-elements'),
	                        'weebly' => esc_html__('Weebly', 'easy-elements'),
	                        'webflow' => esc_html__('Webflow', 'easy-elements'),
	                        'bubble' => esc_html__('Bubble', 'easy-elements'),
	                        'figma' => esc_html__('Figma', 'easy-elements'),
	                        'sketch' => esc_html__('Sketch', 'easy-elements'),
	                        'adobe' => esc_html__('Adobe', 'easy-elements'),
	                        'canva' => esc_html__('Canva', 'easy-elements'),
	                        'notion' => esc_html__('Notion', 'easy-elements'),
	                        'slack' => esc_html__('Slack', 'easy-elements'),
	                        'microsoft-teams' => esc_html__('Microsoft Teams', 'easy-elements'),
	                        'zoom' => esc_html__('Zoom', 'easy-elements'),
	                        'google-meet' => esc_html__('Google Meet', 'easy-elements'),
	                        'skype' => esc_html__('Skype', 'easy-elements'),
	                        'viber' => esc_html__('Viber', 'easy-elements'),
	                        'line' => esc_html__('Line', 'easy-elements'),
	                        'wechat' => esc_html__('WeChat', 'easy-elements'),
	                        'qq' => esc_html__('QQ', 'easy-elements'),
	                        'weibo' => esc_html__('Weibo', 'easy-elements'),
	                        'baidu' => esc_html__('Baidu', 'easy-elements'),
	                        'naver' => esc_html__('Naver', 'easy-elements'),
	                        'kakao' => esc_html__('KakaoTalk', 'easy-elements'),
	                        'email' => esc_html__('Email', 'easy-elements'),
	                        'copy' => esc_html__('Copy Link', 'easy-elements'),
	                    ],
	                ],
	                [
	                    'name' => 'custom_icon',
	                    'label' => esc_html__('Custom Icon', 'easy-elements'),
	                    'type' => Controls_Manager::ICONS,
	                    'default' => [
	                        'value' => '',
	                        'library' => '',
	                    ],
	                ],
	            ],
	            'default' => [
	                [
	                    'platform' => 'facebook',
	                ],
	                [
	                    'platform' => 'twitter',
	                ],
	                [
	                    'platform' => 'instagram',
	                ],
	                [
	                    'platform' => 'linkedin',
	                ],
	                [
	                    'platform' => 'youtube',
	                ],
	                [
	                    'platform' => 'tiktok',
	                ],
	                [
	                    'platform' => 'whatsapp',
	                ],
	                [
	                    'platform' => 'copy',
	                ],
	            ],
	            'title_field' => '{{{ platform }}}',
	        ]
	    );

	    $this->add_control(
	        'layout',
	        [
	            'label' => esc_html__('Layout', 'easy-elements'),
	            'type' => Controls_Manager::SELECT,
	            'default' => 'horizontal',
	            'options' => [
	                'horizontal' => esc_html__('Horizontal', 'easy-elements'),
	                'vertical' => esc_html__('Vertical', 'easy-elements'),
	                'grid' => esc_html__('Grid', 'easy-elements'),
	            ],
	        ]
	    );

	    $this->add_control(
	        'open_new_tab',
	        [
	            'label' => esc_html__('Open in New Tab', 'easy-elements'),
	            'type' => Controls_Manager::SWITCHER,
	            'label_on' => esc_html__('Yes', 'easy-elements'),
	            'label_off' => esc_html__('No', 'easy-elements'),
	            'return_value' => 'yes',
	            'default' => 'yes',
	        ]
	    );

	    $this->end_controls_section();

	    // Style Tab - Container
	    $this->start_controls_section(
	        'container_style_section',
	        [
	            'label' => esc_html__('Container Style', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_STYLE,
	        ]
	    );

	    $this->add_control(
	        'container_background_color',
	        [
	            'label' => esc_html__('Background Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-share' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_group_control(
	        Group_Control_Border::get_type(),
	        [
	            'name' => 'container_border',
	            'selector' => '{{WRAPPER}} .eel-social-share',
	        ]
	    );

	    $this->add_control(
	        'container_border_radius',
	        [
	            'label' => esc_html__('Border Radius', 'easy-elements'),
	            'type' => Controls_Manager::DIMENSIONS,
	            'size_units' => ['px', '%'],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-share' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->add_group_control(
	        Group_Control_Box_Shadow::get_type(),
	        [
	            'name' => 'container_box_shadow',
	            'selector' => '{{WRAPPER}} .eel-social-share',
	        ]
	    );

	    $this->add_responsive_control(
	        'container_padding',
	        [
	            'label' => esc_html__('Padding', 'easy-elements'),
	            'type' => Controls_Manager::DIMENSIONS,
	            'size_units' => ['px', 'em', '%'],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-share' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->add_responsive_control(
	        'container_margin',
	        [
	            'label' => esc_html__('Margin', 'easy-elements'),
	            'type' => Controls_Manager::DIMENSIONS,
	            'size_units' => ['px', 'em', '%'],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-share' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->end_controls_section();
	    // Style Tab - Buttons
	    $this->start_controls_section(
	        'buttons_style_section',
	        [
	            'label' => esc_html__('Buttons Style', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_STYLE,
	        ]
	    );

	    $this->add_responsive_control(
	        'button_size',
	        [
	            'label' => esc_html__('Button Size', 'easy-elements'),
	            'type' => Controls_Manager::SLIDER,
	            'size_units' => ['px', 'em'],
	            'range' => [
	                'px' => [
	                    'min' => 30,
	                    'max' => 100,
	                    'step' => 1,
	                ],
	                'em' => [
	                    'min' => 2,
	                    'max' => 6,
	                    'step' => 0.1,
	                ],
	            ],
	            'default' => [
	                'unit' => 'px',
	                    'size' => 45,
	            ],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->add_responsive_control(
	        'button_spacing',
	        [
	            'label' => esc_html__('Button Spacing', 'easy-elements'),
	            'type' => Controls_Manager::SLIDER,
	            'size_units' => ['px', 'em'],
	            'range' => [
	                'px' => [
	                    'min' => 0,
	                    'max' => 50,
	                    'step' => 1,
	                ],
	                'em' => [
	                    'min' => 0,
	                    'max' => 3,
	                    'step' => 0.1,
	                ],
	            ],
	            'default' => [
	                'unit' => 'px',
	                    'size' => 0,
	            ],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button' => 'margin: 0 {{SIZE}}{{UNIT}};',
	                '{{WRAPPER}} .eel-social-button:first-child' => 'margin-left: 0;',
	                '{{WRAPPER}} .eel-social-button:last-child' => 'margin-right: 0;',
	            ],
	        ]
	    );

	    $this->add_control(
	        'button_border_radius',
	        [
	            'label' => esc_html__('Border Radius', 'easy-elements'),
	            'type' => Controls_Manager::DIMENSIONS,
	            'size_units' => ['px', '%'],
	            'default' => [
	                'top' => '50',
	                'right' => '50',
	                'bottom' => '50',
	                'left' => '50',
	                'unit' => '%',
	                'isLinked' => true,
	            ],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->add_group_control(
	        Group_Control_Border::get_type(),
	        [
	            'name' => 'button_border',
	            'selector' => '{{WRAPPER}} .eel-social-button',
	        ]
	    );

	    $this->add_group_control(
	        Group_Control_Box_Shadow::get_type(),
	        [
	            'name' => 'button_box_shadow',
	            'selector' => '{{WRAPPER}} .eel-social-button',
	        ]
	    );

	    $this->end_controls_section();

	    // Style Tab - Icons
	    $this->start_controls_section(
	        'icons_style_section',
	        [
	            'label' => esc_html__('Icons Style', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_STYLE,
	        ]
	    );

	    $this->add_control(
	        'icon_size',
	        [
	            'label' => esc_html__('Icon Size', 'easy-elements'),
	            'type' => Controls_Manager::SLIDER,
	            'size_units' => ['px', 'em'],
	            'range' => [
	                'px' => [
	                    'min' => 10,
	                    'max' => 50,
	                    'step' => 1,
	                ],
	                'em' => [
	                    'min' => 0.5,
	                    'max' => 3,
	                    'step' => 0.1,
	                ],
	            ],
	            'default' => [
	                'unit' => 'px',
	                    'size' => 18,
	            ],
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button i' => 'font-size: {{SIZE}}{{UNIT}};',
	                '{{WRAPPER}} .eel-social-button svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
	            ],
	        ]
	    );

	    $this->end_controls_section();

	    // Style Tab - Colors
	    $this->start_controls_section(
	        'colors_style_section',
	        [
	            'label' => esc_html__('Colors', 'easy-elements'),
	            'tab' => Controls_Manager::TAB_STYLE,
	        ]
	    );

	    $this->add_control(
	        'facebook_color',
	        [
	            'label' => esc_html__('Facebook Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#1877F2',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-facebook' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'twitter_color',
	        [
	            'label' => esc_html__('Twitter Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#1DA1F2',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-twitter' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'linkedin_color',
	        [
	            'label' => esc_html__('LinkedIn Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#0077B5',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-linkedin' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'pinterest_color',
	        [
	            'label' => esc_html__('Pinterest Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#E60023',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-pinterest' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'whatsapp_color',
	        [
	            'label' => esc_html__('WhatsApp Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#25D366',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-whatsapp' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'telegram_color',
	        [
	            'label' => esc_html__('Telegram Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#0088CC',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-telegram' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'email_color',
	        [
	            'label' => esc_html__('Email Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#EA4335',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-email' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'copy_color',
	        [
	            'label' => esc_html__('Copy Link Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#6C757D',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-copy' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'instagram_color',
	        [
	            'label' => esc_html__('Instagram Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#E4405F',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-instagram' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'youtube_color',
	        [
	            'label' => esc_html__('YouTube Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF0000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-youtube' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'tiktok_color',
	        [
	            'label' => esc_html__('TikTok Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#000000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-tiktok' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'snapchat_color',
	        [
	            'label' => esc_html__('Snapchat Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FFFC00',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-snapchat' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'reddit_color',
	        [
	            'label' => esc_html__('Reddit Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF4500',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-reddit' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'discord_color',
	        [
	            'label' => esc_html__('Discord Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#5865F2',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-discord' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'twitch_color',
	        [
	            'label' => esc_html__('Twitch Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#9146FF',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-twitch' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'spotify_color',
	        [
	            'label' => esc_html__('Spotify Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#1DB954',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-spotify' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'apple_music_color',
	        [
	            'label' => esc_html__('Apple Music Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FA243C',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-apple-music' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'soundcloud_color',
	        [
	            'label' => esc_html__('SoundCloud Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF3300',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-soundcloud' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'medium_color',
	        [
	            'label' => esc_html__('Medium Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00AB6C',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-medium' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'tumblr_color',
	        [
	            'label' => esc_html__('Tumblr Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#36465D',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-tumblr' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'vimeo_color',
	        [
	            'label' => esc_html__('Vimeo Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#1AB7EA',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-vimeo' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'dribbble_color',
	        [
	            'label' => esc_html__('Dribbble Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#EA4C89',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-dribbble' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'behance_color',
	        [
	            'label' => esc_html__('Behance Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#1769FF',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-behance' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'github_color',
	        [
	            'label' => esc_html__('GitHub Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#181717',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-github' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'stack_overflow_color',
	        [
	            'label' => esc_html__('Stack Overflow Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F58025',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-stack-overflow' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'quora_color',
	        [
	            'label' => esc_html__('Quora Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#B92B27',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-quora' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'yelp_color',
	        [
	            'label' => esc_html__('Yelp Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF1A1A',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-yelp' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'tripadvisor_color',
	        [
	            'label' => esc_html__('TripAdvisor Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00AF87',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-tripadvisor' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'airbnb_color',
	        [
	            'label' => esc_html__('Airbnb Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF5A5F',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-airbnb' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'uber_color',
	        [
	            'label' => esc_html__('Uber Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#000000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-uber' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'lyft_color',
	        [
	            'label' => esc_html__('Lyft Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF00BF',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-lyft' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'paypal_color',
	        [
	            'label' => esc_html__('PayPal Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00457C',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-paypal' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'stripe_color',
	        [
	            'label' => esc_html__('Stripe Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#6772E5',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-stripe' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'amazon_color',
	        [
	            'label' => esc_html__('Amazon Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF9900',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-amazon' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'ebay_color',
	        [
	            'label' => esc_html__('eBay Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#E53238',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-ebay' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'etsy_color',
	        [
	            'label' => esc_html__('Etsy Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F56400',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-etsy' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'shopify_color',
	        [
	            'label' => esc_html__('Shopify Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#96BF47',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-shopify' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'woocommerce_color',
	        [
	            'label' => esc_html__('WooCommerce Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#7F54B3',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-woocommerce' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'wordpress_color',
	        [
	            'label' => esc_html__('WordPress Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#21759B',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-wordpress' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'joomla_color',
	        [
	            'label' => esc_html__('Joomla Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F44321',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-joomla' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'drupal_color',
	        [
	            'label' => esc_html__('Drupal Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#0678BE',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-drupal' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'magento_color',
	        [
	            'label' => esc_html__('Magento Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F26322',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-magento' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'prestashop_color',
	        [
	            'label' => esc_html__('PrestaShop Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#DF0067',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-prestashop' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'opencart_color',
	        [
	            'label' => esc_html__('OpenCart Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#2D5C88',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-opencart' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'bigcommerce_color',
	        [
	            'label' => esc_html__('BigCommerce Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#34313F',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-bigcommerce' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'squarespace_color',
	        [
	            'label' => esc_html__('Squarespace Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#000000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-squarespace' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'wix_color',
	        [
	            'label' => esc_html__('Wix Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#000000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-wix' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'weebly_color',
	        [
	            'label' => esc_html__('Weebly Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00ADEE',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-weebly' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'webflow_color',
	        [
	            'label' => esc_html__('Webflow Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#4353FF',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-webflow' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'bubble_color',
	        [
	            'label' => esc_html__('Bubble Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF5C8D',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-bubble' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'figma_color',
	        [
	            'label' => esc_html__('Figma Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F24E1E',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-figma' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'sketch_color',
	        [
	            'label' => esc_html__('Sketch Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#F7B500',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-sketch' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'adobe_color',
	        [
	            'label' => esc_html__('Adobe Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FF0000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-adobe' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'canva_color',
	        [
	            'label' => esc_html__('Canva Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00C4CC',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-canva' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'notion_color',
	        [
	            'label' => esc_html__('Notion Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#000000',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-notion' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'slack_color',
	        [
	            'label' => esc_html__('Slack Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#4A154B',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-slack' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'microsoft_teams_color',
	        [
	            'label' => esc_html__('Microsoft Teams Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#6264A7',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-microsoft-teams' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'zoom_color',
	        [
	            'label' => esc_html__('Zoom Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#2D8CFF',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-zoom' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'google_meet_color',
	        [
	            'label' => esc_html__('Google Meet Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00897B',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-google-meet' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'skype_color',
	        [
	            'label' => esc_html__('Skype Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00AFF0',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-skype' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'viber_color',
	        [
	            'label' => esc_html__('Viber Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#7360F2',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-viber' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'line_color',
	        [
	            'label' => esc_html__('Line Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#00B900',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-line' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'wechat_color',
	        [
	            'label' => esc_html__('WeChat Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#07C160',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-wechat' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'qq_color',
	        [
	            'label' => esc_html__('QQ Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#12B7F5',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-qq' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'weibo_color',
	        [
	            'label' => esc_html__('Weibo Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#E6162D',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-weibo' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'baidu_color',
	        [
	            'label' => esc_html__('Baidu Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#2932E1',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-baidu' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'naver_color',
	        [
	            'label' => esc_html__('Naver Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#03C75A',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-naver' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->add_control(
	        'kakao_color',
	        [
	            'label' => esc_html__('KakaoTalk Color', 'easy-elements'),
	            'type' => Controls_Manager::COLOR,
	            'default' => '#FEE500',
	            'selectors' => [
	                '{{WRAPPER}} .eel-social-button.eel-kakao' => 'background-color: {{VALUE}};',
	            ],
	        ]
	    );

	    $this->end_controls_section();
	}

	protected function render() {
	    $settings = $this->get_settings_for_display();
	    
	    if (empty($settings['social_platforms'])) {
	        return;
	    }

	    $current_url = get_permalink();
	    $current_title = get_the_title();
	    $current_description = get_the_excerpt() ?: get_bloginfo('description');

	    $layout_class = 'eel-social-layout-' . ($settings['layout'] ?? 'horizontal');
	    $target = ($settings['open_new_tab'] === 'yes') ? '_blank' : '_self';
	    
	    ?>
	    <div class="eel-social-share <?php echo esc_attr($layout_class); ?>">	
	        
	        <div class="eel-social-buttons">
	            <?php foreach ($settings['social_platforms'] as $platform): ?>
	                <?php
	                $platform_name = $platform['platform'] ?? '';
	                $share_url = $current_url;
	                $share_title = $current_title;
	                
	                $social_url = $this->get_social_share_url($platform_name, $share_url, $share_title, $current_description);
	                $icon_class = $this->get_social_icon_class($platform_name);
	                $button_class = 'eel-social-button eel-' . $platform_name;
	                
	                // Check for custom icon
	                $custom_icon = $platform['custom_icon'] ?? [];
	                $has_custom_icon = !empty($custom_icon['value']);
	                
	                if ($platform_name === 'copy') {
	                    $button_class .= ' eel-copy-link';
	                    $data_attr = 'data-url="' . esc_attr($share_url) . '"';
	                    $href = '#';
	                } else {
	                    $data_attr = '';
	                    $href = $social_url;
	                }
	                ?>
	                
	                <a href="<?php echo esc_url($href); ?>" 
	                   class="<?php echo esc_attr($button_class); ?>"
	                   target="<?php echo esc_attr($target); ?>"
	                   <?php echo esc_attr($data_attr); ?>
	                   title="<?php echo esc_attr(ucfirst($platform_name)); ?>">
	                    <?php if ($has_custom_icon): ?>
	                        <?php \Elementor\Icons_Manager::render_icon($custom_icon, ['aria-hidden' => 'true']); ?>
	                    <?php else: ?>
	                        <i class="<?php echo esc_attr($icon_class); ?>"></i>
	                    <?php endif; ?>
	                </a>
	            <?php endforeach; ?>
	        </div>
	    </div>

	    <script>
	    jQuery(document).ready(function($) {
	        // Copy link functionality
	        $('.eel-copy-link').on('click', function(e) {
	            e.preventDefault();
	            var url = $(this).data('url');
	            var tempInput = $('<input>');
	            $('body').append(tempInput);
	            tempInput.val(url).select();
	            document.execCommand('copy');
	            tempInput.remove();
	            
	            // Show success message
	            var button = $(this);
	            var originalIcon = button.find('i, svg').clone();
	            button.find('i, svg').remove();
	            button.append('<i class="fas fa-check"></i>');
	            button.addClass('eel-copied');
	            
	            setTimeout(function() {
	                button.find('i').remove();
	                button.append(originalIcon);
	                button.removeClass('eel-copied');
	            }, 2000);
	        });
	    });
	    </script>
	    <?php
	}

	private function get_social_share_url($platform, $url, $title, $description) {
	    $encoded_url = urlencode($url);
	    $encoded_title = urlencode($title);
	    $encoded_description = urlencode($description);
	    
	    switch ($platform) {
	        case 'facebook':
	            return "https://www.facebook.com/sharer/sharer.php?u={$encoded_url}";
	        case 'twitter':
	            return "https://twitter.com/intent/tweet?url={$encoded_url}&text={$encoded_title}";
	        case 'linkedin':
	            return "https://www.linkedin.com/sharing/share-offsite/?url={$encoded_url}";
	        case 'pinterest':
	            return "https://pinterest.com/pin/create/button/?url={$encoded_url}&description={$encoded_title}";
	        case 'whatsapp':
	            return "https://wa.me/?text={$encoded_title}%20{$encoded_url}";
	        case 'telegram':
	            return "https://t.me/share/url?url={$encoded_url}&text={$encoded_title}";
	        case 'instagram':
	            return "https://www.instagram.com/";
	        case 'youtube':
	            return "https://www.youtube.com/";
	        case 'tiktok':
	            return "https://www.tiktok.com/";
	        case 'snapchat':
	            return "https://www.snapchat.com/";
	        case 'reddit':
	            return "https://reddit.com/submit?url={$encoded_url}&title={$encoded_title}";
	        case 'discord':
	            return "https://discord.com/";
	        case 'twitch':
	            return "https://www.twitch.tv/";
	        case 'spotify':
	            return "https://open.spotify.com/";
	        case 'apple-music':
	            return "https://music.apple.com/";
	        case 'soundcloud':
	            return "https://soundcloud.com/";
	        case 'medium':
	            return "https://medium.com/";
	        case 'tumblr':
	            return "https://www.tumblr.com/share/link?url={$encoded_url}&name={$encoded_title}&description={$encoded_description}";
	        case 'vimeo':
	            return "https://vimeo.com/";
	        case 'dribbble':
	            return "https://dribbble.com/";
	        case 'behance':
	            return "https://www.behance.net/";
	        case 'github':
	            return "https://github.com/";
	        case 'stack-overflow':
	            return "https://stackoverflow.com/";
	        case 'quora':
	            return "https://www.quora.com/";
	        case 'yelp':
	            return "https://www.yelp.com/";
	        case 'tripadvisor':
	            return "https://www.tripadvisor.com/";
	        case 'airbnb':
	            return "https://www.airbnb.com/";
	        case 'uber':
	            return "https://www.uber.com/";
	        case 'lyft':
	            return "https://www.lyft.com/";
	        case 'paypal':
	            return "https://www.paypal.com/";
	        case 'stripe':
	            return "https://stripe.com/";
	        case 'amazon':
	            return "https://www.amazon.com/";
	        case 'ebay':
	            return "https://www.ebay.com/";
	        case 'etsy':
	            return "https://www.etsy.com/";
	        case 'shopify':
	            return "https://www.shopify.com/";
	        case 'woocommerce':
	            return "https://woocommerce.com/";
	        case 'wordpress':
	            return "https://wordpress.org/";
	        case 'joomla':
	            return "https://www.joomla.org/";
	        case 'drupal':
	            return "https://www.drupal.org/";
	        case 'magento':
	            return "https://magento.com/";
	        case 'prestashop':
	            return "https://www.prestashop.com/";
	        case 'opencart':
	            return "https://www.opencart.com/";
	        case 'bigcommerce':
	            return "https://www.bigcommerce.com/";
	        case 'squarespace':
	            return "https://www.squarespace.com/";
	        case 'wix':
	            return "https://www.wix.com/";
	        case 'weebly':
	            return "https://www.weebly.com/";
	        case 'webflow':
	            return "https://webflow.com/";
	        case 'bubble':
	            return "https://bubble.io/";
	        case 'figma':
	            return "https://www.figma.com/";
	        case 'sketch':
	            return "https://www.sketch.com/";
	        case 'adobe':
	            return "https://www.adobe.com/";
	        case 'canva':
	            return "https://www.canva.com/";
	        case 'notion':
	            return "https://www.notion.so/";
	        case 'slack':
	            return "https://slack.com/";
	        case 'microsoft-teams':
	            return "https://teams.microsoft.com/";
	        case 'zoom':
	            return "https://zoom.us/";
	        case 'google-meet':
	            return "https://meet.google.com/";
	        case 'skype':
	            return "https://www.skype.com/";
	        case 'viber':
	            return "https://www.viber.com/";
	        case 'line':
	            return "https://line.me/";
	        case 'wechat':
	            return "https://www.wechat.com/";
	        case 'qq':
	            return "https://www.qq.com/";
	        case 'weibo':
	            return "https://weibo.com/";
	        case 'baidu':
	            return "https://www.baidu.com/";
	        case 'naver':
	            return "https://www.naver.com/";
	        case 'kakao':
	            return "https://www.kakaocorp.com/";
	        case 'email':
	            return "mailto:?subject={$encoded_title}&body={$encoded_description}%20{$encoded_url}";
	        default:
	            return $url;
	    }
	}

	private function get_social_icon_class($platform) {
	    switch ($platform) {
	        case 'facebook':
	            return 'fab fa-facebook-f';
	        case 'twitter':
	            return 'fab fa-twitter';
	        case 'linkedin':
	            return 'fab fa-linkedin-in';
	        case 'pinterest':
	            return 'fab fa-pinterest-p';
	        case 'whatsapp':
	            return 'fab fa-whatsapp';
	        case 'telegram':
	            return 'fab fa-telegram-plane';
	        case 'instagram':
	            return 'fab fa-instagram';
	        case 'youtube':
	            return 'fab fa-youtube';
	        case 'tiktok':
	            return 'fab fa-tiktok';
	        case 'snapchat':
	            return 'fab fa-snapchat-ghost';
	        case 'reddit':
	            return 'fab fa-reddit-alien';
	        case 'discord':
	            return 'fab fa-discord';
	        case 'twitch':
	            return 'fab fa-twitch';
	        case 'spotify':
	            return 'fab fa-spotify';
	        case 'apple-music':
	            return 'fab fa-apple';
	        case 'soundcloud':
	            return 'fab fa-soundcloud';
	        case 'medium':
	            return 'fab fa-medium';
	        case 'tumblr':
	            return 'fab fa-tumblr';
	        case 'vimeo':
	            return 'fab fa-vimeo-v';
	        case 'dribbble':
	            return 'fab fa-dribbble';
	        case 'behance':
	            return 'fab fa-behance';
	        case 'github':
	            return 'fab fa-github';
	        case 'stack-overflow':
	            return 'fab fa-stack-overflow';
	        case 'quora':
	            return 'fab fa-quora';
	        case 'yelp':
	            return 'fab fa-yelp';
	        case 'tripadvisor':
	            return 'fab fa-tripadvisor';
	        case 'airbnb':
	            return 'fab fa-airbnb';
	        case 'uber':
	            return 'fab fa-uber';
	        case 'lyft':
	            return 'fas fa-car';
	        case 'paypal':
	            return 'fab fa-paypal';
	        case 'stripe':
	            return 'fab fa-stripe';
	        case 'amazon':
	            return 'fab fa-amazon';
	        case 'ebay':
	            return 'fab fa-ebay';
	        case 'etsy':
	            return 'fab fa-etsy';
	        case 'shopify':
	            return 'fab fa-shopify';
	        case 'woocommerce':
	            return 'fab fa-wordpress';
	        case 'wordpress':
	            return 'fab fa-wordpress';
	        case 'joomla':
	            return 'fab fa-joomla';
	        case 'drupal':
	            return 'fab fa-drupal';
	        case 'magento':
	            return 'fab fa-magento';
	        case 'prestashop':
	            return 'fas fa-shopping-cart';
	        case 'opencart':
	            return 'fas fa-shopping-cart';
	        case 'bigcommerce':
	            return 'fas fa-shopping-cart';
	        case 'squarespace':
	            return 'fas fa-square';
	        case 'wix':
	            return 'fas fa-w';
	        case 'weebly':
	            return 'fas fa-w';
	        case 'webflow':
	            return 'fas fa-w';
	        case 'bubble':
	            return 'fas fa-bubble';
	        case 'figma':
	            return 'fab fa-figma';
	        case 'sketch':
	            return 'fab fa-sketch';
	        case 'adobe':
	            return 'fab fa-adobe';
	        case 'canva':
	            return 'fas fa-palette';
	        case 'notion':
	            return 'fas fa-sticky-note';
	        case 'slack':
	            return 'fab fa-slack';
	        case 'microsoft-teams':
	            return 'fab fa-microsoft';
	        case 'zoom':
	            return 'fas fa-video';
	        case 'google-meet':
	            return 'fab fa-google';
	        case 'skype':
	            return 'fab fa-skype';
	        case 'viber':
	            return 'fab fa-viber';
	        case 'line':
	            return 'fab fa-line';
	        case 'wechat':
	            return 'fab fa-weixin';
	        case 'qq':
	            return 'fab fa-qq';
	        case 'weibo':
	            return 'fab fa-weibo';
	        case 'baidu':
	            return 'fab fa-baidu';
	        case 'naver':
	            return 'fas fa-n';
	        case 'kakao':
	            return 'fas fa-comment';
	        case 'email':
	            return 'fas fa-envelope';
	        case 'copy':
	            return 'fas fa-link';
	        default:
	            return 'fas fa-share';
	    }
	}
}
