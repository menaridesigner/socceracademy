<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
    <div>
        <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Financeiro</h1>
        <p class="text-gray-500 mt-2">Gestão de fluxo de caixa e controle de mensalidades.</p>
    </div>
    
    <div x-data="{ open: false, categoria: 'Mensalidade' }" class="w-full md:w-auto">
        <button @click="open = true" class="w-full md:w-auto bg-campo hover:bg-campo-dark text-white px-6 py-4 rounded-2xl font-bold text-sm transition-all flex items-center justify-center gap-3 shadow-xl shadow-campo/20 hover:-translate-y-1 active:scale-95">
            <div class="bg-white/20 p-1 rounded-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
            NOVO LANÇAMENTO
        </button>

        <!-- Modal Novo Lançamento -->
        <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all">
            <div @click.outside="open = false" x-transition class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100">
                <div class="bg-slate-50 p-8 border-b border-gray-100">
                    <h3 class="font-bold text-2xl text-gray-800">Novo Lançamento</h3>
                    <p class="text-sm text-gray-500">Registre uma nova entrada ou saída financeira.</p>
                </div>
                <form action="/financeiro/novo" method="POST" class="p-8 space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tipo de Operação</label>
                            <div class="flex gap-4">
                                <label class="flex-1 cursor-pointer group">
                                    <input type="radio" name="tipo" value="receita" checked class="peer hidden">
                                    <div class="p-4 border-2 border-gray-100 rounded-2xl flex items-center justify-center gap-2 font-bold text-sm text-gray-400 peer-checked:border-campo peer-checked:bg-campo/5 peer-checked:text-campo transition-all group-hover:bg-gray-50">
                                        <div class="w-2 h-2 rounded-full bg-current"></div>
                                        RECEITA
                                    </div>
                                </label>
                                <label class="flex-1 cursor-pointer group">
                                    <input type="radio" name="tipo" value="despesa" class="peer hidden">
                                    <div class="p-4 border-2 border-gray-100 rounded-2xl flex items-center justify-center gap-2 font-bold text-sm text-gray-400 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-500 transition-all group-hover:bg-gray-50">
                                        <div class="w-2 h-2 rounded-full bg-current"></div>
                                        DESPESA
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Categoria</label>
                            <select name="categoria" x-model="categoria" required class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                                <option value="Mensalidade">Mensalidade</option>
                                <option value="Material">Material Esportivo</option>
                                <option value="Aluguel">Aluguel / Manutenção</option>
                                <option value="Salário">Salário / Professor</option>
                                <option value="Outros">Outros</option>
                            </select>
                        </div>
                        
                        <div class="col-span-2" x-show="categoria === 'Mensalidade'" x-transition>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Aluno Beneficiário</label>
                            <select name="aluno_id" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                                <option value="">Selecione o Aluno...</option>
                                <?php foreach ($alunos as $aluno): ?>
                                    <option value="<?php echo $aluno['id']; ?>"><?php echo $aluno['nome']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Descrição</label>
                            <input type="text" name="descricao" required class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Valor (R$)</label>
                            <input type="text" name="valor" required placeholder="0,00" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm font-bold text-gray-800 focus:ring-2 focus:ring-campo transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Data</label>
                            <input type="date" name="data" value="<?php echo date('Y-m-d'); ?>" required class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
                        </div>
                    </div>

                    <div class="pt-6 flex gap-4 border-t border-gray-100">
                        <button type="button" @click="open = false" class="flex-1 px-4 py-4 rounded-2xl text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all">CANCELAR</button>
                        <button type="submit" class="flex-1 px-4 py-4 bg-campo text-white rounded-2xl text-sm font-bold shadow-lg shadow-campo/20 hover:bg-campo-dark transition-all">CONFIRMAR LANÇAMENTO</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- CARDS DE RESUMO -->
