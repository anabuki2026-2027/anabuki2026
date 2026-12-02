<?php
/*
 * 【このファイルは？】
 * 画面を移動せずに、中身だけを最新の内容に入れかえる場所（地図の再検索の結果の一覧、お気に入り一覧など）を囲む部品。
 * 読み込み中の表示、読み込めなかったときの表示と「もう一度読み込む」を、どの画面でも同じ形で扱う。
 * 設計書 COM-003 の API-005（画面側の共通通信処理）と、API-003（画面内データ取得）の C の担当にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $id この場所の id。ページの中で重ならない名前にする（英字で始め、英数字・-・_ だけ）。
 *   入れかえを起こすフォームの data-async-target に、この値を書く
 * @var string $label この場所の名前（例：「検索結果」）。読み上げソフトに伝える。h() で囲んで表示する
 * @var string|null $content 最初に表示する中身の HTML。入れかえたあとに出す HTML と同じ部品（element）で作る。
 *   0 件のときの表示も、その部品の中に書く（例：SRC-021 の検索結果 0 件表示）。
 *   そのまま表示するので、値は呼び出す側で h() で囲んでおく
 * @var string|null $loadingMessage 読み込み中に、この場所に出す文字。省略すると「読み込んでいます…」
 */

/*
 * 使い方（例：地図検索の「このエリアで再検索」と、地図の下の施設一覧。SCR-003 MAP-010・MAP-012）：
 *
 * 1. 入れかえる中身を、1 つの部品（element）にする。最初の表示と、入れかえたあとの表示で同じ部品を使う。
 *    同じ HTML を JavaScript の中にもう一度書かないようにするため（C は HTML、E は動きの担当を分ける）。
 *
 *    <?= $this->element('async_region', [
 *        'id' => 'map-results',
 *        'label' => '地図の範囲の施設',
 *        'content' => $this->element('map_result_list', ['facilities' => $facilities]),
 *        'loadingMessage' => '施設を探しています…',
 *    ]) ?>
 *
 * 2. 入れかえを起こすフォームに、data-async-form と data-async-target（1 の id）を付ける。
 *    JavaScript がないときは、普通のフォームとして送られ、ページ全体が新しい内容で表示される。
 *
 *    <?= $this->Form->create(null, [
 *        'type' => 'get',
 *        'url' => '/search',
 *        'data-async-form' => true,
 *        'data-async-target' => 'map-results',
 *    ]) ?>
 *        <?= $this->Form->hidden('view', ['value' => 'map']) ?>
 *        （検索範囲などの値）
 *        <?= $this->Form->button('このエリアで再検索', ['data-processing-label' => '検索中…']) ?>
 *    <?= $this->Form->end() ?>
 *
 * 更新（POST など）のフォームにも data-async-target を付けられる（例：お気に入り一覧で解除したら、一覧を入れかえる）。
 *
 * 【応答の形（案。チーム横断 X-15 の JSON に足す。D チームと合意前）】
 * D チームは、Accept: application/json の要求には、次の形で返す。
 *    { "success": true, "message": "12 件の施設が見つかりました。", "errors": null,
 *      "data": { "html": "（1 の部品で作った HTML）", ... } }
 * ・data.html は、1 と同じ部品を Controller で HTML にしたもの。例：$this->createView()->element('map_result_list', [...])
 *   部品の中で h() を使っているので、利用者の入力した文字は HTML として動かない。
 * ・data.html 以外の値（地図のピンの位置など）は、各画面の部品に使い方を書く。
 *
 * 【決まり】
 * ・GET（読む）か、それ以外（送る）かで、失敗したときの出し方を分ける（文言は src/View/NoticeMessages.php の表）。
 *   読む：この場所の中に、読み込めなかったことと「もう一度読み込む」を出す（閲覧は、やり直してよい。SYS-008）。
 *   送る：通知（とフォームの項目ごとのエラー）で出す。自動でも、この場所のボタンでも、送り直さない（NOTICE-003）。
 * ・入れかえたあとに、フォーカスは動かさない（押したボタンや入力欄にいるまま）。ただし、フォーカスがあった要素が
 *   入れかえで消えたときは、この場所（tabindex="-1"）にフォーカスを移す。行き先がなくなって、ページの先頭に戻るのを防ぐため。
 */

