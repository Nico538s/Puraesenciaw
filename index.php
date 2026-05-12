<?php
// ==========================================
// BASE DE DATOS SIMULADA (ARRAYS PHP)
// ==========================================

$bestSellers = [
    [
        "id" => "1", "name" => "Oud & Bergamota", "slug" => "oud-bergamota", "price" => 45.00,
        "image" => "https://images.unsplash.com/photo-1602874801007-bd458cb6c975?auto=format&fit=crop&q=80&w=600",
        "category" => "Amaderada", "burnTime" => 50, "weightGrams" => 250, "rating" => 5, "isBestSeller" => true
    ],
    [
        "id" => "2", "name" => "Vainilla Bourbon", "slug" => "vainilla-bourbon", "price" => 42.00, "compareAtPrice" => 55.00,
        "image" => "https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&q=80&w=600",
        "category" => "Dulce", "burnTime" => 45, "weightGrams" => 220, "rating" => 4, "isBestSeller" => false
    ],
    [
        "id" => "3", "name" => "Higos & Sándalo", "slug" => "higos-sandalo", "price" => 48.00,
        "image" => "https://images.unsplash.com/photo-1572454591674-2739f30d8c40?auto=format&fit=crop&q=80&w=600",
        "category" => "Frutal / Amaderada", "burnTime" => 60, "weightGrams" => 300, "rating" => 5, "isBestSeller" => true
    ],
    [
        "id" => "4", "name" => "Salvia & Sal Marina", "slug" => "salvia-marina", "price" => 38.00,
        "image" => "https://images.unsplash.com/photo-1596433809252-260c27459bea?auto=format&fit=crop&q=80&w=600",
        "category" => "Fresca", "burnTime" => 40, "weightGrams" => 200, "rating" => 4, "isBestSeller" => false
    ]
];

$reviews = [
    [
        "name" => "Elena G.", "text" => "El aroma a Oud y Bergamota ha transformado mi salón. Quema súper limpio y el envase es precioso.", "rating" => 5
    ],
    [
        "name" => "Marta V.", "text" => "Se nota la diferencia con las velas comerciales. No marea, perfuma toda la casa de forma sutil y elegante.", "rating" => 5
    ],
    [
        "name" => "Javier L.", "text" => "Compré Vainilla Bourbon para un regalo y fue un acierto absoluto. Presentación de 10.", "rating" => 4
    ]
];

