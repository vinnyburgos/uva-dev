<?php
/*
Template Name: login integrator
*/

// Verifica se o usuário já está logado
if (is_user_logged_in()) {
    wp_redirect('/wp-content/themes/uva-theme/tools/eadpartner.php');
    exit;
}

// Realiza o login automático
$user_login = 'integrador'; // Substitua pelo nome de usuário desejado
$user = get_user_by('login', $user_login);

// if ($user) {
//     $user_id = $user->ID;
//     $user_password = 'pC5fXT2d!E4@0$h$fu$N*z!h'; // Substitua pela senha do usuário

//     $credentials = array(
//         'user_login'    => $user_login,
//         'user_password' => $user_password,
//         'remember'      => true,
//     );

//     $user = wp_signon($credentials, false);

//     if (is_wp_error($user)) {
//         echo $user->get_error_message();
//     } else {
//         wp_redirect('/wp-content/themes/uva-theme/tools/eadpartner.php');
//         exit;
//     }
// }

get_header();
?>
<section class="page-integrator">
  <div class="custom-login-form">
    <?php wp_login_form(); ?>
  </div>
</section>

<?php get_footer();?>
