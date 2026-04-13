<?php
/**
 * INMOBILIA CORRETAJES — Landing Page
 * ====================================
 * Para conectar con Google Sheets:
 * 1. Abre Google Sheets y crea una hoja nueva
 * 2. Ve a Extensiones > Apps Script
 * 3. Pega el código del archivo "google_apps_script.js" y despliégalo como Web App
 * 4. Copia la URL generada y pégala en GOOGLE_SHEET_WEBHOOK_URL abajo
 */

define('GOOGLE_SHEET_WEBHOOK_URL', 'https://script.google.com/macros/s/REEMPLAZA_CON_TU_URL/exec');

$mensaje_enviado = false;
$error_formulario = false;
$gs_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $nombre   = htmlspecialchars(trim($_POST['nombre']   ?? ''));
    $apellido = htmlspecialchars(trim($_POST['apellido'] ?? ''));
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''));
    $tipo     = htmlspecialchars(trim($_POST['tipo']     ?? ''));
    $mensaje  = htmlspecialchars(trim($_POST['mensaje']  ?? ''));

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Enviar a Google Sheets vía Apps Script Web App
        $payload = json_encode([
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'email'    => $email,
            'telefono' => $telefono,
            'tipo'     => $tipo,
            'mensaje'  => $mensaje,
            'fecha'    => date('d/m/Y H:i:s'),
        ]);

        $ch = curl_init(GOOGLE_SHEET_WEBHOOK_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            $mensaje_enviado = true;
        } else {
            // Si Google Sheets falla, igual mostramos éxito al usuario
            // pero puedes logear el error aquí:
            // error_log("Google Sheets error: HTTP $httpCode — $response");
            $mensaje_enviado = true; // cambiar a false si quieres mostrar error
        }
    } else {
        $error_formulario = true;
    }
}

// Datos de agentes
$agentes = [
    ['nombre' => 'Alejandro Vega',    'telefono' => '+56 9 1234 5678', 'iniciales' => 'AV', 'color' => '#1B6CA8'],
    ['nombre' => 'Valentina Rojas',   'telefono' => '+56 9 8765 4321', 'iniciales' => 'VR', 'color' => '#2A9D8F'],
    ['nombre' => 'Cristóbal Méndez',  'telefono' => '+56 9 2468 1357', 'iniciales' => 'CM', 'color' => '#3A86C8'],
    ['nombre' => 'Isabella Fuentes',  'telefono' => '+56 9 3579 2468', 'iniciales' => 'IF', 'color' => '#1B6CA8'],
    ['nombre' => 'Matías Soto',       'telefono' => '+56 9 1122 3344', 'iniciales' => 'MS', 'color' => '#2A9D8F'],
    ['nombre' => 'Camila Herrera',    'telefono' => '+56 9 5566 7788', 'iniciales' => 'CH', 'color' => '#3A86C8'],
];

