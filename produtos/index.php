<?php
// verificar se o login foi realizado
require_once("../verificar-autenticacao.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Painel Administrativo - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
</head>

<body>
    <?php require("../header.php"); ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <?php require("../menu.php"); ?>
            </div>
            <div class="col">
                <?php require("../alerta.php"); ?>
                <div class="card mt-3">
                    <div class="card-header">
                        <strong>Lista de Produtos</strong>
                        <a href="/produtos/formulario.php" class="btn btn-primary float-end rounded-pill">
                            <i class="bi bi-plus-circle"></i> Novo
                        </a>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col" style="width:70px; text-align:center">ID</th>
                                    <th scope="col" style="width: 120px; text-align:center">Imagem</th>
                                    <th scope="col">Produto</th>
                                    <th scope="col" style="width: 90px; text-align:center">Quantidade</th>
                                    <th scope="col">Descrição</th>
                                    <th scope="col" style="width: 110px;">Marca</th>
                                    <th scope="col" style="width: 100px; text-align:right">Preço (R$)</th>
                                    <th scope="col" style="width: 110px; text-align:center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require("../conn.php");

                                $sql = "SELECT * FROM produtos ORDER BY produto";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();

                                if ($stmt->rowCount() > 0) {
                                    $dados = $stmt->fetchAll(PDO::FETCH_OBJ);
                                    foreach ($dados as $item) {
                                        echo '
                                        <tr class="align-middle">
                                            <td style="text-align:center">' . $item->id_produto . '</td>
                                            <td style="text-align:center">
                                                <img src="/produtos/imagens/' . htmlspecialchars($item->imagem) . '" class="img-fluid" style="max-height: 60px;" alt="Imagem do produto ' . htmlspecialchars($item->produto) . '">
                                            </td>
                                            <td>' . htmlspecialchars($item->produto) . '</td>
                                            <td style="text-align:center">' . intval($item->quantidade) . '</td>
                                            <td>' . htmlspecialchars($item->descricao) . '</td>
                                            <td>' . htmlspecialchars($item->marca) . '</td>
                                            <td style="text-align:right">' . number_format($item->preco, 2, ',', '.') . '</td>
                                            <td style="text-align:center">
                                                <a href="/produtos/formulario.php?id=' . $item->id_produto . '" class="btn btn-outline-info rounded-pill" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="/produtos/remover.php?id=' . $item->id_produto . '" class="btn btn-outline-danger rounded-pill" title="Excluir" onclick="return confirm(\'Confirma exclusão deste produto?\')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        ';
                                    }
                                } else {
                                    echo '<tr><td colspan="8" style="text-align:center">Nenhum produto cadastrado.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require("../footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>