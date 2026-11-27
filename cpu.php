<?php
require_once __DIR__ . "/conexao/conecta.php";

$sql = "SELECT codigo_produto, nome, preco_produto, ft_produto_1
        FROM produto
        WHERE status = 1
        ORDER BY nome";

$produtos = mysqli_query($conexao, $sql);
?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Capivaras Hardwares-cpu</title>
  <!-- Autor -->
  <meta name="author" content="Elvis Travisani" />
  <!-- Link do Bootstrap CSS-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- CDN fontaWere Icones -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <!-- ADICIONAR FONTE AQUI -->
  <link
    href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Lora:ital,wght@0,400..700;1,400..700&display=swap"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap"
    rel="stylesheet" />
  <!-- Link do meu arquivo CSS -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
  <!-- Cabeçalho -->
  <?php require 'cabecalho.php'; ?>

  <main id="produtos-cpu">

    <div class="container">
      <div class="row align-items-start">
        <h2>PRODUTOS</h2>

        <?php if (mysqli_num_rows($produtos) > 0) { ?>

          <?php foreach ($produtos as $produto) { ?>

            <div class="col-12 col-md-4 col-lg-3 mb-5">
              <div class="produto">

                <div class="imagem">
                  <?php if (!empty($produto['ft_produto_1'])) { ?>
                    <img src="imagens/<?php echo htmlspecialchars($produto['ft_produto_1']); ?>"
                      alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                  <?php } else { ?>
                    <img src="assets/img/placeholder.png" alt="Sem imagem">
                  <?php } ?>
                </div>

                <div class="nome">
                  <h4><?php echo htmlspecialchars($produto['nome']); ?></h4>
                </div>

                <div class="preco">
                  <p>R$ <?php echo number_format($produto['preco_produto'], 2, ',', '.'); ?></p>
                </div>

                <div class="botao-comprar">
                  <a href="compra.php?codigo_produto=<?php echo $produto['codigo_produto']; ?>">COMPRAR</a>
                </div>

              </div>
            </div>

          <?php } ?>

        <?php } else { ?>

          <p class="text-center">Nenhum Produto disponível no momento.</p>

        <?php } ?>

      </div>
    </div>

  </main>

  <!-- Rodapé -->
  <?php require 'rodape.php'; ?>

  <!-- fechar a conexão do banco -->
  <?php mysqli_close($conexao); ?>

  <!-- my Js -->
  <script src="assets/Js/script.js"></script>
  <!-- JavaScript do Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>