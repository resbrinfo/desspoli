<?php 
require_once 'adm/config.php'; 

// Busca Docentes e Alunos (Ajuste os nomes das tabelas/colunas se necessário)
try {
    $docentes = $pdo->query("SELECT * FROM pesquisadores WHERE tipo = 'docente' ORDER BY nome ASC")->fetchAll();
    $alunos = $pdo->query("SELECT * FROM pesquisadores WHERE tipo = 'aluno' ORDER BY nome ASC")->fetchAll();
} catch (PDOException $e) {
    $docentes = $alunos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisadores | DESS IA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { 'dess-green': '#44B058', 'tech-dark': '#0F172A' } } } }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .tab-card:hover .icon-box { transform: scale(1.1) rotate(5deg); }
    </style>
</head>
<body class="bg-white">

    <?php include 'includes/navbar.php'; ?>

    <section class="pt-44 pb-32 bg-tech-dark relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-dess-green/10 blur-[120px] rounded-full"></div>
        <div class="container mx-auto px-6 relative z-10">
            <h1 class="text-5xl md:text-7xl font-800 text-white uppercase tracking-tighter italic mb-12 leading-none">
                Capital <span class="text-dess-green">Humano</span>
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
                <a href="#docentes" class="tab-card glass-card p-8 rounded-[40px] border border-white/10 flex items-center gap-6 transition-all hover:bg-dess-green group">
                    <div class="icon-box w-20 h-20 bg-tech-dark rounded-[30px] flex items-center justify-center text-3xl text-dess-green transition-all group-hover:bg-white">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h3 class="text-white text-xl font-800 uppercase italic tracking-tighter">Corpo Docente</h3>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest group-hover:text-white/80">Professores e Doutores</p>
                    </div>
                </a>

                <a href="#alunos" class="tab-card glass-card p-8 rounded-[40px] border border-white/10 flex items-center gap-6 transition-all hover:bg-dess-green group">
                    <div class="icon-box w-20 h-20 bg-tech-dark rounded-[30px] flex items-center justify-center text-3xl text-dess-green transition-all group-hover:bg-white">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <h3 class="text-white text-xl font-800 uppercase italic tracking-tighter">Corpo Discente</h3>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest group-hover:text-white/80">Graduação e Pós</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section id="docentes" class="py-24 scroll-mt-32">
        <div class="container mx-auto px-6">
            <div class="flex items-center gap-4 mb-16">
                <span class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-tech-dark text-xl font-800 italic">01</span>
                <h2 class="text-3xl font-800 text-tech-dark uppercase tracking-tighter italic">Professores <span class="text-dess-green">Pesquisadores</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <?php foreach($docentes as $d): ?>
                <div class="group text-center">
                    <div class="relative w-full aspect-[4/5] rounded-[60px] overflow-hidden mb-6 shadow-sm group-hover:shadow-2xl transition-all duration-500">
                        <img src="<?= INCLUDE_PATH ?>adm/uploads/<?= $d['foto'] ?>" 
                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($d['nome']) ?>&background=0F172A&color=fff&size=512'"
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-tech-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-8">
                            <div class="flex gap-4">
                                <a href="<?= $d['lattes'] ?>" class="w-10 h-10 bg-dess-green text-white rounded-full flex items-center justify-center hover:scale-110 transition-transform"><i class="fas fa-file-alt"></i></a>
                                <a href="<?= $d['linkedin'] ?>" class="w-10 h-10 bg-white text-tech-dark rounded-full flex items-center justify-center hover:scale-110 transition-transform"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <h4 class="text-lg font-800 text-tech-dark uppercase leading-tight"><?= $d['nome'] ?></h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2"><?= $d['cargo'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="alunos" class="py-24 bg-slate-50 scroll-mt-32">
        <div class="container mx-auto px-6">
            <div class="flex items-center gap-4 mb-16">
                <span class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-tech-dark text-xl font-800 italic border border-slate-200">02</span>
                <h2 class="text-3xl font-800 text-tech-dark uppercase tracking-tighter italic">Corpo <span class="text-dess-green">Discente</span></h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach($alunos as $a): ?>
                <div class="bg-white p-6 rounded-[40px] border border-slate-100 text-center hover:shadow-xl transition-all group">
                    <div class="w-20 h-20 mx-auto rounded-2xl overflow-hidden mb-4 relative">
                        <img src="<?= INCLUDE_PATH ?>adm/uploads/<?= $a['foto'] ?>" 
                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($a['nome']) ?>&background=44B058&color=fff'"
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <h5 class="text-[10px] font-800 text-tech-dark uppercase tracking-tight leading-tight"><?= $a['nome'] ?></h5>
                    <span class="inline-block mt-2 px-3 py-1 bg-slate-50 rounded-full text-[8px] font-800 text-dess-green uppercase"><?= $a['nivel'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>