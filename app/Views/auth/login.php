<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Soccer Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .soccer-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=2076&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
    </style>
    </head>
    <body class="bg-[#1a7a4a] min-h-screen flex items-center justify-center p-4 font-sans soccer-bg">

    <div class="p-10 w-full max-w-sm">
        <div class="text-center mb-8">
            <h1 class="font-bold text-white tracking-widest uppercase leading-tight">
                <span class="text-6xl block">SOCCER</span>
                <span class="text-5xl block">ACADEMY</span>
            </h1>
            <p class="text-green-100/70 text-xs mt-2 font-medium tracking-wide">Gestão inteligente para Escolinhas de Futebol</p>
        </div>
        <?php if ($error = \App\Core\Session::flash('error')): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-100 p-4 mb-6 rounded-xl text-sm backdrop-blur">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::get('csrf_token'); ?>">
            
            <div>
                <input type="email" name="email" required placeholder="E-mail"
                       class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-green-200/50 focus:outline-none focus:ring-2 focus:ring-white/20 transition">
            </div>

            <div>
                <input type="password" name="senha" required placeholder="Senha"
                       class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-green-200/50 focus:outline-none focus:ring-2 focus:ring-white/20 transition">
            </div>

            <button type="submit" 
                    class="w-full bg-white text-[#1a7a4a] py-4 rounded-xl font-bold text-sm transition-all hover:bg-green-50 shadow-lg">
                ACESSAR
            </button>
        </form>
    </div>

</body>
</html>
