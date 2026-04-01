<?php
/* Enqueue scripts and styles. */
function buleboo_theme_custom_scripts() {
	wp_enqueue_style('custom-styles', get_stylesheet_directory_uri() .'/boo/css/custom-styles.css', array(), '23.5');
	wp_enqueue_style('swiper-css', get_stylesheet_directory_uri() . '/boo/css/swiper-bundle.css');

	wp_enqueue_script('swiper-js', get_stylesheet_directory_uri() . '/boo/js/swiper-bundle.min.js', array('jquery'));
	wp_enqueue_script('forms-js', get_stylesheet_directory_uri() . '/boo/js/forms.js', array('jquery'), '1.0');
	wp_enqueue_script('footer-js', get_stylesheet_directory_uri() . '/boo/js/footer.js', array('jquery'), false, true);
	wp_enqueue_script('menu', get_stylesheet_directory_uri() . '/boo/js/menu.js', array('jquery'), '3.0', false);
	wp_enqueue_script('tabs-js', get_stylesheet_directory_uri() . '/boo/js/tabs.js', array('jquery'), '3.0', false);
	wp_enqueue_script('swipers-js', get_stylesheet_directory_uri() . '/boo/js/swipers.js', array('jquery'), '1.0', true);

    if(is_front_page()){
        wp_enqueue_script('ajax-resultados-home', get_stylesheet_directory_uri() . '/boo/ajax/ajax-resultados-home.js', array('jquery'), false, true);
        wp_localize_script('ajax-resultados-home', 'ajax_vars_resultados_home', array(
            'url' => admin_url( 'admin-ajax.php' ),
            'nonce__resultados__home' => wp_create_nonce('nonce-resultados-home'),
            'action' => 'resultados-predictivos-home'
        ));
    }

	wp_enqueue_script('ajax-resultados-campus', get_stylesheet_directory_uri() . '/boo/ajax/ajax-resultados-campus.js', array('jquery'), false, true);
    wp_localize_script('ajax-resultados-campus', 'ajax_vars_resultados_campus', array(
        'url' => admin_url( 'admin-ajax.php' ),
        'nonce__resultados__campus' => wp_create_nonce('nonce-resultados-campus'),
        'action' => 'resultados-predictivos-campus'
    ));

    if(is_search()){

        wp_enqueue_script('ajax-resultados-search', get_stylesheet_directory_uri() . '/boo/ajax/ajax-resultados-search.js', array('jquery'), false, true);
        wp_localize_script('ajax-resultados-search', 'ajax_vars_resultados_search', array(
            'url' => admin_url( 'admin-ajax.php' ),
            'nonce__resultados__search' => wp_create_nonce('nonce-resultados-search'),
            'action' => 'resultados-predictivos-search'
        ));

        wp_enqueue_script('ajax-filtros-js', get_stylesheet_directory_uri() . '/boo/ajax/ajax-filtros.js', array('jquery'), '2.0', true);
        wp_localize_script('ajax-filtros-js', 'ajax_vars_filtros', array(
            'url'    => admin_url( 'admin-ajax.php' ),
            'nonce__filtros'  => wp_create_nonce('nonce-filtros'),
            'action' => 'filtrar-cursos',
            'is_search' => true
        ) );
    }

    wp_enqueue_script('ajax-titulaciones-js', get_stylesheet_directory_uri() . '/boo/ajax/ajax-titulaciones.js', array('jquery'), false, true);
    wp_localize_script('ajax-titulaciones-js', 'ajax_vars_titulaciones', array(
        'url'    => admin_url('admin-ajax.php'),
        'nonce__titulaciones'  => wp_create_nonce('nonce-titulaciones'),
        'action' => 'cargar-titulaciones',
    ));

    wp_enqueue_script('ajax-modalidades-js', get_stylesheet_directory_uri() . '/boo/ajax/ajax-modalidades.js', array('jquery'), false, true);
    wp_localize_script('ajax-modalidades-js', 'ajax_vars_modalidades', array(
        'url'    => admin_url('admin-ajax.php'),
        'nonce__modalidades'  => wp_create_nonce('nonce-modalidades'),
        'action' => 'cargar-modalidades',
    ));

    wp_enqueue_script('ajax-campuses-js', get_stylesheet_directory_uri() . '/boo/ajax/ajax-campuses.js', array('jquery'), false, true);
    wp_localize_script('ajax-campuses-js', 'ajax_vars_campuses', array(
        'url'    => admin_url('admin-ajax.php'),
        'nonce__campuses'  => wp_create_nonce('nonce-campuses'),
        'action' => 'cargar-campuses',
    ));


    wp_enqueue_script('ajax-entradas-pastoral', get_stylesheet_directory_uri() . '/boo/ajax/ajax-entradas-pastoral.js', array('jquery'), false, true);
    wp_localize_script('ajax-entradas-pastoral', 'ajax_vars_entradas_pastoral', array(
        'url' => admin_url( 'admin-ajax.php' ),
        'action' => 'entradas-pastoral'
    ));
    
    
    if(is_single()){
        wp_enqueue_script('copy-link', get_stylesheet_directory_uri() . '/boo/js/copy-link.js', array('jquery'), false, '1.0');
    }

    //este el ultimo porque necesito que esten antes los js de los ajax, por si acaso
    wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/boo/js/custom.js', array('jquery'), '1.3', true);

}
add_action( 'wp_enqueue_scripts', 'buleboo_theme_custom_scripts' );

