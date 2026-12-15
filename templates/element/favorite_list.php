<?php
/*
 * 【このファイルは？】
 * お気に入り一覧で、施設のカードを並べる一覧。カードの HTML を受け取り、渡された順番（登録日時の新しい順）のまま並べる。
 * 解除したらその行を消せるように、お気に入りの画面内同期の目印（data-favorite-list・data-favorite-item）を付ける。
 * 一覧のすぐ下に 0 件の表示（favorite_empty.php）を一緒に出し、カードが 0 枚のときは、そちらを見せる。
 * 設計書 SCR-012 の FAV-007（公開中のお気に入り施設表示）・FAV-008（休業・非公開施設の表示）の一覧の部分と、
 * FAV-009（お気に入り 0 件表示）、FAV-005 の「一覧へ反映」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<string> $cards カード 1 枚ずつの HTML（favorite_card.php で作ったもの）。そのまま表示する
 * @var string|null $label 一覧の名前。読み上げソフトに伝える。省略すると「お気に入りの施設」
 * @var bool|null $paged true のとき、お気に入りが 2 ページ以上ある（今のページのほかにもある）。省略すると false。
 *   このページの行をすべて解除したときの文を変えるのに使う（favorite_empty.php）。D チームがページの情報から渡す
 */

/*
 * 使い方は favorite_card.php を見る。
 *
 * ・並び順は B チームが取り出すときに決める（登録日時の新しい順。FAV-006「並び順」）。この部品では並べかえない。
 * ・1 ページは 12 件（C チーム決定事項 18）。ページの切りかえは、この部品の外に置く。
 * ・カード 1 枚を data-favorite-item の <li> に入れる。解除に成功したら、E チームの JavaScript がその <li> を消す
 *   （templates/element/favorite_button.php の「お気に入り一覧などで、解除した施設を消すとき」）。
 *   そのため、1 つの <li> には、1 つの施設のカードだけを入れる。
 * ・0 件の表示（favorite_empty.php。FAV-009）を、一覧のすぐ下に、いつも一緒に出す。
 *   カードが 0 枚のときは、一覧（<ul>）に hidden を付けて 0 件の表示を見せる。1 枚以上のときは、0 件の表示を隠しておく。
 *   行を解除してすべてなくなったときに、E チームの JavaScript が、ページを読み直さずに切りかえられるようにするため
 *   （FAV-005「更新対象」、チーム横断 提案事項「0 件になったら 0 件の表示に切り替える」）。
 * ・お気に入りを読み込めなかったとき（FAV-001・FAV-006「エラー時」）は、この部品を使わない
 *   （0 件の表示が出て、お気に入りがないと誤解させるため）。
 * ・ページの番号が大きすぎてカードが 0 枚になったとき（例：?page=99）は、「まだありません」と出てしまうので、
 *   D チームが 1 ページ目か最後のページへ移す（CakePHP の paginate() は、範囲の外のページで NotFoundException を出す）。
 */

$labelText = isset($label) && is_string($label) && trim($label) !== '' ? trim($label) : 'お気に入りの施設';
$cardHtmlList = [];
if (isset($cards) && is_array($cards)) {
    foreach ($cards as $card) {
        if (is_string($card) && trim($card) !== '') {
            $cardHtmlList[] = $card;
        }
    }
}
$isEmpty = $cardHtmlList === [];
// ほかのページにもあるかどうか。カードが 0 枚で始まったときは、お気に入りがない（上の決まり）として扱う。
$isPaged = !$isEmpty && isset($paged) && $paged === true;

/*
 * E チームにお願いすること（見た目。SCR-012「4. レスポンシブ表示」）：
 *   ・favorite-list（一覧）と favorite-list__item（カード 1 枚の場所）の並びと間隔。
 *     PC は画面の幅に合わせて複数の列（12 件なので 2・3・4 列のどれでも最後の行が埋まる）、スマートフォンは 1 列。
 *     横にスクロールしないようにする
 */
?>
<ul class="favorite-list" aria-label="<?= h($labelText) ?>" data-favorite-list<?= $isEmpty ? ' hidden' : '' ?>>
    <?php foreach ($cardHtmlList as $cardHtml) : ?>
        <li class="favorite-list__item" data-favorite-item><?= $cardHtml ?></li>
    <?php endforeach; ?>
</ul>
<?= $this->element('favorite_empty', ['hidden' => !$isEmpty, 'paged' => $isPaged]) ?>
