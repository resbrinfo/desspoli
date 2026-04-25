<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DESS IA | Inovação e Sustentabilidade</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dess-green': '#44B058',
                        'dess-lime': '#8CC63F',
                        'tech-dark': '#0F172A',
                    }
                }
            }
        }
    </script>

    <style>
        .backdrop-blur-nav { backdrop-filter: blur(12px); background: rgba(255, 255, 255, 0.9); }
        .btn-dess { background: linear-gradient(135deg, #44B058 0%, #8CC63F 100%); transition: all 0.3s ease; }
        .btn-dess:hover { filter: brightness(1.1); transform: translateY(-2px); shadow-lg; }
        .nav-link { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; transition: all 0.3s; }
        .nav-link:hover { color: #44B058; }
        <style>
        /* Estilo dos links no mobile */
        .mobile-nav-link {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.5rem;
        }
        .mobile-nav-link:hover {
            color: #44B058;
        }
        
        /* Previne scroll quando menu está aberto */
        .no-scroll {
            overflow: hidden;
        }
</style>
    </style>
</head>
<body class="bg-white font-['Inter'] text-slate-800">

<header class="fixed top-0 w-full z-[60] backdrop-blur-nav border-b border-slate-100">
    <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
        <a href="#" class="flex items-center gap-2 shrink-0">
            <span class="text-xl font-800 text-tech-dark tracking-tighter">DESS<span class="text-dess-green">IA</span></span>
        </a>

        <div class="hidden xl:flex items-center gap-5">
            <a href="#home" class="nav-link">Home</a>
            <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Sobre <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#quem-somos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Quem Somos</a>
                    <a href="#missao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Missão, Visão e Valores</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#pesquisadores" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Pesquisadores (Prof. e Alunos)</a>
                    <a href="#equipe" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Equipe Técnica</a>
                    <a href="#parceiros" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Parceiros</a>
                </div>
            </div>
            <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Ensino <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#graduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Disciplinas da Graduação</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Disciplinas da Pós Graduação</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#projetosemdesenvolvimento" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos em desenvolvimento</a>
                    <a href="#projetosconcluidos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos concluídos</a>
                    <a href="#monitores" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Monitores</a>
                </div>
            </div>
            
            <a href="#pesquisa" class="nav-link">Pesquisa</a>
            <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Extensão <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#graduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos em andamento</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos concluídos</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#programasemandamento" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Programas em andamento</a>
                    <a href="#programasconcluidos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Programas concluídos</a>
                </div>
            </div>
             <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Inovação <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#graduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos em andamento</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Projetos concluídos</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                </div>
            </div>
            <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Publicações <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#graduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Artigos em periódicos</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">TCC</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#programasemandamento" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Dissertações</a>
                    <a href="#programasconcluidos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Teses</a>
                     <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#programasemandamento" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Relatórios de pesquisa e extensão</a>
                    <a href="#programasconcluidos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Livros e ebooks</a>
                    <a href="#programasconcluidos" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Vídeos</a>
                </div>
            </div>
             <div class="relative group">
                <button class="nav-link flex items-center gap-1 uppercase">
                    Eventos <i class="fas fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white border border-slate-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 py-2">
                    <a href="#graduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Fórum DESS</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Concurso de vídeos</a>
                    <div class="h-px bg-slate-100 my-1 mx-4"></div>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Mostra POLI</a>
                    <a href="#posgraduacao" class="block px-4 py-2 text-[11px] font-bold text-slate-600 hover:bg-slate-50 hover:text-dess-green transition">Mostra de sustentabilidade</a>
                </div>
            </div>

              <a href="#contato" class="nav-link">Contato</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="#" class="hidden sm:block btn-dess text-white px-5 py-2 rounded-lg text-xs font-bold uppercase shadow-md">Portal DESS</a>
            <button id="mobile-menu-button" class="xl:hidden text-tech-dark text-2xl focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
</header>

<div id="mobile-menu" class="fixed inset-0 z-[70] translate-x-full transition-transform duration-300 ease-in-out xl:hidden">
    <div id="close-menu-overlay" class="absolute inset-0 bg-tech-dark/50 backdrop-blur-sm"></div>
    
    <div class="absolute right-0 top-0 h-full w-3/4 max-w-xs bg-white shadow-2xl p-8 flex flex-col">
        <button id="close-menu-button" class="self-end text-2xl text-slate-500 mb-8">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="flex flex-col gap-6">
            <a href="#home" class="mobile-nav-link">Home</a>
            <a href="#sobre" class="mobile-nav-link">Sobre</a>
            <a href="#ensino" class="mobile-nav-link">Ensino</a>
            <a href="#pesquisa" class="mobile-nav-link">Pesquisa</a>
            <a href="#extensao" class="mobile-nav-link">Extensão</a>
            <a href="#inovacao" class="mobile-nav-link">Inovação</a>
            <a href="#publicacoes" class="mobile-nav-link">Publicações</a>
            <a href="#eventos" class="mobile-nav-link">Eventos</a>
            <a href="#contato" class="mobile-nav-link">Contato</a>
        </div>

        <div class="mt-auto border-t pt-8">
            <a href="#" class="btn-dess w-full block text-center text-white py-4 rounded-xl font-bold uppercase text-sm">Portal do Aluno</a>
        </div>
    </div>
</div>

<section id="home" class="relative h-screen overflow-hidden">
    <div class="swiper heroSwiper h-full w-full">
        <div class="swiper-wrapper">
            <div class="swiper-slide relative">
                <img src="https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?q=80&w=2000" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 flex items-center">
                    <div class="container mx-auto px-6 text-white text-center">
                        <h1 class="text-5xl lg:text-7xl font-800 mb-4">Engenharia do Futuro</h1>
                        <p class="text-xl lg:text-2xl mb-8 opacity-90">Desenvolvimento Seguro e Sustentável desde 2013.</p>
                        <a href="#sobre" class="btn-dess px-8 py-4 rounded-xl font-bold inline-block">Quem Somos</a>
                    </div>
                </div>
            </div>
            <div class="swiper-slide relative">
                <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2000" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 flex items-center">
                    <div class="container mx-auto px-6 text-white text-center">
                        <h1 class="text-5xl lg:text-7xl font-800 mb-4">Tecnologia & Dados</h1>
                        <p class="text-xl lg:text-2xl mb-8 opacity-90">Pesquisa e Inovação para impacto real.</p>
                        <a href="#sobre" class="btn-dess px-8 py-4 rounded-xl font-bold inline-block">Quem Somos</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section id="sobre" class="py-24 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-800 text-tech-dark mb-4">Sobre o DESS</h2>
        <p class="text-slate-600 max-w-3xl mx-auto mb-16 leading-relaxed">
            Uma década de atuação na UPE, conectando ciência e infraestrutura sustentável.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div id="ensino" class="p-8 bg-slate-50 rounded-3xl border border-slate-100 hover:border-dess-green transition shadow-sm">
                <i class="fas fa-graduation-cap text-3xl text-dess-green mb-6"></i>
                <h3 class="text-xl font-bold mb-2">Ensino</h3>
                <p class="text-sm text-slate-500">Capacitação de alta performance acadêmica.</p>
            </div>
            <div id="pesquisa" class="p-8 bg-slate-50 rounded-3xl border border-slate-100 hover:border-dess-green transition shadow-sm">
                <i class="fas fa-flask text-3xl text-dess-green mb-6"></i>
                <h3 class="text-xl font-bold mb-2">Pesquisa</h3>
                <p class="text-sm text-slate-500">Inovação em mobilidade e gestão urbana.</p>
            </div>
            <div id="extensao" class="p-8 bg-slate-50 rounded-3xl border border-slate-100 hover:border-dess-green transition shadow-sm">
                <i class="fas fa-hands-helping text-3xl text-dess-green mb-6"></i>
                <h3 class="text-xl font-bold mb-2">Extensão</h3>
                <p class="text-sm text-slate-500">Projetos que impactam a comunidade local.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-slate-50 border-y border-slate-200">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div id="inovacao" class="bg-white p-8 rounded-3xl shadow-sm text-center">
                <i class="fas fa-lightbulb text-2xl text-dess-lime mb-4"></i>
                <h4 class="font-bold text-lg mb-2">Inovação</h4>
                <p class="text-xs text-slate-400">Transformando dados em soluções práticas.</p>
            </div>
            <div id="publicacoes" class="bg-white p-8 rounded-3xl shadow-sm text-center">
                <i class="fas fa-book text-2xl text-dess-lime mb-4"></i>
                <h4 class="font-bold text-lg mb-2">Publicações</h4>
                <p class="text-xs text-slate-400">Difusão do conhecimento científico global.</p>
            </div>
            <div id="eventos" class="bg-white p-8 rounded-3xl shadow-sm text-center">
                <i class="fas fa-calendar-alt text-2xl text-dess-lime mb-4"></i>
                <h4 class="font-bold text-lg mb-2">Eventos</h4>
                <p class="text-xs text-slate-400">Networking e workshops especializados.</p>
            </div>
        </div>
    </div>
</section>

<section id="midia" class="py-24">
    <div class="container mx-auto px-6 flex flex-col lg:flex-row gap-12">
        <div class="lg:w-1/2">
            <h2 class="text-3xl font-800 mb-8 border-l-4 border-dess-green pl-4">DESS <span class="text-dess-green">TV</span></h2>
            <div class="aspect-video bg-slate-900 rounded-3xl overflow-hidden shadow-xl flex items-center justify-center">
                <i class="fab fa-youtube text-6xl text-red-600"></i>
            </div>
        </div>
        <div class="lg:w-1/2">
            <h2 class="text-3xl font-800 mb-8 border-l-4 border-dess-lime pl-4">DESS <span class="text-dess-lime text-dess-green-dark">IA Podcast</span></h2>
            <div class="space-y-4">
                <div class="p-5 bg-white border border-slate-200 rounded-2xl flex items-center gap-4 hover:shadow-md transition">
                    <i class="fab fa-spotify text-3xl text-dess-green"></i>
                    <div><h4 class="font-bold text-sm">Episódio #30</h4><p class="text-[10px] text-slate-400">Gestão de Resíduos e IA</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-tech-dark text-white mx-6 rounded-[30px] mb-20">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-800 mb-2">Newsletter DESS_IA</h2>
        <p class="text-slate-400 mb-8">Assine e receba as últimas atualizações de pesquisa.</p>
        <form class="max-w-md mx-auto flex gap-2">
            <input type="email" placeholder="Seu e-mail profissional" class="bg-white/10 border border-white/20 rounded-xl px-4 py-3 w-full focus:ring-2 ring-dess-green outline-none">
            <button class="btn-dess px-6 py-3 rounded-xl font-bold">Assinar</button>
        </form>
    </div>
</section>

<section id="contato" class="py-24 border-t border-slate-100">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16">
        <div>
            <h2 class="text-3xl font-800 mb-8">Fale Conosco</h2>
            <div class="space-y-4 text-slate-600 mb-10">
                <p class="flex items-center gap-4"><i class="fas fa-map-marker-alt text-dess-green"></i> POLI/UPE - Recife/PE</p>
                <p class="flex items-center gap-4"><i class="fas fa-envelope text-dess-green"></i> contato@dess.com.br</p>
            </div>
            <div class="h-64 bg-slate-200 rounded-3xl overflow-hidden shadow-inner grayscale">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.5186214150534!2d-34.9048868!3d-8.0494957!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7ab18ead7f72477%3A0x6b72a6b2c65a0b7!2sPOLI%20-%20Escola%20Polit%C3%A9cnica%20da%20UPE!5e0!3m2!1spt-BR!2sbr!4v1700000000000" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
        <form class="space-y-4 bg-slate-50 p-10 rounded-3xl">
            <input type="text" placeholder="Nome Completo" class="w-full p-4 rounded-xl border border-slate-200 outline-none focus:ring-2 ring-dess-green">
            <input type="email" placeholder="E-mail" class="w-full p-4 rounded-xl border border-slate-200 outline-none focus:ring-2 ring-dess-green">
            <textarea placeholder="Como podemos ajudar?" rows="4" class="w-full p-4 rounded-xl border border-slate-200 outline-none focus:ring-2 ring-dess-green"></textarea>
            <button class="btn-dess w-full py-4 rounded-xl text-white font-bold uppercase">Enviar Mensagem</button>
        </form>
    </div>
</section>

<footer class="py-12 border-t border-slate-100 text-center">
    <p class="text-xs text-slate-400 uppercase tracking-widest">&copy; 2026 DESS | PEC POLI/UPE</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".heroSwiper", {
        loop: true,
        effect: "fade",
        autoplay: { delay: 5000 },
        pagination: { el: ".swiper-pagination", clickable: true },
    });
</script>
<script>
    const menuBtn = document.getElementById('mobile-menu-button');
    const closeBtn = document.getElementById('close-menu-button');
    const overlay = document.getElementById('close-menu-overlay');
    const mobileMenu = document.getElementById('mobile-menu');
    const body = document.body;

    function toggleMenu() {
        mobileMenu.classList.toggle('translate-x-full');
        body.classList.toggle('no-scroll');
    }

    menuBtn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);

    // Fecha ao clicar em um link
    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.addEventListener('click', toggleMenu);
    });

    function toggleSubmenu(id) {
    const submenu = document.getElementById(id);
    const icon = event.currentTarget.querySelector('i');
    
    submenu.classList.toggle('hidden');
    submenu.classList.toggle('flex');
    
    // Troca o ícone de + para -
    if (submenu.classList.contains('hidden')) {
        icon.classList.replace('fa-minus', 'fa-plus');
    } else {
        icon.classList.replace('fa-plus', 'fa-minus');
    }
}
</script>
</body>
</html>