<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CABRAS VS OBEJAS</title>

    <link rel="stylesheet" href="{{ asset('estilos.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Metal+Mania&display=swap" rel="stylesheet">







</head>
<body>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CABRAS VS OBEJAS</title>
    <link rel="stylesheet" href="{{ asset('estilos.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Metal+Mania&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ===== BANNER PRINCIPAL ===== -->
    <div class="banner-titulo">
        
        <!-- 🔥 IMÁGENES DENTRO DEL BANNER (NO EN EL HEAD) -->
        <img src="https://img1.picmix.com/output/stamp/normal/8/2/8/5/1535828_85a0f.gif" alt="Cabra" class="cabrita">
       

        <!-- LÁSERES ROJOS (IZQUIERDA) -->
        <div class="laser laser-rojo-1"></div>
        <div class="laser laser-rojo-2"></div>
        <div class="laser laser-rojo-3"></div>
        <div class="laser laser-rojo-4"></div>
        <div class="laser laser-rojo-5"></div>
        
        <!-- LÁSERES AZULES (DERECHA) -->
        <div class="laser laser-azul-1"></div>
        <div class="laser laser-azul-2"></div>
        <div class="laser laser-azul-3"></div>
        <div class="laser laser-azul-4"></div>
        <div class="laser laser-azul-5"></div>
        
        <!-- TÍTULO CENTRAL -->
        <div class="sub">
            <span class="cabra-texto">CABRA</span>
            <span class="vs-texto"> VS </span>
            <span class="oveja-texto">OVEJA</span>
        </div>


         <img src="https://img1.picmix.com/output/stamp/normal/9/8/3/4/2064389_0f5e5.gif" alt="Obeja" class="obejita">

    </div>

   


</div>
</div>
    

    <!-- Contenedor con Barras Laterales Planas -->
    <div class="layout-container">
        <div class="barra-lateral izquierda"></div>

        <div class="sub">
            <p class="subtitulo">¡EQUIPOS!</p>
 <div class="botones">
    <a href="{{ url('/cabra') }}" class="btn-burbuja cabras">CABRAS</a>
    <a href="{{ url('/obeja') }}" class="btn-burbuja obejas">OBEJAS</a>
</div>
           
          
          <div class="contenedor-img">
    <div class="cabra">
        <img src="https://media1.tenor.com/m/5wR6iE-jtFMAAAAd/dancing-goat.gif" alt="Cabra">
    </div>
    <div class="obeja">
        <img src="https://media1.tenor.com/m/OWX4lqdpytIAAAAd/dancing-sheep.gif" alt="Obeja">
    </div>

    <div class="aura-cabra"></div>
    <div class="aura-obeja"></div>
</div>

           <div class="medidor-batalla">
    <div class="lado-cabra">
        <span class="numero" id="votos-cabra">0</span>
        <span class="etiqueta">CABRAS</span>
    </div>

    <div class="barra-contenedor">
        <div class="barra-cabra" id="barra-cabra"></div>
        <div class="barra-obeja" id="barra-obeja"></div>
        <div class="vs-central">VS</div>
    </div>

    <div class="lado-obeja">
        <span class="numero" id="votos-obeja">0</span>
        <span class="etiqueta">OBEJAS</span>
    </div>
</div>

        </div>

        
    </div>

    <!-- Script para el tambaleo dramático (solo al pasar el mouse) -->
    <script>
        const botones = document.querySelectorAll('.btn-burbuja');
        const body = document.body;

        botones.forEach(boton => {
            boton.addEventListener('mouseenter', () => {
                body.classList.add('terremoto-activo');
            });
            boton.addEventListener('mouseleave', () => {
                body.classList.remove('terremoto-activo');
            });
        });
    </script>

