// ==================================================
// ==================================================
// ==================================================
wc-registro-mercadolibre.php
// ==================================================




<?php
/**
 * Plugin Name: WC Registro MercadoLibre Style
 * Description: Formulario de registro
 * Version: 1.0.0
 * Author: Creditocom
 */|

if (!defined('ABSPATH')) {
    exit;
}

// ==================================================
// SISTEMA DE REGISTRO PRINCIPAL
// ==================================================

// Shortcode principal con todos los pasos
function wc_registro_ml_shortcode_principal() {
    // Cargar CSS
    wp_enqueue_style(
        'wc-registro-ml-css',
        plugin_dir_url(__FILE__) . 'assets/frontend.css',
        array(),
        '1.0.0'
    );
    
    // Cargar JS
    wp_enqueue_script(
        'wc-registro-ml-js',
        plugin_dir_url(__FILE__) . 'assets/frontend.js',
        array('jquery'),
        '1.0.0',
        true
    );
    
    // Pasar URL AJAX al JS
    wp_localize_script('wc-registro-ml-js', 'wc_registro_ml_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('wc_registro_ml_nonce')
    ));
    
    ob_start();
    ?>
    
    <div id="wc-registro-ml-container">
        <!-- Barra de progreso -->
        <div class="wc-registro-ml-progress-bar">
            <div class="wc-registro-ml-progress" style="width: 5%;"></div>
        </div>
        
        <!-- Contenedor de pasos -->
        <div class="wc-registro-ml-steps">
            
            <!-- PASO 1: INTRODUCCIÓN -->
            <div class="wc-registro-ml-paso activo" data-paso="1">
                <div class="wc-registro-ml-paso-header">
                    <h1>Para crear tu cuenta necesitamos validar tus datos</h1>
                    <p>Solo te tomará unos minutos.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-empresa-notice">
                        <p>¿Tienes una sociedad, asociación o fundación?</p>
                        <a href="#" class="wc-registro-ml-empresa-link">Crea una cuenta empresa</a>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="2">
                        Continuar
                    </button>
                </div>
            </div>
            
            <!-- PASO 2: RESUMEN DE DATOS -->
            <div class="wc-registro-ml-paso" data-paso="2" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Tus datos</h1>
                    <p>Valida tus datos para que nadie pueda ingresar o crear una cuenta a tu nombre.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-checklist">
                        <div class="wc-registro-ml-checklist-item">
                            <span class="wc-registro-ml-checkbox">○</span>
                            <div class="wc-registro-ml-checklist-text">
                                <strong>Validar e-mail</strong>
                                <span>Lo usarás para recuperar tu cuenta.</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-checklist-item">
                            <span class="wc-registro-ml-checkbox">○</span>
                            <div class="wc-registro-ml-checklist-text">
                                <strong>Completar nombre</strong>
                                <span>Elige cómo quieres que te llamemos.</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-checklist-item">
                            <span class="wc-registro-ml-checkbox">○</span>
                            <div class="wc-registro-ml-checklist-text">
                                <strong>Validar teléfono</strong>
                                <span>Servirá para ingresar a tu cuenta.</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-checklist-item">
                            <span class="wc-registro-ml-checkbox">○</span>
                            <div class="wc-registro-ml-checklist-text">
                                <strong>Crear contraseña</strong>
                                <span>Servirá para ingresar a tu cuenta.</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="3">
                        Continuar
                    </button>
                </div>
            </div>
            
            <!-- PASO 3: INGRESO DE EMAIL -->
            <div class="wc-registro-ml-paso" data-paso="3" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Ingresa tu e-mail</h1>
                    <p>Te enviaremos un mensaje para confirmarlo.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-email">E-mail</label>
                        <input 
                            type="email" 
                            id="wc-registro-email" 
                            class="wc-registro-ml-input" 
                            placeholder="tu@email.com"
                            required
                        >
                        <div class="wc-registro-ml-error" id="wc-registro-email-error" style="display: none;"></div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="4">
                        Enviar e-mail de confirmación
                    </button>
                </div>
            </div>

            <!-- PASO 4: VALIDACIÓN DE CÓDIGO EMAIL -->
            <div class="wc_registro_ml_paso" data-paso="4" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Ingresa el código que te enviamos por e-mail</h1>
                    <p>Lo enviamos a <span id="wc-registro-email-destino" style="font-weight: 500;"></span></p>
                    <p style="font-size: 14px; color: #666; margin-top: 5px;">
                        ¿No lo encuentras? Revisa la carpeta de spam o 
                        <a href="#" class="wc-registro-ml-cambiar-email">cambiar e-mail</a>.
                    </p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-codigo-container">
                        <div class="wc-registro-ml-codigo-inputs">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input" data-index="1">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input" data-index="2">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input" data-index="3">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input" data-index="4">
                        </div>
                        <div class="wc-registro-ml-error" id="wc-registro-codigo-error" style="display: none;"></div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-validar-codigo" disabled>
                        Confirmar código
                    </button>
                </div>
            </div>

            <!-- PASO 5: NOMBRE Y APELLIDO -->
            <div class="wc-registro-ml-paso" data-paso="5" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Elige cómo quieres que te llamemos</h1>
                    <p>Verán el nombre que elijas todas las personas que interactúen contigo.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-nombre">Nombre</label>
                        <input 
                            type="text" 
                            id="wc-registro-nombre" 
                            class="wc-registro-ml-input" 
                            placeholder="Tu nombre"
                            required
                        >
                    </div>
                    
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-apellido">Apellido</label>
                        <input 
                            type="text" 
                            id="wc-registro-apellido" 
                            class="wc-registro-ml-input" 
                            placeholder="Tu apellido"
                            required
                        >
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="6">
                        Continuar
                    </button>
                </div>
            </div>

            <!-- PASO 6: CONFIRMACIÓN NOMBRE -->
            <div class="wc-registro-ml-paso" data-paso="6" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Nombre completado</h1>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-nombre-confirmado">
                        <div class="wc-registro-ml-nombre-completo" id="wc-registro-nombre-completo">
                            <!-- Aquí se mostrará el nombre completo -->
                        </div>
                        <p class="wc-registro-ml-nombre-subtexto">Este es el nombre que verán los demás usuarios</p>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="7">
                        Continuar
                    </button>
                </div>
            </div>

            <!-- PASO 7: PROGRESO ACTUALIZADO -->
            <div class="wc-registro-ml-paso" data-paso="7" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Tus datos</h1>
                    <p>Valida tus datos para que nadie pueda ingresar o crear una cuenta a tu nombre.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-progreso-actualizado">
                        <div class="wc-registro-ml-progreso-item completado">
                            <span class="wc-registro-ml-progreso-icono">✅</span>
                            <div class="wc-registro-ml-progreso-texto">
                                <strong>E-mail validado</strong>
                                <span id="wc-registro-email-completado">email@ejemplo.com</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-progreso-item completado">
                            <span class="wc-registro-ml-progreso-icono">✅</span>
                            <div class="wc-registro-ml-progreso-texto">
                                <strong>Nombre completado</strong>
                                <span id="wc-registro-nombre-completado">Nombre Apellido</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-progreso-item pendiente">
                            <span class="wc-registro-ml-progreso-icono">○</span>
                            <div class="wc-registro-ml-progreso-texto">
                                <strong>Validar teléfono</strong>
                                <span>Servirá para ingresar a tu cuenta.</span>
                            </div>
                        </div>
                        
                        <div class="wc-registro-ml-progreso-item pendiente">
                            <span class="wc-registro-ml-progreso-icono">○</span>
                            <div class="wc-registro-ml-progreso-texto">
                                <strong>Crear contraseña</strong>
                                <span>Servirá para ingresar a tu cuenta.</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="8">
                        Validar teléfono
                    </button>
                </div>
            </div>

            <!-- PASO 8: INGRESO DE TELÉFONO -->
            <div class="wc-registro-ml-paso" data-paso="8" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Ingresa tu teléfono</h1>
                    <p>Te enviaremos un código por SMS para confirmarlo. Con este teléfono podrás entrar a tu cuenta.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-telefono">Número de teléfono</label>
                        <div class="wc-registro-ml-telefono-container">
                            <select id="wc-registro-codigo-pais" class="wc-registro-ml-codigo-pais">
                                <option value="+52">🇲🇽 +52</option>
                                <option value="+1">🇺🇸 +1</option>
                                <option value="+57">🇨🇴 +57</option>
                                <option value="+58">🇻🇪 +58</option>
                                <option value="+54">🇦🇷 +54</option>
                                <option value="+56">🇨🇱 +56</option>
                                <option value="+51">🇵🇪 +51</option>
                                <option value="+55">🇧🇷 +55</option>
                                <option value="+34">🇪🇸 +34</option>
                            </select>
                            <input 
                                type="tel" 
                                id="wc-registro-telefono" 
                                class="wc-registro-ml-input wc-registro-ml-input-telefono" 
                                placeholder="123 456 7890"
                                required
                            >
                        </div>
                        <div class="wc-registro-ml-error" id="wc-registro-telefono-error" style="display: none;"></div>
                        <p class="wc-registro-ml-telefono-info">Puedes usar este teléfono para ingresar a tu cuenta</p>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="9">
                        Enviar código por SMS
                    </button>
                </div>
            </div>

            <!-- PASO 9: VALIDACIÓN CÓDIGO SMS -->
            <div class="wc-registro-ml-paso" data-paso="9" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Ingresa el código que te enviamos por SMS</h1>
                    <p>Te enviamos el código al <span id="wc-registro-telefono-destino" style="font-weight: 500;"></span></p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-codigo-container">
                        <div class="wc-registro-ml-codigo-inputs">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="1">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="2">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="3">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="4">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="5">
                            <input type="text" maxlength="1" class="wc-registro-ml-codigo-input-sms" data-index="6">
                        </div>
                        <div class="wc-registro-ml-error" id="wc-registro-codigo-sms-error" style="display: none;"></div>
                        
                        <div class="wc-registro-ml-reenviar-codigo">
                            <p>¿No recibiste el código?</p>
                            <button type="button" class="wc-registro-ml-reenviar-btn" id="wc-registro-reenviar-sms">
                                Reenviar por WhatsApp <span id="wc-registro-tiempo-reenvio">00:30</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-validar-codigo-sms" disabled>
                        Continuar
                    </button>
                </div>
            </div>

            <!-- PASO 10: CREACIÓN DE CONTRASEÑA -->
            <div class="wc-registro-ml-paso" data-paso="10" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Crea tu contraseña</h1>
                    <p>Ingresa una contraseña segura que no uses en otras plataformas.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-password">Ingresa tu contraseña</label>
                        <input 
                            type="password" 
                            id="wc-registro-password" 
                            class="wc-registro-ml-input" 
                            placeholder="••••••••"
                            required
                        >
                        <div class="wc-registro-ml-error" id="wc-registro-password-error" style="display: none;"></div>
                    </div>
                    
                    <div class="wc-registro-ml-requisitos-contrasena">
                        <h4>Requisitos de seguridad:</h4>
                        <ul class="wc-registro-ml-lista-requisitos">
                            <li class="wc-registro-ml-requisito" data-requisito="longitud">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                Mínimo 8 caracteres con letras y números.
                            </li>
                            <li class="wc-registro-ml-requisito" data-requisito="simbolo">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                Mínimo 1 signo o símbolo como ?-!*$#.
                            </li>
                            <li class="wc-registro-ml-requisito" data-requisito="nombre">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                No incluyas tu nombre o apellido.
                            </li>
                            <li class="wc-registro-ml-requisito" data-requisito="secuencias">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                Sin secuencias como 1234 o ABCD.
                            </li>
                            <li class="wc-registro-ml-requisito" data-requisito="repetidos">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                Sin caracteres repetidos consecutivos como aa.
                            </li>
                            <li class="wc-registro-ml-requisito" data-requisito="palabras">
                                <span class="wc-registro-ml-requisito-icono">○</span>
                                Sin tu e-mail, ni "mercadolibre" o "mercadopago".
                            </li>
                        </ul>
                    </div>
                    
                    <div class="wc-registro-ml-form-group">
                        <label for="wc-registro-password-confirm">Confirma tu contraseña</label>
                        <input 
                            type="password" 
                            id="wc-registro-password-confirm" 
                            class="wc-registro-ml-input" 
                            placeholder="••••••••"
                            required
                        >
                        <div class="wc-registro-ml-error" id="wc-registro-password-confirm-error" style="display: none;"></div>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente" data-siguiente="11" disabled>
                        Continuar
                    </button>
                </div>
            </div>

            <!-- PASO 11: CONFIRMACIÓN CONTRASEÑA CREADA -->
            <div class="wc-registro-ml-paso" data-paso="11" style="display: none;">
                <div class="wc-registro-ml-paso-header">
                    <h1>Creaste tu contraseña</h1>
                    <p>Asegúrate de recordarla, la necesitarás para ingresar a tu cuenta.</p>
                </div>
                
                <div class="wc-registro-ml-paso-content">
                    <div class="wc-registro-ml-contrasena-creada">
                        <div class="wc-registro-ml-contrasena-icono">✅</div>
                        <p class="wc-registro-ml-contrasena-mensaje">Tu contraseña ha sido guardada exitosamente</p>
                    </div>
                </div>
                
                <div class="wc-registro-ml-paso-actions">
                    <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc_registro_ml_finalizar_registro">
                        Finalizar Registro
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode('wc_registro_ml', 'wc_registro_ml_shortcode_principal');

