<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Busca id, titulo, imagem, data e texto (suas colunas reais)
    $stmt = $pdo->query("SELECT id, titulo, imagem, data, texto FROM pesquisas ORDER BY data DESC");
    $pesquisas = $stmt->fetchAll();
} catch (PDOException $e) {
    $pesquisas = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisas | DESS IA</title>
    <?php /* Se você já tiver um head_config para o site principal, use aqui */ ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        .research-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; border: 1px solid #f1f5f9; }
        .research-card:hover { transform: translateY(-8px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1); border-color: #44B058; }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #44B058; border-radius: 10px; }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-32 text-center relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-6 block">Inovação</span>
            <h1 class="text-5xl md:text-8xl font-800 text-white uppercase tracking-tighter italic leading-none">
                Nossas <span class="text-dess-green">Pesquisas</span>
            </h1>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                
                <?php if($pesquisas): foreach($pesquisas as $p): ?>
                <div class="research-card bg-white rounded-[45px] overflow-hidden flex flex-col h-full group" 
                     onclick="abrirPesquisa(<?= htmlspecialchars(json_encode($p)) ?>)">
                    
                    <div class="h-64 overflow-hidden relative">
                        <?php 
                            $src = (!empty($p['imagem'])) 
                                ? INCLUDE_PATH . "adm/pesquisa/uploads/" . $p['imagem'] 
                                : "https://images.unsplash.com/photo-1507413245164-6160d8298b31?q=80&w=2070";
                        ?>
                        <img src="<?= $src ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>

                    <div class="p-8 flex flex-col flex-1">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-3">
                            <i class="far fa-calendar-alt mr-2"></i> <?= date('d/m/Y', strtotime($p['data'])) ?>
                        </span>
                        
                        <h3 class="text-xl font-800 text-tech-dark leading-tight uppercase italic mb-4">
                            <?= $p['titulo'] ?>
                        </h3>

                        <p class="text-slate-500 text-sm leading-relaxed mb-6">
                            <?= mb_strimwidth(strip_tags($p['texto']), 0, 140, "...") ?>
                        </p>

                        <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
                            <span class="text-dess-green text-[10px] font-800 uppercase tracking-widest group-hover:underline">Saiba Mais</span>
                            <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-tech-dark group-hover:bg-dess-green group-hover:text-white transition-all">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <p class="col-span-full text-center text-slate-400 uppercase font-800 italic">Nenhuma pesquisa cadastrada.</p>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        function abrirPesquisa(dados) {
            Swal.fire({
                html: `
                    <div class="text-left">
                        <div class="w-full h-64 overflow-hidden rounded-[30px] mb-8">
                            <img src="${dados.imagem ? '<?= INCLUDE_PATH ?>adm/pesquisa/uploads/' + dados.imagem : 'https://images.unsplash.com/photo-1507413245164-6160d8298b31?q=80&w=2070'}" class="w-full h-full object-cover">
                        </div>
                        <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.3em] mb-2 block">DESS Research</span>
                        <h2 class="text-2xl font-800 text-tech-dark uppercase italic tracking-tighter leading-tight mb-4">${dados.titulo}</h2>
                        <div class="h-px bg-slate-100 w-full mb-6"></div>
                        <div class="text-slate-600 text-sm leading-relaxed text-justify max-h-[400px] overflow-y-auto pr-4 custom-scroll">
                            ${dados.texto}
                        </div>
                    </div>
                `,
                showCloseButton: true,
                showConfirmButton: false,
                width: '800px',
                padding: '2.5em',
                background: '#fff',
                borderRadius: '45px'
            });
        }
    </script>
</body>
</html>