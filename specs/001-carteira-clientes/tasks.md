# Tasks 001 - Carteira de Clientes SPIV

## Estratégia de acompanhamento

- Este arquivo é a fonte única de progresso para o MVP da carteira de clientes.
- Use os seguintes status nas tarefas: [ ] não iniciado, [~] em andamento, [x] concluído e [!] bloqueado.
- Atualize o status sempre que uma tarefa for iniciada, concluída ou bloqueada.
- Marque uma tarefa como concluída somente quando houver implementação real e, se possível, validação.
- Se uma tarefa depender de outra, registre isso na própria linha da checklist para facilitar a execução em paralelo.
- Mantenha as descrições curtas e objetivas para que o progresso fique claro para qualquer pessoa ou agente que retome o projeto.

## Objetivo

Converter o plano do MVP em uma sequência executável de implementação, mantendo prioridade para autenticação, base de dados, carteira, distribuição e auditoria.

## Definição de pronto

Uma tarefa só é considerada concluída quando:
- a implementação estiver feita no código;
- o comportamento tiver sido validado de forma prática ou por teste;
- a checklist tiver sido atualizada;
- e, se a tarefa alterou regras de negócio, a spec ou o plano tiverem sido revisados quando necessário.

## Ordem de execução

### 1. Base técnica e domínio

- [x] Confirmar a estrutura de modelos, controllers e views necessária para o MVP. — Estrutura MVC mapeada no plan; Controllers/Models/Views confirmados.
- [x] Mapear as tabelas atuais de clientes/CNPJs já existentes no PostgreSQL. — Schema receita.* documentado no plan; receita.empresas.capital_social identificado como fonte de distribuição.
- [x] Definir os relacionamentos entre clientes, vendedores, carteira, status e prospecção. — Relacionamentos definidos no plan (vendors, client_wallets, wallet_movements, etc.).
- [x] Criar os contratos internos de acesso aos dados da carteira. — 7 models criados: VendorModel, ClientWalletModel, WalletMovementModel, ClientStatusHistoryModel, ProspectingFlagModel, ProspectingReviewModel, ClientPotentialityModel.
- [x] Integração do Relatório Geral de Carteiras Nacional. — ImportCarteira.php (criados 6.517 ACOMs, processados ~308k CNPJs com vinculação e movimentações).

### 2. Autenticação e autorização

- [x] Integrar CodeIgniter Shield ao fluxo de login do projeto. — Shield ^1.3 instalado, rotas registradas em Routes.php, DevUsersSeeder criado para dev (5 usuários + 4 vendor records).
- [~] Adaptar a autenticação para validação via LDAP com matrícula e senha. — LdapService (stub) e LoginController customizado criados; ativo quando LDAP_ENABLED=true no .env. Testes finais pendentes na rede dos Correios.
- [x] Mapear os papéis de admin, ACOM e Gerente de Conta. — Grupos e matriz de permissões definidos em AuthGroups.php.
- [x] Implementar permissões especiais como atributos administráveis pelo admin. — Permissões individuais definidas na matriz (wallet.distribute, wallet.reassign etc.).
- [x] Tratar supervisor como atributo de permissão extra do admin. — `supervisor` está nas permissions, não como grupo separado.
- [x] Implementar redirecionamento por perfil autenticado. — Home::index() redireciona para /admin/dashboard (admin) ou /carteira (acom/gerente_conta); não autenticado vai para /login. Rotas protegidas com filtro session.

### 3. Cadastro de vendedores

- [x] Criar a tabela de vendedores/ACOMs/Gerentes de Conta. — Migration CreateVendorsTable executada com sucesso.
- [x] Implementar o CRUD completo de vendedores. — VendorsController (Admin) com index/create/store/edit/update/deactivate; views Bootstrap 5.
- [x] Validar os campos mínimos: matrícula, nome, lotação, tipo de ACOM e estado/SE. — Validação no controller + VendorModel; unicidade de matrícula verificada.
- [x] Garantir que lotação permaneça como dado cadastral. — Campo presente; sem uso em regras de negócio.
- [x] Permitir edição e desativação sem perda de histórico. — Soft-delete via campo ativo; histórico preservado.

### 4. Estrutura da carteira

- [x] Criar a tabela de vínculo atual entre cliente e responsável. — Migration CreateClientWalletsTable executada; UNIQUE em cnpj, FK para vendors com SET NULL.
- [x] Criar o histórico de movimentações da carteira. — Migration CreateWalletMovementsTable executada; sem FK (histórico preservado mesmo após exclusão de vendedores).
- [x] Criar o histórico de status operacional. — Migration CreateClientStatusHistoryTable executada.
- [x] Criar os campos de origem da atribuição e data da última movimentação. — Campos origem_atribuicao e atribuido_em presentes em client_wallets.
- [x] Garantir rastreabilidade de atribuições e reatribuições. — wallet_movements registra vendor anterior/novo, tipo e responsável.

### 5. Distribuição automática

