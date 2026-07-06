# Spec 001 - Carteira de Clientes SPIV

## Objetivo

Construir o núcleo do SPIV para gerenciar uma carteira de clientes a partir dos CNPJs já importados no PostgreSQL, com distribuição para vendedores internos chamados ACOMs e com isolamento de acesso por perfil.

## Decisões de escopo aceitas para o MVP

- Critério inicial de balanceamento: uso do campo `capital_social` da tabela `empresas` como base principal para a distribuição automática.
- Status operacional: mantido por cliente na carteira, com histórico de transições.
- Distribuição automática inicial: com possibilidade de ajuste manual posterior pelo admin.
- Prospecção antifraude: aprovação por admin; o ACOM vê apenas um resumo da suspeita.
- Campos mínimos do vendedor: matrícula, nome, lotação, tipo de ACOM e estado/SE.

## Contexto

O sistema roda na rede interna dos Correios. A autenticação será feita com o CodeIgniter Shield integrado a LDAP, usando matrícula e senha.

A base de CNPJs da Receita Federal já está importada no banco de dados do SPIV. Esta spec não cobre a ingestão inicial desses dados, apenas o tratamento operacional deles como clientes e a gestão da carteira.

## Personas

- Admin do sistema: administra vendedores, distribui carteiras e acompanha a operação.
- ACOM: acessa apenas a sua própria carteira de clientes.
- Gerente de Conta: atende clientes de maior receita ou maior potencial.

## Escopo funcional

### 1. Autenticação e perfis

- Login com matrícula e senha.
- Integração com LDAP para validar credenciais.
- Separação de acesso entre admin, ACOM e Gerente de Conta.
- Permissões especiais devem ser tratadas como atributos controlados pelo admin, podendo ser adicionadas ou removidas sem mudar o perfil base do usuário.
- O atributo de supervisor deve ser tratado como permissão extra do admin, não como perfil separado no login.
- Redirecionamento conforme o perfil do usuário autenticado.

### 2. Administração de vendedores

- CRUD completo de vendedores/ACOMs.
- Cadastro de dados básicos necessários para operação e distribuição.
- Campos mínimos do vendedor: matrícula, nome, lotação, tipo de ACOM (I, II ou III) e estado/SE (Superintendência Regional).
- A lotação deve ser tratada apenas como dado cadastral no MVP.
- Edição e desativação de vendedores sem perda do histórico.

### 3. Distribuição de carteira

- Distribuição dos CNPJs/clientes para os ACOMs com regra híbrida.
- A carteira inicial deve ser distribuída automaticamente por regra.
- A regra automática deve suportar distribuição equilibrada como base.
- O primeiro critério de balanceamento da distribuição automática deve considerar o capital social da empresa.
- A distribuição deve usar potencialidade enriquecida quando disponível; quando não houver outro sinal, usar o campo `capital_social` da tabela `empresas` como referência.
- Clientes de maior capital social devem receber tratamento prioritário e menor volume de carteira por responsável.
- Clientes de menor capital social devem ser agrupados em carteiras mais volumosas, especialmente para perfis de ACOM III.
- O tipo de ACOM e o papel de Gerente de Conta devem influenciar a capacidade de atendimento e o volume de clientes atribuído.
- O admin pode ajustar manualmente a carteira quando necessário.
- Toda reatribuição manual deve manter histórico/auditoria.
- No MVP, Gerente de Conta e ACOM usam a mesma base de portal e a mesma lógica operacional, diferenciando-se principalmente por quantidade e receita.
- Regras específicas para grandes clientes e qualidade operacional muito detalhada ficam para um ciclo futuro.

### 3.1 Prospecção antifraude

- O sistema deve apoiar prospecções com CPF para identificar riscos de fraude antes da distribuição.
- Casos suspeitos devem ser sinalizados quando houver relação com CPFs de sócios associados a CNPJs que já estiveram envolvidos em problemas.
- Essa sinalização deve ajudar o admin na análise antes de colocar o cliente na carteira.
- A sinalização suspeita deve registrar evidências que justifiquem o alerta.
- Evidências mínimas da suspeita: CPF do sócio, CNPJ relacionado, motivo do alerta, data da análise, responsável pela análise e outros dados complementares quando necessário.
- Casos suspeitos devem poder ser liberados por admin e supervisor antes de entrarem na carteira.

### 3.2 Enriquecimento de potencialidade

- O sistema deve nascer preparado para enriquecer a potencialidade do cliente com dados prospectados.
- O enriquecimento futuro deve considerar, entre outros sinais, tipo de negócio, valuation real e outras informações relevantes para estimar potencial comercial.
- A base atual usa capital social como referência inicial, mas deve permitir evolução para modelos mais ricos de potencialidade.
- O campo `capital_social` vem da tabela `empresas` e deve ser tratado como fallback quando não houver potencialidade enriquecida.

### 4. Portal do ACOM

- Visualização apenas da carteira vinculada ao próprio ACOM.
- Lista de clientes com informações úteis para acompanhamento operacional.
- A carteira do ACOM deve exibir, no mínimo, CNPJ e razão social.
- A carteira do ACOM deve exibir também status operacional, data de atribuição, última atualização e situação da prospecção.
- O ACOM pode atualizar o status operacional dos clientes da própria carteira.
- Quando houver sinalização de prospecção, o ACOM deve ver um motivo resumido da suspeita.
- Restrições para impedir acesso à carteira de outros ACOMs.

