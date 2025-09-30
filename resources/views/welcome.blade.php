<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIT PRO | Tu Gimnasio - ¡Empieza Hoy!</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
     :root {
    --color-principal: #FF5722; 
    --color-fondo: #1a1a1a;    
    --color-texto: #f0f0f0;    
    --color-acento: #00bcd4;   
}

body {
    font-family: 'Arial', sans-serif;
    line-height: 1.6;
    background-color: var(--color-fondo);
    color: var(--color-texto);
    margin: 0;
    padding: 0;
}


h1, h2, h3 {
    margin-bottom: 0.5em;
    color: white;
}

a {
    text-decoration: none;
    color: var(--color-principal);
}

.btn-cta {
    display: inline-block;
    background-color: var(--color-principal);
    color: white;
    padding: 12px 25px;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.btn-cta:hover {
    background-color: #e64a19; 
}

.btn-outline {
    border: 2px solid var(--color-texto);
    padding: 8px 15px;
    border-radius: 5px;
    color: var(--color-texto) !important;
}


.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 5%;
    background-color: var(--color-fondo);
    border-bottom: 1px solid #333;
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 1.8em;
    font-weight: 900;
    color: var(--color-principal);
}

.nav a {
    margin-left: 25px;
    font-weight: 500;
    color: var(--color-texto);
}


.hero {
    background-image: url('https://via.placeholder.com/1920x800/222222/FFFFFF?text=IMAGEN+DE+ALTO+IMPACTO+DEL+GIMNASIO'); 
    background-size: cover;
    background-position: center;
    height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

.hero::before { 
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
}

.hero h1 {
    font-size: 3.5em;
    margin-bottom: 10px;
    text-transform: uppercase;
    line-height: 1.1;
}

.hero p {
    font-size: 1.4em;
    margin-bottom: 30px;
    color: #ccc;
}


section {
    padding: 60px 5%;
    text-align: center;
}

.clases {
    background-color: #222;
}

.membresias {
    background-color: #333;
}


.clases h2, .membresias h2 {
    font-size: 2.5em;
    margin-bottom: 40px;
    color: var(--color-principal);
}

.clases-grid {
    display: flex;
    justify-content: space-around;
    gap: 20px;
}

.clase-card {
    flex-basis: 30%;
    padding: 30px;
    background-color: #1a1a1a;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
    transition: transform 0.3s;
}

.clase-card:hover {
    transform: translateY(-5px);
    border-top: 3px solid var(--color-acento);
}


.planes-grid {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
}

.plan-card {
    background-color: #2a2a2a;
    padding: 30px;
    border-radius: 10px;
    width: 300px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.6);
}

.plan-card h3 {
    color: var(--color-acento);
    font-size: 1.8em;
}

.plan-card .precio {
    font-size: 2.5em;
    font-weight: bold;
    color: white;
    margin: 15px 0;
}

.plan-card.destacado {
    background-color: var(--color-principal);
    border: 3px solid white;
    transform: scale(1.05);
}

.plan-card.destacado h3, .plan-card.destacado .precio {
    color: white;
}

/* CTA FINAL */
.cta-final {
    background-color: #222;
    padding: 80px 5%;
    border-top: 5px solid var(--color-acento);
}

.cta-final h2 {
    font-size: 2.8em;
    color: white;
    margin-bottom: 15px;
}


.footer {
    background-color: #0d0d0d;
    text-align: center;
    padding: 20px;
    font-size: 0.9em;
    color: #999;
}


@media (max-width: 900px) {
    .clases-grid, .planes-grid {
        flex-direction: column;
        align-items: center;
    }
    .clase-card, .plan-card {
        width: 80%;
        margin-bottom: 20px;
    }
}

@media (max-width: 600px) {
    .header {
        flex-direction: column;
    }
    .nav {
        margin-top: 10px;
    }
    .nav a {
        margin: 0 10px;
    }
    .hero h1 {
        font-size: 2.5em;
    }
}


   
    </style>
</head>
<body>

    <header class="header">
        <div class="logo">FIT PRO</div>
        <nav class="nav">
            <a href="#clases">Clases</a>
            <a href="#membresias">Precios</a>
            <a href="#contacto" class="btn-outline">Contacto</a>
        </nav>
    </header>
    
    <main>
        <section id="hero" class="hero">
            <div class="hero-content">
                <h1>SUPERAR TUS LÍMITES ES POSIBLE.</h1>
                <p>Únete a nuestra comunidad y transforma tu cuerpo con planes personalizados y entrenadores expertos.</p>
                <a href="#membresias" class="btn-cta">¡PRUEBA GRATIS 7 DÍAS!</a>
            </div>
        </section>

        <section id="clases" class="clases">
            <h2>Nuestras Especialidades</h2>
            <div class="clases-grid">
                <div class="clase-card">
                    <h3>CrossFit</h3>
                    <p>Entrenamiento de alta intensidad para fuerza y resistencia total.</p>
                </div>
                <div class="clase-card">
                    <h3>Yoga & Pilates</h3>
                    <p>Enfócate en la flexibilidad, el equilibrio y la conexión mente-cuerpo.</p>
                </div>
                <div class="clase-card">
                    <h3>Spinning</h3>
                    <p>Clases de ciclismo en grupo con música energizante y motivadora.</p>
                </div>
            </div>
        </section>

        <section id="membresias" class="membresias">
            <h2>Elige tu Plan</h2>
            <div class="planes-grid">
                <div class="plan-card">
                    <h3>Mensual</h3>
                    <p class="precio">Bs199.99/mes</p>
                    <a href="#" class="btn-cta">Inscribirme</a>
                </div>
                <div class="plan-card destacado">
                    <h3>Anual (Ahorro)</h3>
                    <p class="precio">Bs1999.99/año</p>
                    <a href="#" class="btn-cta">Inscribirme</a>
                </div>
                <div class="plan-card">
                    <h3>Clases Limitadas</h3>
                    <p class="precio">Bs99.99/mes</p>
                    <a href="#" class="btn-cta">Inscribirme</a>
                </div>
            </div>
        </section>

        <section id="contacto" class="cta-final">
            <h2>¿Listo para empezar a sudar?</h2>
            <p>Contáctanos hoy para un tour por nuestras instalaciones.</p>
            <a href="mailto:info@fitpro.com" class="btn-cta">Contáctanos Aquí</a>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2025 FIT PRO Gimnasio. | Dirección: Calle Benemeritos | Tel: 44278643 - 76435864</p>
    </footer>

</body>
</html>