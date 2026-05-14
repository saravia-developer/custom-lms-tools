<?php
/*
 * Plugin Name: Custom LMS Tools
 * Description: Plugin created to display current user.
 * Version: 1.0.0
 * Author: Luis Saravia.
 * Requires PHP: 8.0
 */

add_shortcode('usuario_actual', function () {
  $current_user = wp_get_current_user();

  if (!$current_user->exists()) {
    return '<p>Hola, invitado. Inicia sesión para ver tu perfil.</p>';
  }

  $name = $current_user->display_name;
  $role_name = format_rol_name($current_user->roles[0]);

  ob_start();
  ?>
      <div class="usuario-actual">
          <p><strong>Nombre:</strong> <?= esc_html($name) ?></p>
          <p><strong>Rol:</strong> <?= esc_html($role_name) ?></p>
      </div>

  <?php
  return ob_get_clean();
});

function format_rol_name($rol)
{
  $roles_map = [
    'administrator' => 'Administrador',
    'editor' => 'Editor',
    'author' => 'Autor',
    'contributor' => 'Colaborador',
    'subscriber' => 'Suscriptor'
  ];

  return $roles_map[$rol] ?? '';
}