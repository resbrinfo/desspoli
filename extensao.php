<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Busca todos os projetos de extensão
    $stmt = $pdo->query("SELECT * FROM extensao ORDER BY id DESC");
    $projetos = $stmt->fetchAll();
} catch (PDOException $e) {
    $projetos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projetos de Extensão | DESS IA</title>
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
        .blog-card { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .blog-card:hover { transform: translateY(-8px); }
        .modal-blur { backdrop-filter: blur(8px); background-color: rgba(15, 23, 42, 0.8); }
    </style>
</head>
<body class="bg-slate-50/50">

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-32 text-center relative overflow-hidden">
        <div class="container mx-auto px-6 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.5em] mb-4 block">Social Engagement</span>
            <h1 class="text-5xl md:text-7xl font-800 text-white uppercase tracking-tighter italic leading-none">
                Projetos de <span class="text-dess-green">Extensão</span>
            </h1>
            <p class="mt-6 text-slate-400 text-sm max-w-2xl mx-auto font-medium">
                Conectando o conhecimento acadêmico às demandas da sociedade através de ações práticas e inovadoras.
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                
                <?php foreach($projetos as $p): ?>
                <div class="blog-card bg-white rounded-[35px] overflow-hidden border border-slate-100 shadow-sm flex flex-col group cursor-pointer" 
                     onclick="openModal('<?= addslashes($p['titulo']) ?>', '<?= addslashes(nl2br($p['texto'])) ?>', '<?= INCLUDE_PATH ?>adm/extensao/uploads/<?= $p['imagem'] ?>')">
                    
                    <div class="h-44 overflow-hidden relative">
                        <img src="<?= INCLUDE_PATH ?>adm/extensao/uploads/<?= $p['imagem'] ?>" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                             alt="<?= $p['titulo'] ?>">
                        <div class="absolute top-4 left-4">
                            <span class="bg-dess-green text-white text-[8px] font-800 px-3 py-1 rounded-full uppercase tracking-widest">Ativo</span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-sm font-800 text-tech-dark uppercase italic leading-tight mb-4 line-clamp-2 group-hover:text-dess-green transition-colors">
                            <?= htmlspecialchars($p['titulo']) ?>
                        </h3>
                        
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-50">
                            <span class="text-[9px] font-800 text-slate-400 uppercase tracking-widest italic">Saiba Mais</span>
                            <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-tech-dark group-hover:bg-dess-green group-hover:text-white transition-all">
                                <i class="fas fa-plus text-[10px]"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <div id="projectModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 md:p-10">
        <div class="absolute inset-0 modal-blur" onclick="closeModal()"></div>
        
        <div class="bg-white w-full max-w-4xl max-h-[90vh] rounded-[50px] shadow-2xl relative z-10 overflow-hidden flex flex-col md:flex-row">
            <button onclick="closeModal()" class="absolute top-6 right-6 z-20 w-10 h-10 bg-white/20 hover:bg-white/40 backdrop-blur rounded-full flex items-center justify-center text-white md:text-tech-dark transition-all">
                <i class="fas fa-times"></i>
            </button>

            <div class="md:w-1/2 h-64 md:h-auto bg-slate-200">
                <img id="modalImg" src="" class="w-full h-full object-cover" alt="Imagem do Projeto">
            </div>

            <div class="md:w-1/2 p-8 md:p-12 overflow-y-auto">
                <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-4 block">Detalhes do Projeto</span>
                <h2 id="modalTitle" class="text-2xl md:text-3xl font-800 text-tech-dark uppercase italic tracking-tighter leading-tight mb-6"></h2>
                
                <div id="modalText" class="text-slate-500 text-sm leading-relaxed mb-8 space-y-4">
                    </div>

                <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                    <img src="<?= INCLUDE_PATH ?>img/logo.png" class="h-4 opacity-20" alt="">
                    <span class="text-[9px] font-800 text-slate-300 uppercase tracking-widest italic">UPE • POLI • DESS IA</span>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        function openModal(title, text, imgSrc) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalText').innerHTML = text;
            document.getElementById('modalImg').src = imgSrc;
            
            const modal = document.getElementById('projectModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Trava scroll do fundo
        }

        function closeModal() {
            const modal = document.getElementById('projectModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Libera scroll
        }

        // Fechar com a tecla Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });
    </script>

</body>
</html>