<?php 
    $total_entradas = 0;
    $total_saidas = 0;
    foreach ($lancamentos as $l) {
        if ($l['tipo'] === 'receita') $total_entradas += $l['valor'];
        else $total_saidas += $l['valor'];
    }
    $saldo_final = $saldo_anterior + $total_entradas - $total_saidas;
?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Total de Entradas</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-display font-bold text-campo">R$ <?php echo number_format($total_entradas, 2, ',', '.'); ?></h3>
            <div class="p-3 bg-green-50 rounded-2xl text-campo">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
            </div>
        </div>
    </div>
    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Total de Saídas</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-display font-bold text-red-500">R$ <?php echo number_format($total_saidas, 2, ',', '.'); ?></h3>
            <div class="p-3 bg-red-50 rounded-2xl text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
            </div>
        </div>
    </div>
    <div class="bg-[#0f172a] p-8 rounded-3xl border border-slate-800 shadow-2xl flex flex-col justify-between hover:scale-[1.02] transition-all">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Saldo Acumulado</p>
        <div class="flex items-end justify-between">
            <h3 class="text-3xl font-display font-bold <?php echo $saldo_final >= 0 ? 'text-white' : 'text-red-400'; ?>">
                R$ <?php echo number_format($saldo_final, 2, ',', '.'); ?>
            </h3>
            <div class="p-3 bg-slate-800 rounded-2xl text-slate-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V5a3 3 0 00-3-3H6a3 3 0 00-3 3v11a3 3 0 003 3z"></path></svg>
            </div>
        </div>
    </div>
</div>

<!-- FILTROS E BUSCA -->
<div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm mb-8">
    <form action="/financeiro" method="GET" class="flex flex-col md:flex-row gap-6 items-end">
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Início do Período</label>
                <input type="date" name="data_inicio" value="<?php echo $data_inicio; ?>" 
                       class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Fim do Período</label>
                <input type="date" name="data_fim" value="<?php echo $data_fim; ?>" 
                       class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-campo transition-all">
            </div>
        </div>
        <button type="submit" class="w-full md:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 px-8 py-3 rounded-2xl font-bold text-sm transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            FILTRAR
        </button>
    </form>
</div>

<!-- LISTA DE LANÇAMENTOS -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100">
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Data / Categoria</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Descrição / Aluno</th>
                    <th class="px-8 py-5 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest">Valor</th>
                    <th class="px-8 py-5 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">Ação</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($lancamentos as $l): ?>
                    <tr class="group hover:bg-slate-50/80 transition-all">
                        <td class="px-8 py-6">
                            <p class="text-gray-800 font-bold mb-1"><?php echo date('d/m/Y', strtotime($l['data'])); ?></p>
                            <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-bold uppercase tracking-wider"><?php echo $l['categoria']; ?></span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-gray-800 font-medium mb-1"><?php echo $l['descricao']; ?></p>
                            <?php if ($l['aluno_nome']): ?>
                                <div class="flex items-center gap-1.5 text-campo font-bold text-[10px] uppercase tracking-wide">
                                    <div class="w-1.5 h-1.5 rounded-full bg-campo"></div>
                                    <?php echo $l['aluno_nome']; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <span class="text-lg font-display font-bold <?php echo $l['tipo'] === 'receita' ? 'text-campo' : 'text-red-500'; ?>">
                                <?php echo ($l['tipo'] === 'receita' ? '+ ' : '- ') . 'R$ ' . number_format($l['valor'], 2, ',', '.'); ?>
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center">
                                <?php if (\App\Core\Auth::hasRole('admin')): ?>
                                    <form action="/financeiro/excluir/<?php echo $l['id']; ?>" method="POST" onsubmit="return confirm('Deseja realmente excluir este lançamento?')">
                                        <button type="submit" class="p-3 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($lancamentos)): ?>
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            </div>
                            <p class="text-gray-400 italic text-sm">Nenhum lançamento encontrado para este período.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
