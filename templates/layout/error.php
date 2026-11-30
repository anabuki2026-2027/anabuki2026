<?php
/*
 * 【このファイルは？】
 * 本番用のエラー画面の共通の外わく（ロゴ、見出しと説明、受付番号、復帰操作の場所）。
 * 設計書 SYS-007（エラー画面共通レイアウト）にあたる。開発中のくわしい表示は、CakePHP の dev_error を使う。
 *
 * 【担当】C・E チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \Cake\View\View $this
 * @var int|null $code エラーの番号（CakePHP が渡す）
 * @var string|null $receiptNumber 受付番号（D チームが渡す。変数名は仮。チーム横断 X-16 の合意後に合わせる）
 */

use App\View\ErrorMessages;

// エラー画面は、障害のときにも表示できるよう、通常の画面より簡潔にする（SYS-007「表示方針」）。
// - ヘッダーのナビ・文字サイズ・ログイン表示、フッターは出さない（ログイン状態などの読み込みに頼らない）。
// - JavaScript がなくても、すべての内容を読めて、ロゴからトップページへ移動できる（SYS-007「外部依存」）。
// - Flash（画面が移動したあとのメッセージ）は、ここでは出さない。次に開いた通常の画面で出る。
// エラーの描画に失敗したときは、CakePHP がヘルパー（Html など）を入れ直した $this（\Cake\View\View）で
// もう一度このファイルを使う。そのため、AppView だけにある道具（UpdateForm など）はここで使わない。

$errorCode = isset($code) ? (int)$code : ErrorMessages::FALLBACK_SERVER;
$receipt = isset($receiptNumber) ? trim((string)$receiptNumber) : '';
$pageTitle = trim($this->fetch('title'));

// 復帰操作（トップページへ・前の画面へ戻る・ログインなど。SYS-008「配置場所」のとおり説明の下に出す）。
// templates/Error/ の各ファイルが、templates/element/error_actions.php で作って errorActions に入れる。
$actions = trim($this->fetch('errorActions'));
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= $pageTitle !== '' ? h($pageTitle) . '｜' : '' ?>イヌノコト</title>
    <?= $this->Html->meta('icon') ?>

    <?php // 読み込む CSS は E チームが決める（SYS-007 の連携）。外部のサービスにある CSS は読み込まない。 ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="error-page">
    <header class="error-page__header">
        <?php // 正式なロゴが決まるまでは、文字のロゴを仮に使う（COM-001 No.3。templates/element/header.php と同じ） ?>
        <a class="error-page__logo" href="<?= $this->Url->build('/') ?>" aria-label="イヌノコト トップページへ">
            イヌノコト
        </a>
    </header>

    <?php
    // data-error-code は、エラーの番号（404 など）。E チームが番号ごとに見た目を変えるときと、
    // G チームが表示を確かめるときの目印（SYS-002「共通性を保ちながら状態を識別できる画面」）。
    ?>
    <main class="error-page__main" id="main-content" data-error-code="<?= h((string)$errorCode) ?>">
        <div class="error-page__body">
            <?php // エラーの番号（例：Error 404）。問い合わせのときに伝えやすくする。 ?>
            <p class="error-page__code"><?= h(ErrorMessages::CODE_LABEL . ' ' . $errorCode) ?></p>
            <?php // 見出し（<h1>）と説明。templates/Error/error400.php・error500.php が入れる。 ?>
            <?= $this->fetch('content') ?>
        </div>

        <?php if ($receipt !== '') : ?>
            <?php // 受付番号（SYS-004）。問い合わせとログの照合に使う。D チームが渡したときだけ出す。 ?>
            <div class="error-page__receipt">
                <p class="error-page__receipt-line">
                    <?= h(ErrorMessages::RECEIPT_LABEL) ?>：<span class="error-page__receipt-number"><?= h($receipt) ?></span>
                </p>
                <p class="error-page__receipt-guide"><?= h(ErrorMessages::RECEIPT_GUIDE) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($actions !== '') : ?>
            <nav class="error-page__actions" aria-label="移動先">
                <?= $actions ?>
            </nav>
        <?php endif; ?>
    </main>
</body>
</html>
