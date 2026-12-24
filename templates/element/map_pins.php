<?php
/*
 * 【このファイルは？】
 * 地図検索の施設ピンのひな形（番号・位置・読み上げの名前）と、0 件のとき・施設が多すぎるときの案内。
 * ピンを地図の上に置くのは E チームの JavaScript。設計書 SCR-003 の MAP-006（施設ピン表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MapPins;

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed> $facilities 施設（中心から近い順）。項目は src/View/MapPins.php の表。
 *   検索条件に合う公開中の施設だけを渡してもらう（B チームが取り出す）
 * @var int|null $totalCount 条件に合う施設の総件数（100 件で切る前の数）。省略すると、100 件を超えたかを渡された数で決める
 */

// 使い方：地図検索画面（templates/Pages/map.php）で、地図（map_canvas.php）の下に置く。
// 例：$this->element('map_pins', ['facilities' => $facilities, 'totalCount' => $totalCount])
// 施設を読み込めなかったときは、この部品を置かない（0 件と誤解させないため）。
$facilityList = is_array($facilities) ? $facilities : iterator_to_array($facilities, false);
$pins = MapPins::numbered($facilityList);
$total = isset($totalCount) && is_int($totalCount) ? $totalCount : count($facilityList);

/*
 * 【E チームへ：ピン（動き）】
 * <template data-map-pins> の中の [data-map-pin] を 1 つずつ複製し、data-map-lat・data-map-lng の位置に置く。
 * - 位置を変えるだけで、中の HTML は作り直さない。button なので、Tab で移動し、Enter とスペースで選べる。
 *   地図の部品が自分でもピンを読み上げる・フォーカスできるようにする場合は、二重にならないようにする。
 * - 選択中のピンは aria-pressed を true にする（ほかは false）。選んだあとの動き（概要、一覧との連動）は map_pin_summary.php に書いてある。
 * - 近くて重なるピンは、<template data-map-cluster-template> の button を複製した集合表示にまとめる。
 *   data-map-cluster-count に件数を入れ、aria-label は data-label の {count} を件数に置きかえて付ける。
 *   押したら拡大して、中のピンを見分けられるようにする。まとめる方法は、地図の提供元が決まってからそろえる。
 * - 施設の写真はピンに使わない（MAP-006「エラー時」）。
 *
 * 【E チームへ：見た目】
 * - .map-pin（通常・[aria-pressed="true"]・フォーカス）と .map-cluster。モック 03-search-map.png の番号付きのピン。
 *   選択中は色だけでなく、大きさや枠などでも分かるようにする。指で押しやすい大きさにする。
 * - .map-pins__message：0 件・件数が多いときの案内。
 */
?>
<div class="map-pins">
    <?php if ($pins === []) : ?>
        <p class="map-pins__message">
            地図に表示できるお店はありません。検索条件を変えるか、検索範囲を広げてお探しください。
        </p>
    <?php else : ?>
        <?php if ($total > MapPins::MAX) : ?>
            <p class="map-pins__message">
                施設が多いため、近い順に <?= h((string)MapPins::MAX) ?> 件を表示しています。範囲を狭めると、より正確に探せます。
            </p>
        <?php endif; ?>
        <template data-map-pins>
            <?php foreach ($pins as $number => $pin) : ?>
                <?php
                $distance = MapPins::distanceLabel($pin['distance'] ?? null);
                $detailUrl = MapPins::detailUrl($pin['code'], $this->getRequest()->getQueryParams());
                ?>
                <button
                    type="button"
                    class="map-pin"
                    aria-label="<?= h($number . '番 ' . $pin['name']
                        . ($distance !== '' ? '、中心から直線で' . $distance : '')) ?>"
                    aria-pressed="false"
                    data-map-pin="<?= h((string)$number) ?>"
                    data-map-facility="<?= h($pin['code']) ?>"
                    data-map-name="<?= h($pin['name']) ?>"
                    data-map-distance="<?= h($distance) ?>"
                    data-map-detail-url="<?= $detailUrl !== '' ? $this->Url->build($detailUrl) : '' ?>"
                    data-map-lat="<?= h((string)$pin['lat']) ?>"
                    data-map-lng="<?= h((string)$pin['lng']) ?>"
                ><span class="map-pin__number" aria-hidden="true"><?= h((string)$number) ?></span></button>
            <?php endforeach; ?>
        </template>
        <template data-map-cluster-template>
            <button
                type="button"
                class="map-cluster"
                data-label="近くにお店が{count}件あります。拡大して表示する"
            ><span class="map-cluster__count" aria-hidden="true" data-map-cluster-count></span></button>
        </template>
    <?php endif; ?>
</div>