//Funcion para cambiar el logotipo en la página de login
add_action('login_enqueue_scripts', 'login_logo');
function login_logo()
{ ?>
    <style type="text/css">
        body.login {
            background-color: #000;
            position: relative;
        }

        body.login div#login h1 a {
            background-size: 179px 101px;
            background-position: center top;
            background-repeat: no-repeat;
            color: #999;
            width: 179px;
            height: 101px;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.3em;
            margin: 0px auto 25px;
            padding: 0px;
            text-decoration: none;
            text-indent: -9999px;
            outline: 0px none;
            overflow: hidden;
            display: none;
        }

        body.login #login {
            background-color: rgba(255, 255, 255, 1);
            width: 50%;
            float: right;
            height: 100%;
            padding: 0;
            position: relative;
        }

        body.login #loginform {
            background: none;
            padding: 250px 0 25px 25px;
            position: relative;
            max-width: 470px;
            box-shadow: none !important;
            border: none;
            -webkit-box-shadow: none;
        }

        body.login #loginform p {

            color: black;
            font-size: 18px;
            line-height: 22px;
            margin-bottom: 15px;
        }

        body.login #loginform p label {
            color: black !important;
        }

        body.login h1 {
            position: absolute;
            left: -500px;
            top: 50px;
        }

        body.login #login:before {
            content: "";
            background-color: #00405c;
            background-image: url('/wp-content/uploads/img-login-ceufp.jpg');
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: -100%;
            display: block;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        body.login label {
            color: black !important;
        }

        body.login .button.wp-hide-pw .dashicons {
            color: #019ace;
        }

        body.login #loginform input[type=checkbox]:checked:before {
            margin: -0.5rem 0 0 -0.5rem;
        }

        #loginform input[type=radio]:checked:before,
        #loginform input[type=checkbox]:checked:before {
            width: 30px;
            height: 30px;
            font: 400 32px/1 dashicons;
            color: black;
        }

        body.login #loginform p label {
            font-size: 36px;
            line-height: 36px;
            color: black;
            font-family: Lato, Arial, Tahoma, sans-serif;
        }

        body.login #loginform form .input,
        body.login #loginform input[type=text],
        body.login #loginform input[type=password] {
            border: 0;
            border-bottom: 3px solid black;
            background: none;
            box-shadow: none;
            -webkit-box-shadow: none;
            color: black;
            font-size: 18px;
            line-height: 32px;
        }

        body.login #loginform p.forgetmenot label {
            font-size: 18px;
            line-height: 22px;
            font-family: "Titillium Web", Arial, Tahoma, sans-serif;
        }

        body.login #loginform p.forgetmenot label #rememberme {
            width: 27px;
            height: 27px;
            background: #000;
        }

        body.login #loginform #wp-submit {
            border: 1px solid #019ace;
            border-radius: 30px;
            color: black;
            padding: 0px 25px 0px 25px;
            height: auto;
            background: url('/tecnologias/wp-content/uploads/2017/09/ico-flecha-blanca-submit.png') 90% center no-repeat;
            box-shadow: none;
            -webkit-box-shadow: none;
            text-shadow: none;
        }

        body.login #nav a,
        body.login #backtoblog a {
            color: black;
            font-size: 18px;
            font-family: "Titillium Web", Arial, Tahoma, sans-serif;
            font-weight: 300;
            text-decoration: underline;
        }

        body.login #backtoblog a:hover,
        body.login #nav a:hover {
            color: black;
        }

        .fbl-button {
            display: none;
        }

        @media all and (max-width:480px) {
            body.login #loginform {
                padding: 50px 25px 25px 25px;
            }

            body.login #login {
                width: 95%;
            }
        }
    </style>

<?php } 

// REQUIRES
require_once(get_stylesheet_directory() .'/crm/crm.php');
require_once(get_stylesheet_directory() .'/boo/functions-rewrite.php');
require_once(get_stylesheet_directory( ).'/boo/functions-booblocks.php');

// INCLUDES
include_once(get_stylesheet_directory() . '/boo/functions-wp.php');
include_once(get_stylesheet_directory() . '/boo/functions-search.php');
include_once(get_stylesheet_directory() . '/ceu/functions-ceu.php');
include_once(get_stylesheet_directory() . '/boo/functions-cpt.php');
include_once(get_stylesheet_directory() . '/boo/functions-ajax.php');
include_once(get_stylesheet_directory() . '/boo/functions-shortcodes.php');
include_once(get_stylesheet_directory() . '/boo/functions-cf7.php');
include_once(get_stylesheet_directory() . '/boo/functions-utms.php');
include_once(get_stylesheet_directory() . '/boo/functions-crm.php');
include_once(get_stylesheet_directory() . '/boo/functions-asignar-terminos.php');
include_once(get_stylesheet_directory() . '/boo/functions-extractos-customizados.php');