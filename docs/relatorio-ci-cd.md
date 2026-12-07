# Relatório Técnico — DevOps, CI/CD e Implantação do Sistema PNLD

**Projeto:** Sistema HBL Control — Controle de Livros Didáticos (PNLD)  
**Grupo:** G1 — Projeto PNLD  
**Integrantes:**
- Helena Dantas Mariano
- Isabelle Cavalcanti da Silva
- Jaine Souza da Luz

**Repositório:** https://github.com/HelenaMariano2025/projetoPNLD
**Ambiente de implantação:** Render (plataforma em nuvem)
**Data:** Dezembro de 2026

---

## 1. Visão Geral e Objetivo

Na etapa P5, a equipe estruturou uma esteira de DevOps para automatizar a validação, a análise de qualidade e a implantação do Sistema HBL Control — Controle de Livros Didáticos (PNLD).

O objetivo é reduzir atividades manuais, identificar problemas antes da integração das alterações à branch principal e automatizar a publicação da aplicação. Após o deploy, uma verificação de fumaça (Smoke Test) consulta o endpoint `/health` para conferir se o sistema está respondendo.

A solução utiliza GitHub Actions, Docker, PHPUnit, PHPStan, SonarQube e Render.

---

## 2. Arquitetura da Esteira de CI/CD

A automação está definida em `.github/workflows/ci.yml` e utiliza três jobs principais: testes e análise de qualidade, implantação e teste de fumaça.

### 2.1 Integração Contínua (CI)

O job de CI é executado em eventos de `push` nas branches `main`, `task/**`, `feat/**` e `infra/**`, e em Pull Requests destinados à branch `main`.

As etapas são:

1. Preparação do ambiente com PHP 8.4, Composer e extensões necessárias.
2. Instalação das dependências do projeto.
3. Verificação da sintaxe dos arquivos PHP com `php -l`.
4. Análise estática com PHPStan.
5. Inicialização de um banco MySQL 8.4 para testes.
6. Execução dos testes automatizados com PHPUnit.
7. Geração dos relatórios de cobertura em formato texto e Clover.
8. Publicação do arquivo `coverage.xml` como artefato do GitHub Actions.
9. Envio da análise para o SonarQube do LABENS.

O banco MySQL utilizado no workflow é isolado do banco de produção e possui credenciais próprias para os testes.

### 2.2 Implantação Contínua (CD)

O job de CD depende da conclusão bem-sucedida do job de testes. Ele é executado somente quando ocorre um `push` na branch `main`.

A publicação é acionada por meio de um Deploy Hook do Render, armazenado nos GitHub Secrets como `RENDER_DEPLOY_HOOK`.

### 2.3 Teste de fumaça pós-deploy

Após o job de CD, o workflow executa o Smoke Testing.

A verificação acessa o endpoint público `/health`, aguarda a estabilização da aplicação e realiza até dez tentativas para obter uma resposta HTTP 200.

O endereço-base é obtido por meio do segredo `APP_BASE_URL`. Caso a variável não esteja configurada, o workflow registra um aviso e encerra essa verificação sem executar as requisições.

### Diagrama do pipeline

```mermaid
flowchart TD
    A["Push ou Pull Request"] --> B["Checkout e preparação do PHP 8.4"]
    B --> C["Instalação das dependências"]
    C --> D["Verificação de sintaxe PHP"]
    D --> E["Análise estática PHPStan"]
    E --> F["Inicialização do MySQL 8.4"]
    F --> G["Testes PHPUnit e cobertura"]
    G --> H["Análise SonarQube"]
    H --> I{"Push na branch main?"}
    I -- "Não" --> J["Fim da CI"]
    I -- "Sim" --> K["Acionamento do Render Deploy Hook"]
    K --> L["Deploy da aplicação"]
    L --> M["Smoke Test no endpoint /health"]
    M --> N{"HTTP 200?"}
    N -- "Sim" --> O["Aplicação respondendo"]
    N -- "Não" --> P["Falha na verificação"]
```

---

## 3. Cultura DevOps e Testes Contínuos

A esteira implementada aproxima desenvolvimento, testes e operação ao automatizar atividades que, sem o pipeline, dependeriam de verificações manuais e poderiam ocorrer apenas no momento da entrega.

### Eliminação de atritos

A integração com GitHub Actions reduz a necessidade de executar manualmente todas as verificações a cada alteração. O resultado das etapas fica associado à execução do workflow e ao Pull Request, facilitando a identificação de falhas antes da integração à branch principal.

