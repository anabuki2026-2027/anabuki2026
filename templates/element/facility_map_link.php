<?php
/*
 * 【このファイルは？】
 * 施設の位置を外部の地図サービスで開くリンク。有効な座標があるときだけリンクを出し、新しい画面で開くことと
 * 外部のサービスであることを案内する。座標がないときは、住所だけを出す。設計書 SCR-004 の DTL-008 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|float|null $lat 緯度（例：35.659000）。ないときは null
 * @var string|float|null $lng 経度（例：139.700000）。ないときは null
 * @var string|null $address 公開している住所。座標がないときに代わりに出す
 * @var string|null $access アクセスの短い説明（例：渋谷駅から徒歩8分）。モック 04-detail.png のカードの下の文
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）の主要操作の領域で読み込む。
// 例：$this->element('facility_map_link', [
//         'lat' => $facility->latitude,
//         'lng' => $facility->longitude,
//         'address' => $facility->address,
//         'access' => $facility->access,
//     ])
// 施設のデータの項目名（latitude など）は仮。B・F チームと決まったら、呼び出す側で合わせる。
$address = isset($address) && is_string($address) ? trim($address) : '';
$access = isset($access) && is_string($access) ? trim($access) : '';

// 座標が正しいかを確かめる（DTL-008「完成条件」：座標が不正なときに、誤った地図のリンクを作らない）。
// 範囲は、座標の入力の案（チーム横断_提案事項「座標の入力」）と同じ、緯度 20〜46、経度 122〜154（日本の範囲）。
// 座標が正しいか・公開してよいかは B チームが確かめる（DTL-008 の連携）が、画面でも念のため確かめる。
$latValue = isset($lat) && (is_string($lat) || is_float($lat) || is_int($lat)) && is_numeric($lat)
    ? (float)$lat
    : null;
$lngValue = isset($lng) && (is_string($lng) || is_float($lng) || is_int($lng)) && is_numeric($lng)
    ? (float)$lng
    : null;
$hasPosition = $latValue !== null && $lngValue !== null
    && $latValue >= 20.0 && $latValue <= 46.0
    && $lngValue >= 122.0 && $lngValue <= 154.0;

// 外部の地図サービスの名前と URL。
// 地図の提供元はまだ決まっていない（SCR-004 No.6、SCR-003 No.2。A チームと先方が決める）ので、仮に Google マップにしている。
// Google マップの「Maps URLs」は、キーや料金がいらず、スマートフォンでは地図アプリが開く。
// 提供元が決まったら、この 2 つを書きかえる。
$mapServiceName = 'Google マップ';
$mapUrl = '';
if ($hasPosition) {
    $mapUrl = 'https://www.google.com/maps/search/?' . http_build_query([
        'api' => 1,
        'query' => sprintf('%.6F,%.6F', $latValue, $lngValue),
    ]);
}

/*
 * 【E チームへ：見た目】
 * - .facility-map-link：モック 04-detail.png の「地図アプリで開く」のカード。
 * - .facility-map-link__note：外部のサービスが新しい画面で開くことの案内。利用者が押す前に分かるよう、画面に出したままにする。
 * - .facility-map-link--none：座標がないとき。リンクではないので、押せるように見せない。
 * - アイコン：.facility-map-link__icon。
 */
?>
<?php if ($hasPosition) : ?>
    <a class="facility-map-link" href="<?= h($mapUrl) ?>" target="_blank" rel="noopener noreferrer">
        <span class="facility-map-link__icon" aria-hidden="true"></span>
        <span class="facility-map-link__label">地図で確認</span>
        <?php if ($access !== '') : ?>
            <span class="facility-map-link__access"><?= h($access) ?></span>
        <?php endif; ?>
        <span class="facility-map-link__note"><?= h($mapServiceName) ?>（外部サイト）が新しい画面で開きます</span>
    </a>
<?php elseif ($address !== '') : ?>
    <div class="facility-map-link facility-map-link--none">
        <span class="facility-map-link__icon" aria-hidden="true"></span>
        <span class="facility-map-link__label">住所</span>
        <span class="facility-map-link__address"><?= h($address) ?></span>
    </div>
<?php endif; ?>
