<?php
/*
 * 【このファイルは？】
 * 共通モーダル（modal.php・admin_modal.php）を開くボタン。開く先のモーダルとの結び付け（aria-controls など）と、
 * JavaScript が動かないときの代わりのリンクを、決まった形で出す。閉じたあとは、このボタンへフォーカスが戻る。
 * 設計書 SCR-018 の ADM-014（モーダル共通操作）にあたる。管理画面以外の画面でも使える。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $target 開くモーダルの id（必須）。modal.php・admin_modal.php に渡した id と同じ値
 * @var string $label ボタンの文字（必須）。例：確認する
 * @var string|null $context 読み上げだけに添える、何のボタンかの説明（例：けんじ さんの資格申請）。
 *   同じ文字のボタンが一覧にいくつも並ぶときに付ける。画面には見せない
 * @var array|string|null $fallbackUrl JavaScript が動かないときに、代わりに開く画面の URL（例：会員管理の資格審査）。
 *   渡すと、JavaScript が動くまでは、ボタンの代わりにこのリンクを出す。省略すると、JavaScript が動くまで何も出ない
 * @var string|null $class ボタンとリンクに足す class 名（例：admin-todo__action）。E チームと決めた名前だけを使う
 */

/*
 * 使い方（各画面のファイル。例：管理画面で確認用モーダルを使うとき）：
 *
 *    <?php $this->append('modals', $this->element('admin_modal', [
 *        'id' => 'credential-' . $application->id,
 *        （admin_modal.php の使い方を見る）
 *    ])); ?>
 *    <?= $this->element('modal_open_button', [
 *        'target' => 'credential-' . $application->id,
 *        'label' => '確認する',
 *        'context' => $application->user->nickname . ' さんの資格申請',
 *        'fallbackUrl' => '/admin/users?application=' . $application->id,   // なくてもよい
 *    ]) ?>
 *
 * 【ADM-014 の決まりと、それを満たす場所】
 * ・開く動作（最初に操作する項目へフォーカス）：このボタンを押すと、E チームの JavaScript が、target の <dialog> を
 *   showModal() で開く。フォーカスの移り先は modal.php の initialFocus（確認用は最初の操作＝キャンセル、
 *   入力用・閲覧用は見出し、入力エラーがあればその項目）。
 * ・閉じる動作（閉じる、キャンセル、Escape キー）：modal_actions.php のキャンセルのボタンと、<dialog> の Escape キー。
 *   閉じ方の違い（背景を押したときなど）は、modal.php の kind（C チーム決定事項 4）。
 * ・操作中（モーダルの外へフォーカスが出ない）：showModal() で開いた <dialog> は、ブラウザーが背面を操作できなくする。
 * ・終了後（開いた操作へフォーカスを戻す）：showModal() で開いた <dialog> は、閉じると、開く前にフォーカスがあった場所
 *   （このボタン）へブラウザーがフォーカスを戻す。そのため、開くときは必ずこのボタンからにする。
 *   ページを開いたときに自動で開いたモーダル（autoOpen）は、閉じたら data-modal-open が target と同じボタンへ
 *   フォーカスを移すよう、E チームにお願いしている（modal.php）。そのために、ボタンを必ず置いておく。
 * ・ボタンは、JavaScript が動くまで hidden にする（動かないときに押しても開かないボタンを見せないため。
 *   review_report_action.php の「通報する」と同じ）。fallbackUrl があれば、その間は代わりのリンクを出す。
 */

$targetId = isset($target) && is_string($target) ? $target : '';
if (!preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $targetId)) {
    throw new InvalidArgumentException('モーダルを開くボタンの target には、開くモーダルの id を指定してください。');
}
$labelText = isset($label) && is_string($label) ? trim($label) : '';
if ($labelText === '') {
    throw new InvalidArgumentException('モーダルを開くボタンの label（ボタンの文字）を指定してください。');
}
$contextText = isset($context) && is_string($context) ? trim($context) : '';
$hasFallback = isset($fallbackUrl) && (is_string($fallbackUrl) || is_array($fallbackUrl))
    && $fallbackUrl !== '' && $fallbackUrl !== [];
$extraClass = isset($class) && is_string($class) ? trim($class) : '';
$classText = trim('modal-open ' . $extraClass);

/*
 * E チームにお願いすること：
 * 【JavaScript】
 *   ・ページを開いたら、data-modal-open のボタンの hidden を外し、同じ target の data-modal-fallback のリンクに
 *     hidden を付ける（JavaScript が動くときは、モーダルで開く）
 *   ・data-modal-open のボタンを押したら、同じ id の <dialog> を showModal() で開く（modal.php のお願いと同じ処理）
 * 【見た目】
 *   ・modal-open（ボタンとリンク。class で足した名前の見た目があれば、そちらを使う）
 *   ・キーボードで移動したときに分かる枠（:focus-visible）。閉じてフォーカスが戻ったときにも見えるようにする
 */
?>
<button
    type="button"
    class="<?= h($classText) ?>"
    aria-haspopup="dialog"
    aria-controls="<?= h($targetId) ?>"
    data-modal-open="<?= h($targetId) ?>"
    hidden
>
    <?= h($labelText) ?><?php if ($contextText !== '') : ?><span
        class="visually-hidden">：<?= h($contextText) ?></span><?php endif; ?>
</button>
<?php if ($hasFallback) : ?>
    <a
        class="<?= h($classText . ' modal-open--fallback') ?>"
        href="<?= $this->Url->build($fallbackUrl) ?>"
        data-modal-fallback="<?= h($targetId) ?>"
    >
        <?= h($labelText) ?><?php if ($contextText !== '') : ?><span
            class="visually-hidden">：<?= h($contextText) ?></span><?php endif; ?>
    </a>
<?php endif; ?>
