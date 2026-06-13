<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Soccer Academy'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
            tailwind.config = {
        theme: {
          extend: {
            colors: {
              campo:   { DEFAULT: '#1a7a4a', dark: '#145e38', light: '#22a060' },
              destaque:{ DEFAULT: '#f5a623', dark: '#d4891a' },
            },
            fontFamily: {
              sans:    ['Inter', 'sans-serif'],
              display: ['Inter', 'sans-serif'],
            }
          }
        }
      }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden" x-data="{ mobileMenuOpen: false, sidebarOpen: true }">
        
        <!-- HAMBURGER MENU (MOBILE) -->
        <div class="lg:hidden fixed top-0 right-0 p-4 z-50">
            <button @click="mobileMenuOpen = true" class="p-3 bg-[#0f172a] text-white rounded-xl shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>

        <!-- SIDEBAR -->
        <aside :class="[mobileMenuOpen ? 'translate-x-0' : 'translate-x-full', sidebarOpen ? 'lg:w-72' : 'lg:w-20']" 
               class="fixed inset-y-0 right-0 z-[60] bg-[#0f172a] text-gray-400 transition-all duration-300 shadow-2xl lg:translate-x-0 lg:static lg:shadow-none">
            
            <!-- TOGGLE BUTTON -->
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex absolute -right-3 top-8 bg-white text-slate-800 border border-slate-200 rounded-full p-1 shadow-md hover:bg-slate-50 transition-all z-[70]">
                <svg x-show="sidebarOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                <svg x-show="!sidebarOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div class="h-full flex flex-col">
                <!-- LOGO AREA -->
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div :class="sidebarOpen ? 'opacity-100' : 'opacity-0'" class="flex items-center transition-all overflow-hidden">
                            <span class="font-display font-bold text-white text-lg tracking-widest uppercase whitespace-nowrap">Soccer Academy</span>
                        </div>
                        <button @click="mobileMenuOpen = false" class="lg:hidden p-2 hover:bg-white/5 rounded-xl transition-colors text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- NAVIGATION -->
                <nav class="flex-1 overflow-y-auto px-4 space-y-1 mt-4">
                    <a href="/dashboard" class="group flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $_SERVER['REQUEST_URI'] === '/dashboard' ? 'bg-campo text-white shadow-lg shadow-campo/20' : 'hover:bg-white/5 hover:text-white'; ?>">
                        <svg class="w-5 h-5 <?php echo $_SERVER['REQUEST_URI'] === '/dashboard' ? 'text-white' : 'text-gray-500 group-hover:text-campo'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span x-show="sidebarOpen" class="font-medium whitespace-nowrap">Dashboard</span>
                    </a>

                    <a href="/financeiro" class="group flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $_SERVER['REQUEST_URI'] === '/financeiro' ? 'bg-campo text-white shadow-lg shadow-campo/20' : 'hover:bg-white/5 hover:text-white'; ?>">
                        <svg class="w-5 h-5 <?php echo $_SERVER['REQUEST_URI'] === '/financeiro' ? 'text-white' : 'text-gray-500 group-hover:text-campo'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span x-show="sidebarOpen" class="font-medium whitespace-nowrap">Financeiro</span>
                    </a>
                    
                    <a href="/alunos" class="group flex items-center gap-3 p-3 rounded-xl transition-all <?php echo strpos($_SERVER['REQUEST_URI'], '/alunos') === 0 ? 'bg-campo text-white shadow-lg shadow-campo/20' : 'hover:bg-white/5 hover:text-white'; ?>">
                        <svg class="w-5 h-5 <?php echo strpos($_SERVER['REQUEST_URI'], '/alunos') === 0 ? 'text-white' : 'text-gray-500 group-hover:text-campo'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span x-show="sidebarOpen" class="font-medium whitespace-nowrap">Gestão de Alunos</span>
                    </a>

                    <?php if (\App\Core\Auth::hasRole('admin')): ?>
                        <a href="/usuarios" class="group flex items-center gap-3 p-3 rounded-xl transition-all <?php echo $_SERVER['REQUEST_URI'] === '/usuarios' ? 'bg-campo text-white shadow-lg shadow-campo/20' : 'hover:bg-white/5 hover:text-white'; ?>">
                            <svg class="w-5 h-5 <?php echo $_SERVER['REQUEST_URI'] === '/usuarios' ? 'text-white' : 'text-gray-500 group-hover:text-campo'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span x-show="sidebarOpen" class="font-medium whitespace-nowrap">Usuários</span>
                        </a>
                    <?php endif; ?>
                </nav>

                <!-- USER PROFILE FOOTER -->
                <div class="p-4 border-t border-white/5 bg-black/20">
                    <div class="flex items-center gap-3 p-2">
                        <div class="w-10 h-10 rounded-xl bg-campo/20 flex items-center justify-center text-campo font-bold border border-campo/30">
                            <?php echo substr(\App\Core\Auth::user()['nome'], 0, 1); ?>
                        </div>
                        <div x-show="sidebarOpen" class="flex-1 min-w-0 transition-all">
                            <p class="text-sm font-bold text-white truncate"><?php echo \App\Core\Auth::user()['nome']; ?></p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest"><?php echo \App\Core\Auth::user()['perfil']; ?></p>
                        </div>
                        <a href="/logout" class="p-2 text-gray-500 hover:text-red-400 transition-colors" title="Sair">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col overflow-y-auto bg-gray-50">
            
            <!-- CONTENT AREA -->
            <section class="p-8 md:p-12">
                <div class="max-w-6xl mx-auto">
                    <?php require_once __DIR__ . "/../$view.php"; ?>
                </div>
            </section>

        </main>

    </div>

    <!-- Global Toast -->
    <div x-data="{ show: false, msg: '', type: 'success' }"
         x-on:notify.window="show=true; msg=$event.detail.msg; type=$event.detail.type; setTimeout(()=>show=false,3000)"
         x-show="show" x-transition x-cloak
         class="fixed bottom-4 right-4 z-[9999] px-5 py-3 rounded-xl shadow-lg text-white text-sm font-medium"
         :class="type==='success' ? 'bg-campo' : 'bg-red-500'">
      <span x-text="msg"></span>
    </div>

</body>
</html>
