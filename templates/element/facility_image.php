<?php
/*
 * 【このファイルは？】
 * 施設の代表画像。画像がないときは共通の代替画像を出し、読み込みに失敗したときに差しかえる目印を付ける。
 * 設計書 SCR-004 の DTL-006 にあたる。検索結果のカード（SRC-018）や地図の下の一覧（MAP-012）でも使える。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $name 施設名。代替テキスト（alt）を作るのに使う。必須
 * @var string|null $src 代表画像の場所（例：/files/facilities/abc123.webp）。ないときは null か空の文字
 * @var string|null $alt 写真の内容を表す文（例：「窓ぎわのソファー席とテラス席」）。
 *   省略すると「（施設名）の写真」にする
 * @var bool|null $stock true のとき、運営が用意した既定の写真（FAC-010）。施設の本当の写真ではないので、
 *   「写真はイメージです」を出し、代替テキストは付けない（装飾の画像として扱う）。省略すると false
 * @var string|null $variant 使う場所。detail（施設詳細の大きな画像）か card（カード・一覧の小さな画像）。
 *   省略すると detail。card のときは、画面に入ってから読み込む（loading="lazy"）
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）で、施設ヘッダーの下で読み込む。
// 例：$this->element('facility_image', [
//         'name' => $facility->name,
//         'src' => $facility->image_path,
//         'stock' => $facility->image_is_stock,
//     ])
// 施設のデータの項目名（image_path など）は仮。B・F チームと決まったら、呼び出す側で合わせる。
// 初回の公開は代表画像 1 枚だけ（チーム横断_提案事項「画像の枚数」、SCR-017 No.10）なので、1 枚だけを出す。
$name = isset($name) && is_string($name) ? $name : '';
$src = isset($src) && is_string($src) ? trim($src) : '';
$alt = isset($alt) && is_string($alt) ? trim($alt) : '';
$stock = isset($stock) && $stock === true;
$variant = isset($variant) && $variant === 'card' ? 'card' : 'detail';

// 共通の代替画像（DTL-006「画像なし・失敗」）。画像の用意は E チーム（webroot/img/ は E チームの担当）。
// ファイル名は仮。E チームと決まったら書きかえる。
$fallbackSrc = 'facility-fallback.svg';

// 画像の種類を決める。
// photo：施設の写真。写真の内容を代替テキストにする。
// stock：運営が用意した既定の写真。施設の本当の様子ではないので、装飾の画像として代替テキストを空にする。
// none：画像がない。共通の代替画像は情報を持たないので、装飾の画像として代替テキストを空にする。
if ($src === '') {
    $kind = 'none';
} elseif ($stock) {
    $kind = 'stock';
} else {
    $kind = 'photo';
}

$imageSrc = $kind === 'none' ? $fallbackSrc : $src;
if ($kind === 'photo') {
    $imageAlt = $alt !== '' ? $alt : ($name !== '' ? $name . 'の写真' : '施設の写真');
} else {
    $imageAlt = '';
}

/*
 * 【E チームへ：読み込みに失敗したとき】
 * テンプレートの中に JavaScript は書かないので、失敗したときの差しかえは E チームの JavaScript にお願いする。
 * - img[data-facility-image] の error（読み込み失敗）で、src を data-fallback-src の値にかえる。
 * - そのとき alt を空にし、.facility-image の data-image-kind を none にかえる（「写真はイメージです」を隠すため）。
 * - 代替画像そのものが失敗したときは、くり返さない（data-image-kind が none なら何もしない）。
 * JavaScript が動かないときは、ブラウザーが代替テキストを出す。枠の大きさは CSS で決めておけば崩れない。
 *
 * 【E チームへ：見た目】
 * - 枠：.facility-image（.facility-image--detail と .facility-image--card で大きさを分ける）。
 *   画像の縦横の比率と切り抜き（object-fit など）は E チームが決める（DTL-006 の連携）。
 *   画像がない・失敗したときも同じ比率にして、レイアウトが崩れないようにする（DTL-006「完成条件」）。
 * - 「写真はイメージです」：.facility-image__note。モック 04-detail.png では画像の右上に重ねている。
 */
?>
<div class="facility-image facility-image--<?= h($variant) ?>" data-image-kind="<?= h($kind) ?>">
    <img
        class="facility-image__img"
        src="<?= $this->Url->image($imageSrc) ?>"
        alt="<?= h($imageAlt) ?>"
        data-facility-image
        data-fallback-src="<?= $this->Url->image($fallbackSrc) ?>"
        <?= $variant === 'card' ? 'loading="lazy"' : '' ?>
        decoding="async"
    >
    <?php if ($kind === 'stock') : ?>
        <?php // 画像を装飾として扱うので、この文も読み上げない（画像がないのに「写真は」と読まれるのを防ぐ）。 ?>
        <p class="facility-image__note" aria-hidden="true">写真はイメージです</p>
    <?php endif; ?>
</div>
