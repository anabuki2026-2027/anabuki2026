<?php
/*
 * 【このファイルは？】
 * AI 相談の会話履歴に並べる、メッセージ 1 件（利用者の相談文、またはアシスタントの回答）。
 * 回答には、提案するお店のカードも並べる。
 * 設計書 SCR-005 の AI-004（相談文入力・送信）の「成功時」と、AI-011（提案施設カード）の並べ方にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $sender 送った人。user（利用者）か assistant（アシスタント）。ほかの値のときは何も出さない
 * @var string|null $text メッセージの文。h() で囲んで表示し、改行はそのまま改行にする。文もカードもないときは何も出さない
 * @var iterable<mixed>|null $facilities 提案するお店（関連度などの順）。sender が assistant のときだけ使う。
 *   1 件は配列で、項目は chat_facility_card.php の表。先頭の 5 件だけを出す（AI-010「表示件数」）
 * @var bool|null $latest 会話履歴の最後のメッセージなら true。送信したあとにこの位置でページを開く目印（id）を付ける。
 *   1 ページに 1 つだけ。画面内通信の応答では付けない（id が重なるため）
 */

/*
 * 使い方：
 * ・ページを開いたとき：会話履歴の部品 chat_history.php が、messages の 1 件ごとに読み込む。
 * ・画面内通信のとき：D チームが、応答の data.html に、この部品で作った HTML を「相談文、回答」の順に入れる
 *   （応答の形は templates/element/async_region.php の案。D チームと合意前）。
 *
 *    $view = $this->createView();
 *    $html = $view->element('chat_message', ['sender' => 'user', 'text' => $message])
 *        . $view->element('chat_message', ['sender' => 'assistant', 'text' => $answer, 'facilities' => $facilities]);
 *
 * 見た目の目印は chat_initial_message.php と同じ（chat-message--user は右側、chat-message--assistant は左側）。
 */

$senderNames = ['user' => 'あなた', 'assistant' => 'アシスタント'];

$senderKey = isset($sender) && is_string($sender) ? $sender : '';
$messageText = isset($text) && is_string($text) ? trim($text) : '';
if (!isset($senderNames[$senderKey])) {
    return;
}

// 会話の中に出すカードの最大の件数（AI-010）。全部の候補を見るリンクは AI-012 で作る。
$maxCards = 5;

$cards = [];
if ($senderKey === 'assistant' && isset($facilities) && is_iterable($facilities)) {
    foreach ($facilities as $facility) {
        if (!is_array($facility)) {
            continue;
        }
        $card = $this->element('chat_facility_card', ['facility' => $facility]);
        // 公開していない施設のカードは空になるので、数えない。
        if (trim($card) !== '') {
            $cards[] = $card;
        }
        if (count($cards) === $maxCards) {
            break;
        }
    }
}

if ($messageText === '' && $cards === []) {
    return;
}

/*
 * 【E チームへ：見た目（モック 40-chat-facility-cards.png）】
 * .chat-message__facilities：吹き出し（chat-message__body）の下に、カードを並べる。点（リストの印）は出さない。
 */
?>
<li
    class="chat-message chat-message--<?= h($senderKey) ?>"
    <?= isset($latest) && $latest === true ? 'id="chat-latest" tabindex="-1"' : '' ?>
>
    <p class="chat-message__sender visually-hidden"><?= h($senderNames[$senderKey]) ?></p>
    <?php if ($messageText !== '') : ?>
        <div class="chat-message__body">
            <p><?= nl2br(h($messageText)) ?></p>
        </div>
    <?php endif; ?>
    <?php if ($cards !== []) : ?>
        <ul class="chat-message__facilities" aria-label="提案するお店">
            <?php foreach ($cards as $card) : ?>
                <li><?= $card ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</li>