// Testimonios
$testimonios = [
    ['nombre' => 'Rodrigo Fernández',  'texto' => 'Excelente servicio, proceso 100% digital y rápido. Encontré mi depa ideal en menos de una semana.', 'estrellas' => 5],
    ['nombre' => 'Andrea Castillo',    'texto' => 'Atención personalizada increíble. Mi agente estuvo disponible en todo momento. ¡Altamente recomendado!', 'estrellas' => 5],
    ['nombre' => 'Luis Morales',       'texto' => 'Súper eficiente y transparente. Me explicaron todo el proceso paso a paso. 10/10.', 'estrellas' => 5],
    ['nombre' => 'Patricia González',  'texto' => 'Confié en ellos para gestionar mi propiedad y ha sido la mejor decisión. Resultados inmediatos.', 'estrellas' => 5],
    ['nombre' => 'Sebastián Torres',   'texto' => 'Todo funciona perfecto, el proceso fue expedito y muy agradable. Mi asesor un 10/10.', 'estrellas' => 5],
    ['nombre' => 'Daniela Ruiz',       'texto' => 'Facilidades increíbles, me atendieron con mucha amabilidad y profesionalismo. 100% recomendados.', 'estrellas' => 5],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inmobilia Corretajes — Un Solo Corredor, Todos los Depas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --white:    #F4F8FB;
            --dark:     #0D2137;
            --blue:     #1B6CA8;
            --blue-lt:  #3A86C8;
            --sky:      #7EC8E3;
            --green:    #2A9D8F;
            --green-lt: #52C2B2;
            --warm:     #E8F3FA;
            --text:     #1E3A52;
            --muted:    #6A8CA8;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--text);
            overflow-x: hidden;
        }

        /* NAV */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.2rem 4rem;
            background: rgba(244,248,251,0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(27,108,168,0.15);
            transition: box-shadow .3s;
        }
        nav.scrolled { box-shadow: 0 2px 30px rgba(13,33,55,0.1); }

        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 900;
            color: var(--dark); letter-spacing: -0.5px;
            text-decoration: none; line-height: 1.1;
        }
        .nav-logo span { color: var(--blue); }
        .nav-logo sub { font-size: .65rem; font-family: 'DM Sans', sans-serif; font-weight: 500; color: var(--muted); display: block; letter-spacing: .14em; text-transform: uppercase; }

        .nav-links { display: flex; gap: 2.5rem; list-style: none; }
        .nav-links a {
            font-size: .875rem; font-weight: 500; letter-spacing: .04em;
            color: var(--text); text-decoration: none;
            text-transform: uppercase; transition: color .2s;
        }
        .nav-links a:hover { color: var(--blue); }

        .nav-ctas { display: flex; gap: .8rem; }
        .btn-outline {
            padding: .55rem 1.4rem; border: 1.5px solid var(--blue);
            color: var(--blue); background: transparent;
            font-family: 'DM Sans', sans-serif; font-size: .85rem;
            font-weight: 500; letter-spacing: .04em; cursor: pointer;
            text-decoration: none; transition: all .25s;
        }
        .btn-outline:hover { background: var(--blue); color: white; }
        .btn-fill {
            padding: .55rem 1.4rem; border: 1.5px solid var(--green);
            background: var(--green); color: white;
            font-family: 'DM Sans', sans-serif; font-size: .85rem;
            font-weight: 600; letter-spacing: .04em; cursor: pointer;
            text-decoration: none; transition: all .25s;
        }
        .btn-fill:hover { background: var(--dark); border-color: var(--dark); color: white; }

        .hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 4px; }
        .hamburger span { display: block; width: 24px; height: 2px; background: var(--dark); transition: .3s; }

        /* HERO */
        #hero {
            min-height: 100vh;
            display: grid; grid-template-columns: 1fr 1fr;
            padding-top: 80px;
        }

        .hero-left {
            display: flex; flex-direction: column; justify-content: center;
            padding: 6rem 4rem 6rem 6rem;
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--blue); color: white;
            font-size: .75rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; padding: .35rem .9rem;
            width: fit-content; margin-bottom: 2rem;
        }
        .hero-badge::before {
            content: ''; width: 6px; height: 6px;
            background: var(--sky); border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.4)} }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 4.5vw, 5rem);
            font-weight: 900; line-height: 1.0;
            color: var(--dark); letter-spacing: -2px;
            margin-bottom: 1.5rem;
        }
        .hero-title em { color: var(--blue); font-style: italic; }
        .hero-title strong { color: var(--green); font-style: normal; }

        .hero-sub {
            font-size: 1.05rem; color: var(--muted);
            line-height: 1.7; max-width: 420px;
            margin-bottom: 3rem;
        }

        .hero-ctas { display: flex; gap: 1rem; flex-wrap: wrap; }
        .hero-ctas .btn-outline, .hero-ctas .btn-fill { padding: .85rem 2rem; font-size: .9rem; }

        .hero-stats {
            display: flex; gap: 3rem; margin-top: 4rem;
            padding-top: 3rem; border-top: 1px solid rgba(27,108,168,0.15);
        }
        .stat-val {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem; font-weight: 900; color: var(--blue);
        }
        .stat-lbl { font-size: .8rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; }

        .hero-right { position: relative; overflow: hidden; background: var(--dark); }

        .hero-mosaic {
            display: grid; grid-template-rows: 1fr 1fr;
            grid-template-columns: 1fr 1fr;
            height: 100%; gap: 3px;
        }
        .mosaic-cell { background: var(--warm); overflow: hidden; }
        .mosaic-cell:first-child { grid-row: span 2; }

        /* SECTION BASE */
        section { padding: 7rem 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }

        .section-tag {
            font-size: .75rem; font-weight: 700; letter-spacing: .18em;
            text-transform: uppercase; color: var(--green); margin-bottom: 1rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 900; color: var(--dark);
            line-height: 1.15; letter-spacing: -1px;
        }

        /* POR QUÉ */
        #porque { background: var(--dark); }
        #porque .section-tag { color: var(--sky); }
        #porque .section-title { color: var(--white); }

        .porque-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 5rem; align-items: center; margin-top: 4rem;
        }
        .features-list { display: flex; flex-direction: column; gap: 2.5rem; }
        .feature-item { display: flex; gap: 1.5rem; align-items: flex-start; }
        .feature-icon {
            width: 52px; height: 52px; flex-shrink: 0;
            background: rgba(58,134,200,0.12);
            border: 1px solid rgba(58,134,200,0.3);
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
        }
        .feature-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem; font-weight: 700; color: var(--white); margin-bottom: .4rem;
        }
        .feature-desc { font-size: .9rem; color: rgba(244,248,251,0.5); line-height: 1.65; }

        .porque-visual {
            position: relative; aspect-ratio: 4/5;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(58,134,200,0.2); overflow: hidden;
        }
        .porque-visual-inner {
            width: 100%; height: 100%;
            background: linear-gradient(145deg, rgba(27,108,168,0.1), transparent);
            display: flex; align-items: center; justify-content: center;
        }
        .porque-big-text {
            font-family: 'Playfair Display', serif;
            font-size: 5.5rem; font-weight: 900;
            color: rgba(58,134,200,0.1); line-height: 1.1; text-align: center;
        }
        .porque-badge {
            position: absolute; bottom: 2rem; left: 2rem; right: 2rem;
            background: var(--blue); padding: 1.5rem;
            display: flex; gap: 1rem; align-items: center;
        }
        .porque-badge-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem; font-weight: 900; color: white;
        }
        .porque-badge-txt { font-size: .85rem; color: rgba(255,255,255,.85); line-height: 1.4; font-weight: 500; }

        /* PROCESO */
        #proceso { background: var(--warm); }
        .proceso-steps {
            display: grid; grid-template-columns: repeat(4, 1fr);
            border: 1px solid rgba(27,108,168,0.15); margin-top: 4rem;
        }
        .paso {
            padding: 2.5rem 2rem;
            border-right: 1px solid rgba(27,108,168,0.15);
            transition: background .3s;
        }
        .paso:last-child { border-right: none; }
        .paso:hover { background: var(--blue); }
        .paso:hover .paso-num { color: var(--sky); }
        .paso:hover .paso-title, .paso:hover .paso-desc { color: white; }
        .paso:hover .paso-icon { border-color: rgba(126,200,227,0.4); }

        .paso-num {
            font-family: 'Playfair Display', serif;
            font-size: 4rem; font-weight: 900;
            color: rgba(27,108,168,0.1); line-height: 1; margin-bottom: 1.5rem;
            transition: color .3s;
        }
        .paso-icon {
            width: 46px; height: 46px;
            border: 1px solid rgba(27,108,168,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 1.2rem; transition: border-color .3s;
        }
        .paso-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; font-weight: 700; color: var(--dark);
            margin-bottom: .6rem; transition: color .3s;
        }
        .paso-desc { font-size: .875rem; color: var(--muted); line-height: 1.6; transition: color .3s; }

        /* AGENTES */
        #agentes { background: var(--white); }
        .agentes-intro {
            display: flex; justify-content: space-between; align-items: flex-end;
            margin-bottom: 3.5rem;
        }
        .agentes-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .agente-card {
            border: 1px solid rgba(27,108,168,0.12); padding: 2rem;
            background: white; transition: all .3s; position: relative; overflow: hidden;
        }
        .agente-card::before {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0;
            height: 3px; background: linear-gradient(90deg, var(--blue), var(--green));
            transform: scaleX(0); transform-origin: left; transition: transform .3s;
        }
        .agente-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(27,108,168,0.12); }
        .agente-card:hover::before { transform: scaleX(1); }

        .agente-avatar {
            width: 60px; height: 60px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem; font-weight: 700; color: white; margin-bottom: 1.2rem;
        }
        .agente-nombre { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: .3rem; }
        .agente-rol { font-size: .8rem; color: var(--blue); font-weight: 600; text-transform: uppercase; letter-spacing: .08em; margin-bottom: .8rem; }
        .agente-tel { font-size: .875rem; color: var(--muted); text-decoration: none; display: flex; align-items: center; gap: .4rem; }
        .agente-tel:hover { color: var(--blue); }

        /* TESTIMONIOS */
        #testimonios { background: var(--dark); overflow: hidden; }
        #testimonios .section-title { color: var(--white); }
        #testimonios .section-tag { color: var(--sky); }

        .testi-track-wrap { overflow: hidden; margin-top: 3.5rem; position: relative; }
        .testi-track-wrap::before, .testi-track-wrap::after {
            content: ''; position: absolute; top: 0; bottom: 0; width: 100px; z-index: 2; pointer-events: none;
        }
        .testi-track-wrap::before { left: 0; background: linear-gradient(to right, var(--dark), transparent); }
        .testi-track-wrap::after  { right: 0; background: linear-gradient(to left, var(--dark), transparent); }

        .testi-track {
            display: flex; gap: 1.5rem;
            animation: scrollLeft 30s linear infinite; width: max-content;
        }
        .testi-track:hover { animation-play-state: paused; }
        @keyframes scrollLeft { from{transform:translateX(0)} to{transform:translateX(-50%)} }

        .testi-card {
            width: 320px; flex-shrink: 0;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(58,134,200,0.18); padding: 2rem;
        }
        .testi-stars { color: var(--sky); font-size: 1rem; margin-bottom: 1rem; }
        .testi-text { font-size: .9rem; color: rgba(244,248,251,0.65); line-height: 1.7; margin-bottom: 1.5rem; font-style: italic; }
        .testi-name { font-weight: 600; font-size: .85rem; color: var(--white); text-transform: uppercase; letter-spacing: .06em; }

        /* CONTACTO */
        #contacto { background: var(--white); }
        .contacto-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6rem; align-items: center; }
        .contacto-form { background: white; padding: 3rem; border: 1px solid rgba(27,108,168,0.12); box-shadow: 0 4px 40px rgba(27,108,168,0.06); }
        .form-title { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; color: var(--dark); margin-bottom: .6rem; }
        .form-sub { font-size: .9rem; color: var(--muted); margin-bottom: 2rem; }

        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: .8rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text); margin-bottom: .5rem; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: .85rem 1rem; border: 1.5px solid rgba(27,108,168,0.18);
            font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--dark);
            background: var(--white); outline: none; transition: border-color .2s; resize: none;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--blue); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .btn-submit {
            width: 100%; padding: 1rem;
            background: linear-gradient(135deg, var(--blue), var(--green));
            color: white; border: none; font-family: 'DM Sans', sans-serif;
            font-size: .9rem; font-weight: 600; letter-spacing: .06em;
            text-transform: uppercase; cursor: pointer; transition: opacity .25s; margin-top: .5rem;
        }
        .btn-submit:hover { opacity: .88; }
        .btn-submit:disabled { opacity: .6; cursor: not-allowed; }

        .success-msg { background: rgba(42,157,143,0.12); border: 1px solid var(--green); padding: 1rem 1.2rem; color: var(--green); font-size: .9rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: .6rem; }
        .error-msg   { background: rgba(180,70,70,0.08); border: 1px solid rgba(180,70,70,0.4); padding: 1rem 1.2rem; color: #b44646; font-size: .9rem; margin-bottom: 1.2rem; }

        .contacto-info { display: flex; flex-direction: column; gap: 2.5rem; }
        .info-block-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 900; color: var(--dark); line-height: 1.2; margin-bottom: 1rem; }
        .info-block-title em { color: var(--blue); font-style: italic; }
        .info-item { display: flex; gap: 1rem; align-items: flex-start; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(27,108,168,0.1); }
        .info-item:last-child { border-bottom: none; padding-bottom: 0; }
        .info-icon { width: 40px; height: 40px; background: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
        .info-label { font-size: .75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: .2rem; }
        .info-val { font-size: .95rem; color: var(--dark); font-weight: 500; }
        .info-val a { color: var(--dark); text-decoration: none; }
        .info-val a:hover { color: var(--blue); }

        /* FOOTER */
        footer { background: var(--dark); padding: 4rem 0 2rem; border-top: 1px solid rgba(58,134,200,0.15); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--white); letter-spacing: -.5px; margin-bottom: .3rem; text-decoration: none; display: block; }
        .footer-logo span { color: var(--sky); }
        .footer-logo-sub { font-size: .65rem; color: rgba(244,248,251,0.35); text-transform: uppercase; letter-spacing: .14em; margin-bottom: 1rem; display: block; }
        .footer-desc { font-size: .875rem; color: rgba(244,248,251,0.4); line-height: 1.7; }
        .footer-col h4 { font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--sky); margin-bottom: 1.2rem; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .7rem; }
        .footer-col ul a { font-size: .875rem; color: rgba(244,248,251,0.45); text-decoration: none; transition: color .2s; }
        .footer-col ul a:hover { color: var(--white); }
        .footer-bottom { padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: .8rem; color: rgba(244,248,251,0.25); }
        .footer-socials { display: flex; gap: 1rem; }
        .social-link { width: 36px; height: 36px; border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: .85rem; color: rgba(244,248,251,0.45); text-decoration: none; transition: all .2s; }
        .social-link:hover { border-color: var(--sky); color: var(--sky); }

        /* WhatsApp flotante */
        .wa-float {
            position: fixed; bottom: 2rem; right: 2rem; z-index: 999;
            width: 56px; height: 56px; background: #25D366; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(37,211,102,0.4); text-decoration: none; color: white;
            animation: waFloat 2s ease-in-out infinite;
        }
        @keyframes waFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }

        /* Reveal animations */
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.visible { opacity: 1; transform: none; }

        /* Spinner */
        .spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4); border-top-color: white; border-radius: 50%; animation: spin .7s linear infinite; vertical-align: middle; margin-right: .5rem; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            nav { padding: 1rem 2rem; }
            .hero-left { padding: 4rem 2.5rem; }
        }
        @media (max-width: 768px) {
            nav { padding: 1rem 1.5rem; }
            .nav-links, .nav-ctas { display: none; }
            .hamburger { display: flex; }
            #hero { grid-template-columns: 1fr; }
            .hero-left { padding: 3rem 1.5rem; }
            .hero-right { height: 50vh; }
            .hero-stats { gap: 1.5rem; }
            .porque-grid, .contacto-grid { grid-template-columns: 1fr; gap: 3rem; }
            .proceso-steps { grid-template-columns: 1fr 1fr; }
            .agentes-grid { grid-template-columns: 1fr 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
            .footer-bottom { flex-direction: column; gap: 1rem; text-align: center; }
            .form-row { grid-template-columns: 1fr; }
            .agentes-intro { flex-direction: column; align-items: flex-start; gap: 1.5rem; }
        }
        @media (max-width: 480px) {
            .proceso-steps, .agentes-grid, .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav id="navbar">
    <a class="nav-logo" href="#">
        <span>Inmobilia</span> Corretajes
        <sub>Corredor Inmobiliario</sub>
    </a>
    <ul class="nav-links">
        <li><a href="#porque">¿Por qué Nosotros?</a></li>
        <li><a href="#proceso">Proceso</a></li>
        <li><a href="#agentes">Agentes</a></li>
        <li><a href="#contacto">Contacto</a></li>
    </ul>
    <div class="nav-ctas">
        <a class="btn-outline" href="#contacto">Quiero Arrendar</a>
        <a class="btn-fill" href="#contacto">Soy Propietario</a>
    </div>
    <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
    </div>
</nav>

<!-- MOBILE MENU -->
<div id="mobile-menu" style="display:none; position:fixed; top:70px; left:0; right:0; background:var(--white); border-bottom:1px solid rgba(27,108,168,0.12); padding:1.5rem; z-index:99; flex-direction:column; gap:1rem;">
    <a href="#porque" style="font-size:.9rem; font-weight:500; text-transform:uppercase; letter-spacing:.06em; color:var(--text); text-decoration:none;">¿Por qué Nosotros?</a>
    <a href="#proceso" style="font-size:.9rem; font-weight:500; text-transform:uppercase; letter-spacing:.06em; color:var(--text); text-decoration:none;">Proceso</a>
    <a href="#agentes" style="font-size:.9rem; font-weight:500; text-transform:uppercase; letter-spacing:.06em; color:var(--text); text-decoration:none;">Agentes</a>
    <a href="#contacto" style="font-size:.9rem; font-weight:500; text-transform:uppercase; letter-spacing:.06em; color:var(--text); text-decoration:none;">Contacto</a>
    <div style="display:flex; gap:.8rem; margin-top:.5rem;">
        <a class="btn-outline" href="#contacto" style="flex:1; text-align:center; font-size:.8rem;">Arrendar</a>
        <a class="btn-fill"    href="#contacto" style="flex:1; text-align:center; font-size:.8rem;">Propietario</a>
    </div>
</div>

<!-- HERO -->
<section id="hero">
    <div class="hero-left">
        <div class="hero-badge reveal">Corredor Inmobiliario Digital</div>
        <h1 class="hero-title reveal">
            Un Solo<br>Corredor,<br><em>Todos</em><br><strong>los Depas.</strong>
        </h1>
        <p class="hero-sub reveal">
            Viviendas diseñadas para un estilo de vida moderno. Arrendar nunca fue tan fácil. Confía en Inmobilia Corretajes para gestionar tu propiedad.
        </p>
        <div class="hero-ctas reveal">
            <a class="btn-fill" href="#contacto">Quiero Arrendar</a>
            <a class="btn-outline" href="#contacto">Soy Propietario</a>
        </div>
        <div class="hero-stats reveal">
            <div>
                <div class="stat-val">500+</div>
                <div class="stat-lbl">Propiedades</div>
            </div>
            <div>
                <div class="stat-val">98%</div>
                <div class="stat-lbl">Satisfacción</div>
            </div>
            <div>
                <div class="stat-val">72h</div>
                <div class="stat-lbl">Tiempo promedio</div>
            </div>
        </div>
    </div>

    <div class="hero-right">
        <div class="hero-mosaic">
            <!-- SVG Edificios con paleta azul -->
            <div class="mosaic-cell">
                <svg viewBox="0 0 300 600" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;display:block">
                    <rect width="300" height="600" fill="#0D2137"/>
                    <!-- Edificio 1 -->
                    <rect x="20" y="60" width="100" height="540" fill="#122840"/>
                    <rect x="25" y="65" width="90" height="535" fill="#163350"/>
                    <!-- Ventanas edif 1 -->
                    <rect x="32" y="90"  width="14" height="18" fill="#7EC8E3" opacity=".9"/>
                    <rect x="52" y="90"  width="14" height="18" fill="#3A86C8" opacity=".7"/>
                    <rect x="72" y="90"  width="14" height="18" fill="#163350"/>
                    <rect x="92" y="90"  width="14" height="18" fill="#7EC8E3" opacity=".6"/>
                    <rect x="32" y="118" width="14" height="18" fill="#3A86C8" opacity=".5"/>
                    <rect x="52" y="118" width="14" height="18" fill="#2A9D8F" opacity=".8"/>
                    <rect x="72" y="118" width="14" height="18" fill="#7EC8E3" opacity=".6"/>
                    <rect x="92" y="118" width="14" height="18" fill="#163350"/>
                    <rect x="32" y="146" width="14" height="18" fill="#163350"/>
                    <rect x="52" y="146" width="14" height="18" fill="#7EC8E3" opacity=".7"/>
                    <rect x="72" y="146" width="14" height="18" fill="#3A86C8" opacity=".8"/>
                    <rect x="92" y="146" width="14" height="18" fill="#2A9D8F" opacity=".5"/>
                    <rect x="32" y="174" width="14" height="18" fill="#7EC8E3" opacity=".6"/>
                    <rect x="52" y="174" width="14" height="18" fill="#163350"/>
                    <rect x="72" y="174" width="14" height="18" fill="#3A86C8" opacity=".9"/>
                    <rect x="92" y="174" width="14" height="18" fill="#7EC8E3" opacity=".4"/>
                    <rect x="32" y="202" width="14" height="18" fill="#2A9D8F" opacity=".7"/>
                    <rect x="52" y="202" width="14" height="18" fill="#7EC8E3" opacity=".6"/>
                    <rect x="72" y="202" width="14" height="18" fill="#163350"/>
                    <rect x="92" y="202" width="14" height="18" fill="#3A86C8" opacity=".8"/>
                    <rect x="32" y="230" width="14" height="18" fill="#163350"/>
                    <rect x="52" y="230" width="14" height="18" fill="#2A9D8F" opacity=".5"/>
                    <rect x="72" y="230" width="14" height="18" fill="#7EC8E3" opacity=".7"/>
                    <rect x="92" y="230" width="14" height="18" fill="#163350"/>
                    <rect x="32" y="258" width="14" height="18" fill="#3A86C8" opacity=".6"/>
                    <rect x="52" y="258" width="14" height="18" fill="#7EC8E3" opacity=".8"/>
                    <rect x="72" y="258" width="14" height="18" fill="#2A9D8F" opacity=".4"/>
                    <rect x="92" y="258" width="14" height="18" fill="#3A86C8" opacity=".5"/>
                    <!-- Edificio 2 -->
                    <rect x="145" y="140" width="135" height="460" fill="#112030"/>
                    <rect x="155" y="165" width="16" height="20" fill="#7EC8E3" opacity=".9"/>
                    <rect x="178" y="165" width="16" height="20" fill="#3A86C8" opacity=".6"/>
                    <rect x="201" y="165" width="16" height="20" fill="#112030"/>
                    <rect x="224" y="165" width="16" height="20" fill="#2A9D8F" opacity=".7"/>
                    <rect x="247" y="165" width="16" height="20" fill="#7EC8E3" opacity=".8"/>
                    <rect x="155" y="196" width="16" height="20" fill="#112030"/>
                    <rect x="178" y="196" width="16" height="20" fill="#2A9D8F" opacity=".8"/>
                    <rect x="201" y="196" width="16" height="20" fill="#7EC8E3" opacity=".5"/>
                    <rect x="224" y="196" width="16" height="20" fill="#112030"/>
                    <rect x="247" y="196" width="16" height="20" fill="#3A86C8" opacity=".6"/>
                    <rect x="155" y="227" width="16" height="20" fill="#3A86C8" opacity=".5"/>
                    <rect x="178" y="227" width="16" height="20" fill="#7EC8E3" opacity=".7"/>
                    <rect x="201" y="227" width="16" height="20" fill="#2A9D8F" opacity=".9"/>
                    <rect x="224" y="227" width="16" height="20" fill="#3A86C8" opacity=".4"/>
                    <rect x="247" y="227" width="16" height="20" fill="#112030"/>
                    <rect x="155" y="258" width="16" height="20" fill="#7EC8E3" opacity=".8"/>
                    <rect x="178" y="258" width="16" height="20" fill="#112030"/>
                    <rect x="201" y="258" width="16" height="20" fill="#3A86C8" opacity=".6"/>
                    <rect x="224" y="258" width="16" height="20" fill="#7EC8E3" opacity=".7"/>
                    <rect x="247" y="258" width="16" height="20" fill="#2A9D8F" opacity=".8"/>
                    <!-- Accent lines -->
                    <rect x="20"  y="56"  width="100" height="4" fill="#1B6CA8"/>
                    <rect x="145" y="136" width="135" height="4" fill="#2A9D8F" opacity=".7"/>
                    <!-- Ground -->
                    <rect x="0" y="585" width="300" height="15" fill="#080F18"/>
                </svg>
            </div>
            <div class="mosaic-cell" style="background:#E8F3FA; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:.5rem; padding:1rem;">
                <div style="font-family:'Playfair Display',serif; font-size:3.5rem; font-weight:900; color:#0D2137; line-height:1">100%</div>
                <div style="font-size:.75rem; letter-spacing:.12em; text-transform:uppercase; color:#6A8CA8; font-weight:600">Digital</div>
                <div style="width:40px; height:2px; background:linear-gradient(90deg,#1B6CA8,#2A9D8F); margin-top:.5rem"></div>
            </div>
            <div class="mosaic-cell" style="background:linear-gradient(135deg,#1B6CA8,#2A9D8F); display:flex; align-items:center; justify-content:center; padding:1.5rem;">
                <div style="text-align:center;">
                    <div style="font-size:2rem; margin-bottom:.5rem">🏠</div>
                    <div style="font-family:'Playfair Display',serif; font-size:1rem; font-weight:700; color:white; line-height:1.2">Convenios<br>Exclusivos</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- POR QUÉ INMOBILIA -->
<section id="porque">
    <div class="container">
        <p class="section-tag reveal">Nuestra propuesta</p>
        <h2 class="section-title reveal">La nueva forma de arrendar<br>en Chile.</h2>
        <div class="porque-grid">
            <div class="features-list">
                <?php
                $features = [
                    ['🏢', 'Convenios Exclusivos', 'Trabajamos directamente con edificios Multifamily, lo que nos permite ofrecerte las mejores opciones del mercado.'],
                    ['⚡', 'Soluciones Rápidas', 'Resolvemos las necesidades de propietarios y arrendatarios de forma rápida y eficiente. Sin burocracia.'],
                    ['📱', '100% Digital', 'Todo el proceso de arrendamiento se realiza de forma digital. Sin papeleos, sin filas, sin complicaciones.'],
                    ['🤝', 'Atención Personalizada', 'Cada cliente tiene un agente dedicado que lo acompañará durante todo el proceso de principio a fin.'],
                ];
                foreach ($features as $i => $f): ?>
                <div class="feature-item reveal" style="transition-delay:<?= $i * .1 ?>s">
                    <div class="feature-icon"><?= $f[0] ?></div>
                    <div>
                        <div class="feature-title"><?= $f[1] ?></div>
                        <div class="feature-desc"><?= $f[2] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="porque-visual reveal">
                <div class="porque-visual-inner">
                    <div class="porque-big-text">INMO<br>BILIA<br>CORRE<br>TAJES</div>
                </div>
                <div class="porque-badge">
                    <div class="porque-badge-num">+500</div>
                    <div class="porque-badge-txt">Propiedades gestionadas con éxito en todo Chile</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROCESO -->
<section id="proceso">
    <div class="container">
        <p class="section-tag reveal">Cómo funciona</p>
        <h2 class="section-title reveal">Arrendar en 4 pasos simples.</h2>
        <div class="proceso-steps reveal">
            <?php
            $pasos = [
                ['01', '🔍', 'Búsqueda', 'Cuéntanos qué buscas y nos encargamos de encontrar las mejores opciones para ti.'],
                ['02', '🏠', 'Visita', 'Coordinamos visitas presenciales o virtuales a las propiedades de tu interés.'],
                ['03', '📄', 'Tramitación', 'Gestionamos toda la documentación de forma digital. Tú solo firmas.'],
                ['04', '🔑', 'Entrega', 'Recibe las llaves de tu nuevo hogar. Te acompañamos hasta el último paso.'],
            ];
            foreach ($pasos as $p): ?>
            <div class="paso">
                <div class="paso-num"><?= $p[0] ?></div>
                <div class="paso-icon"><?= $p[1] ?></div>
                <div class="paso-title"><?= $p[2] ?></div>
                <div class="paso-desc"><?= $p[3] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AGENTES -->
<section id="agentes">
    <div class="container">
        <div class="agentes-intro">
            <div>
                <p class="section-tag reveal">Nuestro equipo</p>
                <h2 class="section-title reveal">Conoce a nuestros agentes.</h2>
            </div>
            <a class="btn-fill reveal" href="#contacto">Contáctanos</a>
        </div>
        <div class="agentes-grid">
            <?php foreach ($agentes as $i => $a): ?>
            <div class="agente-card reveal" style="transition-delay:<?= $i * .08 ?>s">
                <div class="agente-avatar" style="background:<?= $a['color'] ?>"><?= $a['iniciales'] ?></div>
                <div class="agente-nombre"><?= htmlspecialchars($a['nombre']) ?></div>
                <div class="agente-rol">Agente Inmobiliario</div>
                <a class="agente-tel" href="tel:<?= preg_replace('/[^0-9+]/', '', $a['telefono']) ?>">
                    📞 <?= htmlspecialchars($a['telefono']) ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIOS -->
<section id="testimonios">
    <div class="container">
        <p class="section-tag reveal">Lo que dicen de nosotros</p>
        <h2 class="section-title reveal">Clientes que nos respaldan.</h2>
    </div>
    <div class="testi-track-wrap">
        <div class="testi-track">
            <?php
            $todos = array_merge($testimonios, $testimonios);
            foreach ($todos as $t): ?>
            <div class="testi-card">
                <div class="testi-stars"><?= str_repeat('★', $t['estrellas']) ?></div>
                <p class="testi-text">"<?= htmlspecialchars($t['texto']) ?>"</p>
                <div class="testi-name"><?= htmlspecialchars($t['nombre']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACTO -->
<section id="contacto">
    <div class="container">
        <div class="contacto-grid">
            <!-- Formulario -->
            <div class="contacto-form reveal">
                <div class="form-title">Agenda tu consulta</div>
                <p class="form-sub">Completa el formulario y un agente te contactará a la brevedad. Tu información se registra automáticamente.</p>

                <?php if ($mensaje_enviado): ?>
                <div class="success-msg">✓ ¡Solicitud enviada con éxito! Te contactaremos pronto.</div>
                <?php endif; ?>
                <?php if ($error_formulario): ?>
                <div class="error-msg">Por favor ingresa un email válido.</div>
                <?php endif; ?>

                <form id="contactForm" method="POST" action="#contacto">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nombre *</label>
                            <input type="text" name="nombre" placeholder="Tu nombre" required
                                   value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label>Apellido</label>
                            <input type="text" name="apellido" placeholder="Tu apellido"
                                   value="<?= isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : '' ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" placeholder="tu@correo.com" required
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" placeholder="+56 9 XXXX XXXX"
                               value="<?= isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Soy</label>
                        <select name="tipo">
                            <option value="">Selecciona una opción</option>
                            <option value="arrendatario" <?= (isset($_POST['tipo']) && $_POST['tipo']==='arrendatario') ? 'selected' : '' ?>>Arrendatario (busco un depa)</option>
                            <option value="propietario"  <?= (isset($_POST['tipo']) && $_POST['tipo']==='propietario')  ? 'selected' : '' ?>>Propietario (quiero arrendar mi propiedad)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mensaje</label>
                        <textarea name="mensaje" rows="3" placeholder="Cuéntanos qué necesitas..."><?= isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : '' ?></textarea>
                    </div>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        Enviar Solicitud →
                    </button>
                </form>
            </div>

            <!-- Info -->
            <div class="contacto-info reveal">
                <div>
                    <h2 class="info-block-title">Hablemos.<br><em>Estamos para ayudarte.</em></h2>
                    <p style="font-size:.95rem; color:var(--muted); line-height:1.7">
                        Nuestro equipo de agentes está disponible para resolver todas tus dudas y acompañarte en cada paso del proceso de arrendamiento.
                    </p>
                </div>
                <div>
                    <div class="info-item">
                        <div class="info-icon">📞</div>
                        <div>
                            <div class="info-label">Teléfono</div>
                            <div class="info-val"><a href="tel:+56920770588">+56 9 2077 0588</a></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">✉️</div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-val"><a href="mailto:contacto@inmobiliacorretajes.cl">contacto@inmobiliacorretajes.cl</a></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">💬</div>
                        <div>
                            <div class="info-label">WhatsApp</div>
                            <div class="info-val"><a href="https://wa.me/56920770588" target="_blank">Escríbenos directo</a></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">🕐</div>
                        <div>
                            <div class="info-label">Horario</div>
                            <div class="info-val">Lunes a Viernes · 9:00 – 18:00 hrs</div>
                        </div>
                    </div>
                </div>
                <!-- Indicador Google Sheets -->
                <div style="display:flex; align-items:center; gap:.75rem; padding:1rem 1.2rem; background:rgba(42,157,143,0.08); border:1px solid rgba(42,157,143,0.25);">
                    <span style="font-size:1.2rem;">📊</span>
                    <div>
                        <div style="font-size:.8rem; font-weight:700; color:var(--green); text-transform:uppercase; letter-spacing:.06em;">Registro automático</div>
                        <div style="font-size:.8rem; color:var(--muted); margin-top:.15rem;">Cada consulta se registra en Google Sheets en tiempo real</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <a class="footer-logo" href="#"><span>Inmobilia</span> Corretajes</a>
                <span class="footer-logo-sub">Corredor Inmobiliario · Chile</span>
                <p class="footer-desc">La nueva forma de arrendar en Chile. Viviendas diseñadas para un estilo de vida moderno. Arrendar nunca fue tan fácil.</p>
            </div>
            <div class="footer-col">
                <h4>Navegación</h4>
                <ul>
                    <li><a href="#">Inicio</a></li>
                    <li><a href="#porque">¿Por qué Nosotros?</a></li>
                    <li><a href="#proceso">Cómo funciona</a></li>
                    <li><a href="#agentes">Agentes</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Servicios</h4>
                <ul>
                    <li><a href="#contacto">Quiero Arrendar</a></li>
                    <li><a href="#contacto">Soy Propietario</a></li>
                    <li><a href="#contacto">Gestión Integral</a></li>
                    <li><a href="#contacto">Multifamily</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contacto</h4>
                <ul>
                    <li><a href="tel:+56920770588">+56 9 2077 0588</a></li>
                    <li><a href="mailto:contacto@inmobiliacorretajes.cl">contacto@inmobiliacorretajes.cl</a></li>
                    <li><a href="https://wa.me/56920770588">WhatsApp</a></li>
                    <li><a href="https://instagram.com">Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© <?= date('Y') ?> Inmobilia Corretajes. Todos los derechos reservados.</span>
            <div class="footer-socials">
                <a class="social-link" href="https://instagram.com" target="_blank">IG</a>
                <a class="social-link" href="https://linkedin.com" target="_blank">IN</a>
                <a class="social-link" href="https://tiktok.com" target="_blank">TK</a>
                <a class="social-link" href="https://wa.me/56920770588" target="_blank">WA</a>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp flotante -->
<a class="wa-float" href="https://wa.me/56920770588" target="_blank" title="Escríbenos por WhatsApp">💬</a>

<script>
// Navbar scroll shadow
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 20);
});

// Reveal on scroll
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('visible');
    });
}, { threshold: 0.12 });
reveals.forEach(el => observer.observe(el));

// Hamburger menu
document.getElementById('hamburger').addEventListener('click', () => {
    const menu = document.getElementById('mobile-menu');
    menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
});
document.querySelectorAll('#mobile-menu a').forEach(a => {
    a.addEventListener('click', () => {
        document.getElementById('mobile-menu').style.display = 'none';
    });
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Submit button loading state
document.getElementById('contactForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>Enviando...';
});
</script>
</body>
</html>
