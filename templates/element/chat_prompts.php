<?php
/*
 * 【このファイルは？】
 * AI 相談の定型相談（「ドッグランのある宿」など、よくある相談の例）の一覧。選ぶと、その文が相談文の入力欄に入る。
 * 設計書 SCR-005 の AI-005（定型相談）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed>|null $prompts 定型相談の文の一覧。D チームから、出す順に受け取る。h() で囲んで表示する。
 *   例：['大阪で大型犬とカフェへ', '店内で過ごせるカフェ', 'ドッグランのある宿']。省略したとき・空のときは何も出さない
 */

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。会話履歴と入力欄の間に 1 つだけ置く。AI-005「配置場所」）：
 *
 *    <?= $this->element('chat_prompts', ['prompts' => $chatPrompts ?? null]) ?>
 *
 * 【文】
 * ・文は、対象の地域と登録施設に合わせて運用側で変えられるようにするので（AI-005「選択肢」）、ここには書かない。
 *   店内利用、大型犬、ドッグラン、宿泊などの例（AI-005「表示内容」）を、D チームが渡す。
 * ・相談文と同じく、1 つ 500 文字までにしてもらう（chat_form.php の上限）。個人情報は入れない（URL に出るため）。
 * ・モック 05-chat.png で同じ並びにある「条件をリセット」は、定型相談ではなく AI-008（全解除）の操作なので、ここでは出さない。
 *
 * 【動き（JavaScript がなくても動く）】
 * ・/chat?q=（相談文）を開くリンク。D チームが q を確かめて入力欄の初期値にする（AI-006）。送信はしないので、
 *   内容を直してから送れる（AI-005「操作方法」）。
 * ・最後の #chat-message は入力欄の id（chat_form.php）。開いたあと、入力欄へ移動する。
 */

$promptTexts = [];
foreach (isset($prompts) && is_iterable($prompts) ? $prompts : [] as $prompt) {
    $promptText = is_string($prompt) ? trim($prompt) : '';
    if ($promptText !== '' && !in_array($promptText, $promptTexts, true)) {
        $promptTexts[] = $promptText;
    }
}
if ($promptTexts === []) {
    return;
}

/*
 * 【E チームへ：動き】[data-chat-prompt] が押されたら、リンクの移動を止め、ページを開き直さずに入力欄へ入れる
 * （開き直すと、書きかけの文と会話履歴が消えることがあるため）。
 * - 入れる文は data-chat-prompt の値。入力欄（#chat-message）の value に入れ、input イベントを起こして文字数も数え直す。
 * - 入力欄が空か、ほかの定型相談の文のままなら、入れかえる。書きかけの文があるときは消さず、改行して後ろに足す。
 *   足すと上限（maxlength）を超えるときは、足さずに、そのままにする。
 * - 入れたら入力欄へフォーカスを移し、カーソルを最後に置く。送信はしない。
 * - 送信中（フォームが aria-busy="true"）は、何もしない。
 * 【E チームへ：見た目（モック 05-chat.png の会話履歴と入力欄の間の、角の丸いボタンの並び）】
 * - .chat-prompts（全体）、.chat-prompts__label（案内の文）、.chat-prompts__list（横に並べ、入りきらないときは折り返す）、
 *   .chat-prompts__link（押せることが分かる見た目。長い文は中で折り返す。マウスを乗せたとき・フォーカスの見た目も）
 */
?>
<div class="chat-prompts">
    <p class="chat-prompts__label" id="chat-prompts-label">
        相談の例（選ぶと入力欄に入ります。送信する前に書き直せます）
    </p>
    <ul class="chat-prompts__list" aria-labelledby="chat-prompts-label">
        <?php foreach ($promptTexts as $promptText) : ?>
            <?php $promptUrl = '/chat?' . http_build_query(['q' => $promptText]) . '#chat-message'; ?>
            <li class="chat-prompts__item">
                <a
                    class="chat-prompts__link"
                    href="<?= $this->Url->build($promptUrl) ?>"
                    data-chat-prompt="<?= h($promptText) ?>"
                ><?= h($promptText) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