### Repetibilidade com Docker

O `Dockerfile` define a imagem da aplicação com PHP 8.4 e as extensões necessárias para a comunicação com MySQL. O `docker-compose.yml` descreve os serviços da aplicação, do banco MySQL 8.4 e do Selenium. Essa definição padroniza a composição do ambiente e reduz diferenças entre configurações locais.

### Shift-Left

O princípio Shift-Left é aplicado ao antecipar verificações para o início do fluxo de desenvolvimento. A sintaxe PHP, a análise estática com PHPStan e os testes PHPUnit são executados na integração contínua, permitindo identificar problemas antes da publicação.

### Shift-Right

O princípio Shift-Right é representado pela verificação da aplicação implantada. Depois do deploy, o Smoke Test consulta o endpoint público `/health`, verificando se a aplicação responde com HTTP 200. A verificação manual realizada em 07/12/2026 também confirmou que o serviço estava saudável e conectado ao banco de dados.

### Organização das suítes de teste

O arquivo `phpunit.xml` declara as suítes `unit`, `integration` e `e2e`. A suíte E2E utiliza Selenium e está apoiada pela configuração Docker Compose. Entretanto, o comando padrão do workflow executa a suíte `Projeto PNLD`, que exclui `tests/E2E`; portanto, os testes E2E não são executados pelo comando padrão da CI. Os arquivos PHP dessas pastas são incluídos na verificação de sintaxe.

---

## 4. Ambiente Escolhido e Infraestrutura

A equipe escolheu uma **plataforma em nuvem (Render)** para publicar a aplicação, em vez de utilizar o ambiente DCT como ambiente de hospedagem final.

A escolha permite publicar a aplicação conteinerizada e acionar a implantação por Deploy Hook a partir do GitHub Actions. O serviço publicado utiliza HTTPS. As informações sensíveis necessárias à automação, como o Deploy Hook, são configuradas nos GitHub Secrets, em vez de serem inseridas diretamente no código.

### 4.1 Infraestrutura Docker

O `Dockerfile` utiliza múltiplos estágios para instalar dependências, compilar extensões PHP e preparar a imagem final. A imagem de execução utiliza PHP 8.4, as extensões `mysqli` e `pdo_mysql`, entre outras, e executa o servidor PHP na porta definida por `PORT` (padrão 8080).

O `docker-compose.yml` define:

- **app:** aplicação PHP, publicada localmente em `127.0.0.1:8080`;
- **db:** MySQL 8.4, com volume persistente e healthcheck;
- **selenium:** Selenium Standalone Chrome, utilizado como infraestrutura para testes de navegador.

A configuração de produção no Render utiliza a imagem Docker da aplicação. O banco utilizado pelo workflow de CI é um serviço MySQL 8.4 separado, inicializado para os testes automatizados.

---

## 5. Instruções para Executar o Projeto Localmente com Docker

### Pré-requisitos

- Docker instalado;
- Docker Compose disponível pelo comando `docker compose`.

### 5.1 Inicialização

Clone o repositório e acesse sua pasta:

```bash
git clone https://github.com/HelenaMariano2025/projetoPNLD.git
cd projetoPNLD
```

Inicie os serviços:

```bash
docker compose up -d
```

Consulte o estado dos contêineres:

```bash
docker compose ps
```

A aplicação fica disponível em:

- **Sistema:** http://localhost:8080
- **Health check:** http://localhost:8080/health

Para acompanhar os logs:

```bash
docker compose logs -f
```

Para encerrar os serviços:

```bash
docker compose down
```

Para encerrar os serviços e remover também o volume persistente do banco de dados:

```bash
docker compose down -v
```

**Atenção:** `docker compose down -v` remove os dados persistidos no volume do MySQL.

### 5.2 Execução manual dos testes

Com as dependências instaladas e o banco de testes preparado, a suíte padrão pode ser executada com:

```bash
vendor/bin/phpunit --configuration phpunit.xml
```

O arquivo `phpunit.xml` também disponibiliza as suítes `unit`, `integration` e `e2e`. A suíte E2E depende de a aplicação e o Selenium estarem acessíveis conforme as configurações dos testes.

---

## 6. Variáveis de Ambiente e Segredos

