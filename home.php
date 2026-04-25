<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'config.php'; 

// 1. BANNER (Puxando da tabela banners - removido o filtro status caso não exista)
$banners = $pdo->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll();

// 2. INSTITUCIONAL (Quem Somos)
$stmt = $pdo->prepare("SELECT * FROM institucional_options WHERE chave = 'quem_somos' LIMIT 1");
$stmt->execute();
$quem_somos = $stmt->fetch();

// 3. PESQUISA (Linhas de Pesquisa)
$pesquisas = $pdo->query("SELECT * FROM pesquisas ORDER BY id DESC LIMIT 5")->fetchAll();

// 4. EXTENSÃO (Removido filtro status)
$extensao = $pdo->query("SELECT * FROM extensao ORDER BY id DESC LIMIT 5")->fetchAll();

// 5. PUBLICAÇÕES
$publicacoes = $pdo->query("SELECT * FROM publicacoes ORDER BY ano DESC, id DESC LIMIT 5")->fetchAll();
?>

<?php
function buscarVideosYoutube($canal_id) {
    // URL do Feed RSS
    $rss_url = "https://www.youtube.com/feeds/videos.xml?channel_id=" . $canal_id;
    
    // Configura um tempo limite (timeout) para não travar o site
    $context = stream_context_create([
        'http' => ['timeout' => 5], // 5 segundos
        'ssl'  => ["verify_peer"=>false, "verify_peer_name"=>false] // Ignora erros de SSL local
    ]);

    $conteudo = @file_get_contents($rss_url, false, $context);
    
    if (!$conteudo) return []; // Retorna vazio se falhar

    $xml = @simplexml_load_string($conteudo);
    $videos = [];

    if ($xml) {
        foreach ($xml->entry as $entry) {
            $video_id = str_replace('yt:video:', '', $entry->children('yt', true)->videoId);
            $videos[] = [
                'titulo' => (string)$entry->title,
                'link'   => (string)$entry->link['href'],
                'id'     => $video_id,
                'thumb'  => "https://i.ytimg.com/vi/$video_id/mqdefault.jpg",
                'data'   => date('d/m/Y', strtotime($entry->published))
            ];
            if (count($videos) >= 4) break;
        }
    }
    return $videos;
}

