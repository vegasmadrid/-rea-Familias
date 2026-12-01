<?php
/**
 * Admin: Área Familias › Ajustes
 *
 * Variables: $s, $flash, $pages, $nextend, $ultima
 */

if (!defined('ABSPATH')) {
    exit;
}

$af_page_select = function ($name, $selected, $empty) use ($pages) {
    echo '<select name="' . esc_attr($name) . '" id="' . esc_attr($name) . '" class="regular-text">';
    echo '<option value="0">' . esc_html($empty) . '</option>';
    foreach ($pages as $p) {
        echo '<option value="' . esc_attr($p->ID) . '"' . selected((int) $selected, (int) $p->ID, false) . '>' . esc_html($p->post_title) . '</option>';
    }
    echo '</select>';
};
?>
<div class="wrap af-wrap">
    <h1 class="af-title"><span class="af-badge"><?php esc_html_e('Área Familias', 'area-familias'); ?></span> <?php esc_html_e('Ajustes', 'area-familias'); ?></h1>

    <?php if ($flash) : ?>
        <div class="notice notice-<?php echo esc_attr($flash['type']); ?> is-dismissible"><p><?php echo esc_html($flash['text']); ?></p></div>
    <?php endif; ?>

    <?php if (!$nextend) : ?>
        <div class="notice notice-warning"><p><?php esc_html_e('No está activo el plugin Nextend Social Login: el botón de acceso con Google lo necesita (igual que en el Área de Profesores).', 'area-familias'); ?></p></div>
    <?php endif; ?>


    <?php
    $af_l = function ($slug, $texto, $anchor = '') {
        return '<a href="' . esc_url(admin_url('admin.php?page=' . $slug) . ($anchor !== '' ? '#' . $anchor : '')) . '"><strong>' . esc_html($texto) . '</strong></a>';
    };
    $af_mapa = array(
        array(__('Página de acceso y de inicio, solo cuentas del colegio, restringir la web, mantenimiento, logotipo y textos del acceso', 'area-familias'), __('Aquí mismo, más abajo', 'area-familias')),
        array(__('Dirección y clave del Área de Profesores (sin ella no funcionan el panel, las reservas ni la matrícula)', 'area-familias'), $af_l('area-familias', __('Aquí mismo: Conexión con el Área de Profesores', 'area-familias'), 'af-conexion')),
        array(__('Lo que ve cada familia en su panel: saludo, opciones, aviso del teléfono, enlaces y contacto de la Ayuda', 'area-familias'), $af_l('area-familias-panel', __('Panel de familias', 'area-familias'))),
        array(__('Servicios que se pueden reservar: horarios, precios, plazos, preguntas y días sin clase', 'area-familias'), $af_l('area-familias-reservas', __('Reservas de servicios', 'area-familias'))),
        array(__('Matrícula online: plazo, página, curso escolar, cursos, textos e información legal', 'area-familias'), $af_l('area-familias-matricula', __('Nuevas familias', 'area-familias'))),
        array(__('Cómo se ven los espacios de aula de Google Chat', 'area-familias'), $af_l('area-familias-espacios', __('Espacios de aula', 'area-familias'))),
        array(__('Google, cuentas de las familias, solicitudes de matrícula, avisos por correo y datos de alumnos y familias', 'area-familias'), __('En el Área de Profesores (Área Profesores › Configuración)', 'area-familias')),
    );
    ?>
    <div class="af-card" id="af-mapa">
        <h2><span class="dashicons dashicons-location-alt"></span> <?php esc_html_e('¿Dónde se cambia cada cosa?', 'area-familias'); ?></h2>
        <table class="widefat striped">
            <thead><tr><th><?php esc_html_e('Qué quieres cambiar', 'area-familias'); ?></th><th style="width:36%"><?php esc_html_e('Dónde', 'area-familias'); ?></th></tr></thead>
            <tbody>
                <?php foreach ($af_mapa as $af_f) : ?>
                    <tr><td><?php echo esc_html($af_f[0]); ?></td><td><?php echo strpos($af_f[1], '<a ') === 0 ? $af_f[1] : esc_html($af_f[1]); // phpcs:ignore -- escaped above ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="af_save_ajustes">
        <?php wp_nonce_field('af_save_ajustes'); ?>

        <div class="af-card">
            <h2><span class="dashicons dashicons-admin-page"></span> <?php esc_html_e('Páginas', 'area-familias'); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="login_page_id"><?php esc_html_e('Página de login', 'area-familias'); ?></label></th>
                    <td>
                        <?php $af_page_select('login_page_id', $s['login_page_id'], __('— wp-login.php de WordPress —', 'area-familias')); ?>
                        <?php if ($s['login_page_id']) : ?> <a href="<?php echo esc_url(get_permalink($s['login_page_id'])); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ver', 'area-familias'); ?></a><?php endif; ?>
                        <p class="description"><?php esc_html_e('Su contenido se sustituye por la pantalla de acceso con el botón de Google. Siempre es pública.', 'area-familias'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="start_page_id"><?php esc_html_e('Página de inicio', 'area-familias'); ?></label></th>
                    <td>
                        <?php $af_page_select('start_page_id', $s['start_page_id'], __('— Portada de la web —', 'area-familias')); ?>
                        <p class="description"><?php esc_html_e('A dónde van las familias después de iniciar sesión. También es la portada de la web (lo que se ve al abrir la dirección del dominio), en lugar de la elegida en Ajustes › Lectura. En modo mantenimiento, las familias ven como portada la página de mantenimiento.', 'area-familias'); ?></p>
                        <label><input type="checkbox" name="respect_redirect_to" value="1" <?php checked($s['respect_redirect_to'], 'yes'); ?>> <?php esc_html_e('Si intentaban abrir una página concreta, volver a esa página', 'area-familias'); ?></label>
                    </td>
                </tr>
            </table>
        </div>

        <div class="af-card <?php echo $s['mantenimiento'] === 'yes' ? 'af-card-warn' : ''; ?>">
            <h2><span class="dashicons dashicons-hammer"></span> <?php esc_html_e('Modo mantenimiento', 'area-familias'); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e('Activar', 'area-familias'); ?></th>
                    <td>
                        <label><input type="checkbox" name="mantenimiento" value="1" <?php checked($s['mantenimiento'], 'yes'); ?>> <strong><?php esc_html_e('Sitio en mantenimiento', 'area-familias'); ?></strong></label>
                        <p class="description"><?php esc_html_e('Mientras está activo, las familias empiezan en la página de abajo (por ejemplo, la página de inicio antigua) y no ven el panel nuevo. El plugin no inserta nada en esa página. Los editores y administradores siguen viendo la página de inicio nueva para probar los cambios.', 'area-familias'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="mantenimiento_page_id"><?php esc_html_e('Página de inicio durante el mantenimiento', 'area-familias'); ?></label></th>
                    <td>
                        <?php $af_page_select('mantenimiento_page_id', $s['mantenimiento_page_id'], __('— Elige una página —', 'area-familias')); ?>
                        <?php if ($s['mantenimiento_page_id']) : ?> <a href="<?php echo esc_url(get_permalink($s['mantenimiento_page_id'])); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ver', 'area-familias'); ?></a><?php endif; ?>
                        <p class="description"><?php esc_html_e('Tiene que ser distinta de la página de inicio y de la de login. El acceso con la cuenta del colegio sigue funcionando igual.', 'area-familias'); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="af-card">
            <h2><span class="dashicons dashicons-lock"></span> <?php esc_html_e('Acceso', 'area-familias'); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="allowed_domain"><?php esc_html_e('Dominio permitido', 'area-familias'); ?></label></th>
                    <td>
                        @<input type="text" name="allowed_domain" id="allowed_domain" class="regular-text" value="<?php echo esc_attr($s['allowed_domain']); ?>">
                        <p class="description"><?php esc_html_e('Solo las cuentas de este dominio pueden registrarse y entrar. Los editores y administradores de la web pueden usar cualquier cuenta.', 'area-familias'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Restringir toda la web', 'area-familias'); ?></th>
                    <td>
                        <label><input type="checkbox" name="restrict_site" value="1" <?php checked($s['restrict_site'], 'yes'); ?>> <?php esc_html_e('Solo se puede ver la web con sesión iniciada (excepto la página de login y las páginas públicas)', 'area-familias'); ?></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Páginas públicas', 'area-familias'); ?></th>
                    <td>
                        <div class="af-checklist">
                            <?php foreach ($pages as $p) : ?>
                                <label><input type="checkbox" name="public_page_ids[]" value="<?php echo esc_attr($p->ID); ?>" <?php checked(in_array((int) $p->ID, array_map('intval', (array) $s['public_page_ids']), true)); ?>> <?php echo esc_html($p->post_title); ?></label>
                            <?php endforeach; ?>
                        </div>
                        <p class="description"><?php esc_html_e('Páginas que se pueden ver sin iniciar sesión.', 'area-familias'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Escritorio de WordPress', 'area-familias'); ?></th>
                    <td>
                        <label><input type="checkbox" name="hide_admin_bar" value="1" <?php checked($s['hide_admin_bar'], 'yes'); ?>> <?php esc_html_e('Ocultar la barra de WordPress a las familias', 'area-familias'); ?></label><br>
                        <label><input type="checkbox" name="block_wp_admin" value="1" <?php checked($s['block_wp_admin'], 'yes'); ?>> <?php esc_html_e('No dejar entrar a las familias en /wp-admin', 'area-familias'); ?></label>
                    </td>
                </tr>
            </table>
        </div>

        <div class="af-card">
            <h2><span class="dashicons dashicons-admin-appearance"></span> <?php esc_html_e('Pantalla de acceso e imagen', 'area-familias'); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="login_titulo"><?php esc_html_e('Título', 'area-familias'); ?></label></th>
                    <td><input type="text" name="login_titulo" id="login_titulo" class="regular-text" value="<?php echo esc_attr($s['login_titulo']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="login_texto"><?php esc_html_e('Texto', 'area-familias'); ?></label></th>
                    <td><input type="text" name="login_texto" id="login_texto" class="large-text" value="<?php echo esc_attr($s['login_texto']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="login_boton"><?php esc_html_e('Texto del botón', 'area-familias'); ?></label></th>
                    <td><input type="text" name="login_boton" id="login_boton" class="regular-text" value="<?php echo esc_attr($s['login_boton']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="logo_url"><?php esc_html_e('Logotipo', 'area-familias'); ?></label></th>
                    <td>
                        <input type="url" name="logo_url" id="logo_url" class="large-text" value="<?php echo esc_attr($s['logo_url']); ?>">
                        <?php if ($s['logo_url']) : ?><p><img src="<?php echo esc_url($s['logo_url']); ?>" alt="" class="af-preview"></p><?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="tribanda_url"><?php esc_html_e('Tribanda corporativa', 'area-familias'); ?></label></th>
                    <td>
                        <input type="url" name="tribanda_url" id="tribanda_url" class="large-text" value="<?php echo esc_attr($s['tribanda_url']); ?>">
                        <p class="description"><?php esc_html_e('Se muestra girada y a todo el ancho, como en la web del colegio.', 'area-familias'); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <p><button type="submit" class="button button-primary button-large"><?php esc_html_e('Guardar ajustes', 'area-familias'); ?></button></p>
    </form>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="af_save_conexion">
        <?php wp_nonce_field('af_save_conexion'); ?>
            <div class="af-card" id="af-conexion">
                <h2><span class="dashicons dashicons-randomize"></span> <?php esc_html_e('Conexión con el Área de Profesores', 'area-familias'); ?></h2>
                <p class="description" style="margin-top:0;"><?php esc_html_e('Une las dos webs: de ahí salen los hijos y datos de cada familia, los espacios de aula, las reservas y la matrícula online. En el Área de Profesores: Área Profesores › Conexiones › Conexión con el Área Familias. Copia de allí la dirección y la clave.', 'area-familias'); ?></p>
                <p>
                    <label for="profesores_url"><strong><?php esc_html_e('Dirección del Área de Profesores', 'area-familias'); ?></strong></label><br>
                    <input type="url" name="profesores_url" id="profesores_url" class="widefat" value="<?php echo esc_attr($s['profesores_url']); ?>" placeholder="https://profesores.casadelavirgen.es/">
                </p>
                <p>
                    <label for="api_key"><strong><?php esc_html_e('Clave de conexión', 'area-familias'); ?></strong></label><br>
                    <input type="password" name="api_key" id="api_key" class="widefat" value="" autocomplete="off" placeholder="<?php echo $s['api_key'] !== '' ? esc_attr__('(guardada; déjalo vacío para mantenerla)', 'area-familias') : ''; ?>">
                </p>
                <p>
                    <label for="cache_minutos"><strong><?php esc_html_e('Actualizar los datos cada', 'area-familias'); ?></strong></label>
                    <input type="number" name="cache_minutos" id="cache_minutos" min="5" max="1440" class="small-text" value="<?php echo esc_attr($s['cache_minutos']); ?>"> <?php esc_html_e('minutos', 'area-familias'); ?>
                </p>

                <h3><?php esc_html_e('Estado', 'area-familias'); ?></h3>
                <?php if (is_array($ultima)) : ?>
                    <p>
                        <span class="af-pill af-pill-ok"><?php esc_html_e('Datos recibidos', 'area-familias'); ?></span>
                        <?php printf(
                            esc_html__('%1$d espacios · curso %2$s · hace %3$s', 'area-familias'),
                            (int) AF_Espacios::contar($ultima),
                            esc_html(isset($ultima['curso_escolar']) ? $ultima['curso_escolar'] : '—'),
                            esc_html(human_time_diff((int) $ultima['recibido'], time()))
                        ); ?>
                    </p>
                <?php else : ?>
                    <p><span class="af-pill af-pill-warn"><?php esc_html_e('Sin datos todavía', 'area-familias'); ?></span></p>
                <?php endif; ?>
            </div>
        <p><button type="submit" class="button button-primary"><?php esc_html_e('Guardar y comprobar la conexión', 'area-familias'); ?></button>
            <a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=af_refresh_espacios'), 'af_refresh_espacios')); ?>"><?php esc_html_e('Actualizar ahora desde el Área de Profesores', 'area-familias'); ?></a></p>
    </form>

</div>
