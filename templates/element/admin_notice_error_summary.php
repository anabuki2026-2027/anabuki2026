<?php
/*
 * 【このファイルは？】
 * お知らせの作成・編集フォームで、送ったあとに戻ってきたときに出す、エラーの概要（どの項目に、どんな誤りがあるかの一覧）と、
 * フォーム全体へのメッセージ。画面を開いたとき、フォーカスをこの概要へ移す。
 * 設計書 SCR-021 の NOT-013（作成・編集フォーム共通操作）の「エラー表示」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\NoticeMessages;

/**
 * @var \App\View\AppView $this
 * @var array<int, array<string, mixed>>|null $items エラーのある項目。フォームに並ぶ順に、1 つずつ次の値を指定する
 *   - label：項目の名前（例：タイトル）。空のときは、項目名を付けずにエラーの文だけを出す
 *   - id：押したときに移る入力欄の id。空のときは、リンクにしない
 *   - messages：エラーの文の配列
 * @var string|null $message フォーム全体へのメッセージ（例：NoticeMessages::CONFLICT）。入力の誤りではないときに使う
 */

/*
 * 使い方：この部品は、お知らせのフォーム（admin_notice_form.php）が、フォームのいちばん上で呼ぶ。
 * 画面のファイル（templates/Admin/Notices/add.php の予定）から直接は呼ばない。
 * 項目の名前と入力欄の id、エラーの集め方は、admin_notice_form.php が決めて items に入れる。
 *
 * 【エラーの出し方（NOT-005「入力エラー時」、NOT-013「エラー表示」）】
 * ・項目ごとのエラーは、それぞれの入力欄の近くに出す（admin_notice_form.php。aria-describedby で入力欄と結び付け、
 *   aria-invalid="true" を付ける）。
 * ・この部品は、フォーム全体の概要として、エラーのある項目を「項目名：エラーの文」の一覧で出す。
 *   一覧の項目は、その入力欄へのリンク（href="#入力欄の id"）にする。押す（Enter キー）と入力欄へ移り、すぐ直せる。
 * ・エラーがある項目の数を見出しに出す。
 * ・フォーム全体へのメッセージ（message）は、見出しのすぐ下に出す。入力の誤りがなく、message だけのときは、
 *   見出しを「保存できませんでした」にする。どの文を渡すかは D チームが決める（NOT-009「エラー時」・NOT-010「競合時」）。
 *   文は src/View/NoticeMessages.php の共通の文を使う（C チーム決定事項 6）。
 * ・items も message もないときは、何も出さない。
 *
 * 【フォーカス（NOT-013「キーボード操作」）】
 * ・概要に autofocus と tabindex="-1" を付ける。送ったあとに戻ってきた画面を開くと、フォーカスが概要へ移り、
 *   読み上げソフトが見出し（「入力内容を確認してください（2 か所）」など）を最初に読み上げる
 *   （review_error_summary.php・register_error_summary.php と同じ）。そのあとは Tab キーで一覧のリンク、
 *   入力欄の順に進めるので、キーボードだけで直して保存できる。JavaScript は使わない。
 */

$itemList = [];
if (isset($items) && is_array($items)) {
    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }
        $messages = isset($item['messages']) && is_array($item['messages']) ? $item['messages'] : [];
        $messages = array_values(array_filter(
            $messages,
            fn(mixed $text): bool => is_string($text) && trim($text) !== '',
        ));
        if ($messages === []) {
            continue;
        }
        $itemId = isset($item['id']) && is_string($item['id']) ? $item['id'] : '';
        $itemList[] = [
            'label' => isset($item['label']) && is_string($item['label']) ? $item['label'] : '',
            // id は、英字で始まり、英数字・-・_ だけのときにリンクにする（それ以外はリンクにしない）
            'id' => preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $itemId) ? $itemId : '',
            'messages' => $messages,
        ];
    }
}
$messageText = isset($message) && is_string($message) ? trim($message) : '';

// エラーもメッセージもなければ、何も出さない。
if ($itemList === [] && $messageText === '') {
    return;
}

$titleId = 'admin-notice-errors-title';
$titleText = $itemList !== []
    ? rtrim(NoticeMessages::INVALID, '。') . '（' . count($itemList) . ' か所）'
    : '保存できませんでした';

/*
 * E チームにお願いすること（見た目。モックにはないので、新規会員登録のエラーの概要（register-errors）と同じ見た目にそろえる）：
 *   ・admin-notice-errors（概要全体。エラーだと分かる色と、色だけに頼らない印や枠を付ける）
 *   ・admin-notice-errors__title（見出し）、__message（フォーム全体へのメッセージ）、__list（エラーの一覧）、
 *     __item（1 つ）、__link（入力欄へのリンク）、__label（項目名）、__text（エラーの文）
 *   ・フォーカスが移ったとき（:focus）に、枠が見えるようにする（tabindex="-1" なので、Tab キーでは止まらない）
 */
?>
<div
    class="admin-notice-errors"
    aria-labelledby="<?= h($titleId) ?>"
    tabindex="-1"
    autofocus
    data-admin-notice-errors
>
    <h2 class="admin-notice-errors__title" id="<?= h($titleId) ?>"><?= h($titleText) ?></h2>
    <?php if ($messageText !== '') : ?>
        <p class="admin-notice-errors__message"><?= h($messageText) ?></p>
    <?php endif; ?>
    <?php if ($itemList !== []) : ?>
        <ul class="admin-notice-errors__list">
            <?php foreach ($itemList as $item) : ?>
                <?php
                // エラーの文（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
                $textHtml = implode('<br>', array_map('h', $item['messages']));
                $labelHtml = $item['label'] !== ''
                    ? '<span class="admin-notice-errors__label">' . h($item['label']) . '：</span>'
                    : '';
                ?>
                <li class="admin-notice-errors__item">
                    <?php if ($item['id'] !== '') : ?>
                        <a class="admin-notice-errors__link" href="#<?= h($item['id']) ?>">
                            <?= $labelHtml ?><span class="admin-notice-errors__text"><?= $textHtml ?></span>
                        </a>
                    <?php else : ?>
                        <?= $labelHtml ?><span class="admin-notice-errors__text"><?= $textHtml ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
