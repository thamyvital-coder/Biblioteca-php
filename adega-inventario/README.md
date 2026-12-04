# Adega Inventário

Sistema web de gestão de adega em PHP 8.1+, MySQL 8+ e Bootstrap 5.

## Recursos
- Painel com indicadores de produtos, estoque baixo e vendas.
- Cadastro de produtos, categorias e fornecedores.
- Controle de entradas e saídas com histórico.
- Registro de vendas com baixa automática do estoque e transação SQL.
- Relatórios de movimentação e vendas.
- Login com senha protegida, sessão e token CSRF.

## Instalação
1. Instale PHP 8.1+ com extensões PDO e PDO MySQL, além de MySQL 8+.
2. Copie a pasta \`adega-inventario\` para o diretório público do Apache/Nginx.
3. Crie um banco MySQL e importe \`database/schema.sql\`.
4. Configure acesso ao banco em \`config/database.php\` (ou pelas variáveis DB_HOST, DB_NAME, DB_USER e DB_PASS).
5. Aponte o document root para esta pasta ou acesse \`public/\` conforme seu servidor.
6. Crie o primeiro usuário: gere um hash com \`php -r "echo password_hash('SuaSenhaForte', PASSWORD_DEFAULT), PHP_EOL;"\` e insira em users junto com seu e-mail.
7. Abra \`login.php\` no navegador.

## Segurança e produção
- Altere as credenciais padrão do banco e use HTTPS.
- Não publique arquivos de configuração com senhas.
- Restrinja o acesso ao banco e faça backups regulares.
- O sistema não integra emissão fiscal, adquirentes ou controle legal de venda de bebidas; valide obrigações locais antes de usar comercialmente.
