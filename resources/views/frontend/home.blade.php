@extends('layouts.frontend')

@section('title', 'Inicio')
@section('meta_description', $page?->meta_description ?? 'ELESS Group - Ecosistema Tecnológico Integrado')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="{{ $page?->getSectionContent('hero_video', '') }}" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="particles" id="particles"></div>
    <div class="wave"></div>
    <div class="wave"></div>
    <div class="wave"></div>
    <div class="glow-effect"></div>
    
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>

    <div class="hero-content">
        <div class="hero-line-top"></div>
        
        <h1>
            {{ $page?->getSectionContent('hero_title', 'ELESS') }}
            <span class="highlight">GROUP</span>
        </h1>
        
        <div class="hero-subtitle">{{ $page?->getSectionContent('hero_subtitle', 'Ecosistema Tecnológico Integrado') }}</div>
        
        <p>{{ $page?->getSectionContent('hero_description', 'Plataformas diseñadas para optimizar cada aspecto de nuestra operación empresarial') }}</p>

        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-number" data-target="{{ $stats['clients'] }}">0</div>
                <div class="stat-label">Clientes Satisfechos</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-number" data-target="{{ $stats['products'] }}">0</div>
                <div class="stat-label">Productos de Alta Calidad</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-number" data-target="{{ $stats['years'] }}">0</div>
                <div class="stat-label">Años de Experiencia</div>
            </div>
        </div>

        <a href="#sistemas" class="cta-button-minimal">
            <span>Explorar Plataformas</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- E-commerce Section -->
<section class="ecommerce-section" id="ecommerce">
    <div class="ecommerce-container">
        <div class="ecommerce-content">
            <h2>
                {{ $page?->getSectionContent('ecommerce_title', 'Nuestra plataforma') }}  <br><span class="highlight-text">E-commerce</span>
            </h2>
            <div>{!! $page?->getSectionContent('ecommerce_description', 'El canal de ventas online de ELESS GROUP conecta directamente con nuestro sistema ERP, permitiendo una sincronización automática de inventario, procesamiento de pedidos y gestión de clientes en tiempo real.') !!}</div>

            <div class="ecommerce-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="feature-text">
                        <h3>Catálogo Digital</h3>
                        <p>Todos los productos sincronizados con el inventario central</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="feature-text">
                        <h3>Procesamiento de Pagos</h3>
                        <p>Pasarelas integradas con registro automático en el ERP</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="feature-text">
                        <h3>Gestión de Despachos</h3>
                        <p>Coordinación de entregas y tracking en tiempo real</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-text">
                        <h3>Métricas y Reportes</h3>
                        <p>Dashboard con ventas online y rendimiento del canal digital</p>
                    </div>
                </div>
            </div>

            <a href="{{ \App\Models\Setting::get('link_ecommerce', 'https://eless.com.pe') }}" class="ecommerce-cta" target="_blank">
                <span>Ver Tienda Online</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="ecommerce-image">
            @if($page?->getSectionContent('ecommerce_image'))
                <img src="{{ asset('storage/' . $page->getSectionContent('ecommerce_image')) }}" alt="ELESS E-commerce">
            @else
                <img src="{{ asset('img/Screenshot_1.png') }}" alt="ELESS E-commerce" style="width: 100%; height: auto;">
            @endif
            <div class="ecommerce-badge">
                <i class="fas fa-star"></i> E-commerce ELESS
            </div>
        </div>
    </div>
</section>

