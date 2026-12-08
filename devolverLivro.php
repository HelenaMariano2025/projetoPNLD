<?php

use App\EmprestimoRepository;

require_once __DIR__ . '/php/http.php';
iniciarSessao();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/php/auth.php';
exigirAutenticacao();

require_once __DIR__ . '/php/conexao.php';

$id = (int) ($_GET['id'] ?? 0);
$data = date('Y-m-d');

if ($id > 0) {
    $repository = new EmprestimoRepository($conn);

    $sucesso = $repository->registrarDevolucao(
        $id,
        $data
    );

    if ($sucesso) {
        $_SESSION['mensagem'] = 'Devolução concluída com sucesso!';
        $_SESSION['tipo_mensagem'] = 'success';
    } else {
        $_SESSION['mensagem'] = 'Não foi possível registrar a devolução. Verifique se o empréstimo já foi devolvido.';
        $_SESSION['tipo_mensagem'] = 'danger';
    }
} else {
    $_SESSION['mensagem'] = 'Empréstimo inválido para devolução.';
    $_SESSION['tipo_mensagem'] = 'danger';
}

$conn->close();

header('Location: emprestimosDevolucoes.php');
exit;
