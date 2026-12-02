<?php
/*
 * 【このファイルは？】
 * 一般口コミを投稿者カテゴリ（すべて・飼育者・非飼育者・犬アレルギー）で絞り込む選択肢。1 つだけ選べる。
 * 設計書 SCR-014 の RLS-008（一般口コミカテゴリ絞り込み）と、SCR-004 の DTL-016 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewCategories;

/**
 * @var \App\View\AppView $this
 * @var string|null $selected 選んでいるカテゴリの値（例：owner）。空や選択肢にない値は「すべて」。
 *   省略したとき・null のときは、URL の category の値を使う
 * @var array<string, string>|null $categories 選択肢（URL の値 => 表示する名前）。
 *   省略すると ReviewCategories::LABELS（飼育者・非飼育者・犬アレルギー）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 一般口コミのパネル（review_tab_panel.php の type が general）の中身の先頭に置く（RLS-008「配置場所：一般口コミ一覧の上部」）。
 *
 *    <?= $this->element('review_tab_panel', [
 *        'type' => 'general',
 *        'active' => $activeTab,
 *        'content' => $this->element('review_category_filter', ['selected' => $category])
 *            . （一般口コミのカードの一覧の HTML）,
 *    ]) ?>
 *
 * 【決まり】
 * ・選択肢は普通のリンク。押すとページを読み直し、選んだカテゴリの一般口コミだけを表示する
 *   （チーム横断 提案事項「タブ切替・検索は普通のリンク」。JavaScript がなくても使える）。
 *   絞り込んだ一覧は、D チームが URL の category を確かめて、B チームが取り出す（RLS-008 の B の担当）。
 * ・リンク先は ReviewCategories::filterUrl() で作る。今の条件を残し、tab を general に、category だけをかえる。
 *   タブを切り替えても category は残る（review_tabs.php。RLS-008「条件保持」）。
 * ・初期値は「すべて」（RLS-008「初期値」）。「すべて」を選ぶと、URL から category を外す。
 * ・0 件のときも、この選択肢は表示したままにする。「すべて」を押せば、いつでも絞り込みを外せる（RLS-008「完成条件」）。
 *   「条件に一致する口コミはありません」の文と「すべてに戻す」は、0 件の表示（RLS-009）で出す。
 */

$categoryLabels = isset($categories) && is_array($categories) && $categories !== []
    ? $categories : ReviewCategories::LABELS;

$request = $this->getRequest();
$selectedValue = isset($selected) ? $selected : $request->getQuery(ReviewCategories::QUERY_KEY);
if (!ReviewCategories::isValid($selectedValue, $categoryLabels)) {
    $selectedValue = null;
}

// 選択肢。先頭は「すべて」（値は null）。
$options = [['value' => null, 'label' => 'すべて']];
foreach ($categoryLabels as $value => $label) {
    $options[] = ['value' => (string)$value, 'label' => $label];
}

/*
 * 選んでいる選択肢には aria-current="true" を付ける。読み上げソフトは「現在の項目」と読み上げる
 * （RLS-007 と同じく、読み上げ環境で選択中の状態を確かめられるようにする）。
 *
 * E チームにお願いすること（見た目。RLS-008 の C の担当の画面に、見た目を付ける）：
 *   ・review-filter（選択肢の並び）、review-filter__link の選択中（[aria-current="true"]）・未選択・フォーカスの見た目。
 *     モック 12-detail-general.png の丸いボタンの形。選択中は色だけでなく、塗りつぶしなどでも分かるようにする
 *   ・スマートフォンでも押しやすい大きさにし、横に入りきらないときは折り返す（横スクロールを出さない。SCR-014「4」）
 */
?>
<nav class="review-filter" aria-label="投稿者のカテゴリで絞り込む" data-review-filter>
    <ul class="review-filter__list">
        <?php foreach ($options as $option) : ?>
            <li class="review-filter__item">
                <a
                    class="review-filter__link"
                    href="<?= $this->Url->build(ReviewCategories::filterUrl($request, $option['value'])) ?>"
                    <?= $option['value'] === $selectedValue ? 'aria-current="true"' : '' ?>
                    data-review-category="<?= h($option['value'] ?? 'all') ?>"
                ><?= h($option['label']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
