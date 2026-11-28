# HelpDesk TI

Projeto da prática guiada de HelpDesk TI do curso de PDS. O formulário registra o problema, o setor e a prioridade. Os chamados mais recentes aparecem primeiro.

## Executar com Docker

Abra o Docker Desktop e entre na pasta do projeto no PowerShell. A porta 8080 precisa estar livre. Se o BolsoSmart estiver ativo, pare-o antes.

Na primeira execução, crie o arquivo local de configuração:

```powershell
Copy-Item .env.example .env
```

O valor do exemplo é para uso local. Você pode trocar a senha no `.env` antes de inicializar o banco pela primeira vez.

```powershell
docker compose up -d --build
docker compose ps
```

A primeira inicialização do MySQL pode levar alguns minutos enquanto o banco é criado. Confirme que `helpdesk_web` e `helpdesk_db` estão `Up`. Abra [http://localhost:8080](http://localhost:8080), preencha o formulário e clique em **Registrar Chamado**. O chamado deve aparecer no topo da lista.

## Como funciona

O Dockerfile prepara o PHP 8.2 com Apache e PDO MySQL. Na rede do Compose, o PHP se conecta ao MySQL 8.0 pelo host `db` na porta `3306`. O banco também fica acessível localmente em `127.0.0.1:3307`. O `banco.sql` cria a tabela e dois chamados de exemplo no primeiro uso do volume `dados_helpdesk`.

O código segue o roteiro de aula. No ambiente local, a aplicação usa o usuário `helpdesk` e a senha do `.env`. O Compose restringe o acesso às portas do próprio computador e aguarda o banco ficar pronto antes de iniciar o Apache.

Para parar os contêineres e manter os chamados salvos, execute `docker compose stop`. Para voltar a usar, execute `docker compose start`.

[Roteiro da prática de Docker](https://app.notion.com/p/PDS-06-11-2026-Guia-Completo-de-Docker-e-DevOps-TCC-410b2f18f6ac8086b20eff0dbe643061)
