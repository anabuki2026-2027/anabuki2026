<?php
/*
 * 【このファイルは？】
 * 「ページが見つかりません」などのエラー画面（400 番台のエラー）。
 * エラーの番号（400・403・404・405）ごとに見出しと説明を分ける。設計書 SYS-002・SYS-003 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \Cake\View\View $this
 * @var string $message
 * @var string $url
 * @var int|null $code
 */
use App\View\ErrorMessages;
use Cake\Core\Configure;

$this->setLayout('error');

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
endif;

// 見出しと説明は src/View/ErrorMessages.php にまとめている（C チーム決定事項 15）。
// 例外の文（$message）と URL（$url）は、内部の情報が入ることがあるので、本番の画面には出さない（SYS-002）。
$errorText = ErrorMessages::forCode(isset($code) ? (int)$code : ErrorMessages::FALLBACK_CLIENT);

if (!Configure::read('debug')) :
    $this->assign('title', $errorText['heading']);
endif;
?>
<h1 class="error-page__heading"><?= h($errorText['heading']) ?></h1>
<p class="error-page__description"><?= h($errorText['description']) ?></p>
