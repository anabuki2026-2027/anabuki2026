<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 運営が用意した既定の写真（素材）の一覧。素材の ID・名前・画像のファイル・合うカテゴリを 1 か所にまとめたもの。
 * 設計書 SCR-017 の FAC-010（既定写真素材選択）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 運営が用意した既定の写真（素材）。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_stock_photo_select.php の選択肢に使う。
 * - Controller（D チーム）：送られてきた素材の ID が使えるものかを isValid() で確かめ、file() で画像のファイルを決める
 *   （FAC-010 の D の担当：選択された素材が利用可能であることを確認する）。
 *   画面から送るのは素材の ID だけで、ファイルの場所は送らない（FAC-010「完成条件：任意のファイルパスを指定できない」）。
 *
 * 画像は E チームが webroot/img/stock/ に用意する（FAC-010 の E の担当：カテゴリ別の代替画像素材を準備する）。
 * 素材の並びと名前は、モック 25-shop-photo.png の「素材から選ぶ」（カフェ、レストラン、宿泊施設、公園、犬と人）に合わせた。
 * 合うカテゴリ（category）は、施設のカテゴリの値（facility_basic_inputs.php の categories）と同じ値にする案。
 * ID・ファイル名・カテゴリの値は仮。E チームの素材と、B・F チームのカテゴリが決まったら、下の定数だけを書きかえる。
 */
final class StockPhotos
{
    /**
     * 選んだ素材の ID を送る入力欄の名前（仮）。
     */
    public const FIELD = 'stock_photo';

    /**
     * 運営が使うことを許可した素材。並びが、画面の順番になる。
     * file は webroot/img/ から見た場所（$this->Url->image() に渡す形）。category は合う施設のカテゴリ（どれにも合うものは null）。
     */
    public const PHOTOS = [
        'cafe' => ['label' => 'カフェ', 'file' => 'stock/cafe.webp', 'category' => 'cafe'],
        'restaurant' => ['label' => 'レストラン', 'file' => 'stock/restaurant.webp', 'category' => 'restaurant'],
        'hotel' => ['label' => '宿泊施設', 'file' => 'stock/hotel.webp', 'category' => 'hotel'],
        'park' => ['label' => '公園', 'file' => 'stock/park.webp', 'category' => 'park'],
        'dog_and_person' => ['label' => '犬と人', 'file' => 'stock/dog-and-person.webp', 'category' => null],
    ];

    /**
     * 使える素材の ID かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool PHOTOS にある ID なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::PHOTOS);
    }

    /**
     * 素材の画像のファイル（webroot/img/ から見た場所）。使えない ID のときは null。
     *
     * @param mixed $id 素材の ID
     * @return string|null 画像のファイル
     */
    public static function file(mixed $id): ?string
    {
        if (!is_string($id) || !array_key_exists($id, self::PHOTOS)) {
            return null;
        }

        return self::PHOTOS[$id]['file'];
    }
}