// Cargar assets
function wc_registro_ml_cargar_assets() {
    wp_register_style(
        'wc-registro-ml-css',
        plugin_dir_url(__FILE__) . 'assets/frontend.css',
        array(),
        '1.0.0'
    );
    
    wp_register_script(
        'wc-registro-ml-js',
        plugin_dir_url(__FILE__) . 'assets/frontend.js',
        array('jquery'),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'wc_registro_ml_cargar_assets');

// ==================================================
// SISTEMA DE VERIFICACIÓN POR EMAIL
// ==================================================

function wc_registro_ml_generar_codigo_email($email) {
    $codigo = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    $expiracion = time() + (15 * 60); // 15 minutos
    
    // Guardar en transients de WordPress
    set_transient('wc_registro_ml_codigo_' . $email, $codigo, 15 * 60);
    set_transient('wc_registro_ml_expiracion_' . $email, $expiracion, 15 * 60);
    
    return $codigo;
}

function wc_registro_ml_enviar_codigo_email($email, $codigo) {
    $asunto = 'Tu código de verificación';
    $mensaje = "Tu código de verificación es: <strong>$codigo</strong><br><br>Este código expira en 15 minutos.";
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    // DEBUG: Guardar código en un log
    $log_message = "Código para $email: $codigo - " . date('Y-m-d H:i:s');
    file_put_contents(plugin_dir_path(__FILE__) . 'email_debug.log', $log_message . PHP_EOL, FILE_APPEND);
    
    $enviado = wp_mail($email, $asunto, $mensaje, $headers);
    
    // DEBUG: Log del resultado
    $result_log = "Email enviado a $email: " . ($enviado ? 'SÍ' : 'NO') . " - " . date('Y-m-d H:i:s');
    file_put_contents(plugin_dir_path(__FILE__) . 'email_debug.log', $result_log . PHP_EOL, FILE_APPEND);
    
    return $enviado;
}

// AJAX para enviar código de verificación
add_action('wp_ajax_wc_registro_ml_enviar_codigo', 'wc_registro_ml_enviar_codigo');
add_action('wp_ajax_nopriv_wc_registro_ml_enviar_codigo', 'wc_registro_ml_enviar_codigo');

function wc_registro_ml_enviar_codigo() {
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error('Email no válido');
    }
    
    $codigo = wc_registro_ml_generar_codigo_email($email);
    $enviado = wc_registro_ml_enviar_codigo_email($email, $codigo);
    
    if ($enviado) {
        wp_send_json_success('Código enviado');
    } else {
        wp_send_json_error('Error al enviar email');
    }
}

