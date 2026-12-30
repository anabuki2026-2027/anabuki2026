<?php
/*
 * 【このファイルは？】
 * AI 相談画面（SCR-005）。今は、画面の見出し、表示切り替え（リスト・地図・AI）、提供状態・注意事項などの案内を出す。
 * 相談を使えるときだけ、会話履歴、定型相談、相談文の入力欄も出す。
 * http://localhost:8765/chat で開く（src/Controller/ChatController.php が表示する）。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $chatAvailable AI 相談を使えるか。D チームから受け取る（まだ渡されていない）。
 *   渡されていないときは、使えるように見せないため、準備中として表示する
 * @var array<string, mixed>|null $chatConditions 相談から整理し、確かめた検索条件。D チームから受け取る（まだ渡されていない）。
 *   形は templates/element/search_view_switch.php の conditions を見る。相談文は入れない
 * @var iterable<mixed>|null $chatMessages これまでの会話。D チームから受け取る（形は templates/element/chat_history.php）
 * @var iterable<mixed>|null $chatPrompts 定型相談の文の一覧。D チームから受け取る（templates/element/chat_prompts.php の prompts）
 * @var string|null $chatInput 入力欄に最初に入れておく相談文。D チームから受け取る（templates/element/chat_form.php の value）
 * @var array<int|string, string>|string|null $chatErrors 相談文の入力エラー。D チームから受け取る
 * @var string|bool|null $chatFailure 相談の処理に失敗したときの案内。D チームから受け取る（chat_form.php の failure）
 */

$this->assign('title', 'AIと探す | イヌノコト');
$this->assign('navCurrent', 'ai');

$isChatAvailable = isset($chatAvailable) && $chatAvailable === true;

// 送信したあと、入力エラーも処理の失敗もないときだけ、最後のメッセージの位置でページを開く。
$hasChatProblem = !empty($chatErrors) || !empty($chatFailure);

// 表示切り替えは、準備中でもリスト・地図へ移れるように、いつも出す（AI-002）。
// .chat-page と .chat-panel（相談領域の枠）の見た目は E チームが CSS で付ける（モック 05-chat.png）。
?>
<div class="chat-page">
    <?= $this->element('chat_guide', ['available' => $isChatAvailable]) ?>
    <?= $this->element('search_view_switch', ['current' => 'ai', 'conditions' => $chatConditions ?? null]) ?>
    <section class="chat-panel" aria-labelledby="chat-notice-title">
        <?= $this->element('chat_notice', ['available' => $isChatAvailable]) ?>
        <?php if ($isChatAvailable) : ?>
            <?= $this->element('chat_history', [
                'messages' => $chatMessages ?? null,
                'jumpToLatest' => !$hasChatProblem,
            ]) ?>
            <?= $this->element('chat_prompts', ['prompts' => $chatPrompts ?? null]) ?>
            <?= $this->element('chat_form', [
                'value' => $chatInput ?? null,
                'errors' => $chatErrors ?? null,
                'failure' => $chatFailure ?? null,
            ]) ?>
        <?php endif; ?>
    </section>
</div>
