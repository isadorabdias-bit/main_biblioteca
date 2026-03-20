<?php
// 1. Conexão com o banco
$pdo = new PDO("mysql:host=localhost;dbname=livraria_livh", "root", "");

// 2. Recebe os dados do formulário
$leitor = $_POST['leitor'];
$livro_id = $_POST['livro'];
$data_devolucao = $_POST['data_devolucao'];

// 3. VERIFICAÇÃO: O livro já está emprestado?
$sql_check = "SELECT id FROM emprestimos WHERE livro_id = :livro AND status = 'ativo'";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute(['livro' => $livro_id]);

if ($stmt_check->rowCount() > 0) {
    // Se encontrou algum registro, o livro está ocupado
    echo "<script>
            alert('Erro: Este livro já está emprestado e ainda não foi devolvido!');
            window.history.back(); 
          </script>";
} else {
    // Se não encontrou, pode realizar o empréstimo
    $sql_insert = "INSERT INTO emprestimos (leitor, livro_id, data_devolucao_prevista, status) 
                   VALUES (:leitor, :livro, :data, 'ativo')";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->execute([
        'leitor' => $leitor,
        'livro'  => $livro_id,
        'data'   => $data_devolucao
    ]);

    echo "<script>
            alert('Empréstimo realizado com sucesso!');
            window.location.href = 'index.php';
          </script>";
}
?>