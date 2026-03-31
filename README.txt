══════════════════════════════════════════════════════════════
  RAIO-X ABM · Guia de Instalação (SiteGround)
  Para o técnico responsável
══════════════════════════════════════════════════════════════

ARQUIVOS DO PACOTE:
  index.php        → página de login
  app.php          → o RAIO-X (só abre com login)
  auth.php         → controle de sessão (não altere)
  config.php       → ⚠ CONFIGURE AQUI: banco de dados
  logout.php       → botão de sair
  setup.sql        → cria tabelas e usuários no banco
  gerar_senhas.php → gera hashes das senhas (apague após usar)

──────────────────────────────────────────────────────────────
PASSO 1 · Criar subdomínio (recomendado)
──────────────────────────────────────────────────────────────
No SiteGround cPanel:
  1. Vá em "Domains" > "Subdomains"
  2. Crie: raio-x.abm.tec.br (ou o nome que quiser)
  3. Anote o caminho da pasta (ex: /public_html/raio-x)

──────────────────────────────────────────────────────────────
PASSO 2 · Criar banco de dados MySQL
──────────────────────────────────────────────────────────────
No SiteGround cPanel:
  1. Vá em "MySQL Databases"
  2. Crie um banco chamado: abm_raiox
  3. Crie um usuário: abm_raiox_user
  4. Defina uma senha forte para o usuário
  5. Dê ao usuário todos os privilégios no banco abm_raiox
  6. Anote: banco, usuário e senha

──────────────────────────────────────────────────────────────
PASSO 3 · Configurar o app
──────────────────────────────────────────────────────────────
Edite o arquivo config.php e preencha:

  define('DB_HOST', 'localhost');
  define('DB_NAME', 'abm_raiox');       ← nome do banco
  define('DB_USER', 'abm_raiox_user'); ← usuário do banco
  define('DB_PASS', 'SUA_SENHA');       ← senha do banco

──────────────────────────────────────────────────────────────
PASSO 4 · Criar as tabelas
──────────────────────────────────────────────────────────────
  1. Vá no cPanel > phpMyAdmin
  2. Selecione o banco abm_raiox
  3. Clique em "SQL" e cole o conteúdo do arquivo setup.sql
  4. Execute

──────────────────────────────────────────────────────────────
PASSO 5 · Definir as senhas dos usuários
──────────────────────────────────────────────────────────────
  1. Edite o arquivo gerar_senhas.php com as senhas de cada pessoa
  2. Faça upload de todos os arquivos para a pasta do subdomínio
  3. Acesse: https://raio-x.abm.tec.br/gerar_senhas.php
  4. Copie os comandos SQL exibidos
  5. Execute no phpMyAdmin para salvar as senhas
  6. ⚠ APAGUE o arquivo gerar_senhas.php do servidor!

──────────────────────────────────────────────────────────────
PASSO 6 · Upload dos arquivos
──────────────────────────────────────────────────────────────
Via File Manager do cPanel ou FTP:
  Faça upload de TODOS os arquivos para a pasta do subdomínio.

──────────────────────────────────────────────────────────────
PASSO 7 · Testar
──────────────────────────────────────────────────────────────
  1. Acesse: https://raio-x.abm.tec.br
  2. Deve aparecer a tela de login
  3. Faça login com mirellanabel@abm.tec.br (admin)
  4. Teste também com um analista

──────────────────────────────────────────────────────────────
ROLES (NÍVEIS DE ACESSO)
──────────────────────────────────────────────────────────────
  admin    → vê todos os clientes e todas as tarefas
  analista → vê apenas os clientes cujo "owner" é seu nome

  O campo "owner_name" no banco deve bater com o campo
  "owner" dos clientes no app.
  Ex: cliente tem owner:'Ana' → usuária Ana tem owner_name='Ana'

──────────────────────────────────────────────────────────────
ADICIONAR NOVOS USUÁRIOS
──────────────────────────────────────────────────────────────
No phpMyAdmin, rode:

  INSERT INTO users (name, email, password, role, owner_name)
  VALUES ('Nome', 'email@abm.tec.br', 'HASH_DA_SENHA', 'analista', 'Nome');

  Para gerar o hash: php -r "echo password_hash('senha', PASSWORD_BCRYPT);"
  Ou use o gerar_senhas.php (lembre de apagá-lo depois)

──────────────────────────────────────────────────────────────
DESATIVAR USUÁRIO (sem apagar)
──────────────────────────────────────────────────────────────
  UPDATE users SET active = 0 WHERE email = 'email@abm.tec.br';

══════════════════════════════════════════════════════════════
Dúvidas? Fala com Nabel ou com quem criou este pacote.
══════════════════════════════════════════════════════════════
