<?php
require_once __DIR__ . '/auth.php';

// Já logado → vai pro app
if (isLoggedIn()) {
    header('Location: app.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Preencha e-mail e senha.';
    } else {
        $result = attemptLogin($email, $password);
        if ($result['ok']) {
            header('Location: app.php');
            exit;
        }
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Raio-X · ABM — Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{
  --bg:#0c0c0d;--bg2:#131315;--bg3:#1a1a1d;--bg4:#222226;
  --b1:rgba(255,255,255,0.06);--b2:rgba(255,255,255,0.12);
  --tx:#f0ede8;--tx2:#8f8c88;--tx3:#4a4845;
  --ac:#d4f060;--co:#ff6b5b;
}
body{
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--tx);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:20px;
}
.login-wrap{
  width:100%;
  max-width:400px;
}
.logo{
  text-align:center;
  margin-bottom:40px;
}
.logo-t{
  font-family:'Syne',sans-serif;
  font-size:28px;
  font-weight:800;
  color:var(--ac);
  letter-spacing:.04em;
}
.logo-s{
  font-size:13px;
  color:var(--tx3);
  letter-spacing:.18em;
  text-transform:uppercase;
  margin-top:4px;
}
.card{
  background:var(--bg2);
  border:1px solid var(--b1);
  border-radius:16px;
  padding:32px;
}
.card-title{
  font-family:'Syne',sans-serif;
  font-size:18px;
  font-weight:700;
  margin-bottom:6px;
}
.card-sub{
  font-size:14px;
  color:var(--tx2);
  margin-bottom:28px;
}
.field{
  margin-bottom:16px;
}
label{
  display:block;
  font-size:13px;
  color:var(--tx2);
  margin-bottom:6px;
  text-transform:uppercase;
  letter-spacing:.08em;
}
input{
  width:100%;
  padding:11px 14px;
  background:var(--bg3);
  border:1px solid var(--b2);
  border-radius:9px;
  color:var(--tx);
  font-family:'DM Sans',sans-serif;
  font-size:15px;
  outline:none;
  transition:border-color .15s;
}
input:focus{border-color:var(--ac);}
input::placeholder{color:var(--tx3);}
.btn-login{
  width:100%;
  padding:13px;
  background:var(--ac);
  color:#0c0c0d;
  border:none;
  border-radius:9px;
  font-family:'Syne',sans-serif;
  font-size:15px;
  font-weight:700;
  cursor:pointer;
  margin-top:8px;
  transition:opacity .15s;
  letter-spacing:.04em;
}
.btn-login:hover{opacity:.88;}
.error-msg{
  display:flex;
  align-items:center;
  gap:8px;
  padding:11px 14px;
  background:rgba(255,107,91,.1);
  border:1px solid rgba(255,107,91,.25);
  border-radius:9px;
  color:var(--co);
  font-size:14px;
  margin-bottom:18px;
}
.footer{
  text-align:center;
  margin-top:24px;
  font-size:13px;
  color:var(--tx3);
}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="logo">
    <div class="logo-t">RAIO-X</div>
    <div class="logo-s">ABM · Acesso restrito</div>
  </div>

  <div class="card">
    <div class="card-title">Entrar na plataforma</div>
    <div class="card-sub">Use seu e-mail corporativo ABM</div>

    <?php if ($error): ?>
    <div class="error-msg">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
      <div class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email"
               placeholder="voce@abm.tec.br"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required autofocus>
      </div>
      <div class="field">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password"
               placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">Entrar →</button>
    </form>
  </div>

  <div class="footer">Plataforma interna · <?= APP_NAME ?></div>
</div>
</body>
</html>
