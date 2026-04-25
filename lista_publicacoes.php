<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

// 1. Captura a categoria da URL
$categoria_slug = $_GET['cat'] ?? '';

try {
    // 2. Busca as publicações filtrando pela string da categoria
    $stmt_pub = $pdo->prepare("SELECT * FROM publicacoes WHERE categoria = ? ORDER BY ano DESC, id DESC");
    $stmt_pub->execute([$categoria_slug]);
    $publicacoes = $stmt_pub->fetchAll();

    // Formata o título da página
    $titulo_pagina = str_replace('-', ' ', $categoria_slug);
} catch (PDOException $e) {
    $publicacoes = [];
    $titulo_pagina = "Publicações";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucwords($titulo_pagina) ?> | DESS IA</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'dess-green': '#44B058', 'tech-dark': '#0F172A' }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%); }
        .pub-card { 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            border: 1px solid #f1f5f9; 
        }
        .pub-card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); 
            border-color: #44B058; 
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-24 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-dess-green/5 blur-[120px] rounded-full"></div>
        <div class="container mx-auto px-6 relative z-10">
            <a href="publicacoes.php" class="text-dess-green text-[10px] font-800 uppercase tracking-[0.3em] mb-6 inline-flex items-center gap-2 group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Voltar para Categorias
            </a>
            <h1 class="text-4xl md:text-7xl font-800 text-white uppercase italic tracking-tighter leading-none">
                Área: <span class="text-dess-green"><?= htmlspecialchars($titulo_pagina) ?></span>
            </h1>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                
                <?php if($publicacoes): foreach($publicacoes as $p): ?>
                <?php 
                    // Configuração de caminhos e arquivos
                    $caminho_base = INCLUDE_PATH . "adm/publicacoes/uploads/";
                    $arquivo = $p['imagem'] ?? ''; // Evita erro de null
                    
                    // Tratamento seguro da extensão
                    $extensao = ($arquivo !== '') ? strtolower(pathinfo($arquivo, PATHINFO_EXTENSION)) : '';
                    
                    // Define a imagem de capa (se não for imagem, usa um padrão acadêmico)
                    if (!empty($arquivo) && in_array($extensao, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                        $imagem_capa = $caminho_base . $arquivo;
                    } else {
                        $imagem_capa = "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=1973";
                    }

                    // Link final para o PDF ou Imagem
                    $link_final = ($arquivo !== '') ? $caminho_base . $arquivo : '#';
                ?>

                <div class="pub-card bg-white rounded-[45px] overflow-hidden flex flex-col h-full shadow-sm group">
                    
                    <div class="h-56 overflow-hidden relative bg-slate-100">
                        <img src="<?= $imagem_capa ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?= $p['titulo'] ?>">
                        
                        <div class="absolute top-6 right-6">
                            <span class="bg-white/90 backdrop-blur text-tech-dark text-[9px] font-800 px-4 py-2 rounded-full uppercase tracking-widest shadow-lg">
                                <?= $p['ano'] ?>
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col flex-1">
                        <div class="flex items-center gap-2 mb-4">
                            <?php if($extensao === 'pdf'): ?>
                                <i class="fas fa-file-pdf text-red-500 text-xs"></i>
                                <span class="text-slate-400 text-[9px] font-800 uppercase tracking-widest">Documento PDF</span>
                            <?php else: ?>
                                <i class="fas fa-image text-dess-green text-xs"></i>
                                <span class="text-slate-400 text-[9px] font-800 uppercase tracking-widest">Arquivo Digital</span>
                            <?php endif; ?>
                        </div>
                        
                        <h3 class="text-lg font-800 text-tech-dark uppercase italic leading-tight mb-4 line-clamp-2">
                            <?= htmlspecialchars($p['titulo']) ?>
                        </h3>

                        <?php if(!empty($p['autor'])): ?>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-6">
                            <i class="far fa-user mr-2 text-dess-green"></i> <?= htmlspecialchars($p['autor']) ?>
                        </p>
                        <?php endif; ?>

                        <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                            <a href="<?= $link_final ?>" target="_blank" class="text-tech-dark group-hover:text-dess-green text-[10px] font-800 uppercase tracking-widest transition-colors">
                                Abrir Publicação
                            </a>
                            <a href="<?= $link_final ?>" target="_blank" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-tech-dark group-hover:bg-dess-green group-hover:text-white transition-all shadow-sm">
                                <i class="fas fa-external-link-alt text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <div class="col-span-full text-center py-24 bg-white rounded-[50px] border-2 border-dashed border-slate-100">
                        <i class="fas fa-folder-open text-slate-100 text-8xl mb-6"></i>
                        <p class="text-slate-400 font-bold uppercase text-xs tracking-widest italic">
                            Nenhuma publicação disponível nesta categoria.
                        </p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>