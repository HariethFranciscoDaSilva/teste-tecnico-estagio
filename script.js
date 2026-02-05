// ter acesso ao formulário pelo ID
const formulario = document.getElementById('formulario');

// Adicionar evento de submit no formulário
formulario.addEventListener('submit', function(evento) {
    // Prevenir o envio padrão do formulário
    evento.preventDefault();
    
    // ter acesso aos valores dos campos
    const nome = document.getElementById('nome').value;
    const email = document.getElementById('email').value;
    const senha = document.getElementById('senha').value;
    
    // Validar se os campos estão preenchidos
    if (nome === '' || email === '' || senha === '') {
        alert('Por favor, preencha todos os campos!');
        return false;
    }
    
    // Se tudo estiver preenchido, mostrar mensagem de sucesso
    alert('Formulário enviado com sucesso!');
    
    // Enviar o formulário
    formulario.submit();
});