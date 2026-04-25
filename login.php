<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DESS| Login Administrativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dess-green': '#44B058',
                        'dess-lime': '#8CC63F',
                        'tech-dark': '#0F172A',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .btn-dess { 
            background: linear-gradient(135deg, #44B058 0%, #8CC63F 100%);
            transition: all 0.3s ease;
        }
        .btn-dess:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(68, 176, 88, 0.3);
        }
        /* Efeito de vidro no card */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center relative overflow-hidden">

    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-dess-green/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-dess-lime/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-md mx-auto">
            
            <div class="text-center mb-8">
                <a href="index.php" class="inline-flex items-center gap-2 group">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm group-hover:rotate-6 transition-transform">
                        <i class="fas fa-leaf text-dess-green text-2xl"></i>
                    </div>
                </a>
            </div>

            <div class="glass-card border border-white rounded-[40px] shadow-2xl p-10">
                <div class="text-center mb-10">
                    <h2 class="text-2xl font-800 text-tech-dark tracking-tight">Bem-vindo ao Painel</h2>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-2">Área Administrativa Restrita</p>
                </div>

                <form action="adm/auth.php" method="POST" class="space-y-6">
                    <div class="relative">
                        <label class="text-[10px] font-800 text-slate-400 uppercase tracking-widest ml-4 mb-1 block">Utilizador / E-mail</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="usuario" placeholder="admin@dess.com" 
                                class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 ring-dess-green focus:bg-white outline-none transition-all text-sm font-semibold" required>
                        </div>
                    </div>

                    <div class="relative">
                        <label class="text-[10px] font-800 text-slate-400 uppercase tracking-widest ml-4 mb-1 block">Palavra-passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="senha" placeholder="••••••••" 
                                class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 ring-dess-green focus:bg-white outline-none transition-all text-sm font-semibold" required>
                        </div>
                    </div>

                    <div class="text-right">
                        <a href="#" class="text-[10px] font-bold text-dess-green hover:underline uppercase tracking-tight">Recuperar acesso?</a>
                    </div>

                    <button type="submit" class="w-full py-4 btn-dess text-white rounded-2xl font-800 uppercase tracking-widest text-xs shadow-lg">
                        Entrar no Sistema <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </form>
            </div>

            <p class="text-center text-slate-400 text-[10px] mt-8 uppercase font-bold tracking-widest">
                &copy; 2026 DESS | Escola Politécnica UPE
            </p>
        </div>
    </div>

</body>
</html>