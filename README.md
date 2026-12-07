

# Projeto PNLD — Controle de Livros Didáticos

[![CI/CD Pipeline & Quality Gate](https://github.com/HelenaMariano2025/projetoPNLD/actions/workflows/ci.yml/badge.svg)](https://github.com/HelenaMariano2025/projetoPNLD/actions/workflows/ci.yml)
[![SonarQube](https://img.shields.io/badge/SonarQube-Dashboard-blue)](http://labens.dct.ufrn.br/sonarqube/dashboard?id=pnldkey)

Sistema web desenvolvido para auxiliar na organização e distribuição de livros didáticos, centralizando o cadastro de alunos, turmas e livros, além dos registros de empréstimos e devoluções.

O projeto é apresentado na aplicação como **HBL Control / Sistema BHL**, com foco no controle de livros didáticos do Instituto Federal, Campus Patos.

## Implantação, CI/CD e monitoramento

A aplicação está publicada na plataforma em nuvem **Render**:

- **Sistema publicado:** https://projetopnld.onrender.com
- **Endpoint de integridade:** https://projetopnld.onrender.com/health
- **Pipeline no GitHub Actions:** https://github.com/HelenaMariano2025/projetoPNLD/actions/workflows/ci.yml
- **Análise de qualidade no SonarQube:** http://labens.dct.ufrn.br/sonarqube/dashboard?id=pnldkey

### Funcionamento da esteira

O workflow automatizado está definido em `.github/workflows/ci.yml` e utiliza GitHub Actions para executar:

1. Verificação da sintaxe PHP.
2. Análise estática com PHPStan.
3. Execução dos testes automatizados com PHPUnit.
4. Geração do relatório de cobertura.
5. Análise de qualidade pelo SonarQube.

Após a integração de alterações à branch `main` e a aprovação da etapa de CI, o pipeline aciona a implantação no Render por meio de um Deploy Hook. Em seguida, o job de Smoke Test verifica o endpoint `/health`, esperando uma resposta HTTP 200.

### Verificação da aplicação

Em 07/12/2026, o endpoint público `/health` foi consultado e retornou HTTP 200, indicando que a aplicação estava operacional e conectada ao banco de dados.

Para mais detalhes sobre a arquitetura, as configurações, as variáveis de ambiente e as evidências da implantação, consulte o [Relatório Técnico de DevOps, CI/CD e Smoke Testing](docs/relatorio-ci-cd.md).

## Objetivo

Facilitar a gestão dos livros didáticos por meio de uma plataforma que permita organizar os cadastros, registrar a distribuição dos materiais e consultar o histórico de empréstimos e devoluções.

## Funcionalidades

- Cadastro e login de administradores.
- Cadastro e consulta de turmas.
- Pesquisa de turmas por curso.
- Cadastro de alunos e associação às turmas.
- Pesquisa de alunos por nome.
- Cadastro de livros com informações como ISBN, título, autor, edição e quantidade disponível.
- Pesquisa de livros por título.
- Registro de empréstimos vinculados a alunos e administradores.
- Registro de devoluções.
- Consulta ao histórico de empréstimos e devoluções.

## CRUD e testes

### CRUD de Alunos

O projeto utiliza operações de CRUD (Create, Read, Update e Delete) para o gerenciamento de alunos. As operações implementadas incluem inserção, consulta, atualização e inativação de alunos.

Para compreender a implementação de CRUD e sua relação com testes de software, foi utilizado como referência o tutorial:

- **PHP CRUD Tutorial – Create, Read, Update & Delete**: [https://www.tutorialrepublic.com/php-tutorial/php-mysql-crud-application.php](https://www.tutorialrepublic.com/php-tutorial/php-mysql-crud-application.php)

O tutorial apresenta a implementação das operações de cadastro, consulta, atualização e exclusão utilizando PHP e MySQL. A abordagem serviu como referência para compreender a estrutura das operações CRUD no projeto e relacioná-las à criação dos testes automatizados.

Os testes do CRUD foram implementados com **PHPUnit**, utilizando testes unitários para verificar as operações do `AlunoRepository` e um teste de integração para verificar a comunicação com o banco de dados MySQL.

## Tecnologias utilizadas

| Tecnologia | Finalidade |
| --- | --- |
| PHP | Processamento das páginas e das operações do sistema |
| MySQL | Armazenamento dos dados |
| MySQLi | Comunicação entre PHP e MySQL |
| HTML | Estrutura das páginas |
| CSS | Estilização da interface |
| JavaScript e jQuery | Interações da interface |
| Bootstrap | Estilos e componentes visuais |

## Como executar localmente

### Pré-requisitos

- PHP com a extensão `mysqli`.
- MySQL.
- Git para clonar o repositório, ou download do projeto em ZIP pelo GitHub.

As ferramentas devem estar instaladas e configuradas no seu sistema operacional.

### Passos

1. Clone o repositório e entre na pasta:

   ```bash
   git clone https://github.com/HelenaMariano2025/projetoPNLD.git
   cd projetoPNLD
   ```

   Se baixou o ZIP, extraia os arquivos e abra o terminal na pasta principal do projeto.

2. Inicie o MySQL e importe o arquivo `sql/bancoPNLD.sql` pelo seu gerenciador de banco de dados. Ele criará o banco `SistemaHBL` e suas tabelas.

3. Configure o usuário e a senha do banco em `php/conexao.php`. O usuário deve existir no MySQL e ter acesso ao banco `SistemaHBL`.

4. Na pasta principal do projeto, inicie o servidor:

   ```bash
   php -S localhost:8000
   ```

5. Abra [http://localhost:8000/index.html](http://localhost:8000/index.html) no navegador.

> Mantenha o terminal aberto durante o uso. Para encerrar o servidor, pressione Ctrl + C. A criação do banco e a configuração inicial só precisam ser feitas uma vez. Nas próximas execuções, mantenha o MySQL ativo e inicie o servidor PHP.

### Docker (opcional)

Para executar em contêineres, instale o Docker com Docker Compose. Nesta opção, não é necessário instalar PHP e MySQL diretamente no computador.

Com o Docker em execução, abra o terminal na pasta principal do projeto:

```bash
docker compose up --build -d
```

Acesse [http://localhost:8080/index.html](http://localhost:8080/index.html).

Na primeira execução, o ambiente cria o banco e importa as tabelas automaticamente. Esse banco é separado do MySQL instalado no computador.

Para encerrar os contêineres:

```bash
docker compose down
```

Os dados são preservados entre execuções.

> Configuração destinada ao desenvolvimento local. A execução com Docker ainda não foi validada.

## Fluxo de utilização

1. Cadastrar um administrador e realizar o login.
2. Cadastrar as turmas.
3. Cadastrar os alunos e vinculá-los às turmas.
4. Cadastrar os livros.
5. Registrar os empréstimos.
6. Registrar as devoluções.
7. Consultar o histórico.

## Colaboradores

Os participantes com contribuições registradas no Git podem ser consultados na [página de contribuidores do projeto](https://github.com/HelenaMariano2025/projetoPNLD/graphs/contributors).

## CRUD de livros e testes

O CRUD de livros permite cadastrar, consultar, atualizar e inativar livros. A inativação funciona como exclusão lógica para preservar o histórico de empréstimos.

Como referência para um CRUD em PHP com testes, consultei o [PHP CRUD Users API](https://github.com/jonsanchezr/php-crud-users-api). O repositório mostra a organização de uma API CRUD com MySQL, possui testes na pasta `tests` e orienta a executá-los com `composer test`. A implementação de livros deste projeto utiliza sua própria estrutura com MySQLi e PHPUnit.

Os [testes de unidade](tests/LivroRepositoryTest.php) cobrem as quatro operações com mocks. O [teste de integração](tests/LivroRepositoryIntegrationTest.php) executa o CRUD com MySQL real. A [CI](.github/workflows/ci.yml) executa os testes e publica o relatório de cobertura.

## Documentação e testes de software

A documentação do projeto reúne informações sobre o planejamento, a execução e a avaliação dos testes de software.

### Documentação

- [Relatório Técnico de DevOps, CI/CD e Smoke Testing](docs/relatorio-ci-cd.md)
- [Lista de User Stories (US01 a US09)](docs/004-lista-users-stories.md)
- [Plano de Iterações Geral](docs/plano-iteracoes-geral.md)
- [Plano Geral de Testes](docs/plano-geral-de-testes.md)
- [Plano de Testes das Iterações 1 e 2](docs/plano-testes-iteracoes-1-e-2.md)
- [Plano da Iteração 1](docs/plano-iteracao-1.md)
- [Plano da Iteração 2](docs/plano-iteracao-2.md)
- [Relatório do Estado Atual dos Testes](docs/relatorio-estado-atual-testes.md)
- [Cobertura Inicial](docs/cobertura-inicial.txt)
- [Testes de Mutação](docs/testes-de-mutacao.md)
- [Relatórios do Infection](docs/mutation/)
- [Manual de Execução](docs/manual-de-execucao.md)
