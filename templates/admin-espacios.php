<?php
/**
 * Admin: Área Familias › Espacios de aula
 *
 * Variables: $s, $flash, $ultima
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap af-wrap">
    <h1 class="af-title"><span class="af-badge"><?php esc_html_e('Área Familias', 'area-familias'); ?></span> <?php esc_html_e('Espacios de aula', 'area-familias'); ?></h1>
    <p class="af-lead"><?php esc_html_e('Espacios de Google Chat de cada aula, como opción "Espacios de aula" del panel de las familias. Los datos se leen del Área de Profesores, así que siempre están actualizados (cursos, tutores y promociones).', 'area-familias'); ?></p>

    <?php if ($flash) : ?>
        <div class="notice notice-<?php echo esc_attr($flash['type']); ?> is-dismissible"><p><?php echo esc_html($flash['text']); ?></p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="af_save_espacios">
        <?php wp_nonce_field('af_save_espacios'); ?>

        <div class="af-columns">
            <div class="af-card">
                <h2><span class="dashicons dashicons-admin-page"></span> <?php esc_html_e('Cómo se muestran', 'area-familias'); ?></h2>
                <p class="description" style="margin-top:0;"><?php esc_html_e('Los espacios de aula aparecen como una opción más del panel de la familia (su página de inicio).', 'area-familias'); ?></p>
                <p>
                    <label for="espacios_intro"><strong><?php esc_html_e('Texto de introducción', 'area-familias'); ?></strong></label><br>
                    <textarea name="espacios_intro" id="espacios_intro" class="widefat" rows="3"><?php echo esc_textarea($s['espacios_intro']); ?></textarea>
                    <span class="description"><?php esc_html_e('Puedes usar **texto** para la negrita.', 'area-familias'); ?></span>
                </p>
                <fieldset class="af-options">
                    <label><input type="checkbox" name="espacios_tutor" value="1" id="af-tutor" <?php checked($s['espacios_tutor'], 'yes'); ?>> <?php esc_html_e('Mostrar el nombre del tutor/a de cada curso', 'area-familias'); ?></label>
                    <label class="af-sub"><input type="checkbox" name="espacios_foto" value="1" id="af-foto" <?php checked($s['espacios_foto'], 'yes'); ?>> <?php esc_html_e('…con su foto (o sus iniciales)', 'area-familias'); ?></label>
                    <label><input type="checkbox" name="espacios_anteriores" value="1" <?php checked($s['espacios_anteriores'], 'yes'); ?>> <?php esc_html_e('Mostrar las promociones anteriores al final', 'area-familias'); ?></label>
                    <label><input type="checkbox" name="espacios_otros" value="1" <?php checked($s['espacios_otros'], 'yes'); ?>> <?php esc_html_e('Mostrar otros espacios (AMPA, coro…)', 'area-familias'); ?></label>
                    <label><input type="checkbox" name="espacios_ayuda" value="1" <?php checked($s['espacios_ayuda'], 'yes'); ?>> <?php esc_html_e('Mostrar el recuadro "¿No puedes entrar en el espacio?"', 'area-familias'); ?></label>
                </fieldset>
            </div>

            <div class="af-card">
                <h2><span class="dashicons dashicons-randomize"></span> <?php esc_html_e('Datos del Área de Profesores', 'area-familias'); ?></h2>
                <p><?php printf(esc_html__('Los espacios se leen del Área de Profesores. La dirección y la clave de la conexión están en %s.', 'area-familias'), '<a href="' . esc_url(admin_url('admin.php?page=area-familias#af-conexion')) . '"><strong>' . esc_html__('Área Familias › Ajustes › Conexión con el Área de Profesores', 'area-familias') . '</strong></a>'); ?></p>
            </div>
        </div>

        <p><button type="submit" class="button button-primary button-large"><?php esc_html_e('Guardar', 'area-familias'); ?></button></p>
    </form>

    <p>
        <a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=af_refresh_espacios'), 'af_refresh_espacios')); ?>"><?php esc_html_e('Actualizar ahora desde el Área de Profesores', 'area-familias'); ?></a>
    </p>
</div>
<script>
(function () {
    var t = document.getElementById('af-tutor'), f = document.getElementById('af-foto');
    if (!t || !f) { return; }
    var sync = function () { f.disabled = !t.checked; f.closest('label').style.opacity = t.checked ? 1 : .5; };
    t.addEventListener('change', sync); sync();
})();
</script>