// O ID do canal @desspoli é UCd8YF27JcE8y2mC4Gf_C-6A
$videos_yt = buscarVideosYoutube('UCd8YF27JcE8y2mC4Gf_C-6A');
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DESS | Inovação e Sustentabilidade</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script>
        tailwind.config = { theme: { extend: { colors: { 'dess-green': '#44B058', 'dess-lime': '#8CC63F', 'tech-dark': '#0F172A' } } } }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .btn-dess { background: linear-gradient(135deg, #44B058 0%, #8CC63F 100%); transition: all 0.3s ease; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>
<body class="bg-white">

<?php include 'includes/navbar.php'; ?>

<section id="home" class="relative h-screen">
    <div class="swiper heroSwiper h-full">
        <div class="swiper-wrapper">
            <?php foreach($banners as $b): ?>
            <div class="swiper-slide relative">
                <img src="<?= INCLUDE_PATH ?>adm/banner/uploads/<?= $b['imagem'] ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center">
                    <div class="container px-6">
                        <h1 class="text-5xl lg:text-7xl font-800 text-white uppercase italic tracking-tighter mb-4"><?= htmlspecialchars($b['titulo']) ?></h1>
                        <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto"><?= htmlspecialchars($b['subtitulo']) ?></p>
                        <a href="<?= $b['link'] ?>" class="btn-dess text-white px-10 py-4 rounded-xl font-bold uppercase text-xs">Saiba Mais</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section id="sobre" class="py-24 bg-white">
    <div class="container mx-auto px-6 text-center">
        <div>
            <h2 class="text-4xl font-800 text-tech-dark uppercase italic mb-6 border-l-8 border-dess-green pl-6"><?= $quem_somos['titulo'] ?></h2>
            <div class="text-slate-600 leading-relaxed"><?= $quem_somos['conteudo'] ?></div>
        </div><br>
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

<section id="trabalho" class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-dess-green/5 blur-[100px] rounded-full"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            
            <div class="flex flex-col">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shadow-lg">
                        <i class="fas fa-microscope text-xl"></i>
                    </div>
                    <h3 class="text-xl font-800 uppercase text-tech-dark tracking-tighter italic">Linhas de <span class="text-dess-green">Pesquisa</span></h3>
                </div>

                <div class="space-y-4">
                    <?php foreach($pesquisas as $p): ?>
                    <a href="<?= INCLUDE_PATH ?>pesquisa" class="group flex items-center gap-4 bg-white p-3 rounded-[30px] border border-transparent hover:border-dess-green hover:shadow-xl transition-all duration-500">
                        <div class="w-16 h-16 rounded-[20px] overflow-hidden bg-slate-100 shrink-0">
                            <?php if(!empty($p['imagem'])): ?>
                                <img src="adm/pesquisa/uploads/<?= $p['imagem'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <i class="fas fa-brain"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="text-[10px] font-800 text-tech-dark uppercase leading-tight line-clamp-2 mb-1 group-hover:text-dess-green transition-colors">
                                <?= htmlspecialchars($p['titulo']) ?>
                            </h4>
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest italic">Ver Detalhes</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="flex flex-col">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shadow-lg">
                        <i class="fas fa-hands-helping text-xl"></i>
                    </div>
                    <h3 class="text-xl font-800 uppercase text-tech-dark tracking-tighter italic">Projetos de <span class="text-dess-green">Extensão</span></h3>
                </div>

                <div class="space-y-4">
                    <?php foreach($extensao as $e): ?>
                    <a href="<?= INCLUDE_PATH ?>extensao" class="group flex items-center gap-4 bg-white p-3 rounded-[30px] border border-transparent hover:border-dess-green hover:shadow-xl transition-all duration-500">
                        <div class="w-16 h-16 rounded-[20px] overflow-hidden bg-slate-100 shrink-0">
                            <?php if(!empty($e['imagem'])): ?>
                                <img src="adm/extensao/uploads/<?= $e['imagem'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="text-[10px] font-800 text-tech-dark uppercase leading-tight line-clamp-2 mb-1 group-hover:text-dess-green transition-colors">
                                <?= htmlspecialchars($e['titulo']) ?>
                            </h4>
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest italic">Explorar Projeto</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="flex flex-col">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shadow-lg">
                        <i class="fas fa-file-signature text-xl"></i>
                    </div>
                    <h3 class="text-xl font-800 uppercase text-tech-dark tracking-tighter italic">Últimas <span class="text-dess-green">Publicações</span></h3>
                </div>

                <div class="bg-tech-dark rounded-[45px] p-8 shadow-2xl relative overflow-hidden h-full">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-dess-green/10 blur-3xl"></div>
                    <div class="space-y-6 relative z-10">
                        <?php foreach($publicacoes as $pub): ?>
                        <div class="relative pl-6 border-l-2 border-slate-700 hover:border-dess-green transition-colors py-1 group/pub">
                            <span class="text-[9px] font-800 text-dess-green uppercase tracking-[0.2em] mb-1 block"><?= $pub['ano'] ?></span>
                            <a href="adm/publicacoes/uploads/<?= $p['imagem'] ?? $pub['imagem'] ?>" target="_blank" 
                               class="text-[11px] font-bold text-slate-300 hover:text-white leading-relaxed block line-clamp-2 transition-colors">
                                <?= htmlspecialchars($pub['titulo']) ?>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="publicacoes.php" class="mt-8 flex items-center justify-center w-full py-4 bg-dess-green/10 border border-dess-green/20 rounded-2xl text-dess-green text-[10px] font-800 uppercase tracking-widest hover:bg-dess-green hover:text-white transition-all">
                        Ver acervo completo
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<section id="youtube" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute -top-12 -right-12 w-64 h-64 bg-slate-50 rounded-full blur-3xl opacity-50"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <div class="lg:w-1/3">
                <div class="inline-flex items-center gap-3 px-4 py-2 bg-slate-100 rounded-full mb-8">
                    <span class="w-2 h-2 bg-dess-green rounded-full animate-pulse"></span>
                    <span class="text-slate-500 text-[9px] font-800 uppercase tracking-[0.3em]">Featured Media</span>
                </div>
                
                <h2 class="text-4xl md:text-5xl font-800 text-tech-dark uppercase italic tracking-tighter leading-none mb-8">
                    Assista ao <br> <span class="text-dess-green">Destaque</span>
                </h2>
                
                <p class="text-slate-400 text-[11px] font-bold leading-relaxed mb-10 border-l-2 border-slate-100 pl-6 uppercase tracking-wider">
                    Acompanhe nossas produções mais recentes e entenda como estamos transformando a engenharia através da tecnologia.
                </p>

                <div class="flex flex-col gap-3">
                    <a href="https://www.youtube.com/@desspoli" target="_blank" 
                       class="bg-tech-dark text-white px-8 py-5 rounded-2xl text-[10px] font-800 uppercase tracking-widest hover:bg-dess-green transition-all duration-500 shadow-xl flex items-center justify-center gap-3">
                        <i class="fab fa-youtube"></i> Ver Todos os Vídeos
                    </a>
                </div>
            </div>

            <div class="lg:w-2/3 w-full">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-slate-100/50 rounded-[60px] blur-2xl group-hover:bg-dess-green/5 transition-all duration-700"></div>
                    
                    <div class="relative bg-white p-3 md:p-5 rounded-[50px] shadow-[0_32px_64px_-15px_rgba(0,0,0,0.06)] border border-slate-100">
                        <div class="aspect-video rounded-[35px] overflow-hidden bg-black relative">
                            <iframe 
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/GTt8n0Gf3UA?rel=0&modestbranding=1" 
                                title="YouTube Video Player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 right-12 bg-white px-6 py-3 rounded-2xl shadow-lg border border-slate-50">
                        <span class="text-[8px] font-800 text-slate-400 uppercase tracking-widest">
                            Official Channel • <span class="text-dess-green">@desspoli</span>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
// Adicione esta consulta no topo do seu index.php
$instagram_posts = $pdo->query("SELECT * FROM instagram_posts ORDER BY id DESC LIMIT 4")->fetchAll();
?>

<section id="instagram" class="py-24 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-800 text-tech-dark uppercase tracking-tighter italic mb-12">Siga no <span class="text-dess-green">Instagram</span></h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach($instagram_posts as $post): ?>
            <a href="<?= $post['url_post'] ?>" target="_blank" class="group relative aspect-square rounded-[40px] overflow-hidden shadow-xl bg-slate-100 block">
                <img src="adm/uploads/<?= $post['imagem_local'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-tech-dark/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <i class="fab fa-instagram text-white text-4xl"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-12">
            <a href="https://www.instagram.com/dess.upe/" target="_blank" class="btn-dess text-white px-10 py-4 rounded-2xl font-800 text-[10px] uppercase tracking-widest shadow-lg">Ver @dess.upe</a>
        </div>
    </div>
</section>

<section id="contato" class="py-24 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        
        <div class="mb-16 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-4 block">Conecte-se conosco</span>
            <h2 class="text-4xl md:text-6xl font-800 text-tech-dark uppercase italic tracking-tighter leading-none">
                Fale <span class="text-dess-green">Conosco</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <div class="lg:col-span-5 space-y-6">
                
                <div class="group bg-slate-50 p-8 rounded-[40px] border border-transparent hover:border-dess-green hover:bg-white transition-all duration-500 shadow-sm">
                    <div class="flex items-start gap-6">
                        <div class="w-14 h-14 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-map-marked-alt text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-800 text-dess-green uppercase tracking-widest mb-2">Localização</h4>
                            <p class="text-sm font-bold text-tech-dark leading-relaxed uppercase italic">
                                Escola Politécnica da Universidade de Pernambuco – POLI-UPE
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Rua Benfica, 455 Bloco I, Madalena<br>Recife-PE. Brasil. CEP: 50.720-001
                            </p>
                        </div>
                    </div>
                </div>

                <div class="group bg-slate-50 p-8 rounded-[40px] border border-transparent hover:border-dess-green hover:bg-white transition-all duration-500 shadow-sm">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-envelope-open-text text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-800 text-dess-green uppercase tracking-widest mb-1">Email Oficial</h4>
                            <a href="mailto:dess@poli.br" class="text-sm font-bold text-tech-dark hover:text-dess-green transition-colors">
                                dess@poli.br
                            </a>
                        </div>
                    </div>
                </div>

                <div class="group bg-slate-50 p-8 rounded-[40px] border border-transparent hover:border-dess-green hover:bg-white transition-all duration-500 shadow-sm">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 bg-tech-dark rounded-2xl flex items-center justify-center text-dess-green shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-phone-volume text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-800 text-dess-green uppercase tracking-widest mb-1">Telefone</h4>
                            <p class="text-sm font-bold text-tech-dark italic">
                                (81) 3184-7566
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-7 h-full min-h-[500px]">
                <div class="w-full h-full rounded-[50px] overflow-hidden border-8 border-slate-50 shadow-2xl relative">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.446869483321!2d-34.9056262241641!3d-8.055818980479132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7ab18de092b700f%3A0x6e8e847c2f0f4e3f!2sPOLI%20-%20UPE%20Escola%20Polit%C3%A9cnica%20de%20Pernambuco!5e0!3m2!1spt-BR!2sbr!4v1715456789012!5m2!1spt-BR!2sbr" 
                        class="w-full h-full min-h-[500px] grayscale contrast-125 hover:grayscale-0 transition-all duration-700" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    
                    <div class="absolute bottom-10 left-10 bg-tech-dark text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-3">
                        <div class="w-3 h-3 bg-dess-green rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-800 uppercase tracking-widest">Localização em Tempo Real</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>