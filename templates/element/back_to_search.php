<?php
/*
 * 【このファイルは？】
 * 施設詳細（SCR-004）の上部の「検索結果に戻る」リンク。直前の検索条件・並び順・ページ・リストか地図かを付けて、
 * 検索画面へ戻す。戻す条件がないときは、検索画面の初期状態へ戻す。設計書 SCR-004 の DTL-001 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MapUrl;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $searchQuery 戻す検索条件。省略したときは、今の URL の back[...] から取り出す
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）の上部で読み込む。
// 例：$this->element('back_to_search')
//
// 検索条件の受け取り方：
// 検索結果・地図の施設カードから詳細へ移るとき、リンクに検索の条件を back[...] として付けておく（仮の名前）。
// 例：/facilities/FAC-001?back[q]=カフェ&back[sort]=recommended&back[page]=2
// 詳細の URL は、口コミの表示に tab・reviews・page を使う予定なので、検索の条件はそのまま並べずに back[...] にまとめる。
// （検索の page と口コミの page がぶつからないようにするため）
// D チームが Controller で検証した条件を渡すときは、$this->element('back_to_search', ['searchQuery' => $backQuery])
// のように searchQuery に渡す。そのときは URL の back[...] は使わない。
$searchQuery = isset($searchQuery) && is_array($searchQuery)
    ? $searchQuery
    : $this->getRequest()->getQuery('back');
if (!is_array($searchQuery)) {
    $searchQuery = [];
}

// 戻り先は、検索画面（SCR-002 の /search）か、地図（SCR-003。src/View/MapUrl.php の場所）に決めておく。
// view が map のときだけ、地図へ戻す。
// 戻り先の URL そのものを受け取らず、場所を決めておくので、外部のサイトへ飛ばされることはない。
// ただし最終的なルートは未定なので仮。D チーム（config/routes.php は A チーム）と決まったら書きかえる。
$searchUrl = '/search';

// 戻すことができる条件の名前（設計書 SRC-022、MAP-014）。この名前の条件だけを付けて戻す。
// 検索の条件：q（キーワード）・view（表示）・prefecture・categories・sizes・conditions・access・openNow・favorites。
// リストだけで使う条件：sort（並び順）・page（ページ）。地図だけで使う条件：range（検索範囲）・lat・lng・zoom。
// 名前は templates/element/search_view_switch.php と同じにしている（conditions と favorites などは仮）。
// D チームと決まったら、search_view_switch.php と一緒に書きかえる。
// 値が正しいか（許可された値か）は、戻った先の検索画面で D チームが確かめる（SRC-022「不正値」）。
$restorableKeys = [
    'q',
    'view',
    'prefecture',
    'categories',
    'sizes',
    'conditions',
    'access',
    'openNow',
    'favorites',
    'sort',
    'page',
    'range',
    'lat',
    'lng',
    'zoom',
];

// 決めた名前の条件だけを取り出す。値は文字か数（複数選べる条件は、文字か数の並び）だけを使う。
// 空の条件と、形のおかしい値（入れ子の配列など）は付けない。
$backQuery = [];
foreach ($restorableKeys as $conditionKey) {
    $conditionValue = $searchQuery[$conditionKey] ?? null;
    if (is_string($conditionValue) || is_int($conditionValue) || is_float($conditionValue)) {
        $conditionValue = (string)$conditionValue;
        if ($conditionValue !== '') {
            $backQuery[$conditionKey] = $conditionValue;
        }
        continue;
    }
    if (is_array($conditionValue)) {
        $values = [];
        foreach ($conditionValue as $value) {
            if ((is_string($value) || is_int($value) || is_float($value)) && (string)$value !== '') {
                $values[] = (string)$value;
            }
        }
        if ($values !== []) {
            $backQuery[$conditionKey] = $values;
        }
    }
}

// 戻す条件がないとき（詳細へ直接来たときなど）は、条件を付けずに検索画面の初期状態へ戻す（DTL-001「直接アクセス時」）。
$queryString = http_build_query($backQuery);
$isMap = ($backQuery['view'] ?? '') === 'map';
$backUrl = $isMap ? MapUrl::build($backQuery) : $searchUrl . ($queryString !== '' ? '?' . $queryString : '');

// JavaScript がなくても使えるよう、普通のリンクにしている。
// 矢印のアイコンと見た目は、E チームが CSS で付ける（目印は .back-to-search と .back-to-search__icon）。
// 文言はモック 04-detail.png と設計書 DTL-001 の操作方法のとおり「検索結果に戻る」。
?>
<a class="back-to-search" href="<?= $this->Url->build($backUrl) ?>">
    <span class="back-to-search__icon" aria-hidden="true"></span>
    <span class="back-to-search__label">検索結果に戻る</span>
</a>
