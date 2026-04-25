<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página Não Encontrada | DESS IA</title>
    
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
        .glitch-effect {
            position: relative;
            display: inline-block;
        }
        .bg-grid {
            background-size: 50px 50px;
            background-image: linear-gradient(to right, #f1f5f9 1px, transparent 1px),
                              linear-gradient(to bottom, #f1f5f9 1px, transparent 1px);
        }
    </style>
</head>
<body class="overflow-hidden bg-grid">

    <?php include 'includes/navbar.php'; ?>

    <main class="min-h-screen flex items-center justify-center relative px-6">
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-dess-green/5 rounded-full blur-[120px] -z-10"></div>
        <div class="absolute top-1/4 right-10 w-32 h-32 bg-slate-50 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-2xl w-full text-center">
            
            <div class="inline-flex items-center gap-3 px-6 py-2 bg-slate-100 rounded-full mb-8">
                <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                <span class="text-slate-500 text-[10px] font-800 uppercase tracking-[0.4em]">Error Protocol 404</span>
            </div>

            <h1 class="text-[120px] md:text-[180px] font-800 text-tech-dark leading-none tracking-tighter italic opacity-10 select-none">
                404
            </h1>

            <div class="-mt-12 md:-mt-20 relative z-10">
                <h2 class="text-3xl md:text-5xl font-800 text-tech-dark uppercase italic tracking-tighter mb-6">
                    Página <span class="text-dess-green">Desconectada</span>
                </h2>
                
                <p class="text-slate-400 text-sm md:text-base font-medium leading-relaxed mb-12 max-w-lg mx-auto">
                    O link que você tentou acessar foi movido ou não existe mais em nosso ecossistema digital. Verifique a URL ou retorne ao painel principal.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    <a href="<?= INCLUDE_PATH ?>" class="bg-tech-dark text-white px-10 py-5 rounded-2xl text-[10px] font-800 uppercase tracking-widest hover:bg-dess-green transition-all duration-500 shadow-xl shadow-slate-200 flex items-center gap-3 w-full sm:w-auto">
                        <i class="fas fa-home"></i> Voltar para Home
                    </a>
                    
                    <button onclick="history.back()" class="bg-white text-slate-500 border border-slate-200 px-10 py-5 rounded-2xl text-[10px] font-800 uppercase tracking-widest hover:bg-slate-50 transition-all duration-500 flex items-center gap-3 w-full sm:w-auto">
                        <i class="fas fa-arrow-left"></i> Página Anterior
                    </button>
                </div>
            </div>

            <div class="mt-20 pt-10 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between opacity-50">
                <span class="text-[9px] font-800 text-slate-400 uppercase tracking-widest">DESS IA • POLI UPE</span>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-dess-green"></div>
                </div>
            </div>

        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>