// AJAX para validar código
add_action('wp_ajax_wc_registro_ml_validar_codigo', 'wc_registro_ml_validar_codigo');
add_action('wp_ajax_nopriv_wc_registro_ml_validar_codigo', 'wc_registro_ml_validar_codigo');

function wc_registro_ml_validar_codigo() {
    $email = sanitize_email($_POST['email']);
    $codigo_ingresado = sanitize_text_field($_POST['codigo']);
    
    $codigo_correcto = get_transient('wc_registro_ml_codigo_' . $email);
    $expiracion = get_transient('wc_registro_ml_expiracion_' . $email);
    
    if (!$codigo_correcto) {
        wp_send_json_error('El código ha expirado o no existe');
    }
    
    if ($codigo_ingresado !== $codigo_correcto) {
        wp_send_json_error('Código incorrecto');
    }
    
    if (time() > $expiracion) {
        wp_send_json_error('El código ha expirado');
    }
    
    // Código válido - limpiar transients
    delete_transient('wc_registro_ml_codigo_' . $email);
    delete_transient('wc_registro_ml_expiracion_' . $email);
    
    wp_send_json_success('Código válido');
}

// ==================================================
// SISTEMA DE CREACIÓN DE USUARIOS
// ==================================================

// Agregar AJAX handler para crear usuario
add_action('wp_ajax_wc_registro_ml_crear_usuario', 'wc_registro_ml_crear_usuario');
add_action('wp_ajax_nopriv_wc_registro_ml_crear_usuario', 'wc_registro_ml_crear_usuario');

function wc_registro_ml_crear_usuario() {
    // Verificar nonce de seguridad
    if (!wp_verify_nonce($_POST['nonce'], 'wc_registro_ml_nonce')) {
        wp_send_json_error('Error de seguridad');
    }
    
    $user_data = $_POST['user_data'];
    
    // Crear usuario en WooCommerce
    $user_id = wc_create_customer(
        $user_data['email'],
        $user_data['email'],
        $user_data['password'],
        array(
            'first_name' => $user_data['nombre'],
            'last_name' => $user_data['apellido'],
            'billing_phone' => $user_data['telefono']
        )
    );
    
    if (is_wp_error($user_id)) {
        wp_send_json_error($user_id->get_error_message());
    } else {
        // Login automático
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);
        
        wp_send_json_success('Usuario creado exitosamente');
    }
}

// ==================================================
// SISTEMA "INSPIRADO EN LO ÚLTIMO QUE VISTE"
// ==================================================

// Registrar productos vistos
function wc_registro_ml_track_product_view() {
    if (!is_singular('product')) {
        return;
    }
    
    global $post;
    
    if (empty($_COOKIE['woocommerce_recently_viewed'])) {
        $viewed_products = array();
    } else {
        $viewed_products = (array) explode('|', $_COOKIE['woocommerce_recently_viewed']);
    }
    
    // Añadir producto actual a la lista
    if (!in_array($post->ID, $viewed_products)) {
        $viewed_products[] = $post->ID;
    }
    
    // Limitar a 24 productos
    if (sizeof($viewed_products) > 24) {
        array_shift($viewed_products);
    }
    
    // Guardar en cookie
    wc_setcookie('woocommerce_recently_viewed', implode('|', $viewed_products));
}

// Obtener productos vistos recientemente
function wc_registro_ml_get_recently_viewed_products() {
    $viewed_products = !empty($_COOKIE['woocommerce_recently_viewed']) ? 
        (array) explode('|', $_COOKIE['woocommerce_recently_viewed']) : 
        array();
    
    return array_reverse(array_filter(array_map('absint', $viewed_products)));
}

// Shortcode para productos recientemente vistos
function wc_registro_ml_recently_viewed_shortcode($atts) {
    // Cargar los assets del carrusel
    wp_enqueue_style('wc-registro-ml-recently-css');
    wp_enqueue_script('wc-registro-ml-recently-js');
    
    $viewed_products = wc_registro_ml_get_recently_viewed_products();
    
    if (empty($viewed_products)) {
        return '<div class="wc-registro-ml-recently-empty">Aún no has visto ningún producto.</div>';
    }
    
    // Excluir producto actual si estamos en página de producto
    if (is_product()) {
        global $post;
        $viewed_products = array_diff($viewed_products, array($post->ID));
    }
    
    if (empty($viewed_products)) {
        return '<div class="wc-registro-ml-recently-empty">Ve algunos productos para ver recomendaciones aquí.</div>';
    }
    
    $args = array(
        'post_type' => 'product',
        'post__in' => $viewed_products,
        'posts_per_page' => 24,
    );
    
    $products = new WP_Query($args);
    
    if (!$products->have_posts()) {
        return '<div class="wc-registro-ml-recently-empty">No hay productos para mostrar.</div>';
    }
    
    ob_start();
    ?>
    <section class="wc-registro-ml-recently-viewed">
        <h2>Inspirado en lo último que viste</h2>
        <div class="wc-registro-ml-products-carousel">
            <?php while ($products->have_posts()) : $products->the_post(); 
                global $product;
            ?>
                <div class="wc-registro-ml-carousel-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php 
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium');
                        } else {
                            echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder">';
                        }
                        ?>
                        <h3><?php the_title(); ?></h3>
                        <p class="wc-registro-ml-carousel-price"><?php echo $product->get_price_html(); ?></p>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('wc_registro_ml_recently_viewed', 'wc_registro_ml_recently_viewed_shortcode');

// Registrar assets del sistema de productos vistos
function wc_registro_ml_register_recently_assets() {
    wp_register_style(
        'wc-registro-ml-recently-css', 
        plugin_dir_url(__FILE__) . 'assets/recently-viewed.css', 
        array(), 
        '1.0.0'
    );
    
    wp_register_script(
        'wc-registro-ml-recently-js', 
        plugin_dir_url(__FILE__) . 'assets/recently-viewed.js', 
        array('jquery'), 
        '1.0.0', 
        true
    );
}
add_action('wp_enqueue_scripts', 'wc_registro_ml_register_recently_assets');

// Inicializar el sistema de tracking
function wc_registro_ml_init_recently_viewed() {
    add_action('template_redirect', 'wc_registro_ml_track_product_view', 20);
}
add_action('init', 'wc_registro_ml_init_recently_viewed');

// ==================================================
// SISTEMA DE PRODUCTOS RELACIONADOS
// ==================================================

// Shortcode para productos relacionados
function wc_registro_ml_related_products_shortcode($atts) {
    // Cargar los assets del carrusel
    wp_enqueue_style('wc-registro-ml-recently-css');
    wp_enqueue_script('wc-registro-ml-recently-js');
    
    // Solo mostrar en páginas de producto individuales
    if (!is_product()) {
        return '';
    }
    
    global $post;
    $current_product_id = $post->ID;
    
    // Obtener categorías del producto actual
    $categories = wp_get_post_terms($current_product_id, 'product_cat', array('fields' => 'ids'));
    
    if (empty($categories)) {
        return '<div class="wc-registro-ml-recently-empty">No hay productos relacionados disponibles.</div>';
    }
    
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 12,
        'post__not_in' => array($current_product_id),
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'id',
                'terms' => $categories,
            )
        ),
        'orderby' => 'rand'
    );
    
    $products = new WP_Query($args);
    
    if (!$products->have_posts()) {
        return '<div class="wc-registro-ml-recently-empty">No hay productos relacionados disponibles.</div>';
    }
    
    ob_start();
    ?>
    <section class="wc-registro-ml-recently-viewed">
        <h2>Productos relacionados</h2>
        <div class="wc-registro-ml-products-carousel">
            <?php while ($products->have_posts()) : $products->the_post(); 
                global $product;
            ?>
                <div class="wc-registro-ml-carousel-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php 
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium');
                        } else {
                            echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder">';
                        }
                        ?>
                        <h3><?php the_title(); ?></h3>
                        <p class="wc-registro-ml-carousel-price"><?php echo $product->get_price_html(); ?></p>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('wc_registro_ml_related_products', 'wc_registro_ml_related_products_shortcode');

