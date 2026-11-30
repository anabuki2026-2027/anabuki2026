<?php
/*
 * 【このファイルは？】
 * 施設詳細の口コミ・評価の領域の外わく。見出しに #reviews の目印を付け、URL の末尾が #reviews のときに、
 * 口コミ・評価の見出しへ移動してフォーカスできるようにする。設計書 SCR-004 の DTL-020 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $content 領域の中身の HTML（評価種別のタブ review_tabs.php、口コミの一覧、投稿の案内など）。
 *   そのまま表示するので、値は呼び出す側で h() で囲んでおく
 * @var int|null $headingLevel 見出しの段（2〜6）。省略すると 2（施設名の h1 の下の区切り）
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）の、画面下部の口コミ・評価の領域で読み込む。
// 例：中身をビューブロック facilityReviews にまとめてから渡す。
//    $this->start('facilityReviews') と $this->end() の間に、review_tabs.php などを書く。
//    そのあと、$this->element('facility_reviews', ['content' => $this->fetch('facilityReviews')]) を表示する。
// 口コミが 0 件でも、この領域は出す（DTL-020「口コミ0件でも口コミ領域を表示する」）。
// 0 件のときの案内と投稿の導線は、中身（DTL-017）の側で出す。
$content = isset($content) && is_string($content) ? $content : '';
$headingLevel = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;

/*
 * 【#reviews で移動するしくみ】
 * 見出しに id="reviews" を付けているので、URL の末尾が #reviews（例：/facilities/K7M2QX#reviews、
 * ?tab=general#reviews）のときは、JavaScript がなくても、ブラウザーがこの見出しの位置まで移動する（DTL-020「動作内容」）。
 * タブの指定（?tab=）は、評価種別のタブ（review_tabs.php）が URL を読んで選ぶ（DTL-020「タブ指定」）。
 * 見出しには tabindex="-1" を付けて、フォーカスを受け取れるようにしている（Tab キーでは止まらない）。
 * #reviews がないときや、ほかの目印のときは、ふつうに施設詳細の上部から表示する（DTL-020「対象不在」）。
 *
 * 【E チームへ：JavaScript】
 * - ページの読み込みが終わったら（load。画像や地図で高さが変わったあと）、location.hash が #reviews のときだけ、
 *   [data-reviews-heading] へもう一度移動し、focus() する（DTL-020「フォーカス」「実行時期」）。
 *   決まった秒数を待つ方法（setTimeout で 1 秒待つなど）は使わない（DTL-020「固定待機時間へ依存しない」）。
 * - 見出しが見つからないときは何もしない（ほかの部分の JavaScript を止めない）。
 *
 * 【E チームへ：見た目】
 * - .facility-reviews：モック 04-detail.png の「みんなの評価」の区切り。
 * - 見出しへ移動したとき、固定のヘッダーに隠れないようにする（scroll-margin-top など）。
 * - 見出しにフォーカスしたとき、枠を出すかどうか（:focus-visible）を決める。
 */
?>
<section class="facility-reviews" aria-labelledby="reviews">
    <h<?= $headingLevel ?> class="facility-reviews__heading" id="reviews" tabindex="-1" data-reviews-heading>
        みんなの評価
    </h<?= $headingLevel ?>>
    <?= $content ?>
</section>
