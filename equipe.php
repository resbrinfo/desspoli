<?php 
// 1. CARREGA O CONFIG
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8');

try {
    // Busca os dados da tabela funcionarios conforme suas colunas
    $stmt = $pdo->query("SELECT id, imagem, nome, funcao, email, data FROM funcionarios ORDER BY nome ASC");
    $equipe = $stmt->fetchAll();
} catch (PDOException $e) {
    $equipe = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipe Técnica | DESS IA</title>
    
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
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'includes/navbar.php'; ?>

    <section class="hero-gradient pt-44 pb-32 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-dess-green/5 blur-[120px] rounded-full"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-6 block">Institucional</span>
            
            <h1 class="text-5xl md:text-8xl font-800 text-white uppercase tracking-tighter italic leading-none mb-8">
                Equipe <span class="text-dess-green">Técnica</span>
            </h1>
            <p class="text-slate-400 text-sm max-w-2xl mx-auto uppercase font-bold tracking-widest italic">
                Profissionais dedicados ao suporte e evolução do ecossistema DESS
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php if($equipe): foreach($equipe as $f): ?>
                <div class="card-horizontal bg-white rounded-[35px] overflow-hidden flex h-48 shadow-sm">
                    
                    <div class="w-2/5 shrink-0 relative bg-slate-50">
                        <?php 
                            // Ajuste o caminho da pasta conforme sua estrutura no servidor
                            $caminhoFoto = INCLUDE_PATH . "adm/equipe/uploads/" . $f['imagem'];
                            $src = (!empty($f['imagem'])) ? $caminhoFoto : "https://ui-avatars.com/api/?name=".urlencode($f['nome'])."&background=0F172A&color=fff";
                        ?>
                        <img src="<?= $src ?>" 
                             class="w-full h-full object-cover transition-transform duration-700 hover:scale-110"
                             alt="<?= $f['nome'] ?>">
                    </div>

                    <div class="w-3/5 p-6 flex flex-col justify-between">
                        <div class="overflow-hidden">
                            <h3 class="text-[14px] font-800 text-tech-dark leading-tight uppercase italic mb-1 truncate">
                                <?= $f['nome'] ?>
                            </h3>
                            
                            <p class="text-dess-green text-[9px] font-800 uppercase tracking-widest mb-3 italic">
                                <?= $f['funcao'] ?>
                            </p>
                            
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-envelope text-slate-300 text-[10px]"></i>
                                <p class="text-[10px] font-bold text-slate-400 truncate">
                                    <?= $f['email'] ?>
                                </p>
                            </div>

                            <p class="text-[8px] text-slate-300 font-bold uppercase tracking-tighter">
                                <i class="fas fa-calendar-alt mr-1"></i> 
                                Desde: <?= date('d/m/Y', strtotime($f['data'])) ?>
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <div class="flex gap-2">
                                <a href="mailto:<?= $f['email'] ?>" 
                                   class="w-8 h-8 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-dess-green hover:text-white hover:border-dess-green transition-all shadow-sm">
                                    <i class="fas fa-paper-plane text-[9px]"></i>
                                </a>
                            </div>
                            
                            <span class="text-[8px] font-800 text-slate-200 uppercase tracking-widest">DESS.TECH</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <div class="col-span-full text-center py-20">
                        <p class="text-slate-400 uppercase font-800 tracking-widest italic">Nenhum funcionário cadastrado.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>