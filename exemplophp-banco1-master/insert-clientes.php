<?php
// Importa o arquivo de conexão. require_once garante que o arquivo seja incluído apenas uma vez.
require_once "conexao.php";

// Verifica se a requisição foi feita via método POST (quando o formulário é enviado)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {
        // Capturando os dados enviados pelo formulário
        // O operador ?? "" garante que, se o campo estiver vazio, a variável receba uma string vazia
        // trim() remove espaços em branco extras no início e no fim da string
        $nome      = trim($_POST["nm_nome"] ?? "");
        $endereco  = trim($_POST["ds_endereco"] ?? "");
        $telefone  = trim($_POST["nr_telefone"] ?? "");
        $email     = trim($_POST["ds_email"] ?? "");

        // No caso de checkbox, se não estiver marcado, o campo não é enviado via POST.
        // isset() verifica se ele existe; se sim, atribuímos 1 (true), se não, 0 (false).
        $estcivil  = isset($_POST["ds_estcivil"]) ? 1 : 0;

        // Validação básica: verifica se o nome foi preenchido
        if ($nome == "") {
            die("O nome é obrigatório.");
        }
       
        // Prepara a instrução SQL de inserção usando "Named Parameters" (:nome, :endereco, etc.)
        // Isso aumenta a segurança contra ataques de SQL Injection
        $sql = "INSERT INTO tb_clientes
                (nm_nome, ds_endereco, nr_telefone, ds_email, ds_estcivil)
                VALUES
                (:nome, :endereco, :telefone, :email, :estcivil)";

        /*
           O método prepare() prepara a consulta SQL no servidor do banco de dados, 
           aguardando que os valores reais sejam vinculados posteriormente.
        */
        $stmt = $pdo->prepare($sql);

        // bindParam() vincula as variáveis PHP aos marcadores da consulta SQL.
        // Isso garante que os dados sejam tratados apenas como texto/valores, não como código SQL.
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":endereco", $endereco);
        $stmt->bindParam(":telefone", $telefone);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":estcivil", $estcivil, PDO::PARAM_INT); // Especificamos que é um número inteiro

        // Executa a consulta no banco de dados
        $stmt->execute();

        // Se chegar aqui sem erros, exibe mensagem de sucesso
        echo "Cliente cadastrado com sucesso!";
        

    } catch (PDOException $e) {
        // Em caso de erro no banco (ex: tabela inexistente), captura o erro e exibe
        echo "Erro ao cadastrar no banco de dados: " . $e->getMessage();
    }

} else {
    // Caso alguém tente acessar este arquivo diretamente sem enviar o formulário
    echo "Erro: O formulário deve ser enviado via método POST.";
}
?>