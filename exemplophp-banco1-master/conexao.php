<?php
    // Configurações do banco de dados
    $host    = "localhost"; // Endereço do servidor do banco de dados
    $dbname  = "aulaphp";   // Nome do banco de dados que será utilizado
    $usuario = "root";      // Usuário do banco de dados (padrão do XAMPP é root)
    $senha   = "";          // Senha do banco de dados (padrão do XAMPP é vazio)

    try {
        // Criação da conexão usando PDO (PHP Data Objects)
        // mysql:host=... especifica o driver e o servidor
        // dbname=... especifica o banco
        // charset=utf8 garante a correta codificação de caracteres especiais
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);
        
        // Exibe mensagem de sucesso (geralmente removido em produção, mas útil para testes)
        echo "Conexão bem-sucedida!";
        
        // Configura o PDO para lançar exceções em caso de erros no SQL
        // Isso facilita a identificação de problemas durante o desenvolvimento
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    } catch (PDOException $e) {
        // Caso ocorra algum erro na conexão, o bloco catch captura a exceção
        // die() interrompe o script e exibe a mensagem de erro
        die("Erro na conexão: " . $e->getMessage());
    }
?>