<!-- Systems Section -->
<section class="systems-section" id="sistemas">
    <div class="systems-header">
        <div class="section-label">Ecosistema Tecnológico</div>
        <h2>Nuestras Plataformas Integradas</h2>
        <p>Conoce los sistemas principales que utilizamos en ELESS GROUP para gestionar nuestras operaciones</p>
    </div>

    <div class="systems-grid" id="systemsGrid">
        <!-- Card 1: E-commerce -->
        <div class="system-card" data-card="1">
            <div class="system-card-image">
                <img src="https://media-www.sqspcdn.com/images/pages/flagship/websites/related-products/professional-email/professional-email-desktop-2500w.webp" alt="E-commerce ELESS">
                <div class="system-card-overlay"></div>
                <span class="system-badge">Tienda Online</span>
            </div>
            <div class="system-card-content">
                <h3>E-commerce ELESS</h3>
                <p>Nuestra tienda virtual donde podrás encontrar todos nuestros productos de alta calidad para el cuidado capilar.</p>
                <ul class="system-features">
                    <li><i class="fas fa-check"></i> Catálogo completo de productos</li>
                    <li><i class="fas fa-check"></i> Compras seguras 24/7</li>
                    <li><i class="fas fa-check"></i> Envíos a todo el país</li>
                </ul>
                <a href="{{ \App\Models\Setting::get('link_ecommerce', '#') }}" class="system-cta" target="_blank">
                    <span>Visitar Tienda</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: ERP -->
        <div class="system-card" data-card="2">
            <div class="system-card-image">
                <img src="https://res.cloudinary.com/highereducation/images/w_1024,c_scale,f_auto,q_auto/v1659634209/BestColleges.com/BC_ERP-2_d3ac8bb3a2/BC_ERP-2_d3ac8bb3a2.jpg?_i=AA" alt="Sistema ERP">
                <div class="system-card-overlay"></div>
                <span class="system-badge">Gestión Empresarial</span>
            </div>
            <div class="system-card-content">
                <h3>Sistema ERP</h3>
                <p>Sistema integral para la gestión de ventas, inventario, facturación electrónica y reportes empresariales.</p>
                <ul class="system-features">
                    <li><i class="fas fa-check"></i> Facturación electrónica SUNAT</li>
                    <li><i class="fas fa-check"></i> Control de inventario</li>
                    <li><i class="fas fa-check"></i> Reportes en tiempo real</li>
                </ul>
                <a href="{{ \App\Models\Setting::get('link_erp', '#') }}" class="system-cta" target="_blank">
                    <span>Acceder al ERP</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Multi-inventario -->
        <div class="system-card" data-card="3">
            <div class="system-card-image">
                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Multi-inventario">
                <div class="system-card-overlay"></div>
                <span class="system-badge">Proveedores</span>
            </div>
            <div class="system-card-content">
                <h3>Multi-inventario</h3>
                <p>Portal especializado para nuestros proveedores con acceso a información de stock y análisis de productos.</p>
                <ul class="system-features">
                    <li><i class="fas fa-check"></i> Consulta de stock en tiempo real</li>
                    <li><i class="fas fa-check"></i> Análisis de ventas por producto</li>
                    <li><i class="fas fa-check"></i> Reportes personalizados</li>
                </ul>
                <a href="{{ \App\Models\Setting::get('link_multiinventario', '#') }}" class="system-cta" target="_blank">
                    <span>Portal Proveedores</span>
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Centro Multimedia -->
        <div class="system-card" data-card="4">
            <div class="system-card-image">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Centro Multimedia">
                <div class="system-card-overlay"></div>
                <span class="system-badge">Contenido</span>
            </div>
            <div class="system-card-content">
                <h3>Centro Multimedia</h3>
                <p>Biblioteca de videos, tutoriales y contenido educativo sobre nuestros sistemas y productos.</p>
                <ul class="system-features">
                    <li><i class="fas fa-check"></i> Tutoriales de sistemas</li>
                    <li><i class="fas fa-check"></i> Videos de productos</li>
                    <li><i class="fas fa-check"></i> Capacitaciones</li>
                </ul>
                <a href="{{ route('multimedia.index') }}" class="system-cta">
                    <span>Ver Videos</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section" id="nosotros">
    <div class="about-container">
        <div class="about-header">
            <div class="about-line-top"></div>
            <span class="about-label">Nuestra Empresa</span>
            <h2>Acerca de <span class="highlight-text">ELESS GROUP</span></h2>
        </div>

        <div class="about-grid">
            <div class="about-card">
                <div class="about-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Nuestra Misión</h3>
                <p>Ofrecer productos de alta calidad para el sector de belleza y cuidado capilar, respaldados por tecnología de vanguardia para una gestión empresarial eficiente.</p>
            </div>

            <div class="about-card">
                <div class="about-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Nuestra Visión</h3>
                <p>Ser líderes en el mercado peruano de productos profesionales para salones de belleza, con una infraestructura tecnológica que nos permita escalar a nivel regional.</p>
            </div>

            <div class="about-card">
                <div class="about-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Nuestros Valores</h3>
                <p>Calidad, innovación, compromiso con el cliente y mejora continua son los pilares que guían cada decisión en ELESS GROUP.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="faq-container">
        <div class="faq-header">
            <div class="faq-line-top"></div>
            <span class="faq-label">FAQ</span>
            <h2>Preguntas Frecuentes</h2>
        </div>

        <div class="faq-grid">
            <div class="faq-column">
                @foreach($faqs->take(3) as $index => $faq)
                    <div class="faq-item">
                        <div class="faq-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3>{{ $faq->question }}</h3>
                        <p>{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>

            <div class="faq-column">
                @foreach($faqs->skip(3)->take(3) as $index => $faq)
                    <div class="faq-item">
                        <div class="faq-number">{{ str_pad($index + 4, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3>{{ $faq->question }}</h3>
                        <p>{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Support Section -->
<section class="support-section" id="soporte">
    <div class="support-container">
        <div class="support-header">
            <h2>Soporte 24/7</h2>
            <p>Nuestro equipo técnico está disponible para ayudarte en cualquier momento</p>
        </div>

        <div class="support-grid">
            <div class="support-card">
                <div class="support-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <h3>Centro de Ayuda</h3>
                <p>Encuentra guías, tutoriales y documentación técnica para resolver tus dudas.</p>
                <a href="{{ route('multimedia.index') }}" class="support-link">
                    <span>Ir al Centro de Ayuda</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="support-card">
                <div class="support-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Soporte Técnico</h3>
                <p>Contacta directamente con nuestro equipo técnico para asistencia personalizada.</p>
                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'soporte@eless.com.pe') }}" class="support-link">
                    <span>Contactar Soporte</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="support-card">
                <div class="support-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Capacitaciones</h3>
                <p>Sesiones de entrenamiento para colaboradores sobre el uso de los sistemas.</p>
                <a href="{{ route('multimedia.index') }}" class="support-link">
                    <span>Ver Tutoriales</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Crear partículas
    const particlesContainer = document.getElementById('particles');
    if (particlesContainer) {
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 8 + 's';
            particle.style.animationDuration = (Math.random() * 4 + 4) + 's';
            particlesContainer.appendChild(particle);
        }
    }

    // Animación de contadores
    const animateCounter = (element, target) => {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 40);
    };

    const observerOptions = {
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.stat-number');
                counters.forEach(counter => {
                    const target = parseInt(counter.dataset.target);
                    animateCounter(counter, target);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const statsSection = document.querySelector('.hero-stats');
    if (statsSection) {
        observer.observe(statsSection);
    }
</script>
@endpush