// ==================================================
// SISTEMA "OTROS USUARIOS TAMBIÉN VIERON"
// ==================================================

// Shortcode para productos vistos por otros usuarios
function wc_registro_ml_also_viewed_shortcode($atts) {
    // Cargar los assets del carrusel
    wp_enqueue_style('wc-registro-ml-recently-css');
    wp_enqueue_script('wc-registro-ml-recently-js');
    
    // Solo mostrar en páginas de producto individuales
    if (!is_product()) {
        return '';
    }
    
    global $post;
    $current_product_id = $post->ID;
    
    // Obtener productos populares (más vendidos)
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 12,
        'post__not_in' => array($current_product_id),
        'meta_key' => 'total_sales',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    );
    
    $products = new WP_Query($args);
    
    if (!$products->have_posts()) {
        return '<div class="wc-registro-ml-recently-empty">Otros clientes también vieron estos productos.</div>';
    }
    
    ob_start();
    ?>
    <section class="wc-registro-ml-recently-viewed">
        <h2>Otros clientes también vieron</h2>
        <div class="wc-registro-ml-products-carousel">
            <?php while ($products->have_posts()) : $products->the_post(); 
                global $product;
            ?>
                <div class="wc-registro-ml-carousel-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php 
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium');
                        } else {
                            echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder">';
                        }
                        ?>
                        <h3><?php the_title(); ?></h3>
                        <p class="wc-registro-ml-carousel-price"><?php echo $product->get_price_html(); ?></p>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('wc_registro_ml_also_viewed', 'wc_registro_ml_also_viewed_shortcode');

// ==================================================
// AGREGAR CARRUSELES AUTOMÁTICAMENTE
// ==================================================

// 1. PRODUCTOS RELACIONADOS - Aparece automáticamente después del producto
function wc_registro_ml_add_related_products() {
    if (is_product()) {
        echo '<div style="margin: 40px 0;">';
        echo do_shortcode('[wc_registro_ml_related_products]');
        echo '</div>';
    }
}
add_action('woocommerce_after_single_product_summary', 'wc_registro_ml_add_related_products', 20);

// 2. OTROS USUARIOS TAMBIÉN VIERON - Aparece automáticamente después de relacionados
function wc_registro_ml_add_also_viewed() {
    if (is_product()) {
        echo '<div style="margin: 40px 0;">';
        echo do_shortcode('[wc_registro_ml_also_viewed]');
        echo '</div>';
    }
}
add_action('woocommerce_after_single_product_summary', 'wc_registro_ml_add_also_viewed', 25);

// ==================================================
// HOOK DE ACTIVACIÓN
// ==================================================

register_activation_hook(__FILE__, 'wc_registro_ml_activar');
function wc_registro_ml_activar() {
    update_option('wc_registro_ml_activo', 'si');
}
?>


// ==================================================
// ==================================================
// ==================================================
sms_codes.log
// ==================================================


[2025-11-07 13:29:57] CÓDIGO SMS PARA +5804121364001: 111172
[2025-11-07 13:44:11] CÓDIGO SMS PARA +5804121364001: 281114


// ==================================================
// ==================================================
// ==================================================
email_debug.log
// ==================================================


Código para ambiente.6.unes@gmail.com: 8767 - 2025-11-06 23:38:55
Email enviado a ambiente.6.unes@gmail.com: SÍ - 2025-11-06 23:38:55
Código para ambiente.35.unes@gmail.com: 0369 - 2025-11-07 10:23:20
Email enviado a ambiente.35.unes@gmail.com: SÍ - 2025-11-07 10:23:20
Código para ambiente.35.unes@gmail.com: 1205 - 2025-11-07 10:24:58
Email enviado a ambiente.35.unes@gmail.com: SÍ - 2025-11-07 10:24:58
Código para ambiente.19.unes@gmail.com: 5481 - 2025-11-07 13:28:54
Email enviado a ambiente.19.unes@gmail.com: SÍ - 2025-11-07 13:28:54
Código para ambiente.19.unes@gmail.com: 9176 - 2025-11-07 13:43:21
Email enviado a ambiente.19.unes@gmail.com: SÍ - 2025-11-07 13:43:21


// ==================================================
// ==================================================
// ==================================================
form-register.php
// ==================================================


<?php
/**
 * Template override para reemplazar el registro de WooCommerce
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="woocommerce-register-container">
    <?php 
    // Mostrar nuestro sistema paso a paso
    echo do_shortcode('[wc_registro_ml]');
    ?>
</div>

<style>
/* Ocultar formulario viejo */
.woocommerce form.register,
.woocommerce form.woocommerce-form-register {
    display: none !important;
}

/* Mostrar nuestro sistema */
.wc-registro-ml-container {
    display: block !important;
}
</style>


// ==================================================
// ==================================================
// ==================================================
frontend.css
// ==================================================

/* WC Registro MercadoLibre Style - Estilos Completos */
#wc-registro-ml-container {
    max-width: 400px;
    margin: 0 auto;
    padding: 20px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Barra de progreso */
.wc-registro-ml-progress-bar {
    background: #e0e0e0;
    border-radius: 10px;
    height: 6px;
    margin-bottom: 40px;
    overflow: hidden;
}

.wc-registro-ml-progress {
    background: #3483fa;
    height: 100%;
    width: 5%;
    transition: width 0.3s ease;
}

/* Encabezados de pasos */
.wc-registro-ml-paso-header h1 {
    font-size: 24px;
    font-weight: 600;
    margin: 0 0 10px 0;
    color: #1a1a1a;
    text-align: center;
}

.wc-registro-ml-paso-header p {
    color: #666;
    margin: 0 0 30px 0;
    text-align: center;
    line-height: 1.5;
}

/* Nota de empresa */
.wc-registro-ml-empresa-notice {
    background: #f5f5f5;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 30px;
    border: 1px solid #e0e0e0;
}

.wc-registro-ml-empresa-notice p {
    margin: 0 0 10px 0;
    color: #666;
    font-size: 14px;
}

.wc-registro-ml-empresa-link {
    color: #3483fa;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
}

.wc-registro-ml-empresa-link:hover {
    text-decoration: underline;
}

/* Checklist de datos */
.wc-registro-ml-checklist {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e9ecef;
}

.wc-registro-ml-checklist-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.wc-registro-ml-checklist-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.wc-registro-ml-checkbox {
    background: white;
    border: 2px solid #ddd;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
    font-size: 12px;
    color: #ddd;
}

.wc-registro-ml-checklist-text {
    flex: 1;
}

.wc-registro-ml-checklist-text strong {
    display: block;
    color: #1a1a1a;
    margin-bottom: 4px;
    font-size: 14px;
}

.wc-registro-ml-checklist-text span {
    color: #666;
    font-size: 13px;
    line-height: 1.4;
}

/* Botones */
.wc-registro-ml-paso-actions {
    margin-top: 30px;
}

.wc-registro-ml-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.wc-registro-ml-btn-primary {
    background: #3483fa;
    color: white;
}

.wc-registro-ml-btn-primary:hover {
    background: #2968c8;
}

/* Campos de formulario */
.wc-registro-ml-form-group {
    margin-bottom: 25px;
}

.wc-registro-ml-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #1a1a1a;
    font-size: 14px;
}

