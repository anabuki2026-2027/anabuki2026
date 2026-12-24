<?php
/*
 * 【このファイルは？】
 * 地図検索の「現在地を使う」。使う目的を案内し、押したときだけ端末の位置情報を使って、近くのお店を探し直す。
 * 設計書 SCR-003 の MAP-008（端末の現在地取得）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $resultsId 探し直した結果に入れかえる場所（async_region.php）の id
 */

// 使い方：地図検索画面（templates/Pages/map.php）で、地図（map_canvas.php）の上に 1 つだけ置く。
// 例：$this->element('map_current_location', ['resultsId' => 'map-results'])

// 現在地の誤差（m）がこれより大きいとき、精度不足の注意を出す。基準は未決定（SCR-003 No.8）なので仮。
$accuracyLimit = 1000;

/*
 * 【座標を残さないための決まり】（MAP-008「保存」、C チーム決定事項 11）
 * 座標を URL に付けると、ブラウザーの履歴とサーバーのアクセスログに残る。そのため、座標だけは POST の本文で送る。
 * 検索条件と検索範囲は、今までどおり URL に付ける（残ってよい）。前の地図の中心（lat・lng・zoom）は外す。
 *
 * 【D チームへのお願い（合意前）】
 * - 地図検索の URL で POST も受け付け、URL の検索条件と、本文の lat・lng を中心にして施設を探す。
 *   座標は、範囲を確かめたうえで検索だけに使い、DB・セッション・ログに残さない。
 * - 応答は async_region.php の形（JSON）。data.html は map_pins.php で作る（一覧ができたら一覧も入れる）。
 */
$searchQuery = array_diff_key(
    $this->getRequest()->getQueryParams(),
    array_flip(['lat', 'lng', 'zoom']),
);
$formUrl = '/map' . ($searchQuery !== [] ? '?' . http_build_query($searchQuery) : '');

/*
 * 【E チームへ：動き】
 * ボタンの処理中・二重押しの防止・結果の通知は、external_feature.php の決まりのとおり（feature は location）。
 * 位置情報は、ボタンを押したときだけ、1 回だけ取る（getCurrentPosition。10 秒で時間切れにする。続けて追いかけない）。
 * - 取れたら：[data-map-location-form] の lat・lng に値を入れ、画面内通信で送る。普通の送信はしない。
 *   結果が届いたら、地図の中心を現在地に変えて現在地の印を出し、[data-map-location-status] の hidden を外す。
 *   送り終わったら（成否にかかわらず）、lat・lng を空に戻す。
 * - このフォームは POST だが、読むだけの処理（data-async-read）。失敗したら async_region.php の「読む通信の失敗」と
 *   同じ出し方にする。「もう一度読み込む」では、位置情報を取るところからやり直す。
 * - 誤差（coords.accuracy）が data-location-accuracy-limit（m）より大きいときは、結果を出したうえで、success の
 *   代わりに inaccurate の文言を出す。
 * - 取れなかったら：地図の中心と結果は、今のまま変えない（MAP-008「許可拒否・非対応」）。
 * - 使っている間は、URL の lat・lng・zoom を消し、地図を動かしても付けない。座標を localStorage などにも残さない。
 * - 位置情報は、https か localhost でしか使えない。使えないときは unsupported にする。
 *
 * 【E チームへ：見た目】
 * - .map-location__button・.map-location__icon：モック 03-search-map.png の地図の右上の「現在地を使う」。
 * - .map-location__note：使う目的の案内。押す前に読めるよう、ボタンの近くに出したままにする。
 * - .map-location__status：現在地を使っていることの表示。
 */
$this->start('mapLocationContent');
?>
<p class="map-location__note" id="map-location-note">
    現在地周辺の施設を探すために使います。保存はしません。
</p>
<button
    type="button"
    class="map-location__button"
    aria-describedby="map-location-note"
    data-external-start
    data-location-accuracy-limit="<?= h((string)$accuracyLimit) ?>"
>
    <span class="map-location__icon" aria-hidden="true"></span>
    現在地を使う
</button>
<p class="map-location__status" data-map-location-status hidden>現在地を中心に表示しています。</p>
<?= $this->Form->create(null, [
    'type' => 'post',
    'url' => $formUrl,
    'hidden' => true,
    'data-async-form' => true,
    'data-async-read' => true,
    'data-async-target' => $resultsId,
    'data-map-location-form' => true,
]) ?>
    <input type="hidden" name="lat" value="" autocomplete="off">
    <input type="hidden" name="lng" value="" autocomplete="off">
<?= $this->Form->end() ?>
<?php
$this->end();
$locationContent = $this->fetch('mapLocationContent');
$this->reset('mapLocationContent');

// 代わりの方法。現在地が使えても使えなくても、出したままにする。
$locationFallback = '<p class="map-location__alternative">'
    . '現在地を使わないときは、上の「リスト」に切り替えて、地域などの条件で探せます。</p>';
?>
<?= $this->element('external_feature', [
    'id' => 'map-location',
    'feature' => 'location',
    'label' => '現在地から探す',
    'content' => $locationContent,
    'fallback' => $locationFallback,
    'keepFallback' => true,
    'loadingMessage' => '現在地を確認しています…',
    'messages' => [
        'success' => '現在地の周辺を表示しています。',
        'denied' => '位置情報の利用が許可されていません。ブラウザーの設定で許可するか、地域などの条件で探してください。',
        'unsupported' => 'この端末やブラウザーでは現在地を使えません。地域などの条件で探してください。',
        'timeout' => '時間内に現在地を確認できませんでした。もう一度お試しいただくか、地域などの条件で探してください。',
        'inaccurate' => '現在地がおおまかにしか分からないため、実際の場所とずれていることがあります。'
            . 'お店が見つからないときは、検索範囲を広げてください。',
        'failed' => '現在地を確認できませんでした。もう一度お試しいただくか、地域などの条件で探してください。',
    ],
]) ?>
