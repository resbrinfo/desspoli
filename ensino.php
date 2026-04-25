<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Busca as categorias de disciplinas
    $stmt = $pdo->query("SELECT * FROM cat_disciplinas ORDER BY nome ASC");
    $categorias = $stmt->fetchAll();
} catch (PDOException $e) {
    $categorias = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ensino & Disciplinas | DESS IA</title>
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
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; }
         .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%); }
        .cat-card { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .cat-card:hover { transform: translateY(-10px); }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

     <section class="hero-gradient pt-44 pb-32 text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-dess-green/5 blur-[120px] rounded-full"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.5em] mb-6 block">Academic Programs</span>
            <h1 class="text-5xl md:text-7xl font-800 text-white uppercase tracking-tighter italic leading-none">
                Ensino e <span class="text-dess-green">Disciplinas</span>
            </h1>
        </div>
    </section>

    <section class="py-24">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                
                <?php if($categorias): foreach($categorias as $cat): ?>
                <?php 
                    // Contagem dinâmica de disciplinas nesta categoria
                    // Assumindo que na tabela 'disciplinas' a coluna de categoria também se chama 'categoria'
                    $count = $pdo->prepare("SELECT COUNT(*) FROM disciplinas WHERE url = ?");
                    $count->execute([$cat['url']]);
                    $total = $count->fetchColumn();
                ?>
                
                <a href="lista_disciplinas.php?cat=<?= $cat['url'] ?>" class="cat-card group">
                    <div class="bg-white p-12 rounded-[50px] border border-slate-100 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] h-full flex flex-col items-center text-center group-hover:border-dess-green transition-all">
                        
                        <div class="w-20 h-20 bg-slate-50 text-tech-dark rounded-[25px] flex items-center justify-center mb-8 text-2xl group-hover:bg-dess-green group-hover:text-white transition-all duration-500 shadow-inner">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <h3 class="text-xl font-800 text-tech-dark uppercase italic tracking-tighter leading-tight mb-4">
                            <?= htmlspecialchars($cat['nome']) ?>
                        </h3>

                        <div class="mt-auto flex flex-col items-center">
                            <span class="bg-slate-50 text-slate-400 text-[9px] font-800 px-6 py-2 rounded-full uppercase tracking-widest group-hover:bg-dess-green/10 group-hover:text-dess-green transition-all">
                                <?= $total ?> Disciplinas
                            </span>
                            <span class="text-[8px] font-800 text-dess-green uppercase tracking-[0.3em] mt-4 opacity-0 group-hover:opacity-100 transition-all">Ver Grade Curricular</span>
                        </div>
                    </div>
                </a>
                <?php endforeach; else: ?>
                    <p class="text-center col-span-full text-slate-400 font-bold uppercase text-xs">Nenhuma categoria cadastrada.</p>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>