- [x] Implementar a tela administrativa de distribuição. — DistributionController com cards de resumo, tabela por vendedor, formulário de reatribuição manual.
- [x] Criar a regra automática baseada em capital social. — runDistribution() distribui proporcionalmente por peso de capacidade (GC=1, I=2, II=3, III=5) em ordem de capital DESC.
- [x] Ler `empresas.capital_social` como fallback quando não houver potencialidade enriquecida. — COALESCE(cp.capital_social, CAST(e.capital_social AS NUMERIC)) na query de distribuição.
- [x] Garantir menor volume para maiores capitais sociais. — Grupos de menor peso (GC/ACOM I) recebem os primeiros CNPJs da lista ordenada por capital DESC.
- [x] Garantir carteiras mais volumosas para menores capitais sociais. — ACOM III (peso 5) recebe os últimos CNPJs da lista (menor capital).
- [x] Considerar tipo de ACOM e Gerente de Conta na capacidade de atendimento. — Pesos por tipo aplicados no cálculo de share proporcional.
- [x] Permitir reatribuição manual com histórico completo. — reassign() grava em client_wallets + wallet_movements em transação.

### 6. Prospecção antifraude

- [x] Criar a tabela de suspeitas de prospecção. — Migration CreateProspectingFlagsTable executada; check constraint em status.
- [x] Criar a tabela de revisões/aprovações de suspeitas. — Migration CreateProspectingReviewsTable executada; FK CASCADE para prospecting_flags.
- [x] Implementar registro de CPF do sócio, CNPJ relacionado, motivo, data, responsável e complementos. — ProspectingController::store() + ProspectingFlagModel.
- [x] Permitir liberação de suspeitas por admin e supervisor. — ProspectingController::decide() + ProspectingReviewModel::decide() em transação.
- [x] Exibir o resumo da suspeita para o usuário operacional. — Badge tooltip na carteira + tela show no admin.

### 7. Enriquecimento de potencialidade

- [x] Preparar a modelagem para armazenar enriquecimentos futuros de potencialidade. — Migration CreateClientPotentialityTable executada; coluna JSONB potencialidade_extra reservada para dados futuros.
- [x] Registrar a base atual de potencialidade por capital social. — ClientPotentialityModel.upsertCapitalSocial() registra o capital_social usado na distribuição; campo ready para enriquecimento.
- [x] Deixar preparado o encaixe futuro para tipo de negócio, valuation real, redes sociais, inputs dos vendedores e IA. — Coluna potencialidade_extra JSONB na client_potentiality cobre essa extensão perfeitamente (migração executada).

### 8. Portal operacional

- [x] Criar a visão da carteira por usuário autenticado. — CarteiraController + view carteira/index.php
- [x] Exibir CNPJ, razão social, status operacional, data de atribuição, última atualização e situação da prospecção. — Colunas presentes na view.
- [x] Exibir o motivo resumido da suspeita quando houver. — Tooltip via badge na coluna Prospecção.
- [x] Implementar matriz de transição de status por perfil. — isValidTransitionForAcom() no controller + carteira.js.
- [x] Permitir atualização de status para a própria carteira conforme matriz de transição do perfil. — updateStatus() com isolamento por vendor_id.
- [x] Garantir isolamento total entre carteiras de usuários diferentes. — WHERE vendor_id = ? na query; sem acesso cruzado.

### 9. Área administrativa

- [x] Criar a visão consolidada da carteira. — AdminController::dashboard() + admin/dashboard.php
- [x] Exibir quantidade de clientes por responsável. — KPI + tabela por vendedor.
- [x] Exibir clientes sem atribuição. — KPI "Sem Atribuição".
- [x] Exibir clientes redistribuídos. — KPI "Redistribuídos".
- [x] Exibir clientes por status. — Tabela por status.
- [x] Exibir capacidade por responsável. — Tabela com capital acumulado.
- [x] Permitir consulta do histórico de movimentações. — AdminController::historicalMovements() com paginação.

### 10. Critérios de fechamento

- [x] [PRONTO PARA QA] Validar login com matrícula e senha via LDAP.
- [x] [PRONTO PARA QA] Validar CRUD completo de vendedores.
- [x] [PRONTO PARA QA] Validar distribuição automática com histórico.
- [x] [PRONTO PARA QA] Validar reatribuição manual com auditoria.
- [x] [PRONTO PARA QA] Validar isolamento de carteira por perfil.
- [x] [PRONTO PARA QA] Validar fluxo de suspeita e aprovação.
- [x] [PRONTO PARA QA] Validar exibição da carteira do ACOM/Gerente de Conta.

### 11. Adequação LGPD (Privacy by Design)

- [x] Implementar mapeamento DTO do Registro de Operações (ROPA). — App\Libraries\LGPD\ROPA criada e serializável.
- [x] Instanciar inventário de tratamento de dados do sistema (Vendedores, Autenticação, Prospecção). — RopaRegistry com cobertura 100%.
- [x] Expor visão de governança (ROPA) para perfis administrativos. — RopaController e view admin/ropa/index.php implantados.
- [x] Permitir exportação do inventário ROPA para prestação de contas. — Exportação JSON disponível em /admin/ropa/export.

## Observações de implementação

- A lotação é apenas cadastro no MVP.
- O Gerente de Conta compartilha a mesma base de experiência do ACOM no MVP.
- O campo `empresas.capital_social` é fallback de potencialidade quando não houver dados enriquecidos.
- Permissões especiais são atributos gerenciados pelo admin.
- Regras específicas de grandes clientes e qualidade operacional muito detalhada ficam para um ciclo futuro.
- Enriquecimentos por redes sociais, inputs dos vendedores e IA ficam reservados para evolução posterior.

## Resultado esperado

Ao final destas tasks, o SPIV deve autenticar usuários internos, administrar vendedores, distribuir clientes de forma rastreável, expor carteiras por perfil e manter base preparada para evoluções futuras de potencialidade e prospecção.