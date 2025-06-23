<?php
// Verificar se o login foi realizado
require_once("../verificar-autenticacao.php");

// Verificar se o ID do produto foi passado
$id_produto = isset($_GET['id']) ? intval($_GET['id']) : null;

if (is_numeric($id_produto)) {
    require("../conn.php");

    // Preparar a consulta
    $sql = "
    SELECT * 
    FROM produtos 
    WHERE id_produto = :id_produto";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_produto', $id_produto, PDO::PARAM_INT);

    // Executar a consulta
    $stmt->execute();

    // Verificar se o produto foi encontrado
    if ($stmt->rowCount() > 0) {
        $item = $stmt->fetch(PDO::FETCH_OBJ);
    } else {
        $_SESSION['tipo_alerta'] = "warning";
        $_SESSION['mensagem_alerta'] = "Produto não encontrado.";
        header("Location: /produtos");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Painel Administrativo - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
</head>

<body>
    <?php require("../header.php"); ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <?php require("../menu.php"); ?>
            </div>
            <div class="col">
                <div class="card mt-4">
                    <div class="card-header">
                        <strong>Informações do Produto</strong>
                    </div>
                    <div class="card-body">
                        <form id="my-form" action="/produtos/salvar.php" method="post" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-md-2">
                                    <label for="id_produto" class="form-label">ID</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="id_produto"
                                        name="id_produto"
                                        readonly
                                        value="<?php echo isset($item) ? $item->id_produto : ''; ?>"
                                    />
                                </div>
                                <div class="col-md-10">
                                    <label for="produto" class="form-label">Produto</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="produto"
                                        name="produto"
                                        required
                                        value="<?php echo isset($item) ? $item->produto : ''; ?>"
                                    />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="quantidade" class="form-label">Quantidade</label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="quantidade"
                                        name="quantidade"
                                        min="0"
                                        required
                                        value="<?php echo isset($item) ? $item->quantidade : ''; ?>"
                                    />
                                </div>
                                <div class="col-md-3">
                                    <label for="marca" class="form-label">Marca</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="marca"
                                        name="marca"
                                        required
                                        value="<?php echo isset($item) ? $item->marca : ''; ?>"
                                    />
                                </div>
                                <div class="col-md-3">
                                    <label for="preco" class="form-label">Preço (R$)</label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        class="form-control"
                                        id="preco"
                                        name="preco"
                                        min="0"
                                        required
                                        value="<?php echo isset($item) ? $item->preco : ''; ?>"
                                    />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea
                                        class="form-control"
                                        id="descricao"
                                        name="descricao"
                                        rows="4"
                                        required
                                    ><?php echo isset($item) ? $item->descricao : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="imagem" class="form-label">Imagem</label>
                                    <input type="file" class="form-control" id="imagem" name="imagem" />
                                </div>
                                <div class="col-md-6">
                                    <img
                                        width="300"
                                        src="<?php echo isset($item) && $item->imagem ? "/produtos/imagens/$item->imagem" : "https://placehold.co/300x200?text=Sem+imagem"; ?>"
                                        alt="Imagem do produto"
                                        class="img-fluid mt-3"
                                        id="preview-imagem"
                                    />
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer">
                        <a href="/produtos" class="btn btn-outline-danger rounded-pill">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" form="my-form" class="btn btn-success rounded-pill">
                            <i class="bi bi-check2"></i> Salvar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require("../footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>