| Variável | Finalidade |
|---|---|
| `DB_HOST` | Endereço do servidor MySQL |
| `DB_USER` | Usuário de conexão com o banco |
| `DB_PASSWORD` | Senha de conexão com o banco |
| `DB_NAME` | Nome do banco de dados |
| `PORT` | Porta em que a aplicação PHP escuta |
| `RENDER_DEPLOY_HOOK` | URL secreta para acionar o deploy no Render |
| `APP_BASE_URL` | URL pública usada pelo Smoke Test |
| `SONAR_TOKEN` | Token de autenticação no SonarQube |

No Docker Compose local, o serviço da aplicação utiliza `DB_HOST=db`, `DB_USER=pnld`, `DB_PASSWORD=pnld_local` e `DB_NAME=SistemaHBL`. No workflow, o MySQL de testes é configurado com credenciais próprias. Os valores locais e de teste não devem ser reutilizados como credenciais de produção.

Os segredos `RENDER_DEPLOY_HOOK`, `APP_BASE_URL` e `SONAR_TOKEN` devem ser configurados nas configurações de Secrets do repositório no GitHub.

---

## 7. Links de Acesso

- **Repositório:** https://github.com/HelenaMariano2025/projetoPNLD
- **Workflow no GitHub Actions:** https://github.com/HelenaMariano2025/projetoPNLD/actions/workflows/ci.yml
- **Arquivo de configuração do pipeline:** https://github.com/HelenaMariano2025/projetoPNLD/blob/main/.github/workflows/ci.yml
- **Aplicação publicada no Render:** https://projetopnld.onrender.com
- **Endpoint `/health`:** https://projetopnld.onrender.com/health
- **Projeto no SonarQube do LABENS:** http://labens.dct.ufrn.br/sonarqube/dashboard?id=pnldkey
- **Pull Request de implantação:** https://github.com/HelenaMariano2025/projetoPNLD/pull/64
- **Issue do projeto:** https://github.com/HelenaMariano2025/projetoPNLD/issues/54
- **Issue da disciplina:** https://github.com/tacianosilva/bsi-tasks/issues/618

---

## 8. Resultados e Evidências de Funcionamento

### 8.1 Aplicação publicada e endpoint de saúde

Em 07/12/2026, foi realizada a seguinte requisição ao endpoint público:

```bash
curl -sS -i --max-time 30 https://projetopnld.onrender.com/health
```

A resposta observada foi HTTP 200 e o corpo retornado foi:

```json
{
  "status": "healthy",
  "database": "connected",
  "service": "Sistema HBL - PNLD",
  "timestamp": "2026-12-07T12:45:39+00:00"
}
```

A resposta demonstra que, no momento da consulta, a aplicação estava operacional e conectada ao banco de dados.

### 8.2 Smoke Test

O workflow possui uma etapa de Smoke Testing após o job de implantação. Ela consulta `${APP_BASE_URL}/health`, registra o código HTTP retornado e considera a verificação aprovada quando recebe `200`. Caso não receba esse código após as tentativas previstas, a etapa falha.

A consulta manual registrada acima é uma evidência independente de que o endpoint público respondeu com HTTP 200 e indicou conexão com o banco.

### 8.3 Pipeline e análise de qualidade

O workflow está versionado em `.github/workflows/ci.yml`. O Pull Request de implantação foi integrado à branch principal por meio do [PR #64](https://github.com/HelenaMariano2025/projetoPNLD/pull/64).

Os resultados registrados no acompanhamento do projeto incluem:

- Mais de **190 testes automatizados** cadastrados e aprovados;
- **96,9% de cobertura em código novo** no SonarQube;
- **0% de duplicação**;
- **Quality Gate aprovado (Passed)**;
- **0 issues abertas**;
- **0 Security Hotspots** registrados, com classificação A no indicador apresentado.

O painel do LABENS pode ser consultado pelo link indicado na seção 7.

### 8.4 Badges no README

O `README.md` do repositório apresenta badges de CI/CD e SonarQube, permitindo consultar o estado do pipeline e os indicadores de qualidade diretamente na página inicial do projeto.

---

## 9. Conclusão

A solução desenvolvida na P5 documenta e automatiza o fluxo de integração, análise de qualidade, implantação e verificação do Sistema HBL Control. A CI executa verificações de sintaxe, análise estática, testes automatizados e geração de cobertura. A CD aciona a publicação no Render após alterações integradas à branch principal, e o Smoke Test verifica a disponibilidade da aplicação.

A implantação pública foi verificada em 07/12/2026 por meio do endpoint `/health`, que respondeu HTTP 200 e confirmou a conexão com o banco de dados. Dessa forma, o projeto passou a contar com um processo documentado de validação e publicação, apoiado por ferramentas de automação e verificação da disponibilidade.