.wc-registro-ml-input {
    width: 100%;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.wc-registro-ml-input:focus {
    border-color: #3483fa;
    box-shadow: 0 0 0 2px rgba(52, 131, 250, 0.1);
    outline: none;
}

.wc-registro-ml-input:invalid {
    border-color: #e74c3c;
}

/* Mensajes de error */
.wc-registro-ml-error {
    color: #e74c3c;
    font-size: 13px;
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.wc-registro-ml-error:before {
    content: "⚠";
    font-size: 14px;
}

/* Código de verificación */
.wc-registro-ml-codigo-container {
    text-align: center;
}

.wc-registro-ml-codigo-inputs {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-bottom: 20px;
}

.wc-registro-ml-codigo-input {
    width: 50px;
    height: 50px;
    border: 2px solid #ddd;
    border-radius: 8px;
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.wc-registro-ml-codigo-input:focus {
    border-color: #3483fa;
    box-shadow: 0 0 0 2px rgba(52, 131, 250, 0.2);
    outline: none;
}

.wc-registro-ml-codigo-input.filled {
    border-color: #3483fa;
    background-color: #f8f9fa;
}

/* Enlaces */
.wc-registro-ml-cambiar-email {
    color: #3483fa;
    text-decoration: none;
    font-weight: 500;
}

.wc-registro-ml-cambiar-email:hover {
    text-decoration: underline;
}

/* Botones deshabilitados */
.wc-registro-ml-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.wc-registro-ml-btn:disabled:hover {
    background: #ccc;
}

/* Animaciones */
.wc-registro-ml-paso {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 480px) {
    #wc-registro-ml-container {
        padding: 15px;
        margin: 10px;
    }
    
    .wc-registro-ml-paso-header h1 {
        font-size: 20px;
    }
    
    .wc-registro-ml-codigo-input {
        width: 45px;
        height: 45px;
    }
}

/* Confirmación de nombre */
.wc-registro-ml-nombre-confirmado {
    text-align: center;
    padding: 30px 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 2px solid #e9ecef;
}

.wc-registro-ml-nombre-completo {
    font-size: 24px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 10px;
    padding: 15px;
    background: white;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

.wc-registro-ml-nombre-subtexto {
    color: #666;
    font-size: 14px;
    margin: 0;
}

/* Estados de validación */
.wc-registro-ml-input:valid {
    border-color: #27ae60;
}

.wc-registro-ml-input:valid:focus {
    border-color: #27ae60;
    box-shadow: 0 0 0 2px rgba(39, 174, 96, 0.1);
}

/* Progreso actualizado */
.wc-registro-ml-progreso-actualizado {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e9ecef;
}

.wc-registro-ml-progreso-item {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.wc-registro-ml-progreso-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.wc-registro-ml-progreso-icono {
    font-size: 20px;
    margin-right: 15px;
    width: 24px;
    text-align: center;
}

.wc-registro-ml-progreso-item.completado .wc-registro-ml-progreso-icono {
    color: #27ae60;
}

.wc-registro-ml-progreso-item.pendiente .wc-registro-ml-progreso-icono {
    color: #ddd;
}

.wc-registro-ml-progreso-texto {
    flex: 1;
}

.wc-registro-ml-progreso-texto strong {
    display: block;
    color: #1a1a1a;
    margin-bottom: 4px;
    font-size: 14px;
}

.wc-registro-ml-progreso-texto span {
    color: #666;
    font-size: 13px;
    line-height: 1.4;
}

.wc-registro-ml-progreso-item.completado .wc-registro-ml-progreso-texto strong {
    color: #27ae60;
}

/* Campo de teléfono */
.wc-registro-ml-telefono-container {
    display: flex;
    gap: 10px;
    align-items: center;
}

.wc-registro-ml-codigo-pais {
    width: 120px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    background: white;
    cursor: pointer;
}

.wc-registro-ml-input-telefono {
    flex: 1;
}

.wc-registro-ml-telefono-info {
    font-size: 13px;
    color: #666;
    margin-top: 8px;
    margin-bottom: 0;
}

/* Reenvío de código SMS */
.wc-registro-ml-reenviar-codigo {
    text-align: center;
    margin-top: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
}

.wc-registro-ml-reenviar-codigo p {
    margin: 0 0 10px 0;
    color: #666;
    font-size: 14px;
}

.wc-registro-ml-reenviar-btn {
    background: none;
    border: none;
    color: #3483fa;
    font-weight: 500;
    cursor: pointer;
    font-size: 14px;
    padding: 0;
}

.wc-registro-ml-reenviar-btn:hover {
    text-decoration: underline;
}

.wc-registro-ml-reenviar-btn:disabled {
    color: #999;
    cursor: not-allowed;
}

.wc-registro-ml-reenviar-btn:disabled:hover {
    text-decoration: none;
}

/* Código SMS (6 dígitos) */
.wc-registro-ml-codigo-input-sms {
    width: 40px;
    height: 40px;
    border: 2px solid #ddd;
    border-radius: 6px;
    text-align: center;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.wc-registro-ml-codigo-input-sms:focus {
    border-color: #3483fa;
    box-shadow: 0 0 0 2px rgba(52, 131, 250, 0.2);
    outline: none;
}

.wc-registro-ml-codigo-input-sms.filled {
    border-color: #3483fa;
    background-color: #f8f9fa;
}



/* Requisitos de contraseña */
.wc-registro-ml-requisitos-contrasena {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
    border: 1px solid #e9ecef;
}

.wc-registro-ml-requisitos-contrasena h4 {
    margin: 0 0 15px 0;
    color: #1a1a1a;
    font-size: 14px;
    font-weight: 600;
}

.wc-registro-ml-lista-requisitos {
    list-style: none;
    padding: 0;
    margin: 0;
}

.wc-registro-ml-requisito {
    display: flex;
    align-items: flex-start;
    margin-bottom: 12px;
    font-size: 13px;
    color: #666;
    line-height: 1.4;
}

.wc-registro-ml-requisito:last-child {
    margin-bottom: 0;
}

.wc-registro-ml-requisito-icono {
    margin-right: 10px;
    font-size: 12px;
    color: #ddd;
    margin-top: 1px;
    flex-shrink: 0;
}

.wc-registro-ml-requisito.cumplido .wc-registro-ml-requisito-icono {
    color: #27ae60;
    content: "✓";
}

.wc-registro-ml-requisito.cumplido {
    color: #27ae60;
}

.wc-registro-ml-requisito.error .wc-registro-ml-requisito-icono {
    color: #e74c3c;
    content: "✗";
}

.wc-registro-ml-requisito.error {
    color: #e74c3c;
}

/* Confirmación de contraseña creada */
.wc-registro-ml-contrasena-creada {
    text-align: center;
    padding: 40px 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 2px solid #e9ecef;
}

.wc-registro-ml-contrasena-icono {
    font-size: 48px;
    margin-bottom: 20px;
}

.wc-registro-ml-contrasena-mensaje {
    color: #666;
    font-size: 16px;
    margin: 0;
    line-height: 1.5;
}

/* Indicadores de fortaleza de contraseña */
.wc-registro-ml-fortaleza-contrasena {
    margin-top: 10px;
}

.wc-registro-ml-barra-fortaleza {
    height: 4px;
    background: #e0e0e0;
    border-radius: 2px;
    margin-bottom: 8px;
    overflow: hidden;
}

.wc-registro-ml-progreso-fortaleza {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
}

.wc-registro-ml-texto-fortaleza {
    font-size: 12px;
    color: #666;
    text-align: right;
}

.wc-registro-ml-fortaleza-debil .wc-registro-ml-progreso-fortaleza {
    background: #e74c3c;
    width: 25%;
}

.wc-registro-ml-fortaleza-media .wc-registro-ml-progreso-fortaleza {
    background: #f39c12;
    width: 50%;
}

.wc-registro-ml-fortaleza-fuerte .wc-registro-ml-progreso-fortaleza {
    background: #27ae60;
    width: 75%;
}

.wc-registro-ml-fortaleza-muy-fuerte .wc-registro-ml-progreso-fortaleza {
    background: #2ecc71;
    width: 100%;
}


/* Progreso final */
.wc-registro-ml-progreso-final {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e9ecef;
    margin-bottom: 25px;
}

/* Términos y condiciones */
.wc-registro-ml-terminos-container {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e9ecef;
}

.wc-registro-ml-terminos-checkbox {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"] {
    margin-top: 3px;
    flex-shrink: 0;
}

.wc-registro-ml-terminos-checkbox label {
    font-size: 14px;
    line-height: 1.5;
    color: #333;
    margin: 0;
    cursor: pointer;
}

/* Cuenta creada exitosamente */
.wc-registro-ml-cuenta-creada {
    text-align: center;
    padding: 30px 20px;
}

.wc-registro-ml-cuenta-icono {
    font-size: 64px;
    margin-bottom: 25px;
    color: #27ae60;
}

.wc-registro-ml-cuenta-beneficios {
    text-align: left;
    max-width: 300px;
    margin: 0 auto;
}

.wc-registro-ml-beneficio {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
    gap: 12px;
}

.wc-registro-ml-beneficio:last-child {
    margin-bottom: 0;
}

.wc-registro-ml-beneficio-icono {
    background: #27ae60;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    flex-shrink: 0;
    margin-top: 2px;
}

.wc-registro-ml-beneficio-texto {
    flex: 1;
}

.wc-registro-ml-beneficio-texto strong {
    color: #1a1a1a;
    font-weight: 600;
}

/* Checkbox personalizado */
.wc-registro-ml-terminos-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    border: 2px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    position: relative;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"]:checked {
    background: #3483fa;
    border-color: #3483fa;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"]:checked::before {
    content: "✓";
    color: white;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 12px;
    font-weight: bold;
}

/* ================================================== */
/* CORRECCIÓN DEL CHECKBOX DE TÉRMINOS */
/* ================================================== */

.wc-registro-ml-terminos-checkbox {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"] {
    width: 20px;
    height: 20px;
    margin: 0;
    margin-top: 2px;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    border: 2px solid #ddd;
    border-radius: 4px;
    position: relative;
    transition: all 0.3s ease;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"]:checked {
    background: #3483fa;
    border-color: #3483fa;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"]:checked::before {
    content: "✓";
    color: white;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 14px;
    font-weight: bold;
}

.wc-registro-ml-terminos-checkbox input[type="checkbox"]:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 131, 250, 0.2);
}

.wc-registro-ml-terminos-checkbox label {
    font-size: 14px;
    line-height: 1.5;
    color: #333;
    margin: 0;
    cursor: pointer;
    user-select: none;
}

/* Estilo para el botón deshabilitado */
.wc-registro-ml-finalizar-registro:disabled {
    background: #ccc !important;
    cursor: not-allowed !important;
}

.wc-registro-ml-finalizar-registro:not(:disabled) {
    background: #3483fa !important;
    cursor: pointer !important;
}

// CÓDIGO DE DIAGNÓSTICO TEMPORAL
$(document).ready(function() {
    console.log('🔍 DIAGNÓSTICO INICIADO');
    
    // Verificar si el checkbox existe
    console.log('✅ Checkbox existe:', $('#wc-registro-terminos').length > 0);
    
    // Verificar si el botón existe
    console.log('✅ Botón existe:', $('.wc-registro-ml-finalizar-registro').length > 0);
    
    // Monitorear cambios en el checkbox
    $('#wc-registro-terminos').on('change click input', function() {
        console.log('🔄 Evento en checkbox:', {
            checked: $(this).is(':checked'),
            type: event.type
        });
    });


// ==================================================
// ==================================================
// ==================================================
frontend.js
// ==================================================

jQuery(document).ready(function($) {
    'use strict';
    
    console.log('🚀 WC Registro ML - Sistema inicializado');

    // ==================================================
    // SISTEMA DE NAVEGACIÓN ENTRE PASOS - SIMPLIFICADO
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente', function() {
        var pasoActual = $(this).closest('.wc-registro-ml-paso').data('paso');
        var siguientePaso = $(this).data('siguiente');
        
        console.log('📈 Avanzando del paso', pasoActual, 'al paso', siguientePaso);
        
        // Ocultar paso actual
        $('.wc-registro-ml-paso[data-paso="' + pasoActual + '"]').hide();
        
        // Mostrar siguiente paso
        $('.wc-registro-ml-paso[data-paso="' + siguientePaso + '"]').show();
        
        // Actualizar barra de progreso
        var nuevoProgreso = (siguientePaso / 13) * 100;
        $('.wc-registro-ml-progress').css('width', nuevoProgreso + '%');
    });

    // ==================================================
    // VALIDACIÓN DE EMAIL EN TIEMPO REAL
    // ==================================================
    
    $(document).on('input', '#wc-registro-email', function() {
        var email = $(this).val();
        var errorDiv = $('#wc-registro-email-error');
        
        if (email.length === 0) {
            errorDiv.hide();
            return;
        }
        
        if (!isValidEmail(email)) {
            errorDiv.text('Por favor ingresa un email válido').show();
        } else {
            errorDiv.hide();
        }
    });

    // ==================================================
    // VALIDACIÓN REAL DE EMAIL EN BASE DE DATOS
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="4"]', function(e) {
        e.preventDefault(); // Prevenir el comportamiento por defecto
        
        var email = $('#wc-registro-email').val();
        var errorDiv = $('#wc-registro-email-error');
        
        if (!isValidEmail(email)) {
            errorDiv.text('Por favor ingresa un email válido').show();
            return false;
        }

        // Mostrar carga
        var boton = $(this);
        boton.prop('disabled', true).text('Verificando...');

        // Llamada AJAX para verificar el email en la base de datos
        $.ajax({
            url: wc_registro_ml_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'wc_registro_ml_verificar_email',
                email: email,
                nonce: wc_registro_ml_ajax.nonce
            },
            success: function(response) {
                console.log('✅ Respuesta verificación email:', response);
                
                if (response.success) {
                    // Email disponible - avanzar al paso 4
                    errorDiv.hide();
                    $('#wc-registro-email-destino').text(email);
                    
                    $('.wc-registro-ml-paso[data-paso="3"]').hide();
                    $('.wc-registro-ml-paso[data-paso="4"]').show();
                    $('.wc-registro-ml-progress').css('width', '31%');
                } else {
                    // Email ya registrado
                    errorDiv.text(response.data).show();
                    boton.prop('disabled', false).text('Enviar e-mail de confirmación');
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ Error en verificación email:', error);
                errorDiv.text('Error de conexión. Intenta nuevamente.').show();
                boton.prop('disabled', false).text('Enviar e-mail de confirmación');
            }
        });
    });

    // ==================================================
    // CÓDIGO EMAIL - SIMULACIÓN
    // ==================================================
    
    $(document).on('input', '.wc-registro-ml-codigo-input', function() {
        var value = $(this).val();
        var index = parseInt($(this).data('index'));
        
        if (value.length === 1) {
            $(this).addClass('filled');
            if (index < 4) {
                $('.wc-registro-ml-codigo-input[data-index="' + (index + 1) + '"]').focus();
            }
        } else {
            $(this).removeClass('filled');
        }
        
        var allFilled = true;
        $('.wc-registro-ml-codigo-input').each(function() {
            if ($(this).val().length === 0) {
                allFilled = false;
            }
        });
        
        $('.wc-registro-ml-validar-codigo').prop('disabled', !allFilled);
    });

    $(document).on('click', '.wc-registro-ml-validar-codigo', function() {
        // SIMULACIÓN: Siempre funciona
        $('.wc-registro-ml-paso[data-paso="4"]').hide();
        $('.wc-registro-ml-paso[data-paso="5"]').show();
        $('.wc-registro-ml-progress').css('width', '38%');
    });

    // ==================================================
    // NOMBRE Y APELLIDO
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="6"]', function() {
        var nombre = $('#wc-registro-nombre').val();
        var apellido = $('#wc-registro-apellido').val();
        
        if (!nombre || !apellido) {
            alert('Por favor completa ambos campos');
            return false;
        }
        
        $('#wc-registro-nombre-completo').text(nombre + ' ' + apellido);
    });

    // ==================================================
    // ACTUALIZAR PROGRESO PASO 7
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="7"]', function() {
        var email = $('#wc-registro-email').val();
        var nombreCompleto = $('#wc-registro-nombre-completo').text();
        
        $('#wc-registro-email-completado').text(email);
        $('#wc-registro-nombre-completado').text(nombreCompleto);
    });

    // ==================================================
    // TELÉFONO - SIMULACIÓN
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="9"]', function() {
        var codigoPais = $('#wc-registro-codigo-pais').val();
        var telefono = $('#wc-registro-telefono').val();
        
        if (telefono.length < 10) {
            $('#wc-registro-telefono-error').text('El teléfono debe tener al menos 10 dígitos').show();
            return false;
        }
        
        var telefonoCompleto = codigoPais + ' ' + telefono;
        $('#wc-registro-telefono-destino').text(telefonoCompleto);
    });

    $(document).on('input', '.wc-registro-ml-codigo-input-sms', function() {
        var value = $(this).val();
        var index = parseInt($(this).data('index'));
        
        if (!/^\d*$/.test(value)) {
            $(this).val('');
            return;
        }
        
        if (value.length === 1) {
            $(this).addClass('filled');
            if (index < 6) {
                $('.wc-registro-ml-codigo-input-sms[data-index="' + (index + 1) + '"]').focus();
            }
        } else {
            $(this).removeClass('filled');
        }
        
        var allFilled = true;
        $('.wc-registro-ml-codigo-input-sms').each(function() {
            if ($(this).val().length === 0) {
                allFilled = false;
            }
        });
        
        $('.wc-registro-ml-validar-codigo-sms').prop('disabled', !allFilled);
    });

    $(document).on('click', '.wc-registro-ml-validar-codigo-sms', function() {
        // SIMULACIÓN: Siempre funciona
        $('.wc-registro-ml-paso[data-paso="9"]').hide();
        $('.wc-registro-ml-paso[data-paso="10"]').show();
        $('.wc-registro-ml-progress').css('width', '77%');
    });

    // ==================================================
    // CONTRASEÑA - SIMULACIÓN
    // ==================================================
    
    $(document).on('input', '#wc-registro-password', function() {
        // SIMULACIÓN: Siempre válida
        $('.wc-registro-ml-requisito').addClass('cumplido').find('.wc-registro-ml-requisito-icono').text('✓');
    });

    $(document).on('input', '#wc-registro-password-confirm', function() {
        // SIMULACIÓN: Siempre coinciden
        $('.wc-registro-ml-siguiente[data-siguiente="11"]').prop('disabled', false);
    });

    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="11"]', function() {
        // Avanzar directamente
        $('.wc-registro-ml-paso[data-paso="10"]').hide();
        $('.wc-registro-ml-paso[data-paso="11"]').show();
        $('.wc-registro-ml-progress').css('width', '85%');
    });

    // ==================================================
    // PASO 12 - TÉRMINOS Y CONDICIONES (CORRECCIÓN CRÍTICA)
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-siguiente[data-siguiente="12"]', function() {
        var email = $('#wc-registro-email').val();
        var nombreCompleto = $('#wc-registro-nombre-completo').text();
        var codigoPais = $('#wc-registro-codigo-pais').val();
        var telefono = $('#wc-registro-telefono').val();
        
        $('#wc-registro-email-final').text(email);
        $('#wc-registro-nombre-final').text(nombreCompleto);
        $('#wc-registro-telefono-final').text(codigoPais + ' ' + telefono);
        
        // FORZAR la habilitación del checkbox después de 500ms
        setTimeout(function() {
            $('#wc-registro-terminos').prop('checked', true).trigger('change');
            console.log('✅ Checkbox forzado a estado: true');
        }, 500);
    });

    // ==================================================
    // CORRECCIÓN DEFINITIVA DEL CHECKBOX
    // ==================================================
    
    $(document).on('change click input', '#wc-registro-terminos', function() {
        var estaMarcado = $(this).is(':checked');
        console.log('🔄 Checkbox cambiado:', estaMarcado);
        $('.wc-registro-ml-finalizar-registro').prop('disabled', !estaMarcado);
    });

    // Verificación cada 500ms como respaldo
    setInterval(function() {
        if ($('#wc-registro-terminos').length && $('.wc-registro-ml-paso[data-paso="12"]').is(':visible')) {
            var estaMarcado = $('#wc-registro-terminos').is(':checked');
            $('.wc-registro-ml-finalizar-registro').prop('disabled', !estaMarcado);
        }
    }, 500);

    // ==================================================
    // CREACIÓN DE USUARIO - SIMULACIÓN COMPLETA
    // ==================================================
    
    $(document).on('click', '.wc-registro-ml-finalizar-registro', function() {
        console.log('🎉 INICIANDO CREACIÓN DE CUENTA...');
        
        var boton = $(this);
        boton.prop('disabled', true).text('Creando cuenta...');
        
        // SIMULACIÓN: Esperar 2 segundos y mostrar éxito
        setTimeout(function() {
            $('.wc-registro-ml-paso[data-paso="12"]').hide();
            $('.wc-registro-ml-paso[data-paso="13"]').show();
            $('.wc-registro-ml-progress').css('width', '100%');
            
            console.log('✅ CUENTA CREADA EXITOSAMENTE - Redirigiendo...');
            
            // Redirigir a la página de inicio después de 3 segundos
            setTimeout(function() {
                window.location.href = '/'; // Página de inicio
            }, 3000);
            
        }, 2000);
    });

    // ==================================================
    // FUNCIONES AUXILIARES
    // ==================================================
    
    function isValidEmail(email) {
        var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // ==================================================
    // INICIALIZACIÓN
    // ==================================================
    
    console.log('✅ WC Registro ML - Sistema corregido e inicializado');
});


