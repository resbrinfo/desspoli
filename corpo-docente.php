<?php 
// 1. CARREGA O CONFIG (Indispensável para o INCLUDE_PATH funcionar)
require_once 'config.php'; 
header('Content-Type: text/html; charset=utf-8'); // Adicione esta linha

try {
    // Busca os dados em ORDEM ALFABÉTICA pelo nome
    $stmt = $pdo->query("SELECT id, imagem, nome, lattes, email, texto FROM docentes ORDER BY nome ASC");
    $docentes = $stmt->fetchAll();
} catch (PDOException $e) {
    $docentes = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corpo Docente | DESS IA</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dess-green': '#44B058',
                        'tech-dark': '#0F172A',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }

        .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%); }        
        
        .card-horizontal {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
        }
        
        .card-horizontal:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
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

    <section class="hero-gradient pt-44 pb-32 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-dess-green/5 blur-[120px] rounded-full"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-6 block">Institucional</span>
            
            <h1 class="text-5xl md:text-8xl font-800 text-white uppercase tracking-tighter italic leading-none mb-8">
                Corpo <span class="text-dess-green">Docente</span>
            </h1>
            
        </div>
    </section>

    <section class="py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php foreach($docentes as $d): ?>
                <div class="card-horizontal bg-white rounded-[35px] overflow-hidden flex h-48 shadow-sm">
                    
                    <div class="w-2/5 shrink-0 relative bg-slate-50">
                        <?php 
                            // Caminho: adm/docentes/uploads/
                            $caminhoFoto = INCLUDE_PATH . "adm/docentes/uploads/" . $d['imagem'];
                            
                            // Fallback caso a imagem não exista
                            $src = (!empty($d['imagem'])) ? $caminhoFoto : "https://ui-avatars.com/api/?name=".urlencode($d['nome'])."&background=0F172A&color=fff";
                        ?>
                        <img src="<?= $src ?>" 
                             class="w-full h-full object-cover transition-transform duration-700 hover:scale-110"
                             alt="<?= $d['nome'] ?>">
                    </div>

                    <div class="w-3/5 p-6 flex flex-col justify-between">
                        <div class="overflow-hidden">
                            <h3 class="text-[14px] font-800 text-tech-dark leading-tight uppercase italic mb-2 truncate">
                                <?= $d['nome'] ?>
                            </h3>
                            
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-envelope text-dess-green text-[10px]"></i>
                                <p class="text-[10px] font-bold text-slate-400 truncate">
                                    <?= $d['email'] ?>
                                </p>
                            </div>

                            <p class="text-[9px] text-slate-400 font-medium leading-relaxed line-clamp-2">
                                <?= $d['texto'] ?>
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <a href="<?= $d['lattes'] ?>" target="_blank" 
                               class="w-9 h-9 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-dess-green hover:text-white hover:border-dess-green transition-all shadow-sm">
                                <i class="fas fa-plus text-[10px]"></i>
                            </a>
                            
                            <span class="text-[8px] font-800 text-slate-200 uppercase tracking-widest">DESS.IA</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>