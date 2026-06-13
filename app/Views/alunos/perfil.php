<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Perfil do Aluno</h1>
        <p class="text-gray-500 mt-2">Informações detalhadas e histórico financeiro.</p>
    </div>
    <a href="/alunos" class="text-sm text-campo font-bold hover:underline flex items-center gap-1">&larr; VOLTAR PARA LISTA</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Lado Esquerdo: Informações -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
            <div class="w-24 h-24 rounded-lg bg-campo/10 flex items-center justify-center text-campo text-3xl font-bold mx-auto mb-4 border-4 border-white shadow-sm">
                <?php echo substr($aluno['nome'], 0, 1); ?>
            </div>
            <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight"><?php echo $aluno['nome']; ?></h2>
            <p class="text-sm text-gray-500 mb-6"><?php echo date_diff(date_create($aluno['data_nascimento']), date_create('now'))->y; ?> anos</p>
            
            <div class="grid grid-cols-2 gap-4 text-left border-t pt-6">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Status Geral</p>
                    <?php if ($aluno['ativo']): ?>
                        <span class="text-xs font-bold text-green-600">ATIVO</span>
                    <?php else: ?>
                        <span class="text-xs font-bold text-red-600">INATIVO</span>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">CPF</p>
                    <span class="text-xs text-gray-700 font-medium"><?php echo $aluno['cpf'] ?: '---'; ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider">Responsável</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Nome</p>
                    <p class="text-sm text-gray-800 font-medium"><?php echo $aluno['responsavel_nome']; ?></p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Telefone</p>
                    <p class="text-sm text-gray-800 font-medium"><?php echo $aluno['responsavel_telefone']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Lado Direito: Financeiro -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Status da Mensalidade -->
        <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h3 class="font-bold text-gray-800 text-xl">Situação Financeira</h3>
                    <p class="text-sm text-gray-500">Ciclo de cobrança recorrente</p>
                </div>
                
                <?php 
                    $venc = (isset($ultima_mensalidade['vencimento']) && $ultima_mensalidade['vencimento']) ? new \DateTime($ultima_mensalidade['vencimento']) : null;
                    $em_dia = ($venc && $venc >= new \DateTime('today'));
                ?>
                
                <div class="text-right">
                    <span class="px-4 py-2 rounded-lg text-xs font-bold uppercase <?php echo $em_dia ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                        <?php echo $em_dia ? 'EM DIA' : 'PENDENTE / ATRASADO'; ?>
                    </span>
                    <p class="text-[10px] text-gray-400 mt-2 uppercase font-bold tracking-widest">Próximo Vencimento: <?php echo $venc ? $venc->format('d/m/Y') : '---'; ?></p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Valor do Último Pagamento</p>
                    <p class="text-3xl font-display font-bold text-gray-800">R$ <?php echo number_format($ultima_mensalidade['valor_pago'] ?? 0, 2, ',', '.'); ?></p>
                </div>
                <a href="/financeiro" class="bg-campo text-white px-6 py-3 rounded-lg font-bold text-sm shadow-md hover:bg-campo-dark transition-all">
                    REGISTRAR NOVO PAGAMENTO
                </a>
            </div>
        </div>

        <!-- Histórico -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wider">Histórico de Movimentações</h3>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-white text-gray-400 uppercase text-[10px] font-bold tracking-widest">
                    <tr>
                        <th class="px-6 py-4">Data</th>
                        <th class="px-6 py-4">Descrição</th>
                        <th class="px-6 py-4 text-right">Valor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($historico as $h): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-500 font-medium"><?php echo date('d/m/Y', strtotime($h['data'])); ?></td>
                            <td class="px-6 py-4 text-gray-800"><?php echo $h['descricao']; ?></td>
                            <td class="px-6 py-4 text-right font-bold text-campo">R$ <?php echo number_format($h['valor'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($historico)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic">Nenhum pagamento registrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
