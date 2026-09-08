Sistema de autenticação em dois fatores utilizando nfc.

> Sobre
O MoreVerity é um sistema desenvolvido para reforçar a segurança na autenticação de usuários.

O usuário aproxima a tag nfc do leitor e se autorizado, é liberado para avançar.

> Funcionamento
1. O usuário inicia o cadastro, então faz o login.
2. Depois do email e senha, o usuário aproxima a tag nfc do leitor.
3. O sistema avalia e valida as informações recebidas.
4. Caso os dados seja validos, o sistema encaminha o usuário a página inicial.
5. Na página inicial, o histórico exibe as presenças registradas.

> Tecnologias utilizadas
- PHP
- HTML
- PHP
- InfinityFree
- MySQL
- NFC
- GIt/Github

> Banco de Dados
- usuarios
- historico

> Estrutura
- Prova-18_08/
- |
- |- auth_process.php
- |- conexao.php
- |- index.php
- |- logout.php
- |- painel.php
- |- processar_nfc.php
- |- verificacao_nfc.php
- |- style.css
