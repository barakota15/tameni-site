<?php
/**
 * Plugin Name: Tamenny Brand Styling & Tajawal Font
 * Description: Loads Google Font Tajawal and clean RTL medical-tech styles for Tamenny (طمّني) on Astra.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'the_content', function( $content ) {
    if ( is_singular( 'post' ) && in_the_loop() && is_main_query() ) {
        $cats = get_the_category();
        $tags = get_the_tags();
        $meta_html = '<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0 0 20px;">';
        if ( $cats ) {
            foreach ( $cats as $c ) {
                $meta_html .= '<span style="background:#1D6F73;color:#FFFFFF;padding:5px 14px;border-radius:999px;font-weight:700;font-size:13px;">التصنيف: ' . esc_html( $c->name ) . '</span>';
            }
        }
        $meta_html .= '</div>';
        $thumb_html = '';
        if ( has_post_thumbnail() ) {
            $thumb_html = '<div style="margin:0 0 26px;border-radius:18px;overflow:hidden;box-shadow:0 12px 28px rgba(15,41,43,0.12);"><img src="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" style="width:100%;max-height:420px;object-fit:cover;display:block;" /></div>';
        }
        $tags_html = '';
        if ( $tags ) {
            $tags_html = '<div style="margin-top:26px;padding-top:18px;border-top:1px solid #D4E7E4;display:flex;flex-wrap:wrap;gap:8px;align-items:center;"><strong style="color:#0F292B;font-size:14px;">الوسوم:</strong>';
            foreach ( $tags as $t ) {
                $tags_html .= '<span style="background:#E6F4F1;color:#1D6F73;border:1px solid #C5DDD9;padding:4px 12px;border-radius:999px;font-weight:700;font-size:13px;">#' . esc_html( $t->name ) . '</span>';
            }
            $tags_html .= '</div>';
        }
        return $meta_html . $thumb_html . $content . $tags_html;
    }
    return $content;
}, 20 );

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'tamenny-tajawal-font',
        'https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap',
        array(),
        null
    );
}, 5 );

add_action( 'admin_enqueue_scripts', function() {
    wp_enqueue_style(
        'tamenny-tajawal-admin',
        'https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap',
        array(),
        null
    );
}, 5 );

add_action( 'wp_head', function() {
    ?>
    <style id="tamenny-brand-css">
      :root {
        --tm-teal: #1D6F73;
        --tm-teal-dark: #145356;
        --tm-green: #6FAE4A;
        --tm-mint: #E6F4F1;
        --tm-dark: #0F292B;
        --tm-white: #FFFFFF;
        --tm-alert: #DC2626;
        --tm-alert-bg: #FEF2F2;
        --tm-border: #D4E7E4;
        --tm-muted: #4A6567;
      }

      body, button, input, select, textarea, h1, h2, h3, h4, h5, h6,
      .main-header-menu .menu-link, .ast-button, .wpforms-form {
        font-family: 'Tajawal', -apple-system, BlinkMacSystemFont, sans-serif !important;
      }

      body {
        color: var(--tm-dark);
        background-color: var(--tm-white);
      }

      /* Astra Header polish */
      .ast-primary-header-bar {
        background: #FFFFFF !important;
        border-bottom: 1px solid #E2EFED !important;
        box-shadow: 0 2px 14px rgba(15, 41, 43, 0.05);
      }
      .site-logo-img img, .custom-logo-link img {
        max-height: 54px !important;
        width: auto !important;
      }
      .ast-site-title-wrap .site-title {
        white-space: nowrap !important;
      }
      .ast-site-title-wrap .site-title a {
        color: var(--tm-teal) !important;
        font-weight: 800 !important;
        font-size: 1.15rem !important;
        white-space: nowrap !important;
      }
      .site-branding {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex-wrap: nowrap !important;
      }
      .main-header-menu {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 2px !important;
      }
      .main-header-menu .menu-link {
        color: var(--tm-dark) !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 0 9px !important;
        white-space: nowrap !important;
        transition: color 0.2s ease;
      }
      .main-header-menu .menu-item.current-menu-item > .menu-link,
      .main-header-menu .menu-link:hover {
        color: var(--tm-teal) !important;
      }
      .ast-header-button-1 .ast-custom-button {
        background: var(--tm-teal) !important;
        color: #FFFFFF !important;
        border-radius: 999px !important;
        padding: 10px 22px !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        box-shadow: 0 4px 12px rgba(29, 111, 115, 0.25);
        white-space: nowrap;
      }
      .ast-header-button-1 .ast-custom-button:hover {
        background: var(--tm-teal-dark) !important;
      }

      /* Astra Footer polish */
      .site-footer, .site-primary-footer-wrap, .site-below-footer-wrap {
        background-color: #0F292B !important;
        color: #E6F4F1 !important;
      }
      .site-primary-footer-wrap {
        padding: 56px 0 36px !important;
        border-top: 4px solid var(--tm-green) !important;
      }
      .site-below-footer-wrap {
        background-color: #0A1D1F !important;
        border-top: 1px solid rgba(255,255,255,0.08) !important;
        padding: 18px 0 !important;
      }
      .site-footer a {
        color: #B7E0DB !important;
        text-decoration: none;
      }
      .site-footer a:hover {
        color: #6FAE4A !important;
      }
      .site-footer .widget-title, .site-footer h2, .site-footer h3, .site-footer h4 {
        color: #FFFFFF !important;
        font-weight: 800 !important;
        margin-bottom: 16px !important;
        font-size: 1.15rem !important;
      }
      .site-footer ul {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .site-footer ul li {
        margin-bottom: 8px;
      }

      /* Reusable Tamenny Layout Components */
      .tm-section {
        padding: 64px 24px;
        direction: rtl;
        text-align: right;
      }
      .tm-section-mint {
        background: var(--tm-mint);
      }
      .tm-section-dark {
        background: linear-gradient(135deg, #0F292B 0%, #1D6F73 100%);
        color: #FFFFFF;
      }
      .tm-container {
        max-width: 1200px;
        margin: 0 auto;
      }
      .tm-badge {
        display: inline-block;
        background: rgba(111, 174, 74, 0.16);
        color: var(--tm-teal);
        border: 1px solid rgba(29, 111, 115, 0.25);
        padding: 6px 16px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 16px;
      }
      .tm-hero {
        background: linear-gradient(135deg, #F4FBF9 0%, #E6F4F1 100%);
        padding: 36px 24px 32px;
        border-bottom: 1px solid var(--tm-border);
      }
      .tm-hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 44px;
        align-items: center;
      }
      .tm-hero h1 {
        font-size: 2.75rem;
        line-height: 1.25;
        font-weight: 800;
        color: var(--tm-dark);
        margin: 0 0 18px;
      }
      .tm-hero h1 span {
        color: var(--tm-teal);
      }
      .tm-hero p.tm-lead {
        font-size: 1.18rem;
        line-height: 1.85;
        color: var(--tm-muted);
        margin: 0 0 28px;
      }
      .tm-btn-row {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
      }
      .tm-btn-primary {
        display: inline-block;
        background: var(--tm-teal);
        color: #FFFFFF !important;
        padding: 13px 28px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(29, 111, 115, 0.28);
      }
      .tm-btn-primary:hover {
        background: var(--tm-teal-dark);
      }
      .tm-btn-secondary {
        display: inline-block;
        background: #FFFFFF;
        color: var(--tm-teal) !important;
        border: 2px solid var(--tm-teal);
        padding: 11px 26px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none !important;
      }
      .tm-btn-secondary:hover {
        background: var(--tm-mint);
      }
      .tm-hero-img-wrap {
        background: #FFFFFF;
        border-radius: 24px;
        padding: 10px;
        box-shadow: 0 20px 44px rgba(15, 41, 43, 0.12);
        border: 1px solid var(--tm-border);
        max-width: 440px;
        margin: 0 auto;
      }
      .tm-hero-img-wrap img {
        width: 100%;
        height: auto;
        border-radius: 16px;
        display: block;
      }

      /* Live Vitals Strip */
      .tm-vitals-strip {
        background: var(--tm-teal);
        color: #FFFFFF;
        padding: 28px 24px;
      }
      .tm-vitals-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
      }
      .tm-vital-item {
        background: rgba(255,255,255,0.11);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 16px;
        padding: 18px 20px;
        text-align: center;
      }
      .tm-vital-val {
        font-size: 1.75rem;
        font-weight: 800;
        color: #FFFFFF;
        direction: ltr;
        unicode-bidi: embed;
      }
      .tm-vital-label {
        font-size: 0.98rem;
        color: #E6F4F1;
        margin-top: 4px;
        font-weight: 600;
      }

      /* Headings & Grids */
      .tm-heading {
        text-align: center;
        max-width: 760px;
        margin: 0 auto 40px;
      }
      .tm-heading h2 {
        font-size: 2.15rem;
        font-weight: 800;
        color: var(--tm-dark);
        margin: 0 0 12px;
      }
      .tm-heading p {
        font-size: 1.08rem;
        color: var(--tm-muted);
        margin: 0;
        line-height: 1.75;
      }
      .tm-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
      }
      .tm-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px;
        align-items: center;
      }
      .tm-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
      }
      .tm-card {
        background: #FFFFFF;
        border: 1px solid var(--tm-border);
        border-radius: 20px;
        padding: 28px 24px;
        box-shadow: 0 8px 24px rgba(15, 41, 43, 0.05);
      }
      .tm-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: var(--tm-mint);
        color: var(--tm-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 16px;
      }
      .tm-card h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--tm-dark);
        margin: 0 0 10px;
      }
      .tm-card p {
        font-size: 0.98rem;
        line-height: 1.75;
        color: var(--tm-muted);
        margin: 0;
      }
      .tm-alert-card {
        background: var(--tm-alert-bg);
        border: 1px solid #FECACA;
        border-right: 5px solid var(--tm-alert);
        border-radius: 16px;
        padding: 20px 22px;
      }
      .tm-alert-card h3 {
        color: var(--tm-alert);
        margin: 0 0 8px;
        font-size: 1.15rem;
        font-weight: 800;
      }
      .tm-img-card {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 14px 32px rgba(15, 41, 43, 0.1);
        border: 1px solid var(--tm-border);
        background: #FFFFFF;
      }
      .tm-img-card img {
        width: 100%;
        height: auto;
        display: block;
      }

      /* Pricing / Launch Card */
      .tm-price-box {
        background: linear-gradient(135deg, #1D6F73 0%, #0F292B 100%);
        color: #FFFFFF;
        border-radius: 24px;
        padding: 36px 40px;
        display: grid;
        grid-template-columns: 1.3fr 0.7fr;
        gap: 32px;
        align-items: center;
        box-shadow: 0 20px 44px rgba(15, 41, 43, 0.18);
      }
      .tm-price-box h3 {
        color: #FFFFFF;
        font-size: 1.75rem;
        margin: 0 0 12px;
      }
      .tm-price-box ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
      }
      .tm-price-box ul li {
        font-size: 1rem;
        color: #E6F4F1;
      }

      /* WPForms Styling */
      .wpforms-container .wpforms-form .wpforms-field-label {
        font-weight: 700 !important;
        color: var(--tm-dark) !important;
        font-size: 15px !important;
        text-align: right !important;
      }
      .wpforms-container .wpforms-form input[type="text"],
      .wpforms-container .wpforms-form input[type="email"],
      .wpforms-container .wpforms-form select,
      .wpforms-container .wpforms-form textarea {
        border: 1px solid #C5DDD9 !important;
        border-radius: 10px !important;
        padding: 10px 14px !important;
        font-size: 15px !important;
        background: #FAFFFE !important;
        width: 100% !important;
        max-width: 100% !important;
      }
      .wpforms-container .wpforms-form button[type="submit"],
      .wpforms-container .wpforms-form .wpforms-submit {
        background: var(--tm-teal) !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 999px !important;
        padding: 12px 32px !important;
        font-weight: 700 !important;
        font-size: 16px !important;
        cursor: pointer !important;
      }
      .wpforms-container .wpforms-form button[type="submit"]:hover {
        background: var(--tm-teal-dark) !important;
      }

      /* Single Post Styling */
      .single-post .entry-title {
        color: var(--tm-dark);
        font-weight: 800;
        font-size: 2.1rem;
        line-height: 1.4;
      }
      .single-post .entry-content p {
        font-size: 1.1rem;
        line-height: 1.95;
        color: #1F3B3D;
      }
      .single-post .entry-content h2, .single-post .entry-content h3 {
        color: var(--tm-teal);
        font-weight: 800;
        margin-top: 28px;
      }

      @media (max-width: 900px) {
        .tm-hero-grid, .tm-grid-2, .tm-grid-3, .tm-grid-4, .tm-vitals-grid, .tm-price-box {
          grid-template-columns: 1fr;
        }
      }
    </style>
    <?php
}, 99 );
