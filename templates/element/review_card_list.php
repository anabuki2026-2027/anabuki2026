<?php
/*
 * 【このファイルは？】
 * 口コミ・専門家評価のカードを並べる一覧。カードの HTML を受け取り、渡された順番（新しい順）のまま並べる。
 * 設計書 SCR-014 の RLS-010・RLS-011（カードの一覧）と、SCR-004 の DTL-017（口コミ一覧表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $label 一覧の名前（例：「一般口コミ」「専門家評価」）。読み上げソフトに伝える
 * @var array<string> $cards カード 1 枚ずつの HTML（review_card.php などで作ったもの）。そのまま表示する
 */

/*
 * 使い方は review_card.php を見る。
 * カードが 0 枚のときは、この部品を使わずに review_empty.php を置く（RLS-009）。
 * 並び順は B チームが取り出すときに決める（新しい順。チーム横断 提案事項）。この部品では並べかえない。
 *
 * E チームにお願いすること（見た目）：
 *   ・review-list（一覧）と review-list__item（カード 1 枚の場所）の並びと間隔。
 *     スマートフォンは 1 列。PC も読みやすい幅で 1 列（モック 04-detail.png・12-detail-general.png）
 */

$labelText = isset($label) && is_string($label) ? trim($label) : '';
if ($labelText === '') {
    throw new InvalidArgumentException('口コミの一覧の名前（label）を指定してください。');
}
$cardHtmlList = [];
if (isset($cards) && is_array($cards)) {
    foreach ($cards as $card) {
        if (is_string($card) && trim($card) !== '') {
            $cardHtmlList[] = $card;
        }
    }
}
?>
<ul class="review-list" aria-label="<?= h($labelText) ?>">
    <?php foreach ($cardHtmlList as $cardHtml) : ?>
        <li class="review-list__item"><?= $cardHtml ?></li>
    <?php endforeach; ?>
</ul>