$regionId = isset($id) && is_string($id) ? $id : '';
if (!preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $regionId)) {
    throw new InvalidArgumentException('入れかえる場所の id は、英字で始まり、英数字・-・_ だけの名前にしてください。');
}
$labelText = isset($label) && is_string($label) ? trim($label) : '';
if ($labelText === '') {
    throw new InvalidArgumentException('入れかえる場所の名前（label）を指定してください。');
}
$contentHtml = isset($content) && is_string($content) ? $content : '';
$loadingText = isset($loadingMessage) && is_string($loadingMessage) && trim($loadingMessage) !== ''
    ? $loadingMessage : '読み込んでいます…';

/*
 * E チームにお願いすること（動き。data-async-form のフォームの決まり〔templates/element/toast_region.php〕に足す）：
 *   ・data-async-target のあるフォームが送られたら、その id の場所に aria-busy="true" を付け、
 *     data-async-status に data-loading-message の文字を入れる。前の失敗の表示（data-async-error）は隠す
 *   ・同じ場所への読む通信が、終わる前にもう 1 つ始まったら、前の通信を止め（AbortController）、前の結果は使わない。
 *     地図を続けて動かしたときなどに、古い結果で新しい結果を上書きしないため（API-005「連続操作」）
 *   ・成功：data.html があれば、data-async-content の中身をそれに入れかえる（この値だけは innerHTML で入れてよい。
 *     サーバーの部品で h() を通した HTML のため。ほかの値は、これまでどおり textContent で入れる）。
 *     読む通信なら、message を data-async-status に入れる（件数などを読み上げる。通知は出さない）。
 *     送る通信なら、data-async-status を空にし、message は成功の通知で出す
 *   ・読む通信の失敗：data-async-status を空にし、data-async-error の hidden を外して、
 *     data-async-error-message に文言（NoticeMessages の表の「読む」の列）を textContent で入れる。
 *     今の中身（data-async-content）は消さずに残す（古い結果でも、ないよりは使えるため）
 *   ・「もう一度読み込む」（data-async-retry）が押されたら、失敗した読む通信を、同じ内容でもう一度送る
 *   ・終わったら（成否にかかわらず）、aria-busy を外す
 *
 * E チームにお願いすること（見た目）：
 *   ・async-region__status（読み込み中・件数の文字）、async-region__error（読み込めなかったときの表示と、
 *     もう一度読み込むボタン）の見た目。読み込み中に、中身が古いことが分かる見た目（aria-busy="true" のとき）
 */
?>
<section
    class="async-region"
    id="<?= h($regionId) ?>"
    aria-label="<?= h($labelText) ?>"
    tabindex="-1"
    data-async-region
>
    <?php // 読み込み中の文字と、読み込んだ件数などの結果。読み上げソフトにも伝える ?>
    <p
        class="async-region__status"
        role="status"
        data-async-status
        data-loading-message="<?= h($loadingText) ?>"
    ></p>

    <?php
    // 読み込めなかったときの表示。JavaScript で読み込んだときにしか失敗しないので、最初は隠しておく。
    // 「もう一度読み込む」も JavaScript がないと動かないので、同じ場所に入れて一緒に隠す。
    ?>
    <div class="async-region__error" data-async-error hidden>
        <p class="async-region__error-message" role="alert" data-async-error-message></p>
        <button type="button" class="async-region__retry" data-async-retry>もう一度読み込む</button>
    </div>

    <div class="async-region__content" data-async-content>
        <?= $contentHtml ?>
    </div>
</section>
