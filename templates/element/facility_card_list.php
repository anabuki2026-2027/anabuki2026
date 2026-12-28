<?php
/*
 * 【このファイルは？】
 * 検索結果の施設カード（facility_card.php）を、渡された順番のまま並べる一覧。
 * 設計書 SCR-002 の SRC-018（施設カード表示）の一覧の部分にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed> $facilities 今のページの施設。1 件は配列で、項目は facility_card.php の表
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002）：検索結果の見出しと選択条件チップの下に置く。
 *
 *    <?= $this->element('facility_card_list', ['facilities' => $facilities]) ?>
 *
 * ・検索のフォーム（search_filter_panel.php を囲む <form>）の外に置く。カードの中のお気に入りのボタンが
 *   <form> を作るので、フォームの中には置けない。
 * ・並び順（SRC-016）は B チームが決める。1 ページは 12 件（C チーム決定事項 18）。この部品では、並べかえも件数の調整もしない。
 * ・0 件のときは何も出さない。0 件の案内（SRC-021）と、読み込めなかったときの案内は、画面のファイルで分けて出す。
 */

$cards = [];
foreach ($facilities as $facility) {
    if (!is_array($facility)) {
        continue;
    }
    $card = $this->element('facility_card', ['facility' => $facility]);
    // 公開していない施設のカードは空になるので、一覧に空の行を作らない。
    if (trim($card) !== '') {
        $cards[] = $card;
    }
}
if ($cards === []) {
    return;
}

/*
 * 【E チームへ：見た目】.facility-card-list__items：PC（1200px 以上）は、横の絞り込みパネルを除いた幅で複数の列、
 * タブレット（600px 以上）は 2 列、スマートフォンは 1 列（C チーム決定事項 3。モック 02-search-list.png の PC は 2 列）。
 */
?>
<div class="facility-card-list">
    <ul class="facility-card-list__items" aria-label="検索結果の施設">
        <?php foreach ($cards as $card) : ?>
            <li class="facility-card-list__item"><?= $card ?></li>
        <?php endforeach; ?>
    </ul>
    <p class="facility-card-list__note">営業時間や同伴条件は変わることがあります。来店前にご確認ください。</p>
</div>