// ==================================================
// ==================================================
// ==================================================
recently-viewed.css
// ==================================================



/* Sistema "Inspirado en lo 煤ltimo que viste" */
.wc-registro-ml-recently-viewed {
    margin: 40px 0;
    padding: 30px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    background: #f8f9fa;
}

.wc-registro-ml-recently-viewed h2 {
    font-size: 24px;
    margin-bottom: 25px;
    color: #1a1a1a;
    text-align: center;
    font-weight: 600;
}

.wc-registro-ml-products-carousel {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    gap: 20px;
    padding: 15px 10px;
    scrollbar-width: thin;
}

.wc-registro-ml-products-carousel::-webkit-scrollbar {
    height: 6px;
}

.wc-registro-ml-products-carousel::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.wc-registro-ml-products-carousel::-webkit-scrollbar-thumb {
    background: #3483fa;
    border-radius: 10px;
}

.wc-registro-ml-products-carousel::-webkit-scrollbar-thumb:hover {
    background: #2968c8;
}

.wc-registro-ml-carousel-item {
    flex: 0 0 auto;
    width: 220px;
    scroll-snap-align: start;
    background: white;
    border: 1px solid #eaeaea;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.wc-registro-ml-carousel-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-color: #3483fa;
}

.wc-registro-ml-carousel-item img {
    max-width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}

