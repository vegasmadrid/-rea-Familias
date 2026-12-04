<?php
/**
 * Panel de la familia: pestaña «Ayuda» (cómo se usa cada opción, con capturas).
 *
 * Variables: $s (ajustes), $enlaces, $af_hijos
 */

if (!defined('ABSPATH')) {
    exit;
}

// Screenshot with its caption (assets/img/ayuda/). Skipped if the image is missing.
$afa_fig = function ($img, $cap, $estrecha = false) {
    if (!file_exists(AREA_FAMILIAS_DIR . 'assets/img/ayuda/' . $img . '.png')) {
        return;
    }
    $url = AREA_FAMILIAS_URL . 'assets/img/ayuda/' . $img . '.png?ver=' . AREA_FAMILIAS_VERSION;
    echo '<figure class="afa-fig' . ($estrecha ? ' is-estrecha' : '') . '"><a href="' . esc_url($url) . '" target="_blank" rel="noopener"><img src="' . esc_url($url) . '" alt="' . esc_attr($cap) . '" loading="lazy"></a><figcaption>' . esc_html($cap) . '</figcaption></figure>';
};
$afa_contacto = trim((string) $s['panel_ayuda_contacto']);
$afa_secciones = array(
    'entrar'    => __('Entrar en el Área de Familias', 'area-familias'),
    'hijos'     => __('Mis hijos', 'area-familias'),
    'datos'     => __('Mis datos', 'area-familias'),
    'autorizaciones' => __('Autorizaciones (imagen y AMPA)', 'area-familias'),
    'reservar'  => __('Reservar un servicio', 'area-familias'),
    'reservas'  => __('Ver o anular mis reservas', 'area-familias'),
    'espacios'  => __('Espacios de aula (Google Chat)', 'area-familias'),
    'enlaces'   => __('Enlaces de interés', 'area-familias'),
    'dudas'     => __('Preguntas frecuentes', 'area-familias'),
);
if (!$enlaces) {
    unset($afa_secciones['enlaces']);
}
$afa_n = array_flip(array_keys($afa_secciones));
$afa_h = function ($k) use ($afa_secciones, $afa_n) {
    echo '<h3><span>' . (int) ($afa_n[$k] + 1) . '</span> ' . esc_html($afa_secciones[$k]) . '</h3>';
};
?>
<div class="afp-card afa">
    <h2 class="afp-h2"><?php esc_html_e('Ayuda', 'area-familias'); ?></h2>
    <p class="afp-sub"><?php esc_html_e('Cómo se usa cada opción del Área de Familias, paso a paso. Pulsa una imagen para verla más grande.', 'area-familias'); ?></p>

    <nav class="afa-indice" aria-label="<?php esc_attr_e('Índice de la ayuda', 'area-familias'); ?>">
        <?php foreach ($afa_secciones as $k => $t) : ?>
            <a href="#ayuda-<?php echo esc_attr($k); ?>"><span><?php echo (int) ($afa_n[$k] + 1); ?></span> <?php echo esc_html($t); ?></a>
        <?php endforeach; ?>
    </nav>

    <section class="afa-sec" id="ayuda-entrar">
        <?php $afa_h('entrar'); ?>
        <p><?php esc_html_e('Al Área de Familias se entra con la cuenta de Google del colegio de la familia (la que termina en @casadelavirgen.es). No sirven las cuentas personales de Gmail, Hotmail, etc.', 'area-familias'); ?></p>
        <ol>
            <li><?php esc_html_e('Abre la página de acceso del Área de Familias y pulsa el botón «Accede con tu cuenta del colegio».', 'area-familias'); ?></li>
            <li><?php esc_html_e('Escribe la cuenta y la contraseña. Si es la primera vez, están en la hoja de bienvenida que os dio Secretaría: Google te pedirá que pongas una contraseña nueva (de al menos 8 caracteres). Apúntala bien, es la que usarás a partir de ahora.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Entrarás en tu panel. Arriba sale el saludo y, debajo, las opciones: Mis hijos, Mis datos, Reservar un servicio, Espacios de aula y Ayuda.', 'area-familias'); ?></li>
        </ol>
        <?php $afa_fig('login', __('La pantalla de acceso: pulsa el botón azul y entra con la cuenta del colegio.', 'area-familias'), true); ?>
        <ul>
            <li><?php esc_html_e('Si en el móvil o el ordenador ya tienes abierta otra cuenta de Google (por ejemplo, la personal o la del trabajo), Google te preguntará con cuál entrar: elige la del colegio o pulsa «Usar otra cuenta».', 'area-familias'); ?></li>
            <li><?php esc_html_e('Para salir, pulsa «Salir» (arriba a la derecha). Hazlo siempre si usas un ordenador compartido.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Truco para el móvil: abre el Área en el navegador y elige «Añadir a la pantalla de inicio». Así tendrás un icono para entrar directamente.', 'area-familias'); ?></li>
        </ul>
    </section>

    <section class="afa-sec" id="ayuda-hijos">
        <?php $afa_h('hijos'); ?>
        <p><?php esc_html_e('Es lo primero que ves al entrar. Sale una tarjeta por cada hijo o hija con:', 'area-familias'); ?></p>
        <ul>
            <li><?php esc_html_e('Su curso, grupo y etapa.', 'area-familias'); ?></li>
            <li><?php esc_html_e('El nombre de su tutor o tutora.', 'area-familias'); ?></li>
            <li><?php esc_html_e('El botón «Abrir su espacio de aula», que lleva directamente al espacio de su clase en Google Chat.', 'area-familias'); ?></li>
        </ul>
        <?php $afa_fig('hijos', __('«Mis hijos»: curso, tutor/a y acceso al espacio de aula de cada uno.', 'area-familias')); ?>
        <div class="afa-nota"><?php esc_html_e('Si vuestro hijo o hija se acaba de matricular y todavía no ha empezado, en su tarjeta sale la fecha en que se incorpora. Ese día aparecerán su tutor/a y su espacio de aula, y ya podréis reservar servicios para él o ella.', 'area-familias'); ?></div>
    </section>

    <section class="afa-sec" id="ayuda-datos">
        <?php $afa_h('datos'); ?>
        <p><?php esc_html_e('Aquí están el teléfono de emergencia y la dirección de cada padre, madre o tutor. Es muy importante que estén bien: es el teléfono al que llamamos si pasa algo en el colegio.', 'area-familias'); ?></p>
        <ol>
            <li><?php esc_html_e('Pulsa «Mis datos».', 'area-familias'); ?></li>
            <li><?php esc_html_e('Corrige o completa el teléfono de emergencia y la dirección de cada uno.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Pulsa «Guardar cambios». Se actualiza al momento en el colegio y avisamos al tutor o la tutora y a Secretaría.', 'area-familias'); ?></li>
        </ol>
        <?php $afa_fig('datos', __('«Mis datos»: teléfono de emergencia y dirección de cada padre o madre.', 'area-familias')); ?>
        <div class="afa-nota"><?php esc_html_e('Si falta algún teléfono de emergencia, al entrar verás un aviso naranja con el botón «Completar mis datos». Para cambiar otros datos (nombre, DNI, cuenta del banco…), habla con Secretaría.', 'area-familias'); ?></div>
    </section>

    <section class="afa-sec" id="ayuda-autorizaciones">
        <?php $afa_h('autorizaciones'); ?>
        <p><?php esc_html_e('Aquí veis lo que autorizasteis en la matrícula sobre el uso de la imagen de cada hijo (fotos y vídeos en los espacios de aula, la web, las redes sociales, orlas, anuarios y revistas del colegio) y la cesión de sus datos al AMPA. No hay que volver a firmarlo cada curso: sigue vigente hasta que lo cambiéis.', 'area-familias'); ?></p>
        <ol>
            <li><?php esc_html_e('Pulsa «Autorizaciones».', 'area-familias'); ?></li>
            <li><?php esc_html_e('Para retirar una autorización, pulsa «Retirar la autorización», escribe el motivo si quieres y pulsa «Confirmar: retirar». Queda «En revisión»: secretaría la confirma en unos días para que dé tiempo a avisar al tutor o la tutora. Mientras tanto ya no se le sacará en fotos. Os avisamos por correo.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Si os habéis equivocado, mientras está en revisión podéis pulsar «Anular mi petición».', 'area-familias'); ?></li>
            <li><?php esc_html_e('Para dar una autorización que no estaba dada, pulsa «Dar la autorización». Es efectiva desde ese momento.', 'area-familias'); ?></li>
        </ol>
        <div class="afa-nota"><?php esc_html_e('Retirar la autorización no afecta a lo que ya se publicó legalmente, pero podéis pedir a secretaría que se retire una foto concreta.', 'area-familias'); ?></div>
    </section>

    <section class="afa-sec" id="ayuda-reservar">
        <?php $afa_h('reservar'); ?>
        <p><?php esc_html_e('Desde aquí pides los servicios del colegio para un día o para varios: ampliación de horario, comedor, ludoteca, dieta, salida anticipada o retraso justificado (según la etapa de cada hijo).', 'area-familias'); ?></p>
        <ol>
            <li><strong><?php esc_html_e('¿Para quién?', 'area-familias'); ?></strong> <?php esc_html_e('Marca a tu hijo o hija. Si tienes varios, puedes marcar a varios a la vez.', 'area-familias'); ?></li>
            <li><strong><?php esc_html_e('¿Qué servicio?', 'area-familias'); ?></strong> <?php esc_html_e('Elige el servicio. En cada uno ves su horario y, si tiene, el precio.', 'area-familias'); ?></li>
            <li><strong><?php esc_html_e('¿Qué día?', 'area-familias'); ?></strong> <?php esc_html_e('Elige «Un día» o «Varios días» (desde… hasta…, y qué días de la semana). Debajo sale hasta cuándo se puede reservar y anular ese servicio.', 'area-familias'); ?></li>
            <li><strong><?php esc_html_e('Datos de la reserva:', 'area-familias'); ?></strong> <?php esc_html_e('según el servicio, te preguntamos si quiere desayuno, si necesita dieta, a qué hora sale o llega, quién le recoge, etc.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Pulsa «Reservar». Avisamos a su tutor/a y a Secretaría (y, si hace falta, a cocina) y te enviamos un correo con la confirmación.', 'area-familias'); ?></li>
        </ol>
        <?php $afa_fig('reservar', __('Una reserva de comedor para dos hermanos, paso a paso.', 'area-familias')); ?>
        <div class="afa-nota"><?php esc_html_e('Cada servicio tiene un plazo (por ejemplo, hasta el día anterior a una hora). Si ya ha pasado, la web no te deja reservar: si es urgente, llama al colegio.', 'area-familias'); ?></div>
    </section>

    <section class="afa-sec" id="ayuda-reservas">
        <?php $afa_h('reservas'); ?>
        <p><?php esc_html_e('Debajo del formulario de reserva está «Mis reservas», con todas tus reservas de hoy en adelante.', 'area-familias'); ?></p>
        <ul>
            <li><?php esc_html_e('Para anular una, pulsa «Anular» y confírmalo. Solo se puede dentro del plazo del servicio; después sale «Ya no se puede anular desde aquí»: en ese caso, llama o escribe a Secretaría.', 'area-familias'); ?></li>
            <li><?php esc_html_e('En «Reservas anteriores y anuladas» puedes consultar las que ya pasaron.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Junto a «Reservar un servicio» sale un número con las reservas que tienes pendientes.', 'area-familias'); ?></li>
        </ul>
        <?php $afa_fig('mis-reservas', __('«Mis reservas»: las próximas, con el botón para anularlas.', 'area-familias')); ?>
    </section>

    <section class="afa-sec" id="ayuda-espacios">
        <?php $afa_h('espacios'); ?>
        <p><?php esc_html_e('Cada clase tiene un espacio en Google Chat donde el tutor o la tutora y el colegio publican avisos, fotos y comunicados. Es el canal principal de comunicación con las familias.', 'area-familias'); ?></p>
        <ol>
            <li><?php esc_html_e('Instala en el móvil la aplicación Google Chat (App Store o Google Play) y entra con la cuenta del colegio. Activa las notificaciones para no perderte nada.', 'area-familias'); ?></li>
            <li><?php esc_html_e('Para ir al espacio de la clase, pulsa «Abrir su espacio de aula» en «Mis hijos», o entra en «Espacios de aula», busca el curso (por ejemplo, «3º EP») y pulsa «Abrir en Google Chat».', 'area-familias'); ?></li>
        </ol>
        <?php $afa_fig('espacios', __('«Espacios de aula»: busca el curso o filtra por etapa y pulsa «Abrir en Google Chat».', 'area-familias')); ?>
        <ul>
            <li><?php esc_html_e('El colegio te añade al espacio de la clase de cada hijo. Si no puedes entrar, comprueba que estás usando la cuenta del colegio y no una personal.', 'area-familias'); ?></li>
            <li><?php esc_html_e('En «Promociones anteriores» se guardan, como recuerdo, los espacios de los cursos que ya terminaron.', 'area-familias'); ?></li>
        </ul>
    </section>

    <?php if ($enlaces) : ?>
    <section class="afa-sec" id="ayuda-enlaces">
        <?php $afa_h('enlaces'); ?>
        <p><?php esc_html_e('Accesos directos a información del colegio (calendario, menú del comedor, etc.). Se abren en una pestaña nueva.', 'area-familias'); ?></p>
    </section>
    <?php endif; ?>

    <section class="afa-sec" id="ayuda-dudas">
        <?php $afa_h('dudas'); ?>
        <dl>
            <dt><?php esc_html_e('He olvidado la contraseña.', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Pide una nueva en Secretaría: te darán una hoja con una contraseña temporal y, al entrar, Google te pedirá que la cambies.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('Me sale «Esa cuenta no puede entrar».', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Estás entrando con una cuenta personal. Pulsa «Salir», vuelve a pulsar el botón de acceso y elige (o escribe) la cuenta del colegio.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('No sale alguno de mis hijos o sus datos no están bien.', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Escribe a Secretaría con el nombre de tu hijo o hija y lo revisamos.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('Estamos separados: ¿podemos entrar los dos?', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Sí. Si lo pedisteis en la matrícula, cada uno tiene su propia cuenta de correo del colegio y ve a los mismos hijos. Si no, pedidlo en Secretaría.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('Quiero matricular a un hermano.', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Habla con Secretaría. Cuando empiece, aparecerá también en vuestro panel, con la misma cuenta.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('No me deja reservar o anular.', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Seguramente ha pasado el plazo de ese servicio (sale debajo de la fecha al reservar). Si es urgente, llama al colegio.', 'area-familias'); ?></dd>
            <dt><?php esc_html_e('No me llega el correo de confirmación.', 'area-familias'); ?></dt>
            <dd><?php esc_html_e('Los correos llegan a la cuenta del colegio. Mira también en la carpeta de spam o de notificaciones. La reserva está hecha si aparece en «Mis reservas».', 'area-familias'); ?></dd>
        </dl>
        <div class="afa-contacto">
            <strong><?php esc_html_e('¿Sigues con dudas?', 'area-familias'); ?></strong>
            <?php echo $afa_contacto !== '' ? esc_html($afa_contacto) : esc_html__('Llama o escribe a la Secretaría del colegio y te ayudamos.', 'area-familias'); ?>
        </div>
    </section>
</div>
