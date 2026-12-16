PORTFÓLIO DE BEATRIZ ROCHA ALONZO — INSTRUÇÕES E ESTRUTURA

1. Estrutura de pastas:
portfolio_alonso/
- index.html (Página 1 — Sobre)
- tres-anos.html (Página 2 — 3 Anos)
- projetos.html (Página 3 — Projetos)
- carreira.html (Página 4 — Carreira/Entrevista)
- contato.php (Página 5 — Contato)
- css/style.css
- php/conexao.php
- sql/solucao_alonso.sql
- imagens/perfil/
- imagens/trajetoria/
- imagens/projetos/
- imagens/carreira/
- diario.txt
- README.txt

2. Configuração do banco de dados e PHP:
- Importe o arquivo `sql/solucao_alonso.sql` em um servidor MySQL/MariaDB para criar o banco `solucao_alonso` e a tabela `mensagens_contato`.
- Configure as variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS` (ou ajuste os valores padrão em `php/conexao.php`) antes de rodar `contato.php` em um servidor PHP com extensão `pdo_mysql`.
- O formulário de `contato.php` recebe dados via `POST` (`$_POST`), valida campos, grava com `PDO::prepare` (*Prepared Statements*) e retorna status HTTP `202` quando aceito.

3. Observação para envio no GitHub:
- O arquivo `portfolio_alonso.zip` contém a pasta `portfolio_alonso/` pronta para extração e envio ao repositório no GitHub.