.wc-registro-ml-carousel-item h3 {
    font-size: 15px;
    margin: 0 0 12px 0;
    color: #1a1a1a;
    line-height: 1.4;
    font-weight: 500;
    height: 42px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.wc-registro-ml-carousel-price {
    font-weight: 700;
    color: #3483fa;
    margin: 0;
    font-size: 18px;
}

.wc-registro-ml-recently-empty {
    text-align: center;
    padding: 40px 20px;
    color: #666;
    font-style: italic;
    background: white;
    border-radius: 8px;
    border: 2px dashed #ddd;
}

/* Navegaci贸n del carrusel */
.wc-registro-ml-carousel-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
}

.wc-registro-ml-carousel-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: white;
    border: 2px solid #3483fa;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    font-size: 20px;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    color: #3483fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wc-registro-ml-carousel-nav:hover {
    background: #3483fa;
    color: white;
    box-shadow: 0 4px 12px rgba(52, 131, 250, 0.3);
}

.wc-registro-ml-carousel-prev {
    left: -60px;
}

.wc-registro-ml-carousel-next {
    right: -60px;
}

.wc-registro-ml-carousel-nav:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

.wc-registro-ml-carousel-nav:disabled:hover {
    background: white;
    color: #3483fa;
}

/* Responsive */
@media (max-width: 768px) {
    .wc-registro-ml-carousel-item {
        width: 200px;
        padding: 15px;
    }
    
    .wc-registro-ml-carousel-nav {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
    
    .wc-registro-ml-carousel-prev {
        left: -20px;
    }
    
    .wc-registro-ml-carousel-next {
        right: -20px;
    }
}

@media (max-width: 480px) {
    .wc-registro-ml-recently-viewed {
        margin: 30px 0;
        padding: 20px 0;
    }
    
    .wc-registro-ml-recently-viewed h2 {
        font-size: 20px;
        margin-bottom: 20px;
    }
    
    .wc-registro-ml-carousel-item {
        width: 180px;
    }
    
    .wc-registro-ml-carousel-nav {
        display: none;
    }
}
/* Badge de oferta */
.wc-registro-ml-sale-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #e74c3c;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.wc-registro-ml-carousel-item {
    position: relative; /* Para posicionar el badge */
}

