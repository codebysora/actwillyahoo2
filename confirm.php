<?php
declare(strict_types=1);

session_start();

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./index.php#contact-form');
    exit;
}

$company = trim((string)($_POST['company'] ?? ''));
$name    = trim((string)($_POST['name'] ?? ''));
$tel     = trim((string)($_POST['tel'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$errors = [];

if ($company === '') {
    $errors[] = '会社・屋号名を入力してください。';
}

if ($name === '') {
    $errors[] = 'お名前・ご担当者様を入力してください。';
}

$telDigits = preg_replace('/\D/u', '', $tel);

if ($tel === '') {
    $errors[] = '電話番号を入力してください。';
} elseif (
    $telDigits === null ||
    strlen($telDigits) < 10 ||
    strlen($telDigits) > 11
) {
    $errors[] = '電話番号を10〜11桁で入力してください。';
}

if ($email === '') {
    $errors[] = 'メールアドレスを入力してください。';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = '正しいメールアドレスを入力してください。';
}

if ($errors !== []) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_values'] = [
        'company' => $company,
        'name' => $name,
        'tel' => $tel,
        'email' => $email,
        'message' => $message,
    ];

    header('Location: ./index.php#contact-form');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>無料査定 お申し込み内容の確認｜株式会社No.1</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">

  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-PCCJPN3J');</script>

  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer2'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer2','GTM-KRKP7K8');</script>

  <script>
    (function(PID){
      var script = document.createElement("script");
      script.src = "https://tracking.sitest.jp/tag?p=" + PID + "&u=" + encodeURIComponent(location.origin + location.pathname + location.search);
      script.async = true;
      document.head.appendChild(script);
    })("p6a311f64da80b");
  </script>
</head>

<body>
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PCCJPN3J" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KRKP7K8&l=dataLayer2" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

  <header class="site-header">
    <div class="site-header__inner l-container">
      <a class="site-header__logo" href="./" aria-label="株式会社No.1 トップへ">
        <img src="./assets/logo.png" alt="株式会社No.1">
      </a>

      <div class="site-header__actions">
        <a class="c-header-cta" href="./index.php#contact-form">
          <span>無料査定はこちら</span>
          <span class="c-header-cta__arrow" aria-hidden="true"></span>
        </a>
      </div>
    </div>
  </header>

  <main class="confirm-page">
    <div class="confirm-page__inner l-container">

      <ol class="form-steps" aria-label="お申し込みの進行状況">
        <li class="form-steps__item">入力</li>
        <li class="form-steps__item is-current" aria-current="step">確認</li>
        <li class="form-steps__item">完了</li>
      </ol>

      <div class="confirm-page__heading">
        <p class="confirm-page__en" aria-hidden="true">CONFIRM</p>

        <h1 class="confirm-page__title">
          お申し込み内容の<span>確認</span>
        </h1>

        <p class="confirm-page__attention">
          ※まだお申し込みは完了していません。
        </p>

        <p class="confirm-page__lead">
          ご入力いただいた内容をご確認のうえ、<br>
          問題がなければ「この内容で送信する」ボタンを押してください。
        </p>
      </div>

      <div class="confirm-box">
        <dl class="confirm-list">
          <div class="confirm-list__row">
            <dt>会社・屋号名</dt>
            <dd><?= h($company) ?></dd>
          </div>

          <div class="confirm-list__row">
            <dt>お名前・ご担当者様</dt>
            <dd><?= h($name) ?></dd>
          </div>

          <div class="confirm-list__row">
            <dt>電話番号</dt>
            <dd><?= h($tel) ?></dd>
          </div>

          <div class="confirm-list__row">
            <dt>メールアドレス</dt>
            <dd><?= h($email) ?></dd>
          </div>

          <div class="confirm-list__row">
            <dt>自由記入</dt>
            <dd class="confirm-list__message">
              <?= $message !== '' ? nl2br(h($message)) : '記載なし' ?>
            </dd>
          </div>
        </dl>

        <form class="confirm-actions" action="./thanks.php" method="post">
          <input type="hidden" name="company" value="<?= h($company) ?>">
          <input type="hidden" name="name" value="<?= h($name) ?>">
          <input type="hidden" name="tel" value="<?= h($tel) ?>">
          <input type="hidden" name="email" value="<?= h($email) ?>">
          <input type="hidden" name="message" value="<?= h($message) ?>">

          <button class="confirm-actions__back" type="button" onclick="history.back()">
            修正する
          </button>

          <button class="confirm-actions__submit" type="submit">
            <span>この内容で送信する</span>
            <span class="confirm-actions__arrow" aria-hidden="true"></span>
          </button>
        </form>
      </div>

    </div>
  </main>

  <footer class="footer">
    <div class="footer__inner l-container">
      <a class="footer__logo" href="./" aria-label="株式会社No.1 トップへ">
        <img src="./assets/logo.png" alt="株式会社No.1">
      </a>

      <p class="footer__description">
        ファクタリング・資金調達の成約率・他社から乗り換え実績No.1
      </p>

      <nav class="footer__nav" aria-label="フッターナビゲーション">
        <a href="#">会社概要</a>
        <a href="#">プライバシーポリシー</a>
        <a href="./index.html#form">お問い合わせ</a>
      </nav>

      <div class="footer__info">
        <p>関東財務局長（令和X）第XXX号 ／ DXマーク認証付与事業者</p>
        <p>受付時間：平日 9:00〜19:00（土日祝休）</p>
        <p class="footer__copyright">© 2026 株式会社No.1 All Rights Reserved.</p>
      </div>
    </div>
  </footer>

</body>
</html>