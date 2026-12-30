<?php
/*
 * 【このファイルは？】
 * AI 相談の相談領域の上部に、「おでかけアシスタント」の見出しと、提供状態・入力例・注意事項を表示する。
 * 準備中のときは、通常の検索への案内を出す。
 * 設計書 SCR-005 の AI-001（画面見出し・デモ案内）のうち、デモ案内にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $available AI 相談を使えるか。true のときだけ使える。省略したとき・ほかの値のときは準備中として扱う
 */

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。相談領域の一番上に 1 つだけ置く）：
 *
 *    <section class="chat-panel" aria-labelledby="chat-notice-title">
 *        <?= $this->element('chat_notice', ['available' => $chatAvailable ?? false]) ?>
 *        （使えるときだけ、会話履歴・定型相談・入力欄）
 *    </section>
 *
 * 【表示の分け方】
 * | 状態   | 出すもの                                                       |
 * | 使える | 「利用できます」、提案の元になる情報、入力例、注意事項         |
 * | 準備中 | 「準備中」、今は使えないことの説明、「お店を探す」へのリンク   |
 * 準備中に入力例を出すと、今すぐ相談できるように見えるので出さない（AI-001「AI未提供時」）。
 *
 * 【文】
 * ・モック 05-chat.png の「登録店舗を条件で検索するデモです。生成AIとの接続はありません。」は使っていない。
 *   処理の方式（外部の AI を使うか）がまだ決まっていないため（SCR-005「未実装・改善検討事項」No.1）。
 *   代わりに、AI-001「表示内容」のとおり、提案が登録施設を基にすることを書いた。方式が決まったら見直す。
 * ・「休業中のお店は提案しません」は、モックと AI-010（休業中の施設は提案対象から除外する）のとおり。
 * ・「相談した内容は記録されます」は、会話を DB に記録する方針（chat_history.php）を、相談を始める前に伝えるため。
 */

$isAvailable = isset($available) && $available === true;

// 通常の検索の URL。search_view_switch.php の「リスト」と同じ（ルートが変わったら一緒に書きかえる）。
$searchUrl = '/search';

/*
 * E チームにお願いすること（見た目。モック 05-chat.png の「おでかけアシスタント」の帯）：
 *   ・chat-notice（帯の全体）、chat-notice__icon（見出しの前の印。読み上げない）、chat-notice__title（見出し）
 *   ・chat-notice__status（提供状態の札）。chat-notice__status--available（利用できます）と
 *     chat-notice__status--preparing（準備中）で、色だけでなく文字でも見分けられるようにする
 *   ・chat-notice__lead（説明）、chat-notice__example（入力例）、chat-notice__cautions（注意事項の一覧。
 *     小さくしすぎず、読みやすい大きさにする）
 *   ・chat-notice__search-link（準備中のときの「お店を探す」。主操作のボタンの見た目）
 */
?>
<div class="chat-notice">
    <h2 class="chat-notice__title" id="chat-notice-title">
        <span class="chat-notice__icon" aria-hidden="true"></span>
        おでかけアシスタント
    </h2>
    <?php if ($isAvailable) : ?>
        <p class="chat-notice__status chat-notice__status--available">利用できます</p>
        <p class="chat-notice__lead">
            提案は、イヌノコトに登録されているお店の情報をもとにしています。休業中のお店は提案しません。
        </p>
        <p class="chat-notice__example">入力例：東京で小型犬とテラス席のあるお店</p>
        <ul class="chat-notice__cautions" aria-label="ご利用の前に">
            <li>回答は参考情報です。営業時間や利用条件は、お出かけの前にお店へ確認してください。</li>
            <li>相談した内容は記録されます。</li>
            <li>氏名・電話番号・住所・病歴など、お店探しに必要のない個人情報は入力しないでください。</li>
        </ul>
    <?php else : ?>
        <p class="chat-notice__status chat-notice__status--preparing">準備中</p>
        <p class="chat-notice__lead">
            AI への相談は、まだご利用いただけません。お店は、キーワードやエリアなどの条件で探せます。
        </p>
        <a class="chat-notice__search-link" href="<?= $this->Url->build($searchUrl) ?>">お店を探す</a>
    <?php endif; ?>
</div>
