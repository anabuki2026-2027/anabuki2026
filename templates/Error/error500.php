<?php
/*
 * 【このファイルは？】
 * 「処理を完了できませんでした」などのエラー画面（500 番台のエラー。503 もここ）。
 * 開発中は、エラーの原因がくわしく表示される。設計書 SYS-004・SYS-008 にあたる。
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
 * @var bool|null $isUpdateRequest 登録・更新の処理なら true（D チームが渡す。変数名は仮）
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
$errorCode = isset($code) ? (int)$code : ErrorMessages::FALLBACK_SERVER;
$errorText = ErrorMessages::forCode($errorCode);

if (!Configure::read('debug')) :
    $this->assign('title', $errorText['heading']);
endif;

// 閲覧か、登録・更新か（SYS-008「再試行」）。再読み込みは閲覧のときだけ出す。
// D チームが $isUpdateRequest を渡したときはそれを使う（変数名は仮。チーム横断 X-16 の合意後に合わせる）。
// 渡されないときは、送り方で決める。GET・HEAD は閲覧、POST・PUT・PATCH・DELETE などは登録・更新とみなす。
$isUpdate = isset($isUpdateRequest)
    ? (bool)$isUpdateRequest
    : !in_array($this->getRequest()->getMethod(), ['GET', 'HEAD'], true);
$updateNote = ErrorMessages::updateNoteFor($errorCode, $isUpdate);

$this->assign('errorActions', $this->element('error_actions', ['code' => $errorCode, 'isUpdate' => $isUpdate]));
?>
<h1 class="error-page__heading"><?= h($errorText['heading']) ?></h1>
<p class="error-page__description"><?= h($errorText['description']) ?></p>
<?php if ($updateNote !== null) : ?>
    <?php // 登録・更新の処理で 500 が出たときの注意（C チーム決定事項 15）。再読み込みの代わりに出す。 ?>
    <p class="error-page__update-note"><?= h($updateNote) ?></p>
<?php endif; ?>
