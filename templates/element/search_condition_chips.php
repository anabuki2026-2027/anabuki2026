<?php
/*
 * 【このファイルは？】
 * 検索結果の見出しの下に、今の検索条件（キーワードと絞り込み）を 1 つずつ小さな札（チップ）で並べる。
 * 札を押すと、その条件だけを外して検索し直す。設計書 SCR-002 の SRC-017（選択条件チップ）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\BarrierFree;
use App\View\DogConditions;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $filters D チームが確かめた検索条件。省略すると、URL の条件をそのまま使う
 *   （正しくない値も札になってしまうので、本番では渡す）。search_filter_panel.php と同じ値を渡す
 * @var array<string, array<string, string>>|null $options 条件の値と名前の表。D チームが選択肢のマスタから渡す。
 *   例：['prefecture' => ['tokyo' => '東京都'], 'categories' => ['cafe' => 'カフェ']]
 *   sizes・conditions・access は、省略すると src/View/ の DogConditions・BarrierFree の名前を使う。
 *   名前が見つからない値は、条件を外せなくならないように、値をそのまま出す
 * @var string|null $url 検索結果の URL（? と # を付けない）。省略すると /search。確認ページで使う
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002）：検索結果の見出しの下に置く。0 件のときも出す。
 *
 *    <h2 id="search-results" tabindex="-1">お店の一覧</h2>
 *    <?= $this->element('search_condition_chips', ['filters' => $filters ?? null, 'options' => $options ?? null]) ?>
 *
 * ・キーワードも絞り込みもないときは、何も出さない（SRC-017「表示条件」）。
 * ・札は普通のリンク。その条件だけを URL から外す。ほかの条件と並び順（sort）は残し、ページ（page）は外すので、
 *   1 ページ目に戻る（SRC-017「動作内容」）。JavaScript がなくても動く。
 * ・行き先の最後に #search-results を付けているので、続けて外せるように、開き直したあとも見出しの位置に移る。
 * ・キーワードは、スペースで区切った言葉をまとめて 1 つの札にする。
 *   カテゴリの「カフェ」と区別できるように、「キーワード：」を付ける。
 * ・件数（search_filter_panel.php の「5 件選択中」）はキーワードを数えないので、キーワードがあると札のほうが 1 つ多い。
 */

$filters = isset($filters) && is_array($filters) ? $filters : $this->getRequest()->getQueryParams();
$options = isset($options) && is_array($options) ? $options : [];
$resultsUrl = isset($url) && is_string($url) && $url !== '' ? $url : '/search';

// 条件の名前（URL）と、種類の名前。並びが、札の順番になる（モック 02-search-list.png の絞り込みの順）。
// 名前は templates/element/search_view_switch.php と同じ（conditions と favorites は仮。D チームと決まったら書きかえる）。
$valueTypes = [
    'prefecture' => 'エリア',
    'categories' => 'カテゴリ',
    'sizes' => '犬のサイズ',
    'conditions' => '条件・設備',
    'access' => 'バリアフリー',
];
$options += [
    'sizes' => DogConditions::SIZES,
    'conditions' => DogConditions::PLACES + DogConditions::AMENITIES,
    'access' => BarrierFree::ITEMS,
];
// チェックを付けたときだけ 1 になる条件。
$flagLabels = ['openNow' => 'いま営業中', 'favorites' => 'お気に入りのみ'];

// 今の条件を、同じ形（値の並び）にそろえる。空の値・形のおかしい値・重なった値は使わない。
$conditions = [];
$keyword = $filters['q'] ?? null;
if (is_string($keyword) && mb_trim($keyword) !== '') {
    $conditions['q'] = [mb_trim($keyword)];
}
foreach (array_keys($valueTypes) as $key) {
    $values = array_filter(
        (array)($filters[$key] ?? []),
        fn(mixed $value): bool => is_scalar($value) && trim((string)$value) !== '',
    );
    if ($values !== []) {
        $conditions[$key] = array_values(array_unique(array_map(strval(...), $values)));
    }
}
foreach (array_keys($flagLabels) as $key) {
    if (in_array($filters[$key] ?? null, ['1', 1, true], true)) {
        $conditions[$key] = ['1'];
    }
}
if ($conditions === []) {
    return;
}

// 札を外したあとも残す、絞り込みではない条件。
$keptQuery = [];
$sort = $filters['sort'] ?? $this->getRequest()->getQuery('sort');
if (is_string($sort) && $sort !== '') {
    $keptQuery['sort'] = $sort;
}

$chips = [];
foreach ($conditions as $key => $values) {
    foreach ($values as $value) {
        // 今の条件から、この値だけを外した URL を作る。1 つしか選べない条件は、文字のまま付ける。
        $query = [];
        foreach ($conditions as $otherKey => $otherValues) {
            $restValues = $otherKey === $key ? array_values(array_diff($otherValues, [$value])) : $otherValues;
            if ($restValues !== []) {
                $isMultiple = !in_array($otherKey, ['q', 'prefecture', 'openNow', 'favorites'], true);
                $query[$otherKey] = $isMultiple ? $restValues : $restValues[0];
            }
        }
        $queryString = http_build_query($query + $keptQuery);

        $name = $flagLabels[$key] ?? (string)($options[$key][$value] ?? $value);
        $chips[] = [
            'key' => $key,
            'label' => $key === 'q' ? 'キーワード：' . $name : $name,
            // 読み上げでは、種類の名前も付ける（例：カテゴリ：カフェ）。
            'fullLabel' => match (true) {
                $key === 'q' => 'キーワード：' . $name,
                isset($valueTypes[$key]) => $valueTypes[$key] . '：' . $name,
                default => $name,
            },
            'url' => $resultsUrl . ($queryString !== '' ? '?' . $queryString : '') . '#search-results',
        ];
    }
}

/*
 * 【E チームへ：見た目（モック 38-search-filter-access-other.png の SRC-017 の赤枠）】
 * - .search-chips（札の並び。入りきらないときは折り返す）、.search-chips__link（札。指で押しやすい大きさ）、
 *   .search-chips__remove（右側の × の絵。読み上げない）。キーボードで移動したときの枠（:focus-visible）も付ける。
 * - キーワードは 100 文字まで入るので、長いときも画面からはみ出さないように、札の中で折り返す。
 */
?>
<ul class="search-chips" aria-label="選択中の検索条件">
    <?php foreach ($chips as $chip) : ?>
        <li class="search-chips__item">
            <a
                class="search-chips__link"
                href="<?= $this->Url->build($chip['url']) ?>"
                aria-label="<?= h($chip['fullLabel']) ?> を解除"
                data-search-chip="<?= h($chip['key']) ?>"
            >
                <span class="search-chips__label"><?= h($chip['label']) ?></span>
                <span class="search-chips__remove" aria-hidden="true">×</span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
