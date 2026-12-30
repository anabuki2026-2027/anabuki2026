<?php
/*
 * 【このファイルは？】
 * 検索結果が 0 件のときの表示。条件に合うお店がないことと、条件の変え方の案内、「条件をリセット」のリンクを出す。
 * 設計書 SCR-002 の SRC-021（検索結果0件表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $filters D チームが確かめた検索条件。省略すると、URL の条件をそのまま使う。
 *   search_condition_chips.php と同じ値を渡す
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002）：検索できて、総件数が 0 件のときだけ、施設カードの一覧の代わりに置く。
 *
 *    <?php if ($totalCount === 0) : ?>
 *        <?= $this->element('search_empty', ['filters' => $filters ?? null]) ?>
 *    <?php else : ?>
 *        <?= $this->element('facility_card_list', ['facilities' => $facilities]) ?>
 *    <?php endif; ?>
 *
 * ・検索に失敗したときは、この部品を使わない。「見つかりませんでした」と出すと、お店がないと誤解させるため
 *   （SRC-021「エラー区別」）。失敗したことと、やり直しの案内を別に出す。
 * ・見出し「お店の一覧 0件」（SRC-015）と選択条件チップ（SRC-017）は、0 件のときもそのまま出す。
 *   チップで条件を 1 つずつ外すこともできる。
 *
 * 【表示の分け方】
 * | 状態                       | 文                                                               | 操作           |
 * | 条件がある                 | 条件に合うお店が見つかりませんでした（モックの文）               | 条件をリセット |
 * | 条件がない（施設が 0 件）  | 表示できるお店がまだありません                                   | なし           |
 * 条件がないときにリセットを出すと、押しても同じ画面に戻るだけになるので出さない。
 */

// 条件があるかどうかは、選択条件チップが出るかどうかで決める（数え方の決まりを 2 か所に書かないため）。
$hasConditions = trim($this->element('search_condition_chips', ['filters' => $filters ?? null])) !== '';

// 初期の検索結果の URL。search_reset_link.php と同じ（ルートが変わったら一緒に書きかえる）。
$resetUrl = '/search';

/*
 * 【E チームへ：見た目（モック 38-search-filter-access-other.png の SRC-021 の赤枠）】
 * - .search-empty（点線の枠。中央にそろえる）。施設カードの一覧とも、失敗の表示とも見分けられるようにする。
 * - .search-empty__icon（虫めがねの絵。読み上げない）、.search-empty__title、.search-empty__hint、
 *   .search-empty__reset（「条件をリセット」。主操作のボタンの見た目）
 */
?>
<div class="search-empty">
    <span class="search-empty__icon" aria-hidden="true"></span>
    <?php if ($hasConditions) : ?>
        <h3 class="search-empty__title">条件に合うお店が見つかりませんでした</h3>
        <p class="search-empty__hint">キーワードや条件を減らすか、別のエリアで探してみてください。</p>
        <a class="search-empty__reset" href="<?= $this->Url->build($resetUrl) ?>">条件をリセット</a>
    <?php else : ?>
        <h3 class="search-empty__title">表示できるお店がまだありません</h3>
        <p class="search-empty__hint">お店が登録されると、ここに表示されます。</p>
    <?php endif; ?>
</div>
