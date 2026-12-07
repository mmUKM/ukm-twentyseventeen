<?php
/**
 * @package UKMTheme
 * @subpackage UKM_Twenty_Seventeen
 * 
 * New theme customizer for UKMTheme
 * ==================================
 * 01. Colour Options
 * 02. Frontpage Layout
 * 03. Language Switcher
 * 04. Social Media Links
 */

/**
 * Default links for Footer Column 2 (Pautan Pantas).
 */
function ukmtheme_get_default_footer_col2_links() {
    return implode( "\n", array(
        'Portal Rasmi UKM | https://www.ukm.my',
        'Portal e-Pelajar UKM | https://portal.ukm.my',
        'Sistem Maklumat Pelajar (SMPWeb) | https://smpweb.ukm.my',
        'Direktori Warga UKM | https://www.ukm.my/direktori',
        'Perpustakaan Tun Seri Lanang (PTSL) | https://www.ukm.my/ptsl',
        'UKM Webmail | https://mail.ukm.edu.my',
    ) );
}

/**
 * Default links for Footer Column 3 (Senarai Pautan).
 */
function ukmtheme_get_default_footer_col3_links() {
    return implode( "\n", array(
        'Kementerian Pendidikan Tinggi (KPT) | https://www.mohe.gov.my',
        'Agensi Kelayakan Malaysia (MQA) | https://www.mqa.gov.my',
        'Portal Rasmi MyGovernment | https://www.malaysia.gov.my',
        'Dasar Privasi & Keselamatan | /dasar-privasi | _self',
        'Penafian & Notis Hak Cipta | /penafian | _self',
        'Bantuan & Maklum Balas | /hubungi-kami | _self',
    ) );
}

/**
 * Render footer link list from Customizer textarea (Label | URL | optional target).
 */
