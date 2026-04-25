<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

$categoria_slug = $_GET['cat'] ?? '';

try {
    $stmt_disc = $pdo->prepare("SELECT * FROM disciplinas WHERE url = ? ORDER BY disciplina ASC");
    $stmt_disc->execute([$categoria_slug]);
    $disciplinas = $stmt_disc->fetchAll();

    $titulo_pagina = str_replace('-', ' ', $categoria_slug);
} catch (PDOException $e) {
    $disciplinas = [];
    $titulo_pagina = "Disciplinas";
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
        .disc-card { transition: all 0.4s ease; border: 1px solid #f1f5f9; }
        .disc-card:hover { transform: translateY(-10px); border-color: #44B058; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-24 relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <a href="ensino.php" class="text-dess-green text-[10px] font-800 uppercase tracking-[0.3em] mb-6 inline-flex items-center gap-2 group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Voltar
            </a>
            <h1 class="text-4xl md:text-7xl font-800 text-white uppercase italic tracking-tighter leading-none">
                Área: <span class="text-dess-green"><?= htmlspecialchars($titulo_pagina) ?></span>
            </h1>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                
                <?php if($disciplinas): foreach($disciplinas as $d): ?>
                <?php 
                    $raw_link = $d['link'] ?? '#';
                    
                    // LÓGICA DE LINK INTELIGENTE:
                    // Se o link já começar com http ou https, usamos ele puro.
                    // Caso contrário, anexamos o caminho da pasta de uploads.
                    if (strpos($raw_link, 'http') === 0) {
                        $link_final = $raw_link;
                    } else {
                        $link_final = INCLUDE_PATH . "adm/ensino/uploads/" . $raw_link;
                    }

                    // Imagem de capa (Padrão Acadêmico Clean)
                    $capa_url = "https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1000";
                ?>

                <div class="disc-card bg-white rounded-[45px] overflow-hidden flex flex-col h-full shadow-sm group">
                    <div class="h-48 overflow-hidden relative bg-slate-100">
                        <img src="<?= $capa_url ?>" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-all duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
                    </div>

                    <div class="p-8 flex flex-col flex-1 relative -mt-12">
                        <div class="bg-white p-6 rounded-[35px] shadow-sm flex-1 flex flex-col">
                            <div class="flex items-center gap-2 mb-4 text-dess-green">
                                <i class="fas fa-link text-[10px]"></i>
                                <span class="text-[9px] font-800 uppercase tracking-widest text-slate-400">Recurso Externo</span>
                            </div>
                            
                            <h3 class="text-lg font-800 text-tech-dark uppercase italic leading-tight mb-6">
                                <?= htmlspecialchars($d['disciplina']) ?>
                            </h3>

                            <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-[8px] text-slate-300 uppercase font-800 italic">Atualizado em</span>
                                    <span class="text-[10px] text-slate-500 font-bold"><?= date('d/m/Y', strtotime($d['data'])) ?></span>
                                </div>

                                <a href="<?= $link_final ?>" target="_blank" class="w-12 h-12 rounded-2xl bg-tech-dark flex items-center justify-center text-white hover:bg-dess-green transition-all shadow-lg">
                                    <i class="fas fa-external-link-alt text-sm"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <div class="col-span-full text-center py-24">
                        <p class="text-slate-400 font-bold uppercase text-xs tracking-widest italic">Nenhuma disciplina vinculada.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>