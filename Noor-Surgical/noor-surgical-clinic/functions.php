<?php
/** Noor Surgical Clinic — theme functionality. */
if (!defined('ABSPATH')) { exit; }
define('NSC_THEME_VERSION', '1.0.0');

function nsc_setup() {
    load_theme_textdomain('noor-surgical-clinic', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>240,'width'=>240,'flex-height'=>true,'flex-width'=>true,'unlink-homepage-logo'=>true));
    register_nav_menus(array('primary'=>__('Primary navigation', 'noor-surgical-clinic'), 'footer'=>__('Footer navigation','noor-surgical-clinic')));
    add_image_size('nsc-card', 640, 420, true);
}
add_action('after_setup_theme','nsc_setup');

function nsc_assets() {
    wp_enqueue_style('nsc-style', get_stylesheet_uri(), array(), NSC_THEME_VERSION);
    wp_enqueue_script('nsc-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), NSC_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts','nsc_assets');

function nsc_detail($name) {
    $defaults = array(
       'phone'=>'03009685966', 'email'=>'noorsurgicalclinic@gmail.com',
       'address'=>'Near Boys Degree College, Multan Road, Lodhran',
       'facebook'=>'https://www.facebook.com/nsclodhran',
       'appointment'=>'', 'hero_title'=>'Trusted Surgical & Diagnostic Care in Lodhran',
       'hero_text'=>'Diagnostic services, pharmacy support, and care for surgical patients — with a focus on respect, clarity, and your wellbeing.',
       'hero_image'=>'', 'about_image'=>'',
       'hours'=>'Please call to confirm opening hours.'
    );
    return get_theme_mod('nsc_'.$name, $defaults[$name] ?? '');
}
function nsc_phone_link(){return 'tel:'.preg_replace('/[^+0-9]/','',nsc_detail('phone'));}
function nsc_asset($filename){return get_template_directory_uri().'/assets/images/'.$filename;}
function nsc_image($field,$fallback){$id=(int)nsc_detail($field);return $id ? wp_get_attachment_image_url($id,'full') : nsc_asset($fallback);}
function nsc_appointment_url(){ $v=nsc_detail('appointment');return $v ? esc_url($v) : esc_url(home_url('/contact-us/'));}

function nsc_customize($wp_customize) {
    $wp_customize->add_section('nsc_clinic', array('title'=>__('Clinic details & homepage','noor-surgical-clinic'),'priority'=>30));
    $fields=array(
      'phone'=>array('Phone number','text'),
      'email'=>array('Contact email','email'),
      'address'=>array('Street address','text'),
      'facebook'=>array('Facebook page URL','url'),
      'appointment'=>array('Appointment booking URL (optional)','url'),
      'hours'=>array('Opening hours notice','text'),
      'hero_title'=>array('Homepage hero headline','text'),
      'hero_text'=>array('Homepage hero description','textarea')
    );
    foreach($fields as $name=>$def) {
       $sanitize = $def[1]==='email' ? 'sanitize_email' : ($def[1]==='url' ? 'esc_url_raw' : ($def[1]==='textarea' ? 'sanitize_textarea_field':'sanitize_text_field'));
       $wp_customize->add_setting('nsc_'.$name,array('default'=>nsc_detail($name),'sanitize_callback'=>$sanitize));
       $wp_customize->add_control('nsc_'.$name,array('label'=>$def[0],'section'=>'nsc_clinic','type'=>$def[1]));
    }
    foreach(array('hero_image'=>'Hero photo','about_image'=>'About / clinic photo') as $name=>$label) {
      $wp_customize->add_setting('nsc_'.$name,array('default'=>0,'sanitize_callback'=>'absint'));
      $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,'nsc_'.$name,array('label'=>$label,'section'=>'nsc_clinic','mime_type'=>'image')));
    }
}
add_action('customize_register','nsc_customize');

function nsc_fallback_menu($args=array()) {
   $links=array('Home'=>'/','About'=>'/about/','Services'=>'/services/','Blog'=>'/blog/','Contact Us'=>'/contact-us/');
   $menu='<ul class="nav-list">';
   foreach($links as $label=>$path){$menu.='<li><a href="'.esc_url(home_url($path)).'">'.esc_html($label).'</a></li>';}
   echo $menu.'</ul>';
}
function nsc_services() {
  return array(
    array('slug'=>'laboratory','title'=>'Laboratory','image'=>'lab.webp','icon'=>'flask-conical','summary'=>'Laboratory testing to support clinical assessment and diagnosis.','description'=>'Ask our team about available investigations, sample collection, reports, preparation and costs.'),
    array('slug'=>'x-ray','title'=>'X-Ray','image'=>'xray.webp','icon'=>'scan','summary'=>'Medical imaging services to assist with clinical evaluation.','description'=>'Contact the clinic for examination availability, preparation, referrals and reporting information.'),
    array('slug'=>'ultrasound','title'=>'Ultrasound','image'=>'ultrasound.webp','icon'=>'activity','summary'=>'Ultrasound examination services for appropriate clinical needs.','description'=>'Please confirm appointment availability and any preparation instructions by phone.'),
    array('slug'=>'pharmacy','title'=>'Pharmacy','image'=>'pharmacy.webp','icon'=>'pill','summary'=>'Medicines and pharmacy support at the clinic.','description'=>'Ask the pharmacy team about specific medicines, prescriptions and operating hours.'),
    array('slug'=>'surgical-care','title'=>'Surgical Patient Care','image'=>'surgical.webp','icon'=>'heart-pulse','summary'=>'Care and support for patients requiring surgical assessment.','description'=>'Please contact the clinic to confirm available surgical services, clinical personnel and referrals.')
  );
}

/** Create only missing basic pages once, and do not overwrite existing WordPress pages or settings. */
function nsc_create_pages() {
    $pages=array('home'=>'Home','about'=>'About','services'=>'Services','blog'=>'Blog','contact-us'=>'Contact Us');
    foreach($pages as $slug=>$title){
        if(!get_page_by_path($slug)) {
          wp_insert_post(array('post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','post_type'=>'page','post_content'=>''));
        }
    }
    if(get_option('show_on_front')!=='page' && !get_option('page_on_front')) {
        $home=get_page_by_path('home');$blog=get_page_by_path('blog');
        if($home){update_option('show_on_front','page');update_option('page_on_front',$home->ID);}
        if($blog && !get_option('page_for_posts')){update_option('page_for_posts',$blog->ID);}
    }
}
add_action('after_switch_theme','nsc_create_pages');

function nsc_contact_submit() {
    $back=home_url('/contact-us/');
    if(!isset($_POST['nsc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nsc_nonce'])),'nsc_contact')){
      wp_safe_redirect(add_query_arg('form','invalid',$back));exit;
    }
    if(!empty($_POST['website'])){wp_safe_redirect(add_query_arg('form','sent',$back));exit;}
    $name=sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email=sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone=sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $message=sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    if(!$name || !is_email($email) || !$message || strlen($message)>4000){wp_safe_redirect(add_query_arg('form','invalid',$back));exit;}
    $to=sanitize_email(nsc_detail('email'));
    $subject='Clinic website enquiry';
    $body="Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}";
    $sent=wp_mail($to,$subject,$body,array('Reply-To: '.$email));
    wp_safe_redirect(add_query_arg('form',$sent?'sent':'error',$back));exit;
}
add_action('admin_post_nopriv_nsc_contact','nsc_contact_submit');
add_action('admin_post_nsc_contact','nsc_contact_submit');

function nsc_excerpt_length($length){return is_admin()?$length:22;}
add_filter('excerpt_length','nsc_excerpt_length',999);