function ukmtheme_render_footer_links( $raw_links ) {
    if ( empty( $raw_links ) ) {
        return;
    }

    $lines = preg_split( '/\r\n|\r|\n/', $raw_links );
    $items = array();

    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( '' === $line ) {
            continue;
        }

        $parts  = array_map( 'trim', explode( '|', $line, 3 ) );
        $label  = isset( $parts[0] ) ? $parts[0] : '';
        $url    = isset( $parts[1] ) ? $parts[1] : '';
        $target = isset( $parts[2] ) ? $parts[2] : '';

        if ( '' === $label || '' === $url ) {
            continue;
        }

        $is_relative = ( 0 === strpos( $url, '/' ) );
        $href        = $is_relative ? home_url( $url ) : $url;

        if ( '' === $target ) {
            $target = $is_relative ? '_self' : '_blank';
        }

        $items[] = array(
            'label'  => $label,
            'href'   => $href,
            'target' => $target,
        );
    }

    if ( empty( $items ) ) {
        return;
    }

    echo '<ul class="uk-list uk-list-collapse ukm-footer-list">';
    foreach ( $items as $item ) {
        $target_attr = ( '_blank' === $item['target'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
        printf(
            '<li><a href="%1$s"%2$s><span uk-icon="icon: chevron-right; ratio: 0.8" class="uk-margin-xsmall-right ukm-icon-accent"></span>%3$s</a></li>',
            esc_url( $item['href'] ),
            $target_attr,
            esc_html( $item['label'] )
        );
    }
    echo '</ul>';
}

function ukmtheme_customizer( $wp_customize ) {

// LOGO

    $wp_customize->add_section( 'ukmtheme_theme_logo', array(
        'title' => __( 'Logo & Title', 'ukmtheme' ),
        'priority' => 100,
    ) );

    $wp_customize->add_setting( 'ukmtheme_logo_image', array(
        'default' => null
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'ukmtheme_logo_image', array(
        'label'		=> __( 'Custom Site Logo', 'ukmtheme' ),
        'description' => __( 'Image size 379x60 pixel. Use PNG or SVG file only', 'ukmtheme' ),
        'section'	=> 'ukmtheme_theme_logo',
        'settings'	=> 'ukmtheme_logo_image',
        'priority'	=> 20
    ) ) );

    $wp_customize->add_setting( 'ukmtheme_title_size', array( 
        'default' => null 
    ) );

    $wp_customize->add_control( 'ukmtheme_title_size', array(
        'label'       => __( 'Title Size', 'ukmtheme' ),
        'description' => __( 'Choose this value to suite your needs', 'ukmtheme'),
        'section'     => 'ukmtheme_theme_logo',
        'priority'    => 30,
        'type'        => 'select',
        'choices'     => array(
            null => __( 'Default', 'ukmtheme'),
            '15px'  => '15px',
            '16px'  => '16px',
            '17px'  => '17px',
            '18px'  => '18px',
            '19px'  => '19px',
            '20px'  => '20px'
            )
    ) );

    $wp_customize->add_setting( 'ukmtheme_hide_title', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_hide_title', array(
        'label'       => __( 'Hide Site Title', 'ukmtheme' ),
        'description' => __( 'Hide my site title', 'ukmtheme'),
        'section'     => 'ukmtheme_theme_logo',
        'priority'    => 40,
        'type'        => 'checkbox'
    ) );

    // CUSTOM HEADER
    $wp_customize->add_setting( 'ukmtheme_helpdesk_header', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_helpdesk_header', array(
        'label'       => __( 'CUSTOM HEADER', 'ukmtheme' ),
        'description' => __( 'Custom header with additional image', 'ukmtheme'),
        'section'     => 'ukmtheme_theme_logo',
        'priority'    => 40,
        'type'        => 'checkbox'
    ) );
    // CUSTOM HEADER IMAGE
    $wp_customize->add_setting( 'ukmtheme_custom_header_image', array(
        'default' => null
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'ukmtheme_custom_header_image', array(
        'label'		=> __( 'Custom Header Image', 'ukmtheme' ),
        'description' => __( 'Image size 150 x 120px', 'ukmtheme' ),
        'section'	=> 'ukmtheme_theme_logo',
        'settings'	=> 'ukmtheme_custom_header_image',
        'priority'	=> 40
    ) ) );

    // PENGUMUMAN
    $wp_customize->add_setting( 'ukmtheme_frontpage_pengumuman', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_pengumuman', array(
        'label'         => __( 'PENGUMUMAN', 'ukmtheme' ),
        'description'   => 'Widget Pengumuman. Buat satu kategori di news "pengumuman".',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // LAYOUT MUKA HADAPAN

    $wp_customize->add_section( 'ukmtheme_frontpage_layout' , array(
        'title'      => __( 'Frontpage', 'ukmtheme' ),
        'priority'   => 100,
    ) );

    // SMALL SLIDESHOW

    $wp_customize->add_setting( 'ukmtheme_resize_slideshow', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_resize_slideshow', array(
        'label'       => __( 'SMALL SIZE SLIDESHOW', 'ukmtheme' ),
        'description' => __( 'Papar slideshow dengan saiz 960px', 'ukmtheme'),
        'section'     => 'ukmtheme_frontpage_layout',
        'priority'    => 10,
        'type'        => 'checkbox'
    ) );

    // PAPAR CAPTION SLIDESHOW
    $wp_customize->add_setting( 'ukmtheme_slideshow_caption', array( 
        'default' => 1 
    ) );

    $wp_customize->add_control( 'ukmtheme_slideshow_caption', array(
        'label'       => __( 'PAPAR CAPTION SLIDESHOW', 'ukmtheme' ),
        'description' => __( 'Papar tajuk & caption pada bahagian bawah slideshow', 'ukmtheme' ),
        'section'     => 'ukmtheme_frontpage_layout',
        'priority'    => 11,
        'type'        => 'checkbox'
    ) );

    // BERITA VERSI THUMBNAIL
    $wp_customize->add_setting( 'ukmtheme_frontpage_news_thumbnail', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_news_thumbnail', array(
        'label'     => __( 'BERITA VERSI THUMBNAIL', 'ukmtheme' ),
        'description'   => 'Widget asas bagi paparan berita dalam bentuk thumbnail. Tandakan salah satu versi sahaja',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // BERITA VERSI SLIDER
    $wp_customize->add_setting( 'ukmtheme_frontpage_basic', array( 
        'default' => 1 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_basic', array(
        'label'     => __( 'BERITA VERSI SLIDER', 'ukmtheme' ),
        'description'   => 'Widget asas bagi paparan berita dalam bentuk slider. Tandakan salah satu versi sahaja',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // BERITA
    $wp_customize->add_setting( 'ukmtheme_frontpage_news_title_edit', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_news_title_edit', array(
        'label'     => __( 'TUKAR TAJUK BERITA TERKINI', 'ukmtheme' ),
        'description'   => 'Widget asas bagi paparan berita terkini',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // NEWS TITLE
    $wp_customize->add_setting( 'ukmtheme_frontpage_news_title', array( 
        'default' => 'BERITA TERKINI' 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_news_title', array(
        'label'     => 'Tukar tajuk kepada yang lain.',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // JUMLAH PAPARAN
    $wp_customize->add_setting( 'ukmtheme_frontpage_news', array( 
        'default' => 9 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_news', array(
        'label'     => 'Jumlah untuk dipaparkan',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // PAGE BUILDER
    $wp_customize->add_setting( 'ukmtheme_frontpage_one_box', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_one_box', array(
        'label'         => __( 'PAGE BUILDER', 'ukmtheme' ),
        'description'   => 'Tandakan ini untuk menggunakan sepenuhnya plugin Page Builder by SiteOrigin',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // PENGUMUMAN
    $wp_customize->add_setting( 'ukmtheme_frontpage_pengumuman', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_pengumuman', array(
        'label'         => __( 'PENGUMUMAN', 'ukmtheme' ),
        'description'   => 'Widget Pengumuman. Buat satu kategori di news "pengumuman".',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // SLIDESET
    $wp_customize->add_setting( 'ukmtheme_frontpage_slideset', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_slideset', array(
        'label'         => __( 'SLIDESET', 'ukmtheme' ),
        'description'   => 'Empat kotak slide di bawah Slideshow',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // FRONTPAGE 2 BLOCK
    $wp_customize->add_setting( 'ukmtheme_frontpage_two_box', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_two_box', array(
        'label'         => __( 'FRONTPAGE WIDGET 2 BLOCK', 'ukmtheme' ),
        'description'   => '2 kotak widget frontpage',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // FRONTPAGE 3 BLOCK
    $wp_customize->add_setting( 'ukmtheme_frontpage_three_box', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_three_box', array(
        'label'         => __( 'FRONTPAGE WIDGET 3 BLOCK', 'ukmtheme' ),
        'description'   => '3 kotak widget frontpage',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // FRONTPAGE DISPLAY TAB
    $wp_customize->add_setting( 'ukmtheme_frontpage_tabber', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_tabber', array(
        'label'         => __( 'FRONTPAGE TAB', 'ukmtheme' ),
        'description'   => 'Paparan widget dalam bentuk tab. Isi kandungan di Dashbord Tab Widget',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // FRONTPAGE YOUTUBE PLAYLIST
    $wp_customize->add_setting( 'ukmtheme_frontpage_ytv', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_ytv', array(
        'label'         => __( 'YOUTUBE PLAYLIST', 'ukmtheme' ),
        'description'   => 'Paparan playlist YouTube (Ini adalah percubaan di laman web PTM)',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    $wp_customize->add_setting( 'ukmtheme_frontpage_ytv_user', array( 
        'default' => 'user&#58;&nbsp;&#39;ptmukm&#39;'
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_ytv_user', array(
        'label'     => 'USERNAME ATAU ID',
        'description'   => 'Semak sama ada channel anda menggunakan username atau ID. Ubah user&#58;&nbsp;&#39;namauser&#39; kepada channelId&#58;&nbsp;&#39;UCXXXXXXXXXXXXXXXXXXXXXX&#39; ',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    $wp_customize->add_setting( 'ukmtheme_frontpage_ytv_title_edit', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_ytv_title_edit', array(
        'label'         => __( 'TUKAR NAMA CHANNEL', 'ukmtheme' ),
        'description'   => 'Paparan playlist YouTube (Ini adalah percubaan di laman web PTM)',
        'section'       => 'ukmtheme_frontpage_layout',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    $wp_customize->add_setting( 'ukmtheme_frontpage_ytv_title', array( 
        'default' => 'PTMUKM-TV'
    ) );

    $wp_customize->add_control( 'ukmtheme_frontpage_ytv_title', array(
        'label'     => 'NAMA CHANNEL',
        'section'   => 'ukmtheme_frontpage_layout',
        'priority'  => 10,
        'type'      => 'text'
    ) );


    // FOOTER SECTION (3 KOLUM CUSTOMIZER - TANPA WIDGET)
    $wp_customize->add_section( 'ukmtheme_footer_widgets' , array(
        'title'       => __( 'Footer (3 Kolum)', 'ukmtheme' ),
        'description' => __( 'Ubah suai kandungan 3 kolum footer dan hak cipta tanpa menggunakan widget.', 'ukmtheme' ),
        'priority'    => 100,
    ) );
    
    // Papar 3 Kolum Footer
    $wp_customize->add_setting( 'ukmtheme_footer_widget_basic', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_widget_basic', array(
        'label'         => __( 'Papar 3 Kolum Footer', 'ukmtheme' ),
        'description'   => __( 'Tandakan untuk memaparkan seksyen 3 kolum pada bahagian footer.', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 10,
        'type'          => 'checkbox'
    ) );

    // KOLUM 1: Tajuk
    $wp_customize->add_setting( 'ukmtheme_footer_col1_title', array(
        'default'           => __( 'Hubungi Kami', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_col1_title', array(
        'label'         => __( 'Kolum 1: Tajuk', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 15,
        'type'          => 'text',
    ) );

    // KOLUM 1: Alamat
    $wp_customize->add_setting( 'ukmtheme_footer_address', array(
        'default'           => "Universiti Kebangsaan Malaysia\n43600 UKM Bangi, Selangor Darul Ehsan, Malaysia",
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_address', array(
        'label'         => __( 'Kolum 1: Alamat', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 20,
        'type'          => 'textarea',
    ) );

    // KOLUM 1: Telefon
    $wp_customize->add_setting( 'ukmtheme_footer_phone', array(
        'default'           => '+603-8921 5555 / XXXX',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_phone', array(
        'label'         => __( 'Kolum 1: No. Telefon', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 30,
        'type'          => 'text',
    ) );

    // KOLUM 1: Emel
    $wp_customize->add_setting( 'ukmtheme_footer_email', array(
        'default'           => 'username@ukm.edu.my',
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_email', array(
        'label'         => __( 'Kolum 1: Emel Rasmi', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 40,
        'type'          => 'email',
    ) );

    // KOLUM 1: Papar Media Sosial
    $wp_customize->add_setting( 'ukmtheme_footer_show_social', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_show_social', array(
        'label'         => __( 'Kolum 1: Papar Ikon Media Sosial', 'ukmtheme' ),
        'description'   => __( 'Pautan media sosial boleh diubah di bahagian Social Media Links.', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 45,
        'type'          => 'checkbox',
    ) );

    // KOLUM 1: Tajuk Media Sosial
    $wp_customize->add_setting( 'ukmtheme_footer_social_title', array(
        'default'           => __( 'Media Sosial', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_social_title', array(
        'label'         => __( 'Kolum 1: Tajuk Media Sosial', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 48,
        'type'          => 'text',
    ) );

    // KOLUM 2: Tajuk
    $wp_customize->add_setting( 'ukmtheme_footer_col2_title', array(
        'default'           => __( 'Pautan Pantas', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_col2_title', array(
        'label'         => __( 'Kolum 2: Tajuk', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 50,
        'type'          => 'text',
    ) );

    // KOLUM 2: Senarai Pautan
    $wp_customize->add_setting( 'ukmtheme_footer_col2_links', array(
        'default'           => ukmtheme_get_default_footer_col2_links(),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_col2_links', array(
        'label'         => __( 'Kolum 2: Senarai Pautan', 'ukmtheme' ),
        'description'   => __( 'Satu pautan setiap baris. Format: Tajuk Pautan | https://url.com (Tambah | _self di hujung untuk buka dalam tab sama).', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 60,
        'type'          => 'textarea',
    ) );

    // KOLUM 3: Tajuk
    $wp_customize->add_setting( 'ukmtheme_footer_col3_title', array(
        'default'           => __( 'Senarai Pautan', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_col3_title', array(
        'label'         => __( 'Kolum 3: Tajuk', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 70,
        'type'          => 'text',
    ) );

    // KOLUM 3: Senarai Pautan
    $wp_customize->add_setting( 'ukmtheme_footer_col3_links', array(
        'default'           => ukmtheme_get_default_footer_col3_links(),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_col3_links', array(
        'label'         => __( 'Kolum 3: Senarai Pautan', 'ukmtheme' ),
        'description'   => __( 'Satu pautan setiap baris. Format: Tajuk Pautan | https://url.com (atau /laluan-dalaman | _self).', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 80,
        'type'          => 'textarea',
    ) );

    // SUB-FOOTER: Hak Cipta
    $wp_customize->add_setting( 'ukmtheme_footer_copyright', array(
        'default'           => __( 'Universiti Kebangsaan Malaysia', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_footer_copyright', array(
        'label'         => __( 'Teks Pemilik Hak Cipta', 'ukmtheme' ),
        'description'   => __( 'Dipaparkan selepas "Hak Cipta Terpelihara © Tahun".', 'ukmtheme' ),
        'section'       => 'ukmtheme_footer_widgets',
        'priority'      => 90,
        'type'          => 'text',
    ) );

    /**
     * Social media links
     * link in widgets with sidebar icon
     */
    $wp_customize->add_section( 'ukmtheme_social_media_links' , array(
        'title'      => __( 'Social Media Links', 'ukmtheme' ),
        'priority'   => 100,
    ) );

    // Facebook
    $wp_customize->add_setting( 'ukmtheme_social_media_facebook', array( 
        'default' => 'https://www.facebook.com/UKMOfficial'
    ) );

    $wp_customize->add_control( 'ukmtheme_social_media_facebook', array(
        'label'     => __( 'Facebook', 'ukmtheme' ),
        'section'   => 'ukmtheme_social_media_links',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // Instagram
    $wp_customize->add_setting( 'ukmtheme_social_media_instagram', array( 
        'default' => 'https://www.instagram.com/ukminsta'
    ) );

    $wp_customize->add_control( 'ukmtheme_social_media_instagram', array(
        'label'     => __( 'Instagram', 'ukmtheme' ),
        'section'   => 'ukmtheme_social_media_links',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // Twitter
    $wp_customize->add_setting( 'ukmtheme_social_media_twitter', array( 
        'default' => 'https://twitter.com/ukmtwit'
    ) );

    $wp_customize->add_control( 'ukmtheme_social_media_twitter', array(
        'label'     => __( 'Twitter', 'ukmtheme' ),
        'section'   => 'ukmtheme_social_media_links',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // Youtube
    $wp_customize->add_setting( 'ukmtheme_social_media_youtube', array( 
        'default' => 'https://www.youtube.com/user/ukmwebtv'
    ) );

    $wp_customize->add_control( 'ukmtheme_social_media_youtube', array(
        'label'     => __( 'Youtube', 'ukmtheme' ),
        'section'   => 'ukmtheme_social_media_links',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    /**
     * LANGUANGE SWITCHER
     * - POLYLANG
     * - GOOGLE TRANSLATE
     */

    $wp_customize->add_section( 'ukmtheme_language_switcher' , array(
        'title'      => __( 'Language Switcher', 'ukmtheme' ),
        'priority'   => 100,
    ) );

    // Polylang Language Switcher
    $wp_customize->add_setting( 'ukmtheme_polylang_switcher', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_polylang_switcher', array(
        'label'     => __( 'POLYLANG', 'ukmtheme' ),
        'description'   => 'Jangan tandakan sekiranya plugin tidak dipasang',
        'section'   => 'ukmtheme_language_switcher',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // Google Language Switcher
    $wp_customize->add_setting( 'ukmtheme_google_switcher', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_google_switcher', array(
        'label'     => __( 'GOOGLE TRANSLATE', 'ukmtheme' ),
        'description'   => 'Jangan tandakan sekiranya plugin tidak dipasang',
        'section'   => 'ukmtheme_language_switcher',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    $wp_customize->add_section( 'ukmtheme_visitor_counter' , array(
    'title'      => __( 'Last Update', 'ukmtheme' ),
    'priority'   => 100,
    ) );

    $wp_customize->add_setting( 'ukmtheme_date_of_update', array( 
        'default' => '20/02/2020'
    ) );

    $wp_customize->add_control( 'ukmtheme_date_of_update', array(
        'label'     => __( 'Date of Update', 'ukmtheme' ),
        'description' => __( 'Date of update format dd/mm/yyyy', 'ukmtheme' ),
        'section'   => 'ukmtheme_visitor_counter',
        'priority'  => 10,
        'type'      => 'text'
    ) );

    // DIREKTORI STAF

    $wp_customize->add_section( 'ukmtheme_staff_directory' , array(
        'title'      => __( 'Direktori Staf', 'ukmtheme' ),
        'priority'   => 100,
    ) );

    // Paparan Grid View Staf
    $wp_customize->add_setting( 'ukmtheme_staff_grid_view', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_staff_grid_view', array(
        'label'     => __( 'Paparan Grid', 'ukmtheme' ),
        'description'   => 'Tandakan sekiranya ingin mengubah paparan dalam bentuk grid',
        'section'   => 'ukmtheme_staff_directory',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // Paparan No Telefon
    $wp_customize->add_setting( 'ukmtheme_staff_hide_phone', array( 
        'default' => 0 
    ) );

    $wp_customize->add_control( 'ukmtheme_staff_hide_phone', array(
        'label'     => __( 'Papar No Telefon', 'ukmtheme' ),
        'description'   => 'Papar maklumat no. telefon',
        'section'   => 'ukmtheme_staff_directory',
        'priority'  => 10,
        'type'      => 'checkbox'
    ) );

    // PENERBITAN (PUBLICATION)
    $wp_customize->add_section( 'ukmtheme_publication_settings', array(
        'title'    => __( 'Penerbitan', 'ukmtheme' ),
        'priority' => 105,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_btn_label', array(
        'default'           => __( 'Dapatkan', 'ukmtheme' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_btn_label', array(
        'label'       => __( 'Label Butang Arkib & Kategori', 'ukmtheme' ),
        'description' => __( 'Teks lalai untuk butang kad buku di halaman arkib/kategori penerbitan (Lalai: Dapatkan). Boleh diubah juga secara khusus bagi setiap buku di bahagian Penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'text',
        'priority'    => 10,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_show_author', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_show_author', array(
        'label'       => __( 'Papar Nama Author', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan nama author pada kad buku di halaman arkib & kategori penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 15,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_show_title', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_show_title', array(
        'label'       => __( 'Papar Judul Buku', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan judul buku pada kad buku di halaman arkib & kategori penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 18,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_show_price', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_show_price', array(
        'label'       => __( 'Papar Harga', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan harga buku di halaman arkib & kategori penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 20,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_show_button', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_show_button', array(
        'label'       => __( 'Papar Butang', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan butang tindakan pada kad buku di halaman arkib & kategori penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 30,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_title_size', array(
        'default'           => 17,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_title_size', array(
        'label'       => __( 'Saiz Judul Buku (px)', 'ukmtheme' ),
        'description' => __( 'Laras saiz fon judul buku pada kad penerbitan dalam piksel (Lalai: 17px).', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 12,
            'max'  => 36,
            'step' => 1,
        ),
        'priority'    => 40,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_breadcrumb_show_archive', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_breadcrumb_show_archive', array(
        'label'       => __( 'Papar Breadcrumb: Arkib Penerbitan', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan pautan arkib penerbitan pada breadcrumb di halaman tunggal penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 50,
    ) );

    $wp_customize->add_setting( 'ukmtheme_publication_breadcrumb_show_category', array(
        'default'           => 1,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'ukmtheme_publication_breadcrumb_show_category', array(
        'label'       => __( 'Papar Breadcrumb: Kategori Penerbitan', 'ukmtheme' ),
        'description' => __( 'Tandakan untuk memaparkan pautan kategori penerbitan pada breadcrumb di halaman tunggal penerbitan.', 'ukmtheme' ),
        'section'     => 'ukmtheme_publication_settings',
        'type'        => 'checkbox',
        'priority'    => 60,
    ) );

    /**
     * Remove default customize setting
     * Title, Frontpage, navigation, header image.
     */

    //$wp_customize->remove_section( 'title_tagline' );
    $wp_customize->remove_section( 'static_front_page' );
    $wp_customize->remove_section( 'nav' );
    $wp_customize->remove_section( 'header_image' );

}
add_action( 'customize_register', 'ukmtheme_customizer' );

