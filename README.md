# Cooking Help — Projeto PHP (Stack A)

Aplicação web em PHP + MySQL para consultar e gerir receitas culinárias. Segue o Manual da Stack A (páginas PHP com `includes/`, ligação PDO em `config/db.php`).

## Instalação
1. Copiar a pasta `cookinghelp` para `C:\xampp\htdocs\`.
2. Iniciar **Apache** e **MySQL** no XAMPP.
3. Abrir `http://localhost/phpmyadmin`, separador **Importar**, e escolher `base_dados.sql` (apaga e recria a base `cooking_help`).
4. Confirmar a ligação em `config/db.php` (porta 3306, utilizador `root`, sem password).
5. Abrir `http://localhost/cookinghelp/`.

## Contas de teste
| Perfil | Email | Password |
|---|---|---|
| Administrador | admin@cookinghelp.local | admin123 |
| Utilizador | demo@cookinghelp.pt | Demo1234 |

## Estrutura
- `config/db.php` — ligação PDO à base de dados.
- `includes/` — sessão e mensagens (`inicio.php`), controlo de acesso (`auth.php`, `admin.php`), cabeçalho, rodapé, erros e funções/formulário das receitas.
- `css/estilo.css`, `js/validacao.js` — estilos e validação no browser.
- `imagem/` — fotografias carregadas.
- Páginas na raiz: `index`, `registo`, `login`, `logout`, `privacidade`, `receitas`, `receita_ver`, `receita_nova`, `receita_editar`, `receita_apagar`, `categorias`, `categoria_form`, `categoria_apagar`, `utilizadores`, `utilizador_apagar`, `conta`.
- `base_dados.sql` — cria a base de dados, as tabelas, as chaves e os dados de exemplo.
