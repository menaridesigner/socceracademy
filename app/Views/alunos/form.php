<div class="mb-10">
    <h1 class="text-5xl font-display font-bold text-gray-800 tracking-tight"><?php echo isset($aluno) ? 'Editar Aluno' : 'Novo Aluno'; ?></h1>
    <p class="text-gray-500 mt-2">Preencha os campos abaixo para cadastrar ou atualizar o aluno.</p>
</div>

<div x-data="{ aba: 'pessoal' }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <!-- Abas -->
    <nav class="flex gap-2 border-b px-6 pt-4">
        <button @click="aba='pessoal'" :class="aba==='pessoal' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-3 text-sm font-medium transition-all">Dados Pessoais</button>
        <button @click="aba='endereco'" :class="aba==='endereco' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-3 text-sm font-medium transition-all">Endereço</button>
        <button @click="aba='responsavel'" :class="aba==='responsavel' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-3 text-sm font-medium transition-all">Responsável</button>
        <button @click="aba='esportivo'" :class="aba==='esportivo' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-3 text-sm font-medium transition-all">Esportivo & Saúde</button>
    </nav>

    <form action="<?php echo isset($aluno) ? '/alunos/editar/'.$aluno['id'] : '/alunos/novo'; ?>" method="POST" class="p-6">
        
        <!-- DADOS PESSOAIS -->
        <div x-show="aba === 'pessoal'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                    <input type="text" name="nome" value="<?php echo $aluno['nome'] ?? ''; ?>" required 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento *</label>
                    <input type="date" name="data_nascimento" value="<?php echo $aluno['data_nascimento'] ?? ''; ?>" required 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                    <input type="text" name="cpf" value="<?php echo $aluno['cpf'] ?? ''; ?>" placeholder="000.000.000-00"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">RG</label>
                    <input type="text" name="rg" value="<?php echo $aluno['rg'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input type="text" name="telefone" value="<?php echo $aluno['telefone'] ?? ''; ?>" placeholder="(00) 00000-0000"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                    <input type="email" name="email" value="<?php echo $aluno['email'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
            </div>
            
        </div>

        <!-- ENDEREÇO -->
        <div x-show="aba === 'endereco'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                    <div class="flex gap-2">
                        <input type="text" name="cep" id="cep" value="<?php echo $aluno['cep'] ?? ''; ?>" placeholder="00000-000"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Endereço (Rua, Nº, Compl.)</label>
                    <input type="text" name="endereco" id="endereco" value="<?php echo $aluno['endereco'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                    <input type="text" name="bairro" id="bairro" value="<?php echo $aluno['bairro'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                    <input type="text" name="cidade" id="cidade" value="<?php echo $aluno['cidade'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado (UF)</label>
                    <input type="text" name="estado" id="estado" value="<?php echo $aluno['estado'] ?? ''; ?>" maxlength="2"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
            </div>
        </div>

        <!-- RESPONSÁVEL -->
        <div x-show="aba === 'responsavel'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Responsável</label>
                    <input type="text" name="responsavel_nome" value="<?php echo $aluno['responsavel_nome'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Parentesco</label>
                    <select name="responsavel_parentesco" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                        <option value="">Selecione...</option>
                        <option value="pai" <?php echo ($aluno['responsavel_parentesco'] ?? '') === 'pai' ? 'selected' : ''; ?>>Pai</option>
                        <option value="mae" <?php echo ($aluno['responsavel_parentesco'] ?? '') === 'mae' ? 'selected' : ''; ?>>Mãe</option>
                        <option value="avo" <?php echo ($aluno['responsavel_parentesco'] ?? '') === 'avo' ? 'selected' : ''; ?>>Avô/Avó</option>
                        <option value="tio" <?php echo ($aluno['responsavel_parentesco'] ?? '') === 'tio' ? 'selected' : ''; ?>>Tio/Tia</option>
                        <option value="outro" <?php echo ($aluno['responsavel_parentesco'] ?? '') === 'outro' ? 'selected' : ''; ?>>Outro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CPF do Responsável</label>
                    <input type="text" name="responsavel_cpf" value="<?php echo $aluno['responsavel_cpf'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone do Responsável</label>
                    <input type="text" name="responsavel_telefone" value="<?php echo $aluno['responsavel_telefone'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
            </div>
        </div>

        <!-- ESPORTIVO & SAÚDE -->
        <div x-show="aba === 'esportivo'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Posição Preferencial</label>
                    <select name="posicao" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                        <option value="">Selecione...</option>
                        <?php foreach(['goleiro','zagueiro','lateral','volante','meia','atacante'] as $pos): ?>
                            <option value="<?php echo $pos; ?>" <?php echo ($aluno['posicao'] ?? '') === $pos ? 'selected' : ''; ?>><?php echo ucfirst($pos); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pé Dominante</label>
                    <select name="pe_dominante" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                        <option value="">Selecione...</option>
                        <option value="direito" <?php echo ($aluno['pe_dominante'] ?? '') === 'direito' ? 'selected' : ''; ?>>Direito</option>
                        <option value="esquerdo" <?php echo ($aluno['pe_dominante'] ?? '') === 'esquerdo' ? 'selected' : ''; ?>>Esquerdo</option>
                        <option value="ambidestro" <?php echo ($aluno['pe_dominante'] ?? '') === 'ambidestro' ? 'selected' : ''; ?>>Ambidestro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo Sanguíneo</label>
                    <select name="tipo_sanguineo" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                        <option value="">Selecione...</option>
                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $tipo): ?>
                            <option value="<?php echo $tipo; ?>" <?php echo ($aluno['tipo_sanguineo'] ?? '') === $tipo ? 'selected' : ''; ?>><?php echo $tipo; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plano de Saúde</label>
                    <input type="text" name="plano_saude" value="<?php echo $aluno['plano_saude'] ?? ''; ?>" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alergias</label>
                    <textarea name="alergias" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40"><?php echo $aluno['alergias'] ?? ''; ?></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações Médicas</label>
                    <textarea name="observacoes_medicas" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40"><?php echo $aluno['observacoes_medicas'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t flex justify-end gap-4">
            <a href="/alunos" class="px-6 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-campo hover:bg-campo-dark text-white rounded-lg text-sm font-bold transition-colors">
                <?php echo isset($aluno) ? 'SALVAR ALTERAÇÕES' : 'CADASTRAR ALUNO'; ?>
            </button>
        </div>

    </form>
</div>

<script>
    // Placeholder para busca de CEP (ViaCEP)
    document.getElementById('cep')?.addEventListener('blur', function() {
        let cep = this.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(r => r.json())
                .then(data => {
                    if (!data.erro) {
                        document.getElementById('endereco').value = data.logradouro;
                        document.getElementById('bairro').value = data.bairro;
                        document.getElementById('cidade').value = data.localidade;
                        document.getElementById('estado').value = data.uf;
                    }
                });
        }
    });
</script>
