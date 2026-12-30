<?php
/*
 * 【このファイルは？】
 * AI 相談の会話履歴の枠。メッセージを古い順に並べる場所で、先頭に最初のメッセージを出す。
 * 会話が記録されることの案内、会話の削除、新しい回答へ移るボタンも置く。
 * 読み上げソフトに会話履歴だと伝え、追加された回答を操作のじゃまにならない形で知らせる。
 * 設計書 SCR-005 の AI-003（初期メッセージ表示）の読み上げ構造と、AI-015（会話履歴表示・保持）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed>|null $messages これまでの会話（古い順）。1 件は ['sender' => 'user' か 'assistant', 'text' => '文']。
 *   回答には、提案するお店の 'facilities' も付けられる（chat_message.php）。
 *   D チームが、記録（ai_messages）から今の会話を取り出して渡す。省略すると、最初のメッセージだけを出す
 * @var bool|null $jumpToLatest 送信したあとに、最後のメッセージの位置でページを開くか。省略すると true。
 *   入力エラーや処理の失敗のときは false にする（入力欄の近くの案内を見てもらうため）
 */

// 配列でないものは飛ばす。最後のメッセージが分かるように、番号を振り直す。
$messageList = [];
foreach (isset($messages) && is_iterable($messages) ? $messages : [] as $message) {
    if (is_array($message)) {
        $messageList[] = $message;
    }
}
$latestIndex = ($jumpToLatest ?? true) === true ? count($messageList) - 1 : null;

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。案内（chat_notice.php）の次に 1 つだけ置く）：
 *
 *    <?php if ($isChatAvailable) : ?>
 *        <?= $this->element('chat_history', [
 *            'messages' => $chatMessages ?? null,
 *            'jumpToLatest' => （エラーも失敗もないとき true）,
 *        ]) ?>
 *    <?php endif; ?>
 *
 * ・相談を始められるときだけ出す（AI-003「表示条件」）。準備中は出さない。
 * ・JavaScript がないときは、送信のたびにページ全体を開き直すので、messages の会話を最初のメッセージの下に並べる（AI-004）。
 *   送信のフォーム（chat_form.php）の行き先が /chat#chat-latest なので、最後のメッセージの位置でページが開く。
 *
 * 【会話を残す範囲（AI-015「初期保存方針」「再読込」）】
 * ・会話は DB に記録する（2026-12-30 C チームリーダーの方針。設計書の初期保存方針「長期保存しない」から変更）。
 *   記録することを、会話を始める前に分かるように上に書く（chat_notice.php の注意事項にも書いている）。
 * ・ページを開き直したときや、ほかの画面から戻ったときも、D チームが今の会話を messages で渡し、続きから見られるようにする。
 *   ほかの人の会話を渡さないように、ログイン中なら会員の id、していなければセッションの値（session_key）で確かめる。
 * ・ログインしていない人は、セッションが切れると見られなくなるので、そのことも書いている。
 *   見られなくなった記録は本人が消せないので、決まった期間で自動的に消す必要がある（期間は未定。決まったら案内に足す）。
 * ・提案したお店は、出し直すときに今の公開状態と情報を DB から取り直す（非公開になったお店を出さないため）。
 * ・利用者が会話を消せるようにする（AI-015「削除」。chat_delete.php）。
 * ・会話履歴を URL やブラウザーの保存場所（localStorage など）に入れない。
 * ・過去の会話の一覧と、端末の間での同期は作らない（初期リリースの対象外。SCR-005「未実装・改善検討事項」No.11）。
 *
 * 【読み上げ】
 * ・role="log" は「新しい内容が最後に足されていく記録」という意味。aria-live="polite" なので、
 *   今の読み上げや入力をさえぎらず、手が空いたときに、足された分だけを読み上げる。
 * ・最初のメッセージは、ページを開いたときからあるので、自動では読み上げられない。順に読み進めると読まれる。
 *
 * 【E チームへ：動き】
 * - ページを開いたとき、記録された会話があれば、会話履歴の枠の中を、最後のメッセージが見える位置まで動かす。フォーカスは移さない。
 * - 新しいメッセージは、[data-chat-messages] の最後に <li> を足す。全体を入れかえると、全部が読み直されてしまう。
 * - 自動スクロール：足す前に、会話履歴の一番下の近くを見ていたときだけ、足した回答の先頭が見える位置まで動かす。
 *   上へ戻って過去の会話を読んでいるときは動かさず、[data-chat-jump] の hidden を外す（AI-015「自動スクロール」）。
 *   自分が送信した直後の相談文と回答も、同じ決まりにする。
 * - [data-chat-jump] が押されたら、一番新しい回答の先頭へ動かし、その <li> にフォーカスを移す（tabindex="-1" を付ける）。
 *   押したあとと、自分で一番下までスクロールしたときは、hidden にもどす。
 * - 動きを減らす設定（prefers-reduced-motion）の人には、なめらかに動かさず、すぐに移す。
 * - メッセージを足しても、フォーカスは会話履歴へ移さない（入力を続けられるようにする）。
 * 【E チームへ：見た目】.chat-conversation（全体）、.chat-conversation__note（会話が記録されることの案内）、
 *   .chat-conversation__jump（「新しい回答を見る」。会話履歴の下の端に重ねる。hidden のときは必ず隠す）、
 *   .chat-history（会話履歴の枠。長くなったら枠の中だけをスクロールさせ、入力欄が画面から出ないようにする。
 *   キーボードでもスクロールできるように tabindex="0" を付けているので、フォーカスの見た目も付ける）、
 *   .chat-history__list（メッセージの一覧。番号は出さない）
 */
?>
<div class="chat-conversation">
    <p class="chat-conversation__note" id="chat-history-note">
        相談した内容と回答は記録され、この画面を開き直しても続きから見られます。
        ログインしていないときは、ブラウザーを閉じると見られなくなることがあります。
        記録を残したくないときは、「会話を削除」で消せます。
    </p>
    <?= $this->element('chat_delete', ['hasMessages' => $messageList !== []]) ?>
    <div
        class="chat-history"
        id="chat-history"
        role="log"
        aria-live="polite"
        aria-label="相談の会話履歴"
        aria-describedby="chat-history-note"
        tabindex="0"
        data-chat-history
    >
        <ol class="chat-history__list" data-chat-messages>
            <?= $this->element('chat_initial_message') ?>
            <?php foreach ($messageList as $messageIndex => $message) : ?>
                <?= $this->element('chat_message', [
                    'sender' => $message['sender'] ?? null,
                    'text' => $message['text'] ?? null,
                    'facilities' => $message['facilities'] ?? null,
                    'latest' => $messageIndex === $latestIndex,
                ]) ?>
            <?php endforeach; ?>
        </ol>
    </div>
    <?php // JavaScript がないと使わないので、最初は隠しておく。読み上げは role="log" が行うので、会話履歴の外に置く。 ?>
    <button type="button" class="chat-conversation__jump" data-chat-jump hidden>新しい回答を見る</button>
</div>
