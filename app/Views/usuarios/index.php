<div x-data="userManagement()" class="space-y-8">
    
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Usuários</h1>
            <p class="text-gray-500 mt-2">Gerencie os acessos e permissões da equipe.</p>
        </div>
        
        <button @click="openModal()" class="w-full md:w-auto bg-campo hover:bg-campo-dark text-white px-6 py-4 rounded-2xl font-bold text-sm transition-all flex items-center justify-center gap-3 shadow-xl shadow-campo/20 hover:-translate-y-1">
            <div class="bg-white/20 p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
            ADICIONAR USUÁRIO
        </button>
    </div>

    <?php if ($success = \App\Core\Session::flash('success')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-2xl text-sm font-medium">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if ($error = \App\Core\Session::flash('error')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-2xl text-sm font-medium">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

<!-- TABELA DE USUÁRIOS -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100">
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Usuário</th>
                    <th class="px-8 py-5 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status Acesso</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">E-mail</th>
                    <th class="px-8 py-5 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($usuarios as $u): ?>
                    <tr class="group hover:bg-slate-50/80 transition-all">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-lg border border-slate-200 group-hover:bg-campo group-hover:text-white transition-all">
                                    <?php echo substr($u['nome'], 0, 1); ?>
                                </div>
                                <div>
                                    <p class="text-gray-800 font-bold text-base"><?php echo $u['nome']; ?></p>
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded-lg text-[9px] font-black uppercase tracking-widest"><?php echo $u['perfil']; ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-col items-center gap-1.5">
                                <button @click="toggleStatus(<?php echo $u['id']; ?>)" 
                                        :disabled="<?php echo $u['id'] == 1 ? 'true' : 'false'; ?>"
                                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-campo focus:ring-offset-2 disabled:opacity-30 disabled:cursor-not-allowed shadow-inner"
                                        :class="{'bg-campo': <?php echo $u['ativo'] ? 'true' : 'false'; ?>, 'bg-gray-200': <?php echo !$u['ativo'] ? 'true' : 'false'; ?>}"
                                        role="switch">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                          :class="{'translate-x-5': <?php echo $u['ativo'] ? 'true' : 'false'; ?>, 'translate-x-0': <?php echo !$u['ativo'] ? 'true' : 'false'; ?>}"></span>
                                </button>
                                <span class="text-[9px] font-bold <?php echo $u['ativo'] ? 'text-campo' : 'text-gray-400'; ?> uppercase tracking-tighter">
                                    <?php echo $u['ativo'] ? 'Ativo' : 'Desativado'; ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-gray-600 font-medium"><?php echo $u['email']; ?></td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button @click="openModal(<?php echo htmlspecialchars(json_encode($u)); ?>)" 
                                        class="p-3 rounded-2xl transition-all <?php echo $u['id'] == 1 ? 'text-slate-200 cursor-not-allowed' : 'text-slate-400 hover:text-blue-500 hover:bg-blue-50'; ?>"
                                        <?php echo $u['id'] == 1 ? 'disabled' : ''; ?> title="Editar Acesso">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="/usuarios/excluir/<?php echo $u['id']; ?>" method="POST" onsubmit="return confirm('Excluir este usuário permanentemente?')">
                                    <button type="submit" 
                                            class="p-3 rounded-2xl transition-all <?php echo $u['id'] == 1 ? 'text-slate-200 cursor-not-allowed' : 'text-slate-400 hover:text-red-500 hover:bg-red-50'; ?>"
                                            <?php echo $u['id'] == 1 ? 'disabled' : ''; ?> title="Remover Usuário">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

    <!-- MODAL ADICIONAR/EDITAR -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.outside="modalOpen = false" x-transition class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-100">
            <div class="bg-slate-50 p-8 border-b border-gray-100">
                <h3 class="font-bold text-2xl text-gray-800" x-text="editMode ? 'Editar Usuário' : 'Novo Usuário'"></h3>
                <p class="text-sm text-gray-500">Configure os dados de acesso do colaborador.</p>
            </div>
            
            <form :action="editMode ? '/usuarios/editar/' + formData.id : '/usuarios/novo'" method="POST" class="p-8 space-y-6">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nome do Usuário</label>
                    <input type="text" name="nome" x-model="formData.nome" required class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                </div>
                
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">E-mail de Acesso</label>
                    <input type="email" name="email" x-model="formData.email" required class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Senha</label>
                    <input type="password" name="senha" :placeholder="editMode ? 'Deixe em branco para manter' : 'Defina uma senha forte'" :required="!editMode" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                </div>

                <div class="pt-6 flex gap-4 border-t border-gray-100">
                    <button type="button" @click="modalOpen = false" class="flex-1 px-4 py-4 rounded-2xl text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all">CANCELAR</button>
                    <button type="submit" class="flex-1 px-4 py-4 bg-campo text-white rounded-2xl text-sm font-bold shadow-lg shadow-campo/20 hover:bg-campo-dark transition-all" x-text="editMode ? 'SALVAR ALTERAÇÕES' : 'CADASTRAR'"></button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function userManagement() {
    return {
        modalOpen: false,
        editMode: false,
        formData: {
            id: null,
            nome: '',
            email: ''
        },
        openModal(user = null) {
            if (user) {
                this.editMode = true;
                this.formData = { id: user.id, nome: user.nome, email: user.email };
            } else {
                this.editMode = false;
                this.formData = { id: null, nome: '', email: '' };
            }
            this.modalOpen = true;
        },
        toggleStatus(id) {
            fetch(`/api/usuarios/${id}/toggle`, { method: 'POST' })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Feedback visual simples ou reload
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                });
        }
    }
}
</script>
