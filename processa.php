<?php
// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Capturar os dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Validar se algum campo está vazio
    if (empty($nome) || empty($email) || empty($senha)) {
        echo "<h2 style='color: red;'>Erro: Todos os campos são obrigatórios!</h2>";
    } else {
        // Mostrar os dados recebidos
        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo "<p><strong>Nome:</strong> " . htmlspecialchars($nome) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        echo "<p><strong>Senha:</strong> " . str_repeat('*', strlen($senha)) . "</p>";
        echo "<br>";
        echo "<a href='index.html'>Voltar ao formulário</a>";
    }
    
} else {
    echo "<h2>Acesso inválido!</h2>";
    echo "<p>Use o formulário para enviar os dados.</p>";
}
?>