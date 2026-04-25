<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Busca todos os itens da tabela institucional_options MENOS a chave 'quem-somos'
    $stmt = $pdo->query("SELECT id, chave, titulo, conteudo FROM institucional_options WHERE chave != 'quem-somos' ORDER BY id ASC");
    $itens = $stmt->fetchAll();
} catch (PDOException $e) {
    $itens = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diretrizes Institucionais | DESS IA</title>
    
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
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #1e293b; overflow-x: hidden; }
        .bg-grid-subtle {
            background-size: 40px 40px;
            background-image: radial-gradient(circle, #f1f5f9 1px, transparent 1px);
        }
        .section-number {
            -webkit-text-stroke: 1px #e2e8f0;
            color: transparent;
            font-size: clamp(80px, 12vw, 160px);
            line-height: 1;
            font-style: italic;
            font-weight: 800;
        }
        /* Estilização para o conteúdo vindo do banco */
        .conteudo-dinamico p { margin-bottom: 1.5rem; }
        .conteudo-dinamico strong { color: #0F172A; font-weight: 700; }
    </style>
</head>
<body class="bg-grid-subtle">

    <?php include 'includes/navbar.php'; ?>

    <section class="pt-48 pb-20 relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-[2px] bg-dess-green"></div>
                    <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.6em]">Institucional</span>
                </div>
                <h1 class="text-5xl md:text-8xl font-800 text-tech-dark uppercase italic tracking-tighter leading-[0.9]">
                    Nossa <br><span class="text-dess-green">Essência</span>
                </h1>
                <p class="mt-8 text-slate-400 text-lg font-medium leading-relaxed uppercase tracking-tight max-w-xl">
                    Os pilares estratégicos e compromissos éticos que fundamentam a atuação do DESS na excelência acadêmica e tecnológica.
                </p>
            </div>
        </div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-slate-50/50 -z-10 rounded-l-[100px]"></div>
    </section>

    <section class="pb-32">
        <div class="container mx-auto px-6">
            <div class="space-y-48">
                
                <?php 
                $count = 1;
                foreach($itens as $item): 
                    $isEven = $count % 2 == 0;
                    $chave = strtolower($item['chave']);
                ?>
                <div class="flex flex-col <?= $isEven ? 'md:flex-row-reverse' : 'md:flex-row' ?> items-center gap-12 md:gap-24 group relative">
                    
                    <div class="w-full md:w-1/2 relative flex justify-center">
                        <div class="section-number absolute -top-16 <?= $isEven ? 'right-0' : 'left-0' ?> opacity-30 group-hover:opacity-100 transition-all duration-700 select-none z-0">
                            0<?= $count ?>
                        </div>
                        
                        <div class="relative bg-white p-6 rounded-[60px] shadow-[0_40px_80px_-15px_rgba(15,23,42,0.08)] border border-slate-100 z-10 w-full max-w-md transition-transform duration-500 group-hover:scale-[1.02]">
                            <div class="aspect-video bg-tech-dark rounded-[45px] flex items-center justify-center text-dess-green text-7xl shadow-inner overflow-hidden relative">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-dess-green/10 blur-3xl"></div>
                                
                                <?php 
                                    // Lógica de Ícones baseada na chave
                                    $icon = 'fa-bullseye'; // Missão / Padrão
                                    if(strpos($chave, 'visao') !== false) $icon = 'fa-eye';
                                    if(strpos($chave, 'valor') !== false) $icon = 'fa-gem';
                                    if(strpos($chave, 'objetivo') !== false) $icon = 'fa-chart-line';
                                ?>
                                <i class="fas <?= $icon ?> group-hover:rotate-12 transition-transform duration-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/2">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-12 h-1.5 bg-dess-green rounded-full"></div>
                            <h2 class="text-3xl md:text-5xl font-800 text-tech-dark uppercase italic tracking-tighter leading-none">
                                <?= htmlspecialchars($item['titulo']) ?>
                            </h2>
                        </div>
                        
                        <div class="conteudo-dinamico text-slate-500 text-lg leading-relaxed font-medium border-l-4 border-slate-50 pl-8 transition-colors group-hover:border-dess-green/30">
                            <?= nl2br($item['conteudo']) ?>
                        </div>

                        <div class="mt-12 flex items-center gap-4">
                             <div class="px-5 py-2 bg-slate-50 rounded-full text-[9px] font-800 text-slate-400 uppercase tracking-widest border border-slate-100">
                                Diretrizes DESS • UPE
                             </div>
                        </div>
                    </div>

                </div>
                <?php 
                $count++;
                endforeach; 
                ?>

            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-400 text-[10px] font-800 uppercase tracking-[0.4em] mb-8">Navegue por outros departamentos</p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="quem-somos" class="text-slate-500 hover:text-dess-green font-800 uppercase text-[11px] tracking-widest transition-colors">História</a>
                <span class="text-slate-200">/</span>
                <a href="equipe" class="text-slate-500 hover:text-dess-green font-800 uppercase text-[11px] tracking-widest transition-colors">Pesquisadores</a>
                <span class="text-slate-200">/</span>
                <a href="parceiros" class="text-slate-500 hover:text-dess-green font-800 uppercase text-[11px] tracking-widest transition-colors">Parceiros</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>