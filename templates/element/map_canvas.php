<?php
/*
 * 【このファイルは？】
 * 地図検索の地図を入れる箱。読み込み中の表示と、地図が出ないときの案内（もう一度読み込む・リストに切り替える）も出す。
 * 設計書 SCR-003 の MAP-002（地図表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityLocation;
use App\View\MapUrl;

/**
 * @var \App\View\AppView $this
 * @var array{lat: mixed, lng: mixed}|null $center 検索の中心（D チームが決める。MAP-003）。
 *   ないとき・座標が正しくないときは、日本全体を表示する
 * @var int|null $range 検索範囲（km。D チームが確かめた値。MAP-004）。中心があるときだけ使う
 * @var int|null $zoom 地図の拡大率（URL に残っていた値。MAP-014）。中心があるときだけ使う
 */

// 使い方：地図検索画面（templates/Pages/map.php）で、表示切り替えの下に 1 つだけ置く。
// 例：$this->element('map_canvas', ['center' => ['lat' => 35.659, 'lng' => 139.7], 'range' => 10])
// 施設詳細の「周辺の地図」は、施設 1 件だけを出す別の部品（facility_map.php）を使う。
$lat = isset($center) && is_array($center) ? FacilityLocation::toNumber($center['lat'] ?? null) : null;
$lng = isset($center) && is_array($center) ? FacilityLocation::toNumber($center['lng'] ?? null) : null;

// 地図に渡す値。座標が正しくないときは中心を渡さない（MAP-003「座標不正」）。
$mapData = [];
if (FacilityLocation::isValidPosition($lat, $lng)) {
    $mapData['lat'] = sprintf('%.6F', $lat);
    $mapData['lng'] = sprintf('%.6F', $lng);
    if (isset($range) && is_int($range) && $range > 0) {
        $mapData['range'] = (string)$range;
    }
    if (isset($zoom) && is_int($zoom) && $zoom >= MapUrl::ZOOM_MIN && $zoom <= MapUrl::ZOOM_MAX) {
        $mapData['zoom'] = (string)$zoom;
    }
}
// 中心がないときに表示する範囲（南・西・北・東）。
// サービスの対象地域がまだ決まっていない（SCR-003 No.4）ので、仮に日本全体にしている。
$mapData['bounds'] = implode(',', [
    FacilityLocation::LAT_MIN,
    FacilityLocation::LNG_MIN,
    FacilityLocation::LAT_MAX,
    FacilityLocation::LNG_MAX,
]);

$this->start('mapCanvasContent');
?>
<div
    class="map-canvas"
    data-map-search
    <?php foreach ($mapData as $key => $value) : ?>
        data-map-<?= h($key) ?>="<?= h($value) ?>"
    <?php endforeach; ?>
></div>
<?php
$this->end();

// 地図が出ないときの案内（MAP-002「エラー時」）。JavaScript がないとき・読み込み中・失敗したときに見える。
// もう一度読み込むのは、今の条件のままページを読み直すリンク。リストへは、上の表示切り替え（search_view_switch.php）で移る。
$reloadUrl = MapUrl::build($this->getRequest()->getQueryParams());

$this->start('mapCanvasFallback');
?>
<p class="map-fallback__message">
    地図が表示されないときは、もう一度読み込むか、上の「リスト」に切り替えてください。同じ検索条件のままお店を探せます。
</p>
<p class="map-fallback__action">
    <a
        class="map-fallback__link"
        href="<?= $this->Url->build($reloadUrl) ?>"
        data-map-link-keys="lat,lng,zoom"
    >もう一度読み込む</a>
</p>
<?php
$this->end();

$mapContent = $this->fetch('mapCanvasContent');
$mapFallback = $this->fetch('mapCanvasFallback');
$this->reset('mapCanvasContent');
$this->reset('mapCanvasFallback');

/*
 * 【E チームへ：地図の表示（動き）】
 * 読み込み中・失敗・案内の切り替えは、templates/element/external_feature.php の決まりのとおり（feature は map）。
 * 施設詳細の地図（.facility-map__canvas）とは、data-map-search があることで見分ける。
 * - data-map-lat・data-map-lng があれば、そこを中心にする。data-map-range（km）もあれば、その半径の円を描き、
 *   円が入る大きさで表示する。data-map-zoom もあれば、円の大きさに合わせず、その拡大率で表示する（前の状態に戻すため）。
 *   地図を動かしたときの URL の決まりは map_url_state.php に書いてある。中心がなければ、data-map-bounds（南,西,北,東）の範囲を表示し、円は描かない。
 * - 道路と地名が分かる実際の地図を出す。地図の移動、拡大・縮小、キーボードでの操作を使えるようにする。
 * - 地図の提供元が求めるロゴや帰属の表示を必ず出す（MAP-002「著作権表示」）。
 *   提供元は未決定（SCR-003 No.2。A チームと先方が決める）。施設詳細の地図と同じものを使う。
 *
 * 【E チームへ：見た目】
 * - .map-canvas：地図の箱（モック 03-search-map.png）。高さを決めておき、地図が出る前とあとで変わらないようにする。
 * - .map-fallback__message・.map-fallback__link：地図が出ないときの案内。
 */
?>
<?= $this->element('external_feature', [
    'id' => 'search-map',
    'feature' => 'map',
    'label' => 'お店の地図',
    'content' => $mapContent,
    'fallback' => $mapFallback,
    'loadingMessage' => '地図を読み込んでいます…',
    'messages' => [
        'failed' => '地図を読み込めませんでした。もう一度読み込むか、リストに切り替えてお探しください。',
    ],
]) ?>
