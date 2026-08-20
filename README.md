# Arquivos_programacao

Arquivos Programacao é um repositorio para arquivos e scripts que usamos para as aulas
na faculdade de Gestao de Tecnologia  - UCP Parana - Faculdades do Centro do Parana.

Professor Danilo Aurelio. @DaniloAurelio

## AECAPI - Sistema de Gestão Cultural de Pitanga

Este repositório agora inclui o início do sistema AECAPI para cadastro e movimentação
 dos agentes culturais no município de Pitanga.

### Estrutura principal

- `index.php`: painel inicial com cadastro de agentes, registro de movimentações e
  listagens consolidadas.
- `schema.sql`: script de criação das tabelas `agentes` e `movimentacoes`.
- `config.php`: configuração de acesso ao banco de dados.
- `db.php`: conexão PDO reutilizável.
- `styles.css`: estilos básicos do painel.

### Como executar localmente (SQLite)

1. Crie o arquivo de banco SQLite:

```bash
sqlite3 aecapi.sqlite < schema.sql
```

2. Inicie um servidor PHP local:

```bash
php -S 0.0.0.0:8000
```

3. Acesse `http://localhost:8000` no navegador.

### Usando MySQL (opcional)

Configure as variáveis de ambiente abaixo antes de iniciar o PHP:

```bash
export AECAPI_DSN='mysql:host=localhost;dbname=aecapi;charset=utf8mb4'
export AECAPI_DB_USER='usuario'
export AECAPI_DB_PASS='senha'
```

Em seguida, execute o `schema.sql` no seu banco MySQL, ajustando tipos se necessário.
