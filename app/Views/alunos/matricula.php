<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight">Matrícula</h1>
        <p class="text-gray-500 mt-2">Gerenciar vínculos do aluno: <span class="text-campo font-bold uppercase"><?php echo $aluno['nome']; ?></span></p>
    </div>
    <a href="/alunos" class="text-sm text-campo font-bold hover:underline flex items-center gap-1">&larr; VOLTAR PARA LISTA</a>
</div>

<?php if ($success = \App\Core\Session::flash('success')): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg text-sm">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if ($error = \App\Core\Session::flash('error')): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg text-sm">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Matrículas Atuais -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-campo" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Matrículas Ativas (<?php echo count($matriculas); ?>/2)
            </h2>

            <?php if (empty($matriculas)): ?>
                <p class="text-gray-500 italic text-sm">Este aluno não possui matrículas ativas.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($matriculas as $m): ?>
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div>
                                <p class="font-bold text-gray-800"><?php echo $m['turma_nome']; ?></p>
                                <p class="text-xs text-gray-500">Desde <?php echo date('d/m/Y', strtotime($m['data_inicio'])); ?></p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 uppercase">Ativa</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nova Matrícula -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm p-6 border-2 border-campo/10">
            <h2 class="font-bold text-gray-700 mb-4">Nova Matrícula</h2>
            
            <?php if (count($matriculas) >= 2): ?>
                <p class="text-red-500 text-sm bg-red-50 p-3 rounded-lg border border-red-100">
                    Limite de matrículas atingido.
                </p>
            <?php elseif (empty($turmas)): ?>
                <p class="text-gray-500 text-sm italic">Nenhuma turma disponível para este aluno.</p>
            <?php else: ?>
                <form action="/alunos/matricular/<?php echo $aluno['id']; ?>" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Escolha a Turma</label>
                        <select name="turma_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                            <option value="">Selecione...</option>
                            <?php foreach ($turmas as $t): ?>
                                <option value="<?php echo $t['id']; ?>">
                                    <?php echo $t['nome']; ?> (<?php echo $t['matriculados']; ?>/<?php echo $t['vagas_total']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Data de Início</label>
                        <input type="date" name="data_inicio" value="<?php echo date('Y-m-d'); ?>" required 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                    </div>

                    <p class="text-xs text-gray-400 bg-gray-50 p-3 rounded-lg">
                        Ao matricular, o sistema gerará automaticamente as próximas 12 mensalidades.
                    </p>

                    <button type="submit" class="w-full bg-campo hover:bg-campo-dark text-white font-bold py-2 rounded-lg text-sm transition-colors">
                        CONFIRMAR MATRÍCULA
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

</div>
