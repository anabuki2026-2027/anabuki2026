<?php
/*
 * 【このファイルは？】
 * お気に入り一覧で、施設のカードを並べる一覧。カードの HTML を受け取り、渡された順番（登録日時の新しい順）のまま並べる。
 * 解除したらその行を消せるように、お気に入りの画面内同期の目印（data-favorite-list・data-favorite-item）を付ける。
 * 設計書 SCR-012 の FAV-007（公開中のお気に入り施設表示）・FAV-008（休業・非公開施設の表示）の一覧の部分と、
 * FAV-005 の「一覧へ反映」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<string> $cards カード 1 枚ずつの HTML（favorite_card.php で作ったもの）。そのまま表示する
 * @var string|null $label 一覧の名前。読み上げソフトに伝える。省略すると「お気に入りの施設」
 */

/*
 * 使い方は favorite_card.php を見る。
 *
 * ・並び順は B チームが取り出すときに決める（登録日時の新しい順。FAV-006「並び順」）。この部品では並べかえない。
 * ・1 ページは 12 件（C チーム決定事項 18）。ページの切りかえは、この部品の外に置く。
 * ・カード 1 枚を data-favorite-item の <li> に入れる。解除に成功したら、E チームの JavaScript がその <li> を消す
 *   （templates/element/favorite_button.php の「お気に入り一覧などで、解除した施設を消すとき」）。
 *   そのため、1 つの <li> には、1 つの施設のカードだけを入れる。
 * ・カードが 0 枚のときの表示（data-favorite-empty）は、FAV-009 で作る。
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

/*
 * E チームにお願いすること（見た目。SCR-012「4. レスポンシブ表示」）：
 *   ・favorite-list（一覧）と favorite-list__item（カード 1 枚の場所）の並びと間隔。
 *     PC は画面の幅に合わせて複数の列（12 件なので 2・3・4 列のどれでも最後の行が埋まる）、スマートフォンは 1 列。
 *     横にスクロールしないようにする
 */
?>
<ul class="favorite-list" aria-label="<?= h($labelText) ?>" data-favorite-list>
    <?php foreach ($cardHtmlList as $cardHtml) : ?>
        <li class="favorite-list__item" data-favorite-item><?= $cardHtml ?></li>
    <?php endforeach; ?>
</ul>
