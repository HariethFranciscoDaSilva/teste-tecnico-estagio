Teste Técnico - Estágio em Desenvolvimento Web

Descrição do Projeto
Este projeto é um sistema simples de cadastro de usuários, desenvolvido como parte de um teste técnico para vaga de estágio. O sistema permite que o usuário preencha um formulário com nome, email e senha, validando os dados antes de processá-los.

Tecnologias Utilizadas
- HTML5
- CSS3
- JavaScript
- PHP

Estrutura do Projeto

teste-tecnico-estagio/
├── index.html      # Página principal com o formulário
├── style.css       # Estilos da página
├── script.js       # Validação do formulário
├── processa.php    # Processamento dos dados
└── README.md       # Este arquivo


Como Usar
1. Abra o arquivo `index.html` no navegador
2. Preencha os campos do formulário
3. Clique em "Cadastrar"
4. O JavaScript validará os campos
5. Se tudo estiver correto, os dados serão enviados para `processa.php`

Funcionalidades Implementadas
- Formulário HTML semântico
- Estilização com CSS
- Validação de campos com JavaScript
- Processamento de dados com PHP
- Mensagens de erro e sucesso

Respostas às Perguntas Teóricas

1. Para que serve o HTML?
O HTML (HyperText Markup Language) serve para estruturar o conteúdo de páginas web. É como se fosse o esqueleto de um site, definindo elementos como títulos, parágrafos, formulários, imagens e links. Através de tags, o HTML organiza a informação de forma que o navegador consiga interpretar e exibir corretamente.

2. Qual a diferença entre id e class no CSS?
A principal diferença é que o **id** é único, ou seja, só pode existir um elemento com aquele id na página, enquanto a **class** pode ser usada em vários elementos. O id é usado quando você quer estilizar ou manipular um elemento específico, e a class é usada quando você quer aplicar o mesmo estilo em vários elementos diferentes.

3. O que é JavaScript e onde ele roda?
JavaScript é uma linguagem de programação que torna as páginas web interativas e dinâmicas. Ele roda no navegador do usuário (como Chrome, Firefox, Safari) e permite criar funcionalidades como validação de formulários, animações, atualização de conteúdo sem recarregar a página, entre outras coisas. Também pode rodar no servidor através do Node.js.

4. Para que serve o PHP?
O PHP é uma linguagem de programação que roda no servidor e serve para processar dados, conectar com bancos de dados, criar páginas dinâmicas e realizar operações que não podem ser feitas apenas com HTML e JavaScript. Por exemplo, ele pode receber dados de um formulário, validá-los e salvá-los em um banco de dados.

5. O que é $_POST no PHP?
O $_POST é uma variável superglobal do PHP que armazena dados enviados através de um formulário HTML usando o método POST. Quando um formulário é enviado, os valores dos campos ficam disponíveis em $_POST e podem ser acessados através do nome do campo, como $_POST['nome'] ou $_POST['email'].

6. Para que serve o Git?
O Git serve para controlar versões do código, permitindo que você acompanhe todas as mudanças feitas no projeto ao longo do tempo. Com ele, você pode voltar para versões anteriores, trabalhar em equipe sem conflitos, criar branches para testar novas funcionalidades e manter um histórico organizado de tudo que foi desenvolvido.

Observações
- Não foi implementado banco de dados conforme solicitado
- O projeto está organizado em arquivos separados para facilitar a manutenção
- A validação JavaScript impede o envio de formulários vazios
- O PHP utiliza htmlspecialchars() para evitar problemas de segurança básicos

Autor
Harieth Francisco
Data: 05/02/2026