<script>
   document.querySelectorAll('.btn-burbuja').forEach(btn => {
  let mouseX = 0, mouseY = 0;   // objetivo
  let curX = 0, curY = 0;       // posición actual (con retraso)
  let rafId = null;
  let siguiendo = false;

  const lerpFactor = 0.06;   // MUY bajo = mucho retraso, se resiste a soltar (probá 0.04 - 0.1)
  const leash = 55;          // distancia máxima que se deja estirar (px)
  const radioDeteccion = 140; // área alrededor del botón donde "engancha" el mouse

  function animar() {
    let dx = mouseX - curX;
    let dy = mouseY - curY;

    curX += dx * lerpFactor;
    curY += dy * lerpFactor;

    // limitamos el estiramiento máximo (efecto correa/elástico)
    const dist = Math.hypot(curX, curY);
    if (dist > leash) {
      const ratio = leash / dist;
      curX *= ratio;
      curY *= ratio;
    }

    // estiramiento visual hacia donde "tira" el mouse
    const angulo = Math.atan2(dy, dx) * (180 / Math.PI);
    const tension = Math.min(dist / leash, 1);
    const stretch = 1 + tension * 0.25;
    const squash  = 1 - tension * 0.12;

    btn.style.translate = `${curX}px ${curY}px`;
    btn.style.rotate = `${siguiendo ? angulo * 0.15 : 0}deg`;
    btn.style.scale = `${stretch} ${squash}`;

    if (siguiendo || Math.abs(curX) > 0.2 || Math.abs(curY) > 0.2) {
      rafId = requestAnimationFrame(animar);
    } else {
      rafId = null;
      btn.style.translate = '0px 0px';
      btn.style.rotate = '0deg';
      btn.style.scale = '1 1';
      curX = curY = 0;
    }
  }

  // escuchamos en todo el documento, no solo sobre el botón,
  // para que "sienta" al mouse desde antes y lo suelte recién al alejarse mucho
  document.addEventListener('mousemove', (e) => {
    const rect = btn.getBoundingClientRect();
    const cx = rect.left + rect.width / 2;
    const cy = rect.top + rect.height / 2;
    const dist = Math.hypot(e.clientX - cx, e.clientY - cy);

    if (dist < radioDeteccion) {
      siguiendo = true;
      mouseX = e.clientX - cx;
      mouseY = e.clientY - cy;
      if (!rafId) rafId = requestAnimationFrame(animar);
    } else if (siguiendo) {
      // recién ahora lo soltamos: se va lejos de verdad
      siguiendo = false;
      mouseX = 0;
      mouseY = 0;
      if (!rafId) rafId = requestAnimationFrame(animar);
    }
  });
});

















function actualizarMedidor(votosCabra, votosObeja) {
    const total = votosCabra + votosObeja || 1;
    const pctCabra = (votosCabra / total) * 100;
    const pctObeja = (votosObeja / total) * 100;

    document.getElementById('barra-cabra').style.width = pctCabra + '%';
    document.getElementById('barra-obeja').style.width = pctObeja + '%';

    animarContador('votos-cabra', votosCabra);
    animarContador('votos-obeja', votosObeja);
}

function animarContador(id, valorFinal) {
    const el = document.getElementById(id);
    let actual = 0;
    const paso = Math.max(1, Math.ceil(valorFinal / 40));
    const intervalo = setInterval(() => {
        actual += paso;
        if (actual >= valorFinal) {
            actual = valorFinal;
            clearInterval(intervalo);
        }
        el.textContent = actual;
    }, 25);
}

// Ejemplo de uso — reemplazá con los votos reales:
actualizarMedidor(50, 50);








function explotarParticulas(boton, color) {
    const rect = boton.getBoundingClientRect();
    const cx = rect.left + rect.width / 2;
    const cy = rect.top + rect.height / 2;

    for (let i = 0; i < 18; i++) {
        const p = document.createElement('div');
        p.style.cssText = `
            position: fixed;
            left: ${cx}px;
            top: ${cy}px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: ${color};
            box-shadow: 0 0 10px ${color};
            pointer-events: none;
            z-index: 9999;
        `;
        document.body.appendChild(p);

        const angulo = Math.random() * Math.PI * 2;
        const distancia = 80 + Math.random() * 120;
        const destinoX = Math.cos(angulo) * distancia;
        const destinoY = Math.sin(angulo) * distancia;

        p.animate([
            { transform: 'translate(0,0) scale(1)', opacity: 1 },
            { transform: `translate(${destinoX}px, ${destinoY}px) scale(0)`, opacity: 0 }
        ], { duration: 600 + Math.random() * 400, easing: 'cubic-bezier(.2,.8,.3,1)' })
        .onfinish = () => p.remove();
    }
}
// Eventos de clic - CORREGIDO
document.querySelectorAll('.cabras').forEach(b =>
    b.addEventListener('click', () => explotarParticulas(b, '#ff3333')));
document.querySelectorAll('.obejas').forEach(b =>
    b.addEventListener('click', () => explotarParticulas(b, '#3399ff')));

// Frases
const fraseCabras = ["🐐 "];
const fraseObejas = ["🐑 "];

// Eventos para CABRAS
document.querySelectorAll('.cabras').forEach(el => {
    el.addEventListener('mouseenter', function() {
        this.dataset.textoOriginal = this.textContent;
        this.textContent = fraseCabras[Math.floor(Math.random() * fraseCabras.length)];
    });
    el.addEventListener('mouseleave', function() {
        this.textContent = this.dataset.textoOriginal;
    });
});

// Eventos para OBEJAS - ¡ESTA PARTE FALTABA!
document.querySelectorAll('.obejas').forEach(el => {
    el.addEventListener('mouseenter', function() {
        this.dataset.textoOriginal = this.textContent;
        this.textContent = fraseObejas[Math.floor(Math.random() * fraseObejas.length)];
    });
    el.addEventListener('mouseleave', function() {
        this.textContent = this.dataset.textoOriginal;
    });
});


















</script>



</body>
</html>