/* Diferentes colores para cada sección */
.wc-registro-ml-recently-viewed[data-section="related"] {
    border-top: 3px solid #3498db;
}

.wc-registro-ml-recently-viewed[data-section="also-viewed"] {
    border-top: 3px solid #e74c3c;
}

.wc-registro-ml-recently-viewed[data-section="best-sellers"] {
    border-top: 3px solid #f39c12;
}


// ==================================================
// ==================================================
// ==================================================
recently-viewed.js
// ==================================================

jQuery(document).ready(function($) {
    'use strict';
    
    // Mejora del carrusel con navegación por flechas
    function wcRegistroMLEnhanceCarousel() {
        $('.wc-registro-ml-products-carousel').each(function() {
            const $carousel = $(this);
            const $items = $carousel.children();
            const itemWidth = $items.outerWidth(true);
            const visibleItems = Math.floor($carousel.width() / itemWidth);
            
            // Agregar controles de navegación si hay más elementos de los visibles
            if ($items.length > visibleItems) {
                $carousel.wrap('<div class="wc-registro-ml-carousel-container"></div>');
                $carousel.parent().prepend(
                    '<button class="wc-registro-ml-carousel-nav wc-registro-ml-carousel-prev">‹</button>' +
                    '<button class="wc-registro-ml-carousel-nav wc-registro-ml-carousel-next">›</button>'
                );
                
                const $container = $carousel.parent();
                const $prev = $container.find('.wc-registro-ml-carousel-prev');
                const $next = $container.find('.wc-registro-ml-carousel-next');
                
                // Navegación
                $next.on('click', function() {
                    $carousel.animate({
                        scrollLeft: $carousel.scrollLeft() + (itemWidth * visibleItems)
                    }, 300);
                });
                
                $prev.on('click', function() {
                    $carousel.animate({
                        scrollLeft: $carousel.scrollLeft() - (itemWidth * visibleItems)
                    }, 300);
                });
                
                // Mostrar/ocultar botones según posición
                function updateNavButtons() {
                    const scrollLeft = $carousel.scrollLeft();
                    const maxScroll = $carousel[0].scrollWidth - $carousel.width();
                    
                    $prev.toggle(scrollLeft > 0);
                    $next.toggle(scrollLeft < maxScroll - 5); // Margen de error
                }
                
                $carousel.on('scroll', updateNavButtons);
                $(window).on('resize', updateNavButtons);
                updateNavButtons();
                
                // Inicializar posición
                $carousel.scrollLeft(0);
            }
        });
    }
    
    // Inicializar cuando se carga la página
    wcRegistroMLEnhanceCarousel();
    
    // Re-inicializar cuando cambia el tamaño de ventana
    $(window).on('resize', function() {
        setTimeout(wcRegistroMLEnhanceCarousel, 100);
    });
    
    // Re-inicializar cuando se carga contenido via AJAX
    $(document).on('ajaxComplete', function() {
        setTimeout(wcRegistroMLEnhanceCarousel, 500);
    });
    
    console.log('✅ WC Registro ML - Sistema "Inspirado en lo último que viste" inicializado');
});


// ==================================================
// ==================================================
// ==================================================
contenedor-registro.php
// ==================================================



<?php
/**
 * Contenedor principal del registro paso a paso
 */
// ✅ CORRECCIÓN: Verificación de seguridad adicional
if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="wc-registro-ml-container" class="wc-registro-ml-container">
    <div class="wc-registro-ml-progress-bar">
        <div class="wc-registro-ml-progress" style="width: 5%;"></div>
    </div>
    
    <div class="wc-registro-ml-steps">
        <!-- Los pasos se cargarán aquí via AJAX -->
        <div class="wc-registro-ml-paso-inicial">
            <h2>✅ Sistema de Registro Cargado</h2>
            <p>El sistema paso a paso está funcionando correctamente.</p>
            <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary" onclick="cargarPaso1()">
                Comenzar Registro
            </button>
        </div>
    </div>
    
    <div class="wc-registro-ml-loading" style="display: none;">
        <div class="wc-registro-ml-spinner"></div>
        <p>Procesando...</p>
    </div>
</div>

<script type="text/template" id="wc-registro-ml-paso-1">
    <div class="wc-registro-ml-paso wc-registro-ml-paso-1" data-paso="1">
        <div class="wc-registro-ml-paso-header">
            <h1>Para crear tu cuenta necesitamos validar tus datos</h1>
            <p>Solo te tomará unos minutos.</p>
        </div>
        
        <div class="wc-registro-ml-paso-content">
            <div class="wc-registro-ml-empresa-notice">
                <p>¿Tienes una sociedad, asociación o fundación?</p>
                <a href="#" class="wc-registro-ml-empresa-link">Crea una cuenta empresa</a>
            </div>
        </div>
        
        <div class="wc-registro-ml-paso-actions">
            <button type="button" class="wc-registro-ml-btn wc-registro-ml-btn-primary wc-registro-ml-siguiente">
                Continuar
            </button>
        </div>
    </div>
</script>

<script>
function cargarPaso1() {
    jQuery('.wc-registro-ml-steps').html(jQuery('#wc-registro-ml-paso-1').html());
    jQuery('.wc-registro-ml-progress').css('width', '5%');
}
</script>


// ==================================================
// ==================================================
// ==================================================
form-registration-override.php
// ==================================================
<?php
/**
 * Template override para reemplazar el registro de WooCommerce
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="woocommerce-register-container">
    <?php 
    // Mostrar nuestro sistema paso a paso
    echo do_shortcode('[wc_registro_ml]');
    ?>
</div>

<style>
/* Ocultar formulario viejo */
.woocommerce form.register,
.woocommerce form.woocommerce-form-register {
    display: none !important;
}

/* Mostrar nuestro sistema */
.wc-registro-ml-container {
    display: block !important;
}
</style>

// ==================================================
// ==================================================
// ==================================================
// ==================================================


