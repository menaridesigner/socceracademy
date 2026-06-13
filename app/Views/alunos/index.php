<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Alunos</h1>
        <p class="text-gray-500 mt-2">Gestão completa da base de alunos matriculados.</p>
    </div>
    <a href="/alunos/novo" class="w-full md:w-auto bg-campo hover:bg-campo-dark text-white px-6 py-4 rounded-xl font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-campo/20 hover:-translate-y-0.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        NOVO ALUNO
    </a>
</div>

<?php if ($success = \App\Core\Session::flash('success')): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg text-sm">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<!-- Filtros -->
<div class="bg-white p-4 rounded-2xl shadow-sm mb-6">
    <form action="/alunos" method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Buscar</label>
            <input type="text" name="q" value="<?php echo $_GET['q'] ?? ''; ?>" placeholder="Nome, CPF ou Responsável..." 
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
        </div>
        
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                <option value="">Todos</option>
                <option value="1" <?php echo ($_GET['status'] ?? '') === '1' ? 'selected' : ''; ?>>Ativos</option>
                <option value="0" <?php echo ($_GET['status'] ?? '') === '0' ? 'selected' : ''; ?>>Inativos</option>
            </select>
        </div>

        <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium text-sm transition-colors">
            Filtrar
        </button>
    </form>
</div>

<script>
    function updateStatus(id, selectElement) {
        const ativo = selectElement.value;
        fetch(`/api/alunos/${id}/toggle`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `ativo=${ativo}`
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Erro ao atualizar status');
                }
            });
    }
</script>

<!-- Tabela -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100">
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Aluno</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Responsável</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Pagamento</th>
                    <th class="px-8 py-5 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($alunos as $aluno): ?>
                    <?php 
                        // Corrigindo: Considera pago apenas se o status for explicitamente 'pago'.
                        $venc = $aluno['ultimo_vencimento'] ? new \DateTime($aluno['ultimo_vencimento']) : null;
                        $esta_pago = ($aluno['status_pagamento'] === 'pago');
                        $esta_vencido = ($venc && $venc < new \DateTime('today'));
                        
                        // Um aluno sem registro de mensalidade (NULL) ou com status diferente de pago é considerado atrasado se a data venceu
                        // Se não tiver vencimento, vamos considerar como não pago (pendente).
                        $esta_atrasado = (!$esta_pago && ($esta_vencido || !$venc));
                        $em_dia = !$esta_atrasado;
                    ?>
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 font-bold border border-slate-200 group-hover:bg-campo group-hover:text-white transition-all overflow-hidden">
                                    <?php if ($aluno['foto']): ?>
                                        <img src="/uploads/fotos_alunos/<?php echo $aluno['foto']; ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <?php echo substr($aluno['nome'], 0, 1); ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <a href="/alunos/perfil/<?php echo $aluno['id']; ?>" class="font-bold text-gray-800 hover:text-campo transition-colors text-base"><?php echo $aluno['nome']; ?></a>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-0.5"><?php echo date_diff(date_create($aluno['data_nascimento']), date_create('now'))->y; ?> anos • CPF: <?php echo $aluno['cpf'] ?: 'N/D'; ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <select onchange="updateStatus(<?php echo $aluno['id']; ?>, this)" 
                                    class="text-xs font-bold py-1 px-3 rounded-full border-0 focus:ring-0 cursor-pointer <?php echo $aluno['ativo'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; ?>">
                                <option value="true" <?php echo $aluno['ativo'] ? 'selected' : ''; ?>>Ativo</option>
                                <option value="false" <?php echo !$aluno['ativo'] ? 'selected' : ''; ?>>Inativo</option>
                            </select>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-gray-700 font-medium"><?php echo $aluno['responsavel_nome']; ?></p>
                            <div class="flex items-center gap-1.5 text-[10px] text-gray-400 font-bold uppercase tracking-wide mt-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <?php echo $aluno['telefone'] ?: $aluno['responsavel_telefone']; ?>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <?php if ($em_dia): ?>
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                    <div class="w-1 h-1 rounded-full bg-blue-600"></div>
                                    PAGO
                                </div>
                            <?php else: ?>
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-100 animate-pulse">
                                    <div class="w-1 h-1 rounded-full bg-red-600"></div>
                                    ATRASADO
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="/alunos/perfil/<?php echo $aluno['id']; ?>" class="p-3 text-gray-400 hover:text-campo hover:bg-campo/5 rounded-2xl transition-all" title="Perfil e Financeiro">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </a>
                                <a href="/alunos/editar/<?php echo $aluno['id']; ?>" class="p-3 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-2xl transition-all" title="Editar Dados">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            
            <?php if (empty($alunos)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">
                        Nenhum aluno encontrado.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
