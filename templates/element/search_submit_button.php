<?php
/*
 * 【このファイルは？】
 * 施設検索の絞り込みパネルの一番下に置く「結果を見る」ボタン。選んだ条件で検索し、検索結果の先頭へ移動する。
 * 検索に失敗して戻ってきたときの案内も出す。設計書 SCR-002 の SRC-014（結果を見る）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|bool|null $error 検索に失敗したときの案内。D チームが、失敗して同じ画面を出すときだけ渡す。
 *   条件に直すところがあるときは、その文（例：キーワードは 100 文字以内で入力してください。）。h() で囲んで表示する。
 *   検索結果を読み込めなかったときは true（決まった文を出す）
 * @var string|null $url 送り先。省略すると、検索結果の見出し（/search#search-results）。確認ページで使う
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002）：検索のフォームの中の、絞り込みパネルの一番下に置く。
 *
 *    <?= $this->element('search_filter_panel', [
 *        'content' => $this->fetch('searchFilterFields'),
 *        'headerActions' => $this->element('search_reset_link'),
 *        'footerActions' => $this->element('search_submit_button', ['error' => $searchError ?? null]),
 *        'filters' => $filters ?? null,
 *    ]) ?>
 *
 * 検索結果の見出し（SRC-015）には、次のように id と tabindex を付ける。
 *
 *    <h2 id="search-results" tabindex="-1">お店の一覧</h2>
 *
 * 【動き（JavaScript がなくても動く）】
 * ・普通の送信ボタンなので、フォームの条件が URL に付き、検索結果のページが開く。開き直すので、パネルは閉じている。
 * ・送り先の最後に #search-results を付けているので、ブラウザーが結果の見出しへ移動し、フォーカスも移す（tabindex="-1" が要る）。
 * ・ページ（page）は送らないので、1 ページ目から表示される（SRC-022「ページ変更」）。
 * ・並び順（sort）を残すには、並び順の入力欄（SRC-016）を同じフォームに入れる。
 *
 * 【失敗したとき（SRC-014「エラー時」）】
 * ・D チームは、送られた条件の URL のまま同じ画面を出し、error を渡す。条件は URL から入力欄に戻るので、失われない。
 *   もう一度「結果を見る」を押すと、やり直せる。
 * ・PC の幅ではこの部品ごと見えないので、検索結果の場所にも、失敗したことを必ず出す。
 */

$errorMessage = '';
if (isset($error) && $error === true) {
    $errorMessage = '検索結果を表示できませんでした。選んだ条件は残っています。もう一度「結果を見る」を押してください。';
} elseif (isset($error) && is_string($error)) {
    $errorMessage = trim($error);
}

// 検索結果の URL。search_reset_link.php・search_view_switch.php の「リスト」と同じ（ルートが変わったら一緒に書きかえる）。
$submitUrl = isset($url) && is_string($url) && $url !== '' ? $url : '/search#search-results';

/*
 * 【E チームへ：動き】
 * - 送信は止めない（普通のフォームとして送る）。
 * - ページを開いたときに data-search-filter-autoopen があり、画面幅が 1200px 未満なら、絞り込みパネルを開き
 *   （開き方は search_filter_panel.php の 2）、data-search-filter-autoopen の案内へフォーカスを移す。
 *   このときは開くボタンを押していないので、閉じたらフォーカスを開くボタンへ移す。
 * 【E チームへ：見た目】モックには絵がない（スマートフォンのパネルを開いた絵がないため）。
 * - .search-submit：1200px 以上では表示しない（SRC-014「PC表示」。display: none）。パネルの下に固定し、押しやすい大きさにする。
 *   JavaScript がなくても、1200px 未満ではいつも見えるようにする。
 * - .search-submit__error（失敗したときの案内）、.search-submit__button（主操作のボタン）
 */
?>
<div class="search-submit">
    <?php if ($errorMessage !== '') : ?>
        <p class="search-submit__error" role="alert" tabindex="-1" data-search-filter-autoopen>
            <?= h($errorMessage) ?>
        </p>
    <?php endif; ?>
    <button
        type="submit"
        class="search-submit__button"
        formaction="<?= h($this->Url->build($submitUrl, ['escape' => false])) ?>"
    >結果を見る</button>
</div>
