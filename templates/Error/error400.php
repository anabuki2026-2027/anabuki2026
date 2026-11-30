<?php
/*
 * 【このファイルは？】
 * 「ページが見つかりません」などのエラー画面（400 番台のエラー）。
 * エラーの番号（400・403・404・405）ごとに見出し・説明・復帰操作を分ける。設計書 SYS-002・SYS-003・SYS-008 にあたる。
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
$errorCode = isset($code) ? (int)$code : ErrorMessages::FALLBACK_CLIENT;
$errorText = ErrorMessages::forCode($errorCode);

if (!Configure::read('debug')) :
    $this->assign('title', $errorText['heading']);
endif;

// 復帰操作（SYS-008）。400 番台は再読み込みを出さないので、閲覧か更新かは使わない。
$this->assign('errorActions', $this->element('error_actions', ['code' => $errorCode, 'isUpdate' => false]));
?>
<h1 class="error-page__heading"><?= h($errorText['heading']) ?></h1>
<p class="error-page__description"><?= h($errorText['description']) ?></p>