function formatPrice($price) {
    return number_format($price, 2, ',', '.') . ' €';
}
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puraesencia | Velas Artesanales de Lujo</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            light: '#FAFAF7', dark: '#1C1A17', gold: '#C9A96E',
                            muted: '#9B9089', border: '#E8E4DC', secondary: '#2A2721'
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        .fade-in-up {
            opacity: 0; transform: translateY(20px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }
        .fade-in-up.visible { opacity: 1; transform: translateY(0); }
        
        /* Menú con fondo borroso al hacer scroll */
        .scrolled-nav {
            background-color: rgba(28, 26, 23, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body class="bg-brand-light font-sans text-brand-dark antialiased">

    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 py-6">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <a href="#inicio" class="font-serif text-white text-2xl tracking-widest uppercase">
                Puraesencia
            </a>

            <div class="hidden md:flex items-center gap-8 text-white/80 text-xs tracking-[0.2em] uppercase font-medium">
                <a href="#inicio" class="hover:text-brand-gold transition-colors">Inicio</a>
                <a href="#tienda" class="hover:text-brand-gold transition-colors">Tienda</a>
                <a href="#nosotros" class="hover:text-brand-gold transition-colors">Nosotros</a>
                <a href="#ingredientes" class="hover:text-brand-gold transition-colors">Materiales</a>
                <a href="#resenas" class="hover:text-brand-gold transition-colors">Reseñas</a>
                <a href="#contacto" class="hover:text-brand-gold transition-colors">Contacto</a>
            </div>

            <div class="flex items-center gap-4 text-white">
                <button class="hover:text-brand-gold transition-colors" aria-label="Perfil">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </button>
                <button class="hover:text-brand-gold transition-colors relative" aria-label="Carrito">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <span class="absolute -top-2 -right-2 bg-brand-gold text-[9px] w-4 h-4 rounded-full flex items-center justify-center font-bold">0</span>
                </button>
            </div>
        </div>
    </nav>

    <header id="inicio" class="relative min-h-screen flex items-center overflow-hidden bg-brand-dark">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1605814041189-9a674510b641?auto=format&fit=crop&q=80&w=2000" 
                 alt="Fondo de velas" 
                 class="w-full h-full object-cover object-center opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-32 w-full mt-16">
            <div class="max-w-xl">
                <p class="text-brand-gold text-xs tracking-[0.3em] uppercase mb-6 font-medium fade-in-up">
                    Artesanía Pura · Hecho a mano
                </p>
                <h1 class="font-serif text-white text-5xl md:text-7xl leading-tight mb-6 fade-in-up" style="transition-delay: 200ms;">
                    La esencia pura <br><em class="text-brand-gold not-italic">del hogar</em>
                </h1>
                <p class="text-white/70 text-lg leading-relaxed mb-10 max-w-md fade-in-up" style="transition-delay: 400ms;">
                    Velas de cera de soja y coco 100% naturales. Aromas diseñados para transformar cualquier espacio en un refugio de calma y belleza.
                </p>
                <div class="fade-in-up" style="transition-delay: 600ms;">
                    <a href="#tienda" class="bg-brand-gold hover:bg-[#B8945A] text-white text-sm tracking-widest uppercase px-8 py-4 transition-colors inline-block">
                        Explorar catálogo
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="nosotros" class="py-24 bg-brand-light">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="fade-in-up">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-8 h-px bg-brand-gold"></div>
                        <p class="text-brand-gold text-xs tracking-[0.3em] uppercase font-medium">Nuestra Historia</p>
                    </div>
                    <h2 class="font-serif text-4xl leading-tight mb-6">El arte de la pausa y la <em class="text-brand-gold not-italic">luz</em></h2>
                    <p class="text-brand-muted text-sm leading-relaxed mb-6">
                        Puraesencia nació en Murcia de una necesidad personal: encontrar aromas que realmente conectaran con nuestras emociones sin llenar nuestro hogar de toxinas. Soy un apasionado del diseño y la artesanía, y tras meses de pruebas, formulamos la vela perfecta.
                    </p>
                    <p class="text-brand-muted text-sm leading-relaxed mb-8">
                        Cada vela es vertida a mano en pequeños lotes, respetando los tiempos de la cera y asegurando una calidad inigualable. No fabricamos en masa; creamos piezas únicas diseñadas para acompañarte en tus momentos de calma, lectura o descanso.
                    </p>
                    <img src="https://images.unsplash.com/photo-1616606362243-7f28b4089c20?auto=format&fit=crop&q=80&w=400" alt="Firma del creador" class="w-32 opacity-70 grayscale">
                </div>
                <div class="relative aspect-[4/5] bg-brand-border fade-in-up" style="transition-delay: 200ms;">
                    <img src="https://images.unsplash.com/photo-1602874801007-bd458cb6c975?auto=format&fit=crop&q=80&w=800" alt="Proceso artesanal" class="w-full h-full object-cover">
                    <div class="absolute inset-4 border border-brand-gold/30 pointer-events-none"></div>
                </div>
            </div>
        </section>

        <section id="ingredientes" class="py-24 bg-brand-dark text-white text-center">
            <div class="max-w-5xl mx-auto px-6">
                <h2 class="font-serif text-3xl md:text-4xl mb-4 fade-in-up">Por qué somos diferentes</h2>
                <p class="text-white/60 text-sm max-w-xl mx-auto mb-16 fade-in-up" style="transition-delay: 100ms;">
                    Rechazamos la parafina (derivada del petróleo). Creemos que lo que respiras debe ser tan puro como lo que comes.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 divide-y md:divide-y-0 md:divide-x divide-white/10">
                    <div class="px-4 fade-in-up" style="transition-delay: 200ms;">
                        <h3 class="font-serif text-brand-gold text-xl mb-3">Cera de Soja y Coco</h3>
                        <p class="text-white/50 text-sm leading-relaxed">Nuestra mezcla exclusiva permite una quemada un 50% más lenta y limpia, libre de hollín negro y toxinas.</p>
                    </div>
                    <div class="px-4 fade-in-up" style="transition-delay: 300ms;">
                        <h3 class="font-serif text-brand-gold text-xl mb-3">Aceites Botánicos</h3>
                        <p class="text-white/50 text-sm leading-relaxed">Fragancias certificadas y aceites esenciales extraídos de la naturaleza. Sin ftalatos ni parabenos.</p>
                    </div>
                    <div class="px-4 fade-in-up" style="transition-delay: 400ms;">
                        <h3 class="font-serif text-brand-gold text-xl mb-3">Mechas Ecológicas</h3>
                        <p class="text-white/50 text-sm leading-relaxed">Utilizamos algodón 100% orgánico sin núcleo de plomo o zinc, garantizando una llama estable y segura.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="tienda" class="py-24 bg-brand-light">
            <div class="max-w-7xl mx-auto px-6">
                <div class="mb-14 text-center md:text-left flex flex-col md:flex-row justify-between items-end gap-6">
                    <div>
                        <div class="flex items-center justify-center md:justify-start gap-4 mb-3">
                            <div class="w-8 h-px bg-brand-gold"></div>
                            <p class="text-brand-gold text-xs tracking-[0.3em] uppercase font-medium">Catálogo</p>
                        </div>
                        <h2 class="font-serif text-3xl lg:text-4xl leading-tight">Nuestra Colección</h2>
                    </div>
                    <div class="flex gap-4 text-xs tracking-widest uppercase text-brand-muted">
                        <button class="text-brand-dark border-b border-brand-dark pb-1">Todas</button>
                        <button class="hover:text-brand-dark transition-colors pb-1">Amaderadas</button>
                        <button class="hover:text-brand-dark transition-colors pb-1">Dulces</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 fade-in-up">
                    <?php foreach($bestSellers as $product) { include 'product-card.php'; } ?>
                </div>
            </div>
        </section>

        <section id="resenas" class="py-24 bg-[#F5F5F0]">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h2 class="font-serif text-3xl md:text-4xl mb-12 fade-in-up">Voces de nuestra comunidad</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php foreach($reviews as $index => $review): ?>
                    <div class="bg-white p-8 border border-brand-border text-left fade-in-up" style="transition-delay: <?php echo $index * 100; ?>ms;">
                        <div class="flex text-brand-gold mb-4 text-sm">
                            <?php for($i=0; $i<$review['rating']; $i++) echo '★'; ?>
                        </div>
                        <p class="text-brand-dark font-serif text-lg leading-snug mb-4">"<?php echo $review['text']; ?>"</p>
                        <p class="text-brand-muted text-xs uppercase tracking-widest">— <?php echo $review['name']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer id="contacto" class="bg-brand-dark text-white pt-24 pb-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            
            <div class="md:col-span-1">
                <h2 class="font-serif text-2xl tracking-widest uppercase mb-6">Puraesencia</h2>
                <p class="text-white/50 text-sm leading-relaxed mb-6">El arte de iluminar tus sentidos. Velas botánicas hechas a mano en España para el alma moderna.</p>
            </div>

            <div>
                <h4 class="text-brand-gold text-xs tracking-[0.2em] uppercase font-medium mb-6">Explorar</h4>
                <ul class="space-y-3 text-white/70 text-sm">
                    <li><a href="#tienda" class="hover:text-white transition-colors">Tienda</a></li>
                    <li><a href="#nosotros" class="hover:text-white transition-colors">Sobre Nosotros</a></li>
                    <li><a href="#ingredientes" class="hover:text-white transition-colors">Materiales</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Blog / Diario</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-gold text-xs tracking-[0.2em] uppercase font-medium mb-6">Atención al cliente</h4>
                <ul class="space-y-3 text-white/70 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">Envíos y Seguimiento</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Política de Devoluciones</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Métodos de Pago</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Preguntas Frecuentes</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-gold text-xs tracking-[0.2em] uppercase font-medium mb-6">Contacto</h4>
                <ul class="space-y-3 text-white/70 text-sm mb-6">
                    <li>hola@puraesencia.com</li>
                    <li>Lunes - Viernes | 9:00 - 18:00</li>
                </ul>
                <div class="flex gap-4">
                    <a href="#" class="text-white/50 hover:text-white transition-colors">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center text-white/40 text-xs">
            <p>© 2026 Puraesencia. Todos los derechos reservados.</p>
            <div class="flex items-center gap-4 mt-4 md:mt-0">
                <span class="tracking-widest uppercase">Pago seguro:</span>
                <div class="flex gap-2">
                    <div class="w-8 h-5 bg-white/20 rounded"></div>
                    <div class="w-8 h-5 bg-white/20 rounded"></div>
                    <div class="w-8 h-5 bg-white/20 rounded"></div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Animaciones al hacer scroll
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in-up').forEach((el) => {
                observer.observe(el);
            });
            
            // Header con fondo dinámico al hacer scroll
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled-nav');
                    navbar.classList.remove('py-6');
                    navbar.classList.add('py-4');
                } else {
                    navbar.classList.remove('scrolled-nav');
                    navbar.classList.add('py-6');
                    navbar.classList.remove('py-4');
                }
            });

            // Forzar las animaciones del Hero
            setTimeout(() => {
                document.querySelectorAll('#inicio .fade-in-up').forEach(el => el.classList.add('visible'));
            }, 100);
        });

        // Lógica de "Añadir al carrito"
        function addToCart(buttonElement, productName) {
            if (buttonElement.disabled) return;
            const originalText = buttonElement.innerText;
            buttonElement.innerText = "Añadido ✓";
            buttonElement.style.backgroundColor = "#C9A96E";
            buttonElement.style.color = "#fff";
            buttonElement.disabled = true;

            setTimeout(() => {
                buttonElement.innerText = originalText;
                buttonElement.style.backgroundColor = "#1C1A17";
                buttonElement.disabled = false;
            }, 2000);
        }

        // Lógica de "Favoritos"
        function toggleWishlist(buttonElement) {
            const svgPath = buttonElement.querySelector('path');
            const isLiked = svgPath.getAttribute('fill') === '#C9A96E';
            if (isLiked) {
                svgPath.setAttribute('fill', 'none');
                svgPath.setAttribute('stroke', '#1C1A17');
            } else {
                svgPath.setAttribute('fill', '#C9A96E');
                svgPath.setAttribute('stroke', '#C9A96E');
            }
        }
    </script>
</body>
</html>