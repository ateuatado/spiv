# Plan 001 - Carteira de Clientes SPIV

## Objetivo técnico

Implementar o MVP da carteira de clientes do SPIV usando CodeIgniter 4, Shield, LDAP e PostgreSQL, mantendo a arquitetura simples, auditável e coerente com a spec.

## Trilhas de implementação

- Trilha A — Fundação: autenticação, perfis, rotas e permissões.
- Trilha B — Dados: esquema de vendedores, carteira, status e suspeitas.
- Trilha C — Operação: CRUD de vendedores, distribuição, reatribuição e auditoria.
- Trilha D — Experiência: portal operacional, área administrativa e métricas.
- Trilha E — Validação: testes, revisão de fluxo e ajustes finais.

## Dependências principais

- A Trilha B antecede a Trilha C e a Trilha D.
- A Trilha A antecede a Trilha D.
- A Trilha C antecede a Trilha D e a Trilha E.

## Premissas

- A base de CNPJs da Receita Federal já existe no PostgreSQL.
- A autenticação do projeto será baseada em matrícula e senha com validação via LDAP.
- O MVP precisa atender admin, ACOM e Gerente de Conta com a mesma base de interface e regras operacionais compartilhadas.
- O sistema deve registrar histórico de distribuição, status e suspeitas.

## Decisões de arquitetura

### 1. Framework e camadas

- Usar CodeIgniter 4 como base do aplicativo.
- Manter o padrão MVC do framework sem criar abstrações desnecessárias.
- Centralizar regras de negócio nos models e em serviços pequenos quando necessário.
- Deixar controllers finos, focados em orquestração de requisições e respostas.

### 2. Autenticação

- Usar CodeIgniter Shield como camada de autenticação e autorização.
- Integrar Shield ao LDAP para validação de credenciais da rede interna.
- Mapear perfis por papel de negócio: admin, ACOM e Gerente de Conta.
- Tratar permissões especiais como atributos administráveis pelo admin.
- Tratar supervisor como atributo de permissão extra, não como perfil separado.

### 3. Persistência

- Usar PostgreSQL como banco principal.
- Ler a base de CNPJs já existente como fonte operacional da carteira.
- Criar tabelas auxiliares para vendedores, carteiras, histórico de atribuição, status e prospecção antifraude.
- Preservar trilha de auditoria em movimentações manuais e automáticas.

### 4. Portal e permissões

- Criar uma área administrativa para CRUD de vendedores, distribuição e revisão de carteira.
- Criar uma visão operacional para ACOM e Gerente de Conta com escopo restrito à própria carteira.
- Garantir que o usuário enxergue apenas os dados autorizados pelo seu papel e vínculo.

## Modelo funcional

### Cadastro de vendedor

Campos mínimos:

- matrícula
- nome
- lotação
- tipo de ACOM (I, II ou III)
- estado / SE (Superintendência Regional)

Observação: a lotação é cadastro, não critério de distribuição no MVP.

### Carteira de clientes

Cada cliente deve ter:

- vínculo atual com vendedor responsável
- status operacional
- data da última movimentação
- origem da atribuição
- histórico de mudanças

### Distribuição

- A distribuição inicial será automática.
- O critério principal do balanceamento será o capital social.
- Quando houver potencialidade enriquecida, ela deve prevalecer; sem enriquecimento, usar `empresas.capital_social` como fallback.
- Clientes com maior capital social terão menor volume de carteira por responsável.
- Clientes com menor capital social poderão compor carteiras mais volumosas.
- O tipo de ACOM e o papel de Gerente de Conta influenciam a capacidade de atendimento.
- O admin poderá fazer reatribuição manual com histórico.

### Prospecção antifraude

- O sistema deve armazenar suspeitas com base em CPF de sócios e relações com CNPJs com histórico problemático.
- Cada suspeita deve guardar evidências e contexto mínimo.
- Suspeitas podem ser liberadas por admin ou supervisor.

### Enriquecimento de potencialidade

