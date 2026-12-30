<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registar – Queima das Fitas 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<?php
include '../includes/bll_user.php';

/* Se já está logado, redireciona para a página inicial */
if (isset($_SESSION['user_id'])) {
    header("Location: /SINF1/SINF1_queima_das_fitas/index.php");
    exit;
}

/* Chama a BLL para tratar o registo */
$resultado = processarRegisto();
$erro      = $resultado['erro'];
$sucesso   = $resultado['sucesso'];
?>

<?php include '../includes/header.php'; ?>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">

        <h2 class="text-center mb-4">Criar Conta</h2>

        <!-- Mensagem de erro -->
        <?php if (!empty($erro)): ?>
          <div class="alerta-erro mb-3">
            <i class="bi bi-exclamation-circle me-2"></i><?= $erro ?>
          </div>
        <?php endif; ?>

        <!-- Mensagem de sucesso -->
        <?php if (!empty($sucesso)): ?>
          <div class="alerta-sucesso mb-3">
            <i class="bi bi-check-circle me-2"></i><?= $sucesso ?>
          </div>
        <?php endif; ?>

        <div class="form-card">
          <form action="/SINF1/SINF1_queima_das_fitas/pages/register.php" method="POST">

            <div class="mb-3">
              <label class="form-label">Nome completo</label>
              <input type="text" name="name" class="form-control form-dark"
                     placeholder="O teu nome"
                     value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                     required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-dark"
                     placeholder="o_teu@email.com"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                     required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-dark"
                     placeholder="••••••••" required>
            </div>

            <div class="mb-4">
              <label class="form-label">Confirmar Password</label>
              <input type="password" name="password_confirm" class="form-control form-dark"
                     placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-roxo w-100">
              <i class="bi bi-person-plus me-2"></i>Criar Conta
            </button>

          </form>

          <p class="text-center mt-3" style="font-size:0.85rem;color:#888;">
            Já tens conta?
            <a href="/SINF1/SINF1_queima_das_fitas/pages/login.php" style="color:#6a0dad;">Inicia sessão aqui</a>
          </p>
        </div>

      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>