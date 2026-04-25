<?php 
require_once 'adm/config.php'; 
header('Content-Type: text/html; charset=utf-8'); // Adicione esta linha

try {
    /** * SQL Corrigido para cat_alunos
     * Vincula a situação do aluno à URL da categoria para pegar o nome legível e a ordem.
     */
    $sql = "SELECT 
                a.id, a.nome, a.email, a.situacao, a.foto,
                c.nome as categoria_nome,
                c.url as categoria_url
            FROM alunos a
            INNER JOIN cat_alunos c ON a.situacao = c.url
            ORDER BY c.id ASC, a.nome ASC"; 
            
    $stmt = $pdo->query($sql);
    $todos_alunos = $stmt->fetchAll();

    // Agrupa os alunos por nome da categoria para criar as seções
    $alunos_agrupados = [];
    foreach ($todos_alunos as $aluno) {
        $alunos_agrupados[$aluno['categoria_nome']][] = $aluno;
    }

    // Busca as categorias para o Dropdown de Filtro
    $categorias_filtro = $pdo->query("SELECT nome, url FROM cat_alunos ORDER BY id ASC")->fetchAll();

} catch (PDOException $e) {
    die("Erro ao carregar dados: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corpo Discente | DESS IA</title>
    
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
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; scroll-behavior: smooth; }

        .hero-gradient { background: linear-gradient(135deg, #0F172A 0%, #1e293b 100%); }   

        .card-aluno {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
        }
        .card-aluno:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: #44B058;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'includes/navbar.php'; ?>

     <section class="hero-gradient pt-44 pb-32 relative overflow-hidden">
        <div class="container mx-auto px-6">
                    <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-dess-green text-[10px] font-800 uppercase tracking-[0.4em] mb-6 block">Institucional</span>
            
            <h1 class="text-5xl md:text-8xl font-800 text-white uppercase tracking-tighter italic leading-none mb-8">
                Corpo <span class="text-dess-green">Discente</span>
            </h1>
            
        </div>

            <div class="flex flex-col md:flex-row gap-4 bg-slate-50 p-6 rounded-[30px] border border-slate-100 shadow-sm">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="searchInput" placeholder="Pesquisar por nome do aluno..." 
                        class="w-full pl-12 pr-4 py-3.5 rounded-2xl border-none focus:ring-2 ring-dess-green outline-none font-semibold text-sm">
                </div>
                
                <div class="md:w-72 relative">
                    <select id="filterSituacao" class="w-full px-5 py-3.5 rounded-2xl border-none focus:ring-2 ring-dess-green outline-none font-semibold text-sm appearance-none bg-white cursor-pointer">
                        <option value="all">Todas as categorias</option>
                        <?php foreach($categorias_filtro as $cat): ?>
                            <option value="<?= $cat['nome'] ?>"><?= $cat['nome'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="container mx-auto px-6">
            <?php if(empty($alunos_agrupados)): ?>
                <div class="text-center py-20 text-slate-400 font-medium">Nenhum aluno vinculado às categorias existentes.</div>
            <?php else: ?>
                
                <?php foreach ($alunos_agrupados as $nome_categoria => $lista_alunos): ?>
                    <div class="situacao-group mb-20" data-cat-name="<?= $nome_categoria ?>">
                        <div class="flex items-center gap-4 mb-10">
                            <h2 class="text-xl font-800 text-tech-dark uppercase italic tracking-tight"><?= $nome_categoria ?></h2>
                            <div class="h-px bg-slate-200 flex-1"></div>
                            <span class="text-[10px] font-800 text-slate-300 uppercase tracking-widest"><?= count($lista_alunos) ?> Integrantes</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <?php foreach ($lista_alunos as $a): ?>
                                <div class="card-aluno student-card bg-white rounded-[35px] overflow-hidden flex h-48 shadow-sm" 
                                     data-name="<?= strtolower($a['nome']) ?>">
                                    
                                    <div class="w-2/5 shrink-0 relative bg-slate-100">
                                        <?php 
                                            $caminhoFoto = INCLUDE_PATH . "adm/alunos/uploads/" . $a['foto'];
                                            $src = (!empty($a['foto'])) ? $caminhoFoto : "https://ui-avatars.com/api/?name=".urlencode($a['nome'])."&background=44B058&color=fff";
                                        ?>
                                        <img src="<?= $src ?>" alt="<?= $a['nome'] ?>"
                                             class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                                    </div>

                                    <div class="w-3/5 p-6 flex flex-col justify-between">
                                        <div class="overflow-hidden">
                                            <h3 class="text-[14px] font-800 text-tech-dark uppercase italic mb-2 truncate">
                                                <?= $a['nome'] ?>
                                            </h3>
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-envelope text-dess-green text-[10px]"></i>
                                                <p class="text-[10px] font-bold text-slate-400 truncate"><?= $a['email'] ?></p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between pt-2">
                                            <a href="mailto:<?= $a['email'] ?>" class="w-9 h-9 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-dess-green hover:text-white transition-all shadow-sm">
                                                <i class="fas fa-envelope text-[10px]"></i>
                                            </a>
                                            <span class="text-[8px] font-800 text-slate-200 uppercase tracking-widest italic">DESS.IA</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        const inputBusca = document.getElementById('searchInput');
        const selectFiltro = document.getElementById('filterSituacao');
        const gruposCategorias = document.querySelectorAll('.situacao-group');

        function filtrar() {
            const termo = inputBusca.value.toLowerCase();
            const categoriaSelecionada = selectFiltro.value;

            gruposCategorias.forEach(grupo => {
                const nomeDaCategoria = grupo.getAttribute('data-cat-name');
                const cardsAlunos = grupo.querySelectorAll('.student-card');
                let temResultadoNoGrupo = false;

                cardsAlunos.forEach(card => {
                    const nomeAluno = card.getAttribute('data-name');
                    
                    const bateTexto = nomeAluno.includes(termo);
                    const bateCategoria = (categoriaSelecionada === 'all' || categoriaSelecionada === nomeDaCategoria);

                    if (bateTexto && bateCategoria) {
                        card.style.display = 'flex';
                        temResultadoNoGrupo = true;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Mostra/Esconde a seção inteira (título + grid)
                grupo.style.display = temResultadoNoGrupo ? 'block' : 'none';
            });
        }

        inputBusca.addEventListener('input', filtrar);
        selectFiltro.addEventListener('change', filtrar);
    </script>

</body>
</html>