- A base atual usa capital social como referência inicial.
- A base atual lê `capital_social` da tabela `empresas` como fallback operacional.
- O modelo deve permitir, no futuro, enriquecer potencialidade com tipo de negócio, valuation real, dados de redes sociais, inputs de vendedores e descoberta de padrões por IA.

### Regras de transição de status

- Implementar matriz de transição por perfil.
- ACOM e Gerente de Conta devem executar somente transições operacionais da própria carteira.
- Transições de bloqueio/inativação e reativação devem ser restritas ao admin.
- O atributo de supervisor deve permanecer restrito a aprovação de suspeitas.

## Estrutura de dados sugerida

### Tabelas principais

- `vendors` - cadastro de vendedores/ACOMs/Gerentes de Conta.
- `client_wallets` - vínculo atual entre cliente e responsável.
- `wallet_movements` - histórico de atribuições e reatribuições.
- `client_status_history` - histórico de status operacional.
- `prospecting_flags` - suspeitas de prospecção e evidências.
- `prospecting_reviews` - aprovações, revisões e liberações.

### Fonte de clientes

- Reutilizar as tabelas já existentes no PostgreSQL que armazenam CNPJs e dados da Receita.
- Estabelecer uma camada de leitura ou consulta para expor os registros operacionais da carteira.

## Fluxos de implementação

### Fase 1 - Autenticação e perfis

- Integrar Shield com LDAP.
- Criar o mapeamento de perfil por papel.
- Garantir redirecionamento por papel autenticado.

### Fase 2 - Cadastro de vendedores

- Implementar CRUD completo.
- Validar campos mínimos.
- Registrar auditoria de alterações.

### Fase 3 - Carteira e distribuição

- Implementar tela administrativa de distribuição.
- Criar regra automática baseada em capital social.
- Permitir reatribuição manual com histórico.

### Fase 4 - Prospecção antifraude

- Criar o registro de suspeitas e evidências.
- Permitir revisão e liberação por admin e supervisor.
- Exibir o resumo da suspeita para o usuário operacional.

### Fase 5 - Portal operacional

- Criar visão da carteira por usuário.
- Exibir CNPJ, razão social, status, atribuição, atualização e situação de prospecção.
- Permitir alteração de status conforme matriz de transição por perfil.

### Fase 6 - Métricas e consolidação

- Exibir quantidade de clientes por responsável.
- Exibir clientes sem atribuição.
- Exibir redistribuições, clientes por status e capacidade por responsável.

## Regras de autorização

- Admin pode administrar vendedores, distribuir carteira e aprovar suspeitas.
- Supervisor pode aprovar ou liberar casos suspeitos como permissão do admin.
- ACOM pode visualizar e operar apenas a própria carteira.
- Gerente de Conta usa a mesma base de experiência do ACOM no MVP.

## Estratégia de UI

- Preservar o layout atual do projeto como base.
- Priorizar telas objetivas, com foco em operação interna.
- Separar claramente área administrativa e portal operacional.

## Estratégia de validação

- Testar autenticação com LDAP em ambiente interno.
- Validar CRUD de vendedores.
- Validar distribuição automática e reatribuição manual com histórico.
- Validar isolamento de carteira por perfil.
- Validar rastreabilidade de suspeitas e aprovações.

## Riscos e cuidados

- A integração com LDAP pode exigir ajuste de mapeamento de atributos.
- A qualidade dos dados de capital social pode impactar o balanceamento inicial.
- A evolução futura do enriquecimento deve ser preparada sem acoplar a lógica do MVP.
- Regras avançadas para grandes clientes não devem contaminar a primeira entrega.

## Fora de escopo do plano atual

- Regras específicas para grandes clientes em nível detalhado.
- Enriquecimento avançado com IA, redes sociais e padrões comportamentais.
- Automação externa fora da rede interna.
- Ingestão inicial de CNPJs, que já está pronta no banco.

## Próximo passo

Transformar este plano em `tasks.md` com uma lista executável e ordenada de implementação.