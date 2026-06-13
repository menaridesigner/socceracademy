<div x-data="dashboard()" x-init="fetchKpis()" class="space-y-10">
    
    <div class="mb-10">
        <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Dashboard</h1>
        <p class="text-gray-500 mt-2">Visão geral do sistema e indicadores de desempenho.</p>
    </div>

    <!-- KPIS FINANCEIROS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">
        <!-- Valor Total -->
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Rec. Total</p>
            <h3 class="text-xl font-display font-bold text-campo tracking-tight" x-text="formatCurrency(kpis.valor_total)"></h3>
        </div>

        <!-- Valor Mês -->
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Rec. Mês</p>
            <h3 class="text-xl font-display font-bold text-campo tracking-tight" x-text="formatCurrency(kpis.valor_mes)"></h3>
        </div>

        <!-- Total Despesas -->
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Desp. Total</p>
            <h3 class="text-xl font-display font-bold text-red-500 tracking-tight" x-text="formatCurrency(kpis.total_despesas)"></h3>
        </div>

        <!-- Despesas Mês -->
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Desp. Mês</p>
            <h3 class="text-xl font-display font-bold text-red-500 tracking-tight" x-text="formatCurrency(kpis.despesas_mes)"></h3>
        </div>

        <!-- Saldo Total -->
        <div class="bg-[#0f172a] rounded-xl p-6 flex flex-col justify-between border border-slate-800 shadow-xl hover:scale-[1.02] transition-all">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Saldo Total</p>
            <h3 class="text-xl font-display font-bold tracking-tight" :class="kpis.saldo_total >= 0 ? 'text-white' : 'text-red-400'" x-text="formatCurrency(kpis.saldo_total)"></h3>
        </div>

        <!-- Saldo do Mês -->
        <div class="bg-[#1e293b] rounded-xl p-6 flex flex-col justify-between border border-slate-700 shadow-xl hover:scale-[1.02] transition-all">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Saldo Mês</p>
            <h3 class="text-xl font-display font-bold tracking-tight" :class="kpis.saldo_mes >= 0 ? 'text-white' : 'text-red-400'" x-text="formatCurrency(kpis.saldo_mes)"></h3>
        </div>
    </div>

    <!-- KPIS ALUNOS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Alunos</p>
                <h3 class="text-2xl font-display font-bold text-gray-800" x-text="kpis.total_alunos"></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center text-green-500 border border-green-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alunos Ativos</p>
                <h3 class="text-2xl font-display font-bold text-green-600" x-text="kpis.alunos_ativos"></h3>
            </div>
        </div>

        <!-- Alunos Inativos -->
        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-lg bg-slate-50 flex items-center justify-center text-slate-300 border border-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alunos Inativos</p>
                <h3 class="text-2xl font-display font-bold text-slate-400" x-text="kpis.alunos_inativos"></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-all text-red-500">
            <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center text-red-500 border border-red-100 animate-pulse">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alunos Atrasados</p>
                <h3 class="text-2xl font-display font-bold" x-text="kpis.alunos_atrasados"></h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Últimas Atualizações (Financeiro) -->
        <div class="lg:col-span-2 bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
            <h3 class="font-bold text-gray-800 text-xl mb-8 flex items-center gap-2">
                <svg class="w-6 h-6 text-campo" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Últimas Atualizações
            </h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-50">
                            <th class="pb-4">Data</th>
                            <th class="pb-4">Descrição</th>
                            <th class="pb-4 text-right">Valor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="t in kpis.recent_transactions" :key="t.id">
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="py-4">
                                    <p class="text-gray-500 font-medium" x-text="formatDate(t.data)"></p>
                                </td>
                                <td class="py-4">
                                    <p class="text-gray-800 font-bold" x-text="t.descricao"></p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider" x-text="t.categoria + (t.aluno_nome ? ' • ' + t.aluno_nome : '')"></p>
                                </td>
                                <td class="py-4 text-right">
                                    <span class="font-display font-bold" :class="t.tipo === 'receita' ? 'text-campo' : 'text-red-500'" x-text="(t.tipo === 'receita' ? '+ ' : '- ') + formatCurrency(t.valor)"></span>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="kpis.recent_transactions.length === 0">
                            <td colspan="3" class="py-10 text-center text-gray-400 italic">Nenhum lançamento recente.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <a href="/financeiro" class="block text-center mt-8 text-[10px] font-bold text-gray-400 hover:text-campo uppercase tracking-[0.2em] border-t pt-6">Ir para o financeiro completo</a>
        </div>
        
        <!-- Últimos Cadastrados (Alunos) -->
        <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
            <h3 class="font-bold text-gray-800 text-xl mb-8 flex items-center gap-2">
                <svg class="w-6 h-6 text-campo" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Novos Alunos
            </h3>
            
            <div class="space-y-6">
                <template x-for="aluno in kpis.ultimos_alunos" :key="aluno.id">
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-slate-50 flex items-center justify-center text-campo font-bold border border-slate-100 group-hover:bg-campo group-hover:text-white transition-all" x-text="aluno.nome.charAt(0)"></div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 group-hover:text-campo transition-colors" x-text="aluno.nome"></p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider" x-text="formatDate(aluno.created_at)"></p>
                            </div>
                        </div>
                        <a :href="'/alunos/perfil/' + aluno.id" class="p-2 text-gray-300 hover:text-campo transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </template>
                
                <div x-show="kpis.ultimos_alunos.length === 0" class="text-center py-10 text-gray-400 italic text-sm">
                    Nenhum aluno cadastrado.
                </div>
            </div>

            <a href="/alunos" class="block text-center mt-10 text-[10px] font-bold text-gray-400 hover:text-campo uppercase tracking-[0.2em] border-t pt-6">Ver base completa</a>
        </div>
    </div>

</div>

<script>
function dashboard() {
    return {
        kpis: {
            valor_total: 0,
            valor_mes: 0,
            total_despesas: 0,
            despesas_mes: 0,
            saldo_total: 0,
            saldo_mes: 0,
            total_alunos: 0,
            alunos_ativos: 0,
            alunos_inativos: 0,
            alunos_atrasados: 0,
            ultimos_alunos: [],
            recent_transactions: []
        },
        fetchKpis() {
            fetch('/api/dashboard/kpis')
                .then(r => r.json())
                .then(data => {
                    if (data.success) this.kpis = data.data;
                });
        },
        formatCurrency(val) {
            return parseFloat(val).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        },
        formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('pt-BR');
        }
    }
}
</script>
