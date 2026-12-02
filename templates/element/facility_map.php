<?php
/*
 * 【このファイルは？】
 * 施設詳細の「周辺の地図」。有効な座標があるときだけ、施設の位置の地図を入れる箱を出す。
 * 地図が読み込めないとき（JavaScript がないときも）は、住所と外部の地図へのリンクを代わりに出す。
 * 設計書 SCR-004 の DTL-014 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $name 施設名。地図のピンの名前と、地図の場所の名前に使う
 * @var string|float|null $lat 緯度（例：35.659000）。ないときは null
 * @var string|float|null $lng 経度（例：139.700000）。ないときは null
 * @var string|null $address 公開している住所。地図が出ないときに出す
 * @var int|null $headingLevel 見出し「周辺の地図」の段（2〜6）。省略すると 2（施設名の h1 の下の区切り）
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）の、施設の所在地の近くで読み込む。
// 例：$this->element('facility_map', [
//         'name' => $facility->name,
//         'lat' => $facility->latitude,
//         'lng' => $facility->longitude,
//         'address' => $facility->address,
//     ])
// 施設のデータの項目名（latitude など）は仮。B・F チームと決まったら、呼び出す側で合わせる。
// 座標がないとき・不正なときは、見出しも含めて何も出さない（DTL-014「表示条件」：有効な公開座標があること）。
// そのときも、住所は主要操作（facility_map_link.php）と基本情報で確認できる。
$name = isset($name) && is_string($name) ? trim($name) : '';
$address = isset($address) && is_string($address) ? trim($address) : '';
$headingLevel = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;

// 座標が正しいかを確かめる。範囲は facility_map_link.php と同じ（緯度 20〜46、経度 122〜154。日本の範囲）。
// 範囲を変えるときは、facility_map_link.php も一緒に変える。
$latValue = isset($lat) && (is_string($lat) || is_float($lat) || is_int($lat)) && is_numeric($lat)
    ? (float)$lat
    : null;
$lngValue = isset($lng) && (is_string($lng) || is_float($lng) || is_int($lng)) && is_numeric($lng)
    ? (float)$lng
    : null;
$hasPosition = $latValue !== null && $lngValue !== null
    && $latValue >= 20.0 && $latValue <= 46.0
    && $lngValue >= 122.0 && $lngValue <= 154.0;
if (!$hasPosition) {
    return;
}

// 最初の拡大率。施設のまわりの道が分かる大きさにする。
// 地図の提供元はまだ決まっていない（SCR-004 No.6）ので仮。SCR-003 と同じ地図の方針にそろえる（DTL-014「動作内容」）。
$initialZoom = 16;

// 地図を入れる箱（JavaScript が動いて地図が使えるときに見せる）。
$this->start('facilityMapContent');
?>
<div
    class="facility-map__canvas"
    data-map-lat="<?= h(sprintf('%.6F', $latValue)) ?>"
    data-map-lng="<?= h(sprintf('%.6F', $lngValue)) ?>"
    data-map-zoom="<?= h((string)$initialZoom) ?>"
    data-map-pin-label="<?= h($name) ?>"
></div>
<?php
$this->end();

// 代わりの表示（JavaScript がないとき・地図を読み込めないとき）。住所と外部の地図へのリンク（DTL-014「エラー時」）。
$this->start('facilityMapFallback');
?>
<?php if ($address !== '') : ?>
    <p class="facility-map__address">
        <span class="facility-map__address-label">住所</span>
        <span class="facility-map__address-value"><?= h($address) ?></span>
    </p>
<?php endif; ?>
<?= $this->element('facility_map_link', ['lat' => $latValue, 'lng' => $lngValue]) ?>
<?php
$this->end();

$mapContent = $this->fetch('facilityMapContent');
$mapFallback = $this->fetch('facilityMapFallback');
$this->reset('facilityMapContent');
$this->reset('facilityMapFallback');

/*
 * 【E チームへ：地図の表示】
 * 読み込み中・失敗・代わりの表示の切り替えは、templates/element/external_feature.php の決まりのとおり（feature は map）。
 * そのうえで、次のことをお願いする。
 * - .facility-map__canvas の data-map-lat・data-map-lng を中心に、data-map-zoom の拡大率で地図を描き、
 *   同じ位置に施設のピンを 1 つ立てる。ピンの名前（読み上げ・ツールチップ）は data-map-pin-label。
 * - 地図の移動、拡大・縮小、キーボードでの操作は、採用する地図の機能の範囲で使えるようにする（MAP-002 と同じ）。
 * - 地図の提供元が求めるロゴや帰属の表示（例：© OpenStreetMap）を必ず出す（DTL-014「著作権」）。
 * - 地図が出たら、代わりの表示（住所と外部の地図へのリンク）は隠す（keepFallback は付けていない）。
 *
 * 【E チームへ：見た目】
 * - .facility-map：区切り全体。モック 04-detail.png の「周辺の地図」。
 * - .facility-map__canvas：地図の箱の大きさ。地図が出る前と出たあとで、高さが変わらないようにする。
 * - .facility-map__address：代わりの表示の住所。
 */
?>
<section class="facility-map" aria-labelledby="facility-map-heading">
    <h<?= $headingLevel ?> class="facility-map__heading" id="facility-map-heading">
        <span class="facility-map__icon" aria-hidden="true"></span>
        周辺の地図
    </h<?= $headingLevel ?>>
    <?= $this->element('external_feature', [
        'id' => 'facility-map-area',
        'feature' => 'map',
        'label' => ($name !== '' ? $name . 'の' : '') . '位置の地図',
        'content' => $mapContent,
        'fallback' => $mapFallback,
        'loadingMessage' => '地図を読み込んでいます…',
        'messages' => [
            'failed' => '地図を読み込めませんでした。住所と外部の地図で場所を確認できます。',
        ],
    ]) ?>
</section>
