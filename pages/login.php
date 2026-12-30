<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – Queima das Fitas 2026</title>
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

$erro = '';

/* Verifica se o formulário foi submetido e chama a BLL */
if (!empty($_POST['email']) && !empty($_POST['password'])) {
    $user = loginUser($_POST['email'], $_POST['password']);

    if ($user) {
        /* Guarda os dados do utilizador na sessão */
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role_id'];

        /* Redireciona consoante o role */
        if ($user['role_id'] == 1) {
            header("Location: /SINF1/SINF1_queima_das_fitas/pages/admin/dashboard.php");
        } else {
            header("Location: /SINF1/SINF1_queima_das_fitas/index.php");
        }
        exit;
    } else {
        $erro = "Email ou password incorretos.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">

        <h2 class="text-center mb-4">Login</h2>

        <!-- Mensagem de erro se as credenciais estiverem erradas -->
        <?php if (!empty($erro)): ?>
          <div class="alerta-erro mb-3">
            <i class="bi bi-exclamation-circle me-2"></i><?= $erro ?>
          </div>
        <?php endif; ?>

        <div class="form-card">
          <form action="/SINF1/SINF1_queima_das_fitas/pages/login.php" method="POST">

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-dark"
                     placeholder="o_teu@email.com"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                     required>
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-dark"
                     placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-roxo w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
            </button>

          </form>

          <p class="text-center mt-3" style="font-size:0.85rem;color:#888;">
            Ainda não tens conta?
            <a href="/SINF1/SINF1_queima_das_fitas/pages/register.php" style="color:#6a0dad;">Regista-te aqui</a>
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