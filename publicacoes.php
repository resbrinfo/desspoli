<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Buscamos as categorias. 
    // É importante que a coluna 'url' ou 'nome' aqui seja IGUAL ao que está escrito na tabela 'publicacoes'
    $stmt = $pdo->query("SELECT * FROM cat_publicacoes ORDER BY nome ASC");
    $categorias = $stmt->fetchAll();
} catch (PDOException $e) {
    $categorias = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Publicações | DESS IA</title>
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
        .cat-card { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .cat-card:hover { transform: translateY(-10px); }
        .icon-box { transition: all 0.5s ease; }
        .cat-card:hover .icon-box { background-color: #44B058; color: white; transform: rotateY(180deg); }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-32 text-center relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-6 block">Biblioteca Acadêmica</span>
            <h1 class="text-5xl md:text-7xl font-800 text-white uppercase tracking-tighter italic leading-none">
                Nossas <span class="text-dess-green">Publicações</span>
            </h1>
        </div>
    </section>

    <section class="py-24">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <?php if($categorias): foreach($categorias as $cat): ?>
                <?php 
                    /** * IMPORTANTE: 
                     * Se no banco o filtro for 'Artigos-em-periodicos', 
                     * o valor de $cat['url'] deve ser exatamente esse.
                     */
                    $valor_filtro = $cat['url']; 

                    // Contagem dinâmica baseada no valor da URL/Slug
                    $count = $pdo->prepare("SELECT COUNT(*) FROM publicacoes WHERE categoria = ?");
                    $count->execute([$valor_filtro]);
                    $total = $count->fetchColumn();
                ?>
                
                <a href="lista_publicacoes.php?cat=<?= $valor_filtro ?>" class="cat-card group">
                    <div class="bg-white p-10 rounded-[45px] border border-slate-100 shadow-sm h-full flex flex-col items-center text-center">
                        
                        <div class="icon-box w-20 h-20 bg-slate-50 text-tech-dark rounded-[25px] flex items-center justify-center mb-8 text-2xl shadow-inner">
                            <i class="fas fa-folder-open"></i>
                        </div>

                        <h3 class="text-lg font-800 text-tech-dark uppercase italic tracking-tighter leading-tight mb-4">
                            <?= $cat['nome'] ?>
                        </h3>

                        <span class="mt-auto bg-slate-50 text-slate-400 text-[9px] font-800 px-4 py-2 rounded-full uppercase tracking-widest group-hover:bg-dess-green group-hover:text-white transition-all">
                            <?= $total ?> Artigos
                        </span>
                    </div>
                </a>
                <?php endforeach; endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>