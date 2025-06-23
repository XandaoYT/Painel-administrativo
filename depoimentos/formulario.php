<?php
// Verificar se o login foi realizado
require_once("../verificar-autenticacao.php"); 

// Verificar se o ID do depoimento foi passado
$id_depoimento = isset($_GET['id']) ? intval($_GET['id']) : null;

if (is_numeric($id_depoimento)) {
    require("../conn.php");

    // Preparar a consulta
    $sql = "
    SELECT * 
    FROM depoimentos 
    WHERE id_depoimento = :id_depoimento";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_depoimento', $id_depoimento, PDO::PARAM_INT);

    // Executar a consulta
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $item = $stmt->fetch(PDO::FETCH_OBJ);
    } else {
        $_SESSION['tipo_alerta'] = "warning";
        $_SESSION['mensagem_alerta'] = "Depoimento não encontrado.";
        header("Location: /depoimento");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Depoimentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
                        <strong>Informações do Depoimento</strong>
                    </div>
                    <div class="card-body">
                        <form id="my-form" action="/depoimentos/salvar.php" method="post" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-md-2">
                                    <label for="id" class="form-label">ID</label>
                                    <input type="text" class="form-control" id="id_depoimento" name="id_depoimento" readonly value="<?php echo isset($item) ? $item->id_depoimento : ''; ?>">
                                </div>
                                <div class="col-md-10">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input type="text" class="form-control" id="nome" name="nome" required value="<?php echo isset($item) ? $item->nome : ''; ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="data" class="form-label">Data</label>
                                    <input type="date" class="form-control" id="data" name="data" required value="<?php echo isset($item) ? $item->data : ''; ?>">
                                </div>
                                <div class="col-md-8">
                                    <label for="nota" class="form-label">Nota (1 a 5)</label>
                                    <input type="number" class="form-control" id="nota" name="nota" min="1" max="5" required value="<?php echo isset($item) ? $item->nota : ''; ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="depoimento" class="form-label">Depoimento</label>
                                    <textarea class="form-control" id="depoimento" name="depoimento" rows="4" required><?php echo isset($item) ? $item->depoimento : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="imagem" class="form-label">Imagem</label>
                                    <input type="file" class="form-control" id="imagem" name="imagem">
                                </div>
                                <div class="col-md-6">
                                    <img width="300" src="<?php echo isset($item) && $item->imagem ? "/depoimentos/imagens/$item->imagem" : "https://placehold.co/300x200?text=Sem+Imagem"; ?>" alt="Imagem do depoimento" class="img-fluid mt-3" id="preview-imagem">
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer">
                        <a href="/depoimento" class="btn btn-outline-danger rounded-pill">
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