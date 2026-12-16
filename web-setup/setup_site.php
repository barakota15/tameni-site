<?php
/**
 * Tamenny (طمّني) Cloud WordPress Playground Setup Script
 * Imports assets into Media Library, configures Astra Theme (Header/Footer/Colors/Typography),
 * creates WPForms Lite Form, 7 Pages, Required Blog Post, and Main Menu.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once ABSPATH . 'wp-admin/includes/admin.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';

// Act as admin user #1 during setup so Elementor/WPForms/Yoast capability checks pass
// (while blueprint "login": false keeps the live visitor view logged-out with no admin bar)
wp_set_current_user( 1 );

// 0. Ensure core site options
update_option( 'blogname', 'طمّني – Tamenny' );
update_option( 'blogdescription', 'صحتك في كل خطوة' );
update_option( 'permalink_structure', '/%postname%/' );

// 1. Clean default sample content
wp_delete_post( 1, true ); // Hello world
wp_delete_post( 2, true ); // Sample Page
wp_delete_post( 3, true ); // Privacy Policy

// 2. Import brand assets into WordPress Media Library
$asset_dir = '/wordpress/wp-content/tamenny_assets';
$asset_files = array(
    'logo'                => array( 'file' => 'logo.png', 'title' => 'شعار طمّني – Tamenny' ),
    'hero_tshirt'         => array( 'file' => 'hero_tshirt.png', 'title' => 'تيشيرت طمّني الذكي – صحتك في كل خطوة' ),
    'mother_child'        => array( 'file' => 'mother_child.png', 'title' => 'راحة بالك تبدأ من طمّني – الأم والطفل' ),
    'hand_app'            => array( 'file' => 'hand_app.png', 'title' => 'تطبيق طمّني الذكي – متابعة لحظية' ),
    'product_infographic' => array( 'file' => 'product_infographic.png', 'title' => 'مميزات تيشيرت طمّني الذكي' ),
    'senior_man'          => array( 'file' => 'senior_man.png', 'title' => 'طمّني معك في كل مرحلة من العمر – كبار السن' ),
    'app_screens'         => array( 'file' => 'app_screens.png', 'title' => 'شاشات تطبيق طمّني الذكي' ),
    'outdoor_tshirt'      => array( 'file' => 'outdoor_tshirt.png', 'title' => 'تيشيرت طمّني الذكي – صورة الحملة' ),
);

$media_ids  = array();
$media_urls = array();

$upload_dir = wp_upload_dir();
wp_mkdir_p( $upload_dir['path'] );

foreach ( $asset_files as $key => $info ) {
    $src = $asset_dir . '/' . $info['file'];
    if ( ! file_exists( $src ) ) {
        continue;
    }
    $dest = $upload_dir['path'] . '/' . $info['file'];
    copy( $src, $dest );
    $filetype   = wp_check_filetype( $info['file'], null );
    $attachment = array(
        'guid'           => $upload_dir['url'] . '/' . $info['file'],
        'post_mime_type' => $filetype['type'],
        'post_title'     => $info['title'],
        'post_content'   => '',
        'post_status'    => 'inherit',
    );
    $attach_id   = wp_insert_attachment( $attachment, $dest );
    $attach_data = wp_generate_attachment_metadata( $attach_id, $dest );
    wp_update_attachment_metadata( $attach_id, $attach_data );
    $media_ids[ $key ]  = $attach_id;
    $media_urls[ $key ] = wp_get_attachment_url( $attach_id );
}

// Set Custom Logo & Site Icon
if ( ! empty( $media_ids['logo'] ) ) {
    set_theme_mod( 'custom_logo', $media_ids['logo'] );
    update_option( 'site_icon', $media_ids['logo'] );
}

// 3. Create Real WPForms Lite Form
$wpform_content = array(
    'fields' => array(
        '1' => array(
            'id'          => '1',
            'type'        => 'text',
            'label'       => 'الاسم الكامل',
            'description' => '',
            'required'    => '1',
            'size'        => 'large',
            'placeholder' => 'مثال: أ. هبة محمود',
        ),
        '2' => array(
            'id'          => '2',
            'type'        => 'text',
            'label'       => 'رقم الهاتف',
            'description' => '',
            'required'    => '1',
            'size'        => 'large',
            'placeholder' => '010XXXXXXXX',
        ),
        '3' => array(
            'id'          => '3',
            'type'        => 'email',
            'label'       => 'البريد الإلكتروني',
            'description' => '',
            'required'    => '1',
            'size'        => 'large',
            'placeholder' => 'name@example.com',
        ),
        '4' => array(
            'id'          => '4',
            'type'        => 'select',
            'label'       => 'الفئة المطلوبة',
            'description' => '',
            'required'    => '1',
            'size'        => 'large',
            'choices'     => array(
                '1' => array( 'label' => 'كبار السن', 'value' => 'كبار السن', 'default' => '' ),
                '2' => array( 'label' => 'الأطفال', 'value' => 'الأطفال', 'default' => '' ),
                '3' => array( 'label' => 'مرضى القلب والضغط', 'value' => 'مرضى القلب والضغط', 'default' => '' ),
                '4' => array( 'label' => 'رياضي', 'value' => 'رياضي', 'default' => '' ),
            ),
        ),
        '5' => array(
            'id'          => '5',
            'type'        => 'textarea',
            'label'       => 'رسالتك أو تفاصيل المقاس المطلوب',
            'description' => '',
            'required'    => '',
            'size'        => 'medium',
            'placeholder' => 'اكتب استفسارك أو المقاس المطلوب وسيتواصل معك فريق طمّني فورًا...',
        ),
    ),
    'field_id' => 6,
    'settings' => array(
        'form_title'             => 'نموذج الحجز والتواصل – طمّني',
        'form_desc'              => 'احجز تيشيرت طمّني الذكي الآن أو تواصل معنا لأي استفسار طبي أو تقني.',
        'submit_text'            => 'إرسال الطلب',
        'submit_text_processing' => 'جاري الإرسال...',
        'antispam'               => '1',
        'notification_enable'    => '1',
        'notifications'          => array(
            '1' => array(
                'email'          => 'support@tameni.me',
                'subject'        => 'طلب حجز جديد من موقع طمّني – Tamenny',
                'sender_name'    => 'طمّني – Tamenny',
                'sender_address' => 'support@tameni.me',
                'message'        => '{all_fields}',
            ),
        ),
        'confirmations'          => array(
            '1' => array(
                'type'    => 'message',
                'message' => '<p>شكرًا لتواصلك مع طمّني! تم استلام طلبك بنجاح وسيتواصل معك فريقنا خلال ساعات.</p>',
            ),
        ),
    ),
);

$wpform_id = wp_insert_post( array(
    'post_title'   => 'نموذج الحجز والتواصل – طمّني',
    'post_content' => wp_slash( wp_json_encode( $wpform_content, JSON_UNESCAPED_UNICODE ) ),
    'post_status'  => 'publish',
    'post_type'    => 'wpforms',
) );

$wpform_content['id'] = (string) $wpform_id;
wp_update_post( array(
    'ID'           => $wpform_id,
    'post_content' => wp_slash( wp_json_encode( $wpform_content, JSON_UNESCAPED_UNICODE ) ),
) );

function tamenny_create_page( $title, $slug, $content ) {
    $page_id = wp_insert_post( array(
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_author'  => 1,
    ) );
    update_post_meta( $page_id, 'site-sidebar-layout', 'no-sidebar' );
    update_post_meta( $page_id, 'site-content-layout', 'page-builder' );
    update_post_meta( $page_id, 'ast-site-content-layout', 'full-width-container' );
    update_post_meta( $page_id, 'site-post-title', 'disabled' );
    update_post_meta( $page_id, 'ast-featured-img', 'disabled' );
    return $page_id;
}

$contact_url = home_url( '/contact-us/' );
$tech_url    = home_url( '/tech-features/' );
$app_url     = home_url( '/smart-app/' );

// 4. Create the 7 Real WordPress Pages

$home_html = '
<section class="tm-hero">
  <div class="tm-container tm-hero-grid">
    <div>
      <span class="tm-badge">الجيل الجديد من الملابس الطبية الذكية في مصر</span>
      <h1>طمّني – <span>صحتك في كل خطوة</span></h1>
      <p class="tm-lead">تيشيرت ذكي مزوّد بشريحة إلكترونية مدمجة تتابع نبض القلب ودرجة الحرارة ونسبة الأكسجين وتحدد الموقع GPS مع تنبيهات فورية لعائلتك أينما كنت.</p>
      <div class="tm-btn-row">
        <a href="' . esc_url( $contact_url ) . '" class="tm-btn-primary">احجز تيشيرتك الآن</a>
        <a href="' . esc_url( $tech_url ) . '" class="tm-btn-secondary">تعرّف على التقنية</a>
      </div>
    </div>
    <div class="tm-hero-img-wrap">
      <img src="' . esc_url( $media_urls['hero_tshirt'] ) . '" alt="تيشيرت طمّني الذكي" />
    </div>
  </div>
</section>

<section class="tm-vitals-strip">
  <div class="tm-container tm-vitals-grid">
    <div class="tm-vital-item">
      <div class="tm-vital-val">72 bpm</div>
      <div class="tm-vital-label">نبض القلب المستمر</div>
    </div>
    <div class="tm-vital-item">
      <div class="tm-vital-val">36.6°C</div>
      <div class="tm-vital-label">درجة حرارة الجسم</div>
    </div>
    <div class="tm-vital-item">
      <div class="tm-vital-val">98% SpO2</div>
      <div class="tm-vital-label">نسبة الأكسجين بالدم</div>
    </div>
    <div class="tm-vital-item">
      <div class="tm-vital-val">GPS</div>
      <div class="tm-vital-label">تتبع فوري للموقع</div>
    </div>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container">
    <div class="tm-heading">
      <h2>لماذا تثق العائلات في تيشيرت «طمّني»؟</h2>
      <p>نجمع بين الراحة اليومية لتيشيرت قطني ناعم ودقة التكنولوجيا الطبية الذكية لنمنحك أنت وأسرتك راحة بال حقيقية طوال اليوم.</p>
    </div>
    <div class="tm-grid-3">
      <div class="tm-card">
        <div class="tm-card-icon">♥</div>
        <h3>صحة</h3>
        <p>متابعة لحظية ومستمرة لمعدل ضربات القلب ودرجة الحرارة ونسبة الأكسجين SpO2 ومستوى النشاط اليومي دون أي أجهزة ثقيلة.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">🛡</div>
        <h3>أمان</h3>
        <p>نظام إنذار ذكي يكتشف أي ارتفاع مفاجئ في النبض أو الحرارة ويرسل موقعك الجغرافي عبر GPS فورًا في حالات الطوارئ.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">✓</div>
        <h3>اطمئنان</h3>
        <p>ربط فوري عبر كود QR بتطبيق طمّني لمتابعة الحالة الصحية ومشاركة التنبيهات مع حتى 4 أفراد من العائلة أو الطبيب المتابع.</p>
      </div>
    </div>
  </div>
</section>

<section class="tm-section tm-section-mint">
  <div class="tm-container tm-grid-2">
    <div class="tm-img-card">
      <img src="' . esc_url( $media_urls['mother_child'] ) . '" alt="راحة بالك تبدأ من طمّني" />
    </div>
    <div>
      <span class="tm-badge">رعاية ذكية لكل أفراد الأسرة</span>
      <h2 style="font-size:2rem;font-weight:800;margin:0 0 14px;color:#0F292B;">راحة بالك.. تبدأ من طمّني</h2>
      <p style="font-size:1.08rem;line-height:1.85;color:#3E585A;margin:0 0 22px;">سواء كنت تتابع طفلك في المدرسة أو والديك في المنزل، يمنحك تيشيرت طمّني وتطبيقه الذكي صورة واضحة ولحظية عن حالتهم الصحية بضغطة زر واحدة.</p>
      <a href="' . esc_url( $app_url ) . '" class="tm-btn-primary">استكشف التطبيق الذكي</a>
    </div>
  </div>
</section>';

$home_id = tamenny_create_page( 'الرئيسية', 'home', $home_html );

$about_html = '
<section class="tm-hero" style="padding:48px 24px;">
  <div class="tm-container tm-grid-2">
    <div>
      <span class="tm-badge">قصة طمّني – Tamenny</span>
      <h1 style="font-size:2.35rem;">لأن صحتك تهمنا.. <span>صممنا لك الأمان</span></h1>
      <p class="tm-lead">لأن صحتك تهمنا.. صممنا لك تيشيرت ذكي يراقب نبضات قلبك ودرجة حرارتك وينبه عائلتك عند أي طارئ، ليحوّل القلق اليومي على أحبائك إلى طمأنينة حقيقية في كل خطوة.</p>
    </div>
    <div class="tm-img-card">
      <img src="' . esc_url( $media_urls['mother_child'] ) . '" alt="عن طمّني" />
    </div>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container tm-grid-3">
    <div class="tm-card">
      <div class="tm-card-icon">◎</div>
      <h3>رؤيتنا</h3>
      <p>أن نصبح العلامة الرائدة في الملابس الصحية الذكية في مصر والوطن العربي، عبر دمج التكنولوجيا الوقائية في تفاصيل الحياة اليومية بسلاسة وأناقة.</p>
    </div>
    <div class="tm-card">
      <div class="tm-card-icon">★</div>
      <h3>رسالتنا</h3>
      <p>تمكين الأسر في القاهرة والشيخ زايد ومختلف المحافظات من متابعة صحة كبار السن والأطفال ومرضى القلب بسهولة تامة وبسعر مناسب وجودة موثوقة.</p>
    </div>
    <div class="tm-card">
      <div class="tm-card-icon">♦</div>
      <h3>قيمنا</h3>
      <p>الدقة الطبية في القياس، الخصوصية الكاملة لبياناتك، الراحة المطلقة في الارتداء اليومي، وسرعة الاستجابة وقت الطوارئ.</p>
    </div>
  </div>
</section>';

$about_id = tamenny_create_page( 'عن طمّني', 'about-tamenny', $about_html );

$tech_html = '
<section class="tm-hero" style="padding:44px 24px;">
  <div class="tm-container tm-grid-2">
    <div>
      <span class="tm-badge">التقنية والمميزات الأساسية</span>
      <h1 style="font-size:2.4rem;">من الداخل.. <span>ذكاء يحميك</span></h1>
      <p class="tm-lead">يجمع تيشيرت «طمّني» بين خامة قطنية مريحة للاستخدام اليومي وشريحة إلكترونية ذكية فائقة الدقة مدمجة بعناية عند موضع القلب، لمتابعة مؤشراتك الحيوية لحظة بلحظة.</p>
      <div class="tm-alert-card">
        <h3>تنبيه فوري وقت الطوارئ</h3>
        <p style="margin:0;color:#7F1D1D;">عند رصد ارتفاع غير طبيعي في درجة الحرارة (مثل 38.2°C) أو تسارع مفاجئ في نبض القلب (مثل 112 bpm)، يُرسل النظام إشعارًا عاجلًا تلقائيًا لأفراد العائلة والطبيب المتابع مع الموقع الجغرافي الدقيق.</p>
      </div>
    </div>
    <div class="tm-img-card" style="max-width:440px;margin:0 auto;">
      <img src="' . esc_url( $media_urls['product_infographic'] ) . '" alt="تقنية ومميزات تيشيرت طمّني" />
    </div>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container">
    <div class="tm-heading">
      <h2>المميزات السبع لتيشيرت «طمّني» الذكي</h2>
      <p>كل تفصيلة في الشريحة والتطبيق صُمّمت لتمنحك قياسًا دقيقًا وحماية متواصلة دون أي تعقيد.</p>
    </div>
    <div class="tm-grid-3">
      <div class="tm-card">
        <div class="tm-card-icon">1</div>
        <h3>شريحة ذكية صغيرة مدمجة عند القلب</h3>
        <p>شريحة خفيفة الوزن مدمجة في جيب داخلي مخصص عند موضع القلب، مريحة وآمنة تمامًا للاستخدام اليومي وقابلة للفك قبل الغسيل.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">2</div>
        <h3>حساس نبض القلب المستمر</h3>
        <p>مراقبة لحظية ومستمرة لمعدل ضربات القلب (bpm) طوال اليوم لاكتشاف أي اضطراب أو تسارع غير طبيعي مبكرًا.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">3</div>
        <h3>حساس قياس درجة حرارة الجسم</h3>
        <p>قياس دقيق ومستمر لدرجة حرارة الجسم (°C) مع تنبيه فوري عند حدوث ارتفاع مفاجئ لدى الأطفال أو كبار السن.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">4</div>
        <h3>قياس نسبة الأكسجين SpO2 والنشاط</h3>
        <p>متابعة نسبة تشبع الأكسجين في الدم ومستوى النشاط والحركة اليومي لضمان كفاءة التنفس واللياقة البدنية.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">5</div>
        <h3>تحديد الموقع الجغرافي GPS</h3>
        <p>تتبع دقيق للموقع الجغرافي لحظة بلحظة وقت الطوارئ لتسهيل الوصول السريع إلى مرتدي التيشيرت في أي مكان.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">6</div>
        <h3>تنبيهات فورية للعائلة والطبيب</h3>
        <p>إرسال إشعارات فورية لما يصل إلى 4 أفراد مسموح لهم من العائلة بالإضافة إلى إمكانية مشاركة التقارير مع الطبيب المتابع.</p>
      </div>
    </div>
    <div style="margin-top:24px;">
      <div class="tm-card" style="background:#E6F4F1;border-color:#1D6F73;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
        <div style="max-width:780px;">
          <h3 style="color:#1D6F73;margin-bottom:8px;">7. ربط فوري وسهل عبر كود QR فريد لكل تيشيرت</h3>
          <p>بمجرد مسح كود QR الخاص بالتيشيرت من داخل تطبيق طمّني، يتم تفعيل الشريحة وربطها بحسابك وحسابات أفراد عائلتك في أقل من 30 ثانية.</p>
        </div>
        <a href="' . esc_url( $contact_url ) . '" class="tm-btn-primary">احجز تيشيرتك الآن</a>
      </div>
    </div>
  </div>
</section>';

$tech_id = tamenny_create_page( 'التقنية والمميزات', 'tech-features', $tech_html );

$app_html = '
<section class="tm-hero" style="padding:44px 24px;">
  <div class="tm-container tm-grid-2">
    <div>
      <span class="tm-badge">تطبيق طمّني – متاح لنظامي iOS و Android</span>
      <h1 style="font-size:2.35rem;">التطبيق الذكي.. <span>متابعة عائلتك بين يديك</span></h1>
      <p class="tm-lead">واجهة عربية بسيطة ومريحة صُمّمت لتناسب جميع الأعمار، تعرض المؤشرات الحيوية والتنبيهات الفورية وخريطة الموقع في شاشة واحدة واضحة.</p>
      <div class="tm-grid-2" style="gap:14px;margin-top:20px;">
        <div class="tm-card" style="padding:18px;">
          <h3 style="font-size:1.05rem;color:#1D6F73;">1. لوحة المؤشرات الحية</h3>
          <p style="font-size:0.92rem;">عرض مباشر لنبض القلب (72 bpm) ودرجة الحرارة (36.6°C) ومستوى النشاط وحالة الأمان.</p>
        </div>
        <div class="tm-card" style="padding:18px;">
          <h3 style="font-size:1.05rem;color:#DC2626;">2. شاشة التنبيهات الفورية</h3>
          <p style="font-size:0.92rem;">إشعارات عاجلة عند ارتفاع الحرارة أو تسارع النبض مع إرسال تلقائي للعائلة.</p>
        </div>
        <div class="tm-card" style="padding:18px;">
          <h3 style="font-size:1.05rem;color:#1D6F73;">3. إدارة أفراد العائلة</h3>
          <p style="font-size:0.92rem;">إضافة حتى 4 أشخاص مسموح لهم بمتابعة الحالة الصحية وتلقي تنبيهات الطوارئ.</p>
        </div>
        <div class="tm-card" style="padding:18px;">
          <h3 style="font-size:1.05rem;color:#1D6F73;">4. خريطة GPS وكود QR</h3>
          <p style="font-size:0.92rem;">مشاركة الموقع الحالي على الخريطة وربط التيشيرت بمسح كود QR خلال ثوانٍ.</p>
        </div>
      </div>
    </div>
    <div class="tm-img-card" style="max-width:420px;margin:0 auto;">
      <img src="' . esc_url( $media_urls['hand_app'] ) . '" alt="تطبيق طمّني على الهاتف" />
    </div>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container">
    <div class="tm-heading">
      <h2>جولة داخل شاشات تطبيق «طمّني»</h2>
      <p>تصميم عصري باللغة العربية يغطي رحلة المستخدم بالكامل من التسجيل وربط كود الـ QR حتى لوحة المؤشرات والتنبيهات الفورية والدعم والطوارئ.</p>
    </div>
    <div class="tm-img-card" style="padding:16px;background:#F8FCFB;">
      <img src="' . esc_url( $media_urls['app_screens'] ) . '" alt="جميع شاشات تطبيق طمّني الذكي" />
    </div>
  </div>
</section>';

$app_id = tamenny_create_page( 'التطبيق الذكي', 'smart-app', $app_html );

$who_html = '
<section class="tm-hero" style="padding:44px 24px;">
  <div class="tm-container tm-grid-2">
    <div>
      <span class="tm-badge">معك في كل مرحلة من العمر</span>
      <h1 style="font-size:2.35rem;">لمن صُمّم <span>تيشيرت طمّني؟</span></h1>
      <p class="tm-lead">صُمّم تيشيرت طمّني ليلائم مختلف الفئات العمرية من 15 إلى 65 عامًا بالإضافة إلى الأطفال، ليمنح كل فرد الحماية الصحية التي يحتاجها دون أي قيود على حركته اليومية.</p>
    </div>
    <div class="tm-img-card" style="max-width:420px;margin:0 auto;">
      <img src="' . esc_url( $media_urls['senior_man'] ) . '" alt="طمّني لكبار السن والأطفال ومرضى القلب" />
    </div>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container">
    <div class="tm-grid-4">
      <div class="tm-card">
        <div class="tm-card-icon">👴</div>
        <h3>كبار السن</h3>
        <p>متابعة مستمرة للنبض والحرارة وتحديد الموقع GPS ليتمتعوا بحريتهم اليومية مع اطمئنان كامل لأبنائهم.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">🧒</div>
        <h3>الأطفال</h3>
        <p>حماية ذكية في المدرسة والنادي مع رصد فوري لأي ارتفاع في الحرارة وتتبع آمن للموقع.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">♥</div>
        <h3>مرضى القلب والضغط</h3>
        <p>مراقبة دقيقة لمعدل ضربات القلب والأكسجين وإرسال تنبيهات فورية للعائلة والطبيب عند أي طارئ.</p>
      </div>
      <div class="tm-card">
        <div class="tm-card-icon">🏃</div>
        <h3>الرياضيون</h3>
        <p>قياس الأداء ومعدل النبض ومستوى النشاط أثناء التمرين والجري دون الحاجة لأحزمة صدر مزعجة.</p>
      </div>
    </div>

    <div style="margin-top:44px;" class="tm-price-box">
      <div>
        <span class="tm-badge" style="background:rgba(111,174,74,0.28);color:#FFFFFF;border-color:rgba(255,255,255,0.3);">عرض الإطلاق الحصري</span>
        <h3>باقة الإطلاق المتكاملة – طمّني</h3>
        <p style="color:#D8EFEA;margin:0 0 18px;line-height:1.8;">كل ما تحتاجه لبدء المتابعة الصحية الذكية لك ولعائلتك في باقة واحدة شفافة:</p>
        <ul>
          <li>✓ تيشيرت طمّني الذكي (قطن فاخر)</li>
          <li>✓ الشريحة الطبية الذكية المدمجة</li>
          <li>✓ اشتراك تطبيق طمّني (حتى 4 أفراد)</li>
          <li>✓ ضمان شامل لمدة عام كامل</li>
        </ul>
      </div>
      <div style="text-align:center;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:18px;padding:26px;">
        <div style="font-size:0.95rem;color:#C8E9E4;">سعر باقة الإطلاق</div>
        <div style="font-size:2.4rem;font-weight:800;margin:6px 0;">1,450 ج.م</div>
        <div style="font-size:0.9rem;color:#A7E2A5;margin-bottom:18px;">شحن مجاني للقاهرة والشيخ زايد</div>
        <a href="' . esc_url( $contact_url ) . '" class="tm-btn-primary" style="background:#6FAE4A;width:100%;text-align:center;">احجز باقتك الآن</a>
      </div>
    </div>
  </div>
</section>';

$who_id = tamenny_create_page( 'لمن صُمّم طمّني؟', 'who-is-it-for', $who_html );

$blog_id = wp_insert_post( array(
    'post_title'   => 'المدونة',
    'post_name'    => 'blog',
    'post_content' => '',
    'post_status'  => 'publish',
    'post_type'    => 'page',
    'post_author'  => 1,
) );

$contact_html = '
<section class="tm-hero" style="padding:40px 24px;">
  <div class="tm-container" style="text-align:center;max-width:780px;">
    <span class="tm-badge">الحجز والدعم الفني</span>
    <h1 style="font-size:2.3rem;">اطلب الآن <span>وتواصل معنا</span></h1>
    <p class="tm-lead" style="margin-bottom:0;">املأ نموذج الحجز التالي وسيقوم فريق «طمّني» بالتواصل معك لتأكيد المقاس وتفاصيل التوصيل في القاهرة والشيخ زايد وجميع المحافظات.</p>
  </div>
</section>

<section class="tm-section">
  <div class="tm-container tm-grid-2" style="align-items:start;">
    <div class="tm-card">
      <h2 style="font-size:1.5rem;font-weight:800;color:#1D6F73;margin:0 0 18px;">نموذج الحجز والاستفسار</h2>
      [wpforms id="' . intval( $wpform_id ) . '"]
    </div>
    <div style="display:flex;flex-direction:column;gap:20px;">
      <div class="tm-alert-card">
        <h3>خط الطوارئ الساخن: 16000</h3>
        <p style="margin:0;color:#7F1D1D;">متاح على مدار 24 ساعة للحالات العاجلة والدعم السريع لمستخدمي تيشيرت طمّني الذكي.</p>
      </div>
      <div class="tm-card">
        <h3 style="color:#1D6F73;margin-bottom:14px;">بيانات التواصل المباشر</h3>
        <p style="margin-bottom:10px;"><strong>الهاتف وواتساب:</strong> <span dir="ltr">01020310103</span></p>
        <p style="margin-bottom:10px;"><strong>البريد الإلكتروني:</strong> <span dir="ltr">support@tameni.me</span></p>
        <p style="margin-bottom:10px;"><strong>إنستغرام الرسمي:</strong> <a href="https://www.instagram.com/tamenny.0" target="_blank" style="color:#1D6F73;font-weight:700;" dir="ltr">@tamenny.0</a></p>
        <p style="margin-bottom:10px;"><strong>نطاق الخدمة الأساسي:</strong> القاهرة والشيخ زايد (محافظة الجيزة) مع شحن لجميع المحافظات.</p>
        <p style="margin-bottom:0;"><strong>ساعات العمل:</strong> يوميًا من 9 صباحًا حتى 10 مساءً (وخط الطوارئ 16000 على مدار الساعة).</p>
      </div>
    </div>
  </div>
</section>';

$contact_id = tamenny_create_page( 'اطلب الآن وتواصل معنا', 'contact-us', $contact_html );

// Set Static Front Page & Posts Page
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'page_for_posts', $blog_id );

// 5. Create Required Blog Post
$cat_term = wp_insert_term( 'الصحة الذكية', 'category', array( 'slug' => 'smart-health' ) );
$cat_id   = is_wp_error( $cat_term ) ? get_cat_ID( 'الصحة الذكية' ) : $cat_term['term_id'];

$post_content = '
<p>في عالم سريع الإيقاع، يصبح الاطمئنان المستمر على صحة أحبائنا — سواء كانوا من كبار السن، أو الأطفال، أو مرضى القلب والضغط — أولوية قصوى لكل أسرة. ومع التطور المتسارع في مجال التكنولوجيا الطبية القابلة للارتداء، لم تعد المتابعة الصحية الوقائية تتطلب أجهزة معقدة أو أسلاكًا مزعجة.</p>

<h2>لماذا تُعد المتابعة الوقائية المستمرة ضرورة يومية؟</h2>
<p>كثير من الحالات الصحية الطارئة، مثل التسارع المفاجئ في ضربات القلب أو الارتفاع الحاد في درجة الحرارة أو انخفاض نسبة الأكسجين، تبدأ بمؤشرات مبكرة يمكن رصدها والتعامل معها بسرعة قبل تفاقمها. وهنا تظهر القيمة الحقيقية للمراقبة اللحظية التي تمنح الأسرة والطبيب وقتًا ذهبيًا للتدخل الصحيح.</p>

<h2>كيف يعمل تيشيرت «طمّني» الذكي بسلاسة دون أجهزة ضخمة؟</h2>
<p>يأتي تيشيرت <strong>«طمّني – Tamenny»</strong> بتصميم قطني مريح يناسب الارتداء اليومي، ومزوّد بشريحة إلكترونية ذكية صغيرة جدًا مدمجة بعناية في جيب داخلي عند موضع القلب. تقيس الشريحة بدقة عالية معدل نبض القلب، ودرجة حرارة الجسم، ونسبة الأكسجين في الدم (SpO2)، ومستوى النشاط، مع وحدة تحديد الموقع الجغرافي GPS.</p>

<h2>تنبيهات فورية حتى 4 أفراد من العائلة.. لراحة بال حقيقية</h2>
<p>بمجرد ربط التيشيرت بالتطبيق عبر كود الـ QR الفريد، يمكن لما يصل إلى 4 أفراد من العائلة متابعة المؤشرات الحيوية لحظة بلحظة. وعند رصد أي قراءة غير طبيعية، يرسل التطبيق تنبيهًا فوريًا يتضمن نوع التنبيه والموقع الجغرافي الدقيق، ليمنحك الثقة بأن من تحبهم في أمان دائم أينما كانوا.</p>

<p><strong>طمّني.. صحتك في كل خطوة.</strong></p>';

$blog_post_id = wp_insert_post( array(
    'post_title'    => 'كيف تحمي التكنولوجيا الذكية أحباءك؟ تعرّف على تيشيرت «طمّني» الذكي',
    'post_name'     => 'smart-tech-protect-loved-ones-tamenny',
    'post_content'  => $post_content,
    'post_status'   => 'publish',
    'post_type'     => 'post',
    'post_author'   => 1,
    'post_category' => array( $cat_id ),
) );
wp_set_post_tags( $blog_post_id, array( 'تيشيرت ذكي', 'متابعة صحية', 'كبار السن', 'أمان العائلة', 'طمّني' ) );
if ( ! empty( $media_ids['outdoor_tshirt'] ) ) {
    set_post_thumbnail( $blog_post_id, $media_ids['outdoor_tshirt'] );
}
wp_set_post_categories( $blog_post_id, array( $cat_id ), false );

// 6. Create Main Menu & Assign to Astra Primary Menu
foreach ( wp_get_nav_menus() as $m ) {
    wp_delete_nav_menu( $m->term_id );
}
$menu_id    = wp_create_nav_menu( 'القائمة الرئيسية – طمّني' );
$menu_pages = array( $home_id, $about_id, $tech_id, $app_id, $who_id, $blog_id, $contact_id );
foreach ( $menu_pages as $order => $pid ) {
    wp_update_nav_menu_item( $menu_id, 0, array(
        'menu-item-object-id' => $pid,
        'menu-item-object'    => 'page',
        'menu-item-type'      => 'post_type',
        'menu-item-status'    => 'publish',
        'menu-item-position'  => $order + 1,
    ) );
}
$locations = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

// 7. Configure Astra Theme Settings
$astra = get_option( 'astra-settings', array() );
if ( ! is_array( $astra ) ) {
    $astra = array();
}

$astra['theme-color']              = '#1D6F73';
$astra['link-color']               = '#1D6F73';
$astra['link-h-color']             = '#6FAE4A';
$astra['text-color']               = '#0F292B';
$astra['heading-base-color']       = '#0F292B';
$astra['body-font-family']         = "'Tajawal', sans-serif";
$astra['body-font-weight']         = '500';
$astra['headings-font-family']     = "'Tajawal', sans-serif";
$astra['headings-font-weight']     = '800';
$astra['global-color-palette']     = array(
    'palette' => array(
        '#1D6F73', '#6FAE4A', '#0F292B', '#4A6567',
        '#E6F4F1', '#FFFFFF', '#F4FBF9', '#0A1D1F', '#D4E7E4',
    ),
);

$astra['display-site-title-responsive']    = array( 'desktop' => true, 'tablet' => true, 'mobile' => true );
$astra['display-site-tagline-responsive']  = array( 'desktop' => false, 'tablet' => false, 'mobile' => false );
$astra['logo-title-inline']                = true;
$astra['ast-header-responsive-logo-width'] = array( 'desktop' => 54, 'tablet' => 48, 'mobile' => 42 );

$astra['header-desktop-items'] = array(
    'popup'   => array( 'popup_content' => array( 'mobile-menu' ) ),
    'above'   => array( 'above_left' => array(), 'above_left_center' => array(), 'above_center' => array(), 'above_right_center' => array(), 'above_right' => array() ),
    'primary' => array(
        'primary_left'         => array( 'logo' ),
        'primary_left_center'  => array(),
        'primary_center'       => array( 'menu-1' ),
        'primary_right_center' => array(),
        'primary_right'        => array( 'button-1' ),
    ),
    'below'   => array( 'below_left' => array(), 'below_left_center' => array(), 'below_center' => array(), 'below_right_center' => array(), 'below_right' => array() ),
);

$astra['header-button1-text']        = 'احجز تيشيرتك الآن';
$astra['header-button1-link-option'] = array(
    'url'      => $contact_url,
    'new_tab'  => false,
    'link_rel' => '',
);
$astra['header-button1-back-color']    = array( 'desktop' => '#1D6F73', 'tablet' => '#1D6F73', 'mobile' => '#1D6F73' );
$astra['header-button1-back-h-color']  = array( 'desktop' => '#145356', 'tablet' => '#145356', 'mobile' => '#145356' );
$astra['header-button1-text-color']    = array( 'desktop' => '#FFFFFF', 'tablet' => '#FFFFFF', 'mobile' => '#FFFFFF' );
$astra['header-button1-text-h-color']  = array( 'desktop' => '#FFFFFF', 'tablet' => '#FFFFFF', 'mobile' => '#FFFFFF' );

$astra['footer-desktop-items'] = array(
    'above'   => array( 'above_1' => array(), 'above_2' => array(), 'above_3' => array(), 'above_4' => array(), 'above_5' => array() ),
    'primary' => array(
        'primary_1' => array( 'widget-1' ),
        'primary_2' => array( 'widget-2' ),
        'primary_3' => array( 'widget-3' ),
        'primary_4' => array(),
        'primary_5' => array(),
    ),
    'below'   => array(
        'below_1' => array( 'copyright' ),
        'below_2' => array(),
        'below_3' => array(),
        'below_4' => array(),
        'below_5' => array(),
    ),
);
$astra['hb-footer-primary-column'] = '3';
$astra['hb-footer-below-column']   = '1';
$astra['footer-copyright-editor']  = '© 2026 طمّني – Tamenny. جميع الحقوق محفوظة.';
$astra['footer-copyright-color']   = '#C8E6E2';
$astra['footer-primary-bg-obj-responsive'] = array(
    'desktop' => array( 'background-color' => '#0F292B', 'background-type' => 'color' ),
    'tablet'  => array( 'background-color' => '#0F292B', 'background-type' => 'color' ),
    'mobile'  => array( 'background-color' => '#0F292B', 'background-type' => 'color' ),
);
$astra['footer-below-bg-obj-responsive'] = array(
    'desktop' => array( 'background-color' => '#0A1D1F', 'background-type' => 'color' ),
    'tablet'  => array( 'background-color' => '#0A1D1F', 'background-type' => 'color' ),
    'mobile'  => array( 'background-color' => '#0A1D1F', 'background-type' => 'color' ),
);

$astra['blog-single-post-structure'] = array( 'single-image', 'single-title-meta' );
$astra['blog-single-meta']           = array( 'category', 'author', 'date', 'tag' );

update_option( 'astra-settings', $astra );

// 8. Populate Footer Widgets
$widget_html = array(
    2 => array(
        'title'   => '',
        'content' => '<div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;"><img src="' . esc_url( $media_urls['logo'] ) . '" alt="شعار طمّني" style="width:52px;height:52px;border-radius:50%;" /><strong style="font-size:1.3rem;color:#FFFFFF;">طمّني – Tamenny</strong></div><p style="color:#CFE8E4;line-height:1.85;margin:0;">تيشيرت ذكي يراقب مؤشراتك الحيوية لحظة بلحظة ويطمئن عائلتك عليك أينما كنت.</p>',
    ),
    3 => array(
        'title'   => 'روابط سريعة',
        'content' => '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">الرئيسية</a></li><li><a href="' . esc_url( home_url( '/about-tamenny/' ) ) . '">عن طمّني</a></li><li><a href="' . esc_url( $tech_url ) . '">التقنية والمميزات</a></li><li><a href="' . esc_url( $app_url ) . '">التطبيق الذكي</a></li><li><a href="' . esc_url( home_url( '/who-is-it-for/' ) ) . '">لمن صُمّم طمّني؟</a></li><li><a href="' . esc_url( $contact_url ) . '">اطلب الآن وتواصل معنا</a></li></ul>',
    ),
    4 => array(
        'title'   => 'التواصل والطوارئ',
        'content' => '<ul><li>خط الطوارئ والدعم: <strong style="color:#6FAE4A;">16000</strong></li><li>الهاتف وواتساب: <span dir="ltr">01020310103</span></li><li>البريد الإلكتروني: <a href="mailto:support@tameni.me" dir="ltr">support@tameni.me</a></li><li>إنستغرام: <a href="https://www.instagram.com/tamenny.0" target="_blank" dir="ltr">@tamenny.0</a></li><li>القاهرة والشيخ زايد – الجيزة</li></ul>',
    ),
    '_multiwidget' => 1,
);
update_option( 'widget_custom_html', $widget_html );

$sidebars = get_option( 'sidebars_widgets', array() );
$sidebars['footer-widget-1'] = array( 'custom_html-2' );
$sidebars['footer-widget-2'] = array( 'custom_html-3' );
$sidebars['footer-widget-3'] = array( 'custom_html-4' );
update_option( 'sidebars_widgets', $sidebars );

// Flush Permalinks
flush_rewrite_rules( true );