### 5. Área administrativa

- Tela para visualizar a carteira consolidada.
- Tela para disparar ou revisar distribuições.
- Visão do vínculo entre clientes e ACOMs.
- Capacidade de consultar o histórico de movimentações da carteira.
- Métricas da tela administrativa: quantidade de clientes por ACOM, quantidade de clientes sem ACOM, clientes redistribuídos, clientes por status e capacidade por ACOM.

### 6. Status operacional do cliente

- Cada cliente deve possuir status operacional na carteira.
- O status deve permitir identificar a situação do cliente no fluxo da operação.
- O histórico deve registrar transições de status quando elas ocorrerem.
- O fluxo de prospecção deve permitir sinalização de suspeita antes da atribuição definitiva.
- Status operacionais do MVP: novo, em acompanhamento, convertido, sem contato, bloqueado, inativo e outros estados extensíveis quando necessário.
- O histórico de status deve registrar quem alterou o status e quando a alteração ocorreu.

### 6.1 Regras de transição de status

- Transições permitidas para ACOM e Gerente de Conta na própria carteira:
- `novo -> em_acompanhamento`
- `novo -> sem_contato`
- `em_acompanhamento -> sem_contato`
- `sem_contato -> em_acompanhamento`
- `em_acompanhamento -> convertido`
- Transições restritas ao admin:
- `novo -> bloqueado`
- `novo -> inativo`
- `em_acompanhamento -> bloqueado`
- `em_acompanhamento -> inativo`
- `sem_contato -> bloqueado`
- `sem_contato -> inativo`
- `bloqueado -> em_acompanhamento`
- `bloqueado -> inativo`
- `inativo -> em_acompanhamento`
- `convertido -> inativo`
- O atributo de supervisor não altera status de carteira; ele é usado para governança de suspeitas.

## Fora de escopo por enquanto

- Ingestão inicial dos CNPJs da Receita Federal.
- Regras avançadas de scoring comercial, se existirem no futuro.
- Automação externa fora da rede interna.
- Integrações adicionais além de LDAP no momento inicial.
- Regras específicas para grandes clientes e detalhamento operacional de alto nível.
- Enriquecimento futuro da potencialidade com dados de redes sociais, inputs dos próprios vendedores, descoberta de padrões por IA, tipo de negócio e valuation real.

## Regras de negócio

- Um cliente deve pertencer a um ACOM por vez, salvo se o histórico da carteira registrar mudanças.
- O ACOM só enxerga seus próprios clientes.
- O admin pode reatribuir clientes manualmente.
- As reatribuições manuais devem ser auditáveis.
- A distribuição automática e a distribuição manual devem coexistir sem perder rastreabilidade.
- O status operacional do cliente deve ser preservado no histórico da carteira.
- Casos sinalizados como suspeitos devem permanecer rastreáveis no histórico de prospecção.
- O histórico de suspeita deve guardar evidências e contexto do alerta.
- O histórico de suspeita deve permitir complementação de informações quando houver novos dados.
- O sistema deve permitir expansão dos status sem quebrar o histórico já salvo.
- O histórico de prospecção deve registrar quem criou ou revisou a suspeita e quando isso aconteceu.
- Casos suspeitos precisam de aprovação de admin ou supervisor para avançar à carteira.
- Permissões especiais de governança devem ser administráveis como atributos pelo admin.

## Requisitos de experiência

- O fluxo deve ser simples para uso interno.
- As telas administrativas devem priorizar operação rápida e clareza.
- O portal do ACOM deve ser focado, enxuto e sem exposição de dados de outros usuários.
- O portal do Gerente de Conta segue a mesma base de experiência do ACOM no MVP, com foco em quantidades e receitas.

## Critérios de aceite

- O usuário consegue autenticar com matrícula e senha via LDAP.
- Um admin consegue cadastrar, editar, desativar e consultar vendedores.
- Um admin consegue distribuir clientes para ACOMs.
- Um admin consegue reatribuir manualmente um cliente e preservar histórico.
- Um ACOM acessa apenas a própria carteira.
- Um ACOM não consegue visualizar clientes de outro ACOM.
- Um ACOM pode atualizar apenas o status dos clientes da própria carteira.
- Um ACOM e um Gerente de Conta só podem executar as transições permitidas para o perfil na própria carteira.
- Um Gerente de Conta pode receber clientes de maior receita ou maior potencial.
- Um supervisor atua como extensão de permissão do admin para aprovar casos suspeitos.
- O sistema trabalha sobre a base de CNPJs já carregada no banco.
- O Gerente de Conta compartilha a mesma base de interface do ACOM no MVP.

## Dependências

- CodeIgniter 4.
- CodeIgniter Shield.
- LDAP disponível na rede interna.
- Banco PostgreSQL com a base de CNPJs já importada.

## Perguntas em aberto

- Quais campos mínimos do vendedor precisam existir além da matrícula e do nome?
- A distribuição automática usa apenas balanceamento de volume ou também critérios adicionais?
- A carteira terá status por cliente ou apenas vínculo simples com o ACOM?
- Que métricas o admin precisa enxergar na tela de distribuição?

## Direção inicial

Esta spec define o MVP completo da carteira de clientes. O próximo passo é transformar este escopo em um plano técnico e, depois, em tasks executáveis.
