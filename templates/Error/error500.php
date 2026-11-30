<?php
/*
 * 【このファイルは？】
 * 「処理を完了できませんでした」などのエラー画面（500 番台のエラー。503 もここ）。
 * 開発中は、エラーの原因がくわしく表示される。設計書 SYS-004 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \Cake\View\View $this
 * @var string $message
 * @var string $url
 * @var int|null $code
 * @var \Throwable $error
 */
use App\View\ErrorMessages;
use Cake\Core\Configure;
use Cake\Error\Debugger;

$this->setLayout('error');

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error500.php');

    $this->start('file');
?>
<?php if ($error instanceof Error) : ?>
    <?php $file = $error->getFile() ?>
    <?php $line = $error->getLine() ?>
    <strong>Error in: </strong>
    <?= $this->Html->link(sprintf('%s, line %s', Debugger::trimPath($file), $line), Debugger::editorUrl($file, $line)); ?>
<?php endif; ?>
<?php
    echo $this->element('auto_table_warning');

    $this->end();
endif;

// 見出しと説明は src/View/ErrorMessages.php にまとめている（C チーム決定事項 15）。
// 例外の文・SQL・ファイルの場所などは、本番の画面には出さない（SYS-004「非表示情報」、SYS-006）。
// 受付番号は、共通の外わく（templates/layout/error.php）が出す。
$errorText = ErrorMessages::forCode(isset($code) ? (int)$code : ErrorMessages::FALLBACK_SERVER);

if (!Configure::read('debug')) :
    $this->assign('title', $errorText['heading']);
endif;
?>
<h1 class="error-page__heading"><?= h($errorText['heading']) ?></h1>
<p class="error-page__description"><?= h($errorText['description']) ?></p>
