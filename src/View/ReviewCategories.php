<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 一般口コミの投稿者カテゴリ（飼育者・非飼育者・犬アレルギー）の絞り込みに使う、URL の名前・選択肢・リンク先の作り方を
 * 1 か所にまとめたもの。設計書 SCR-014 の RLS-008（一般口コミカテゴリ絞り込み）、SCR-004 の DTL-016 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

use Cake\Http\ServerRequest;

/**
 * 一般口コミの投稿者カテゴリの絞り込み。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/review_category_filter.php（絞り込みの選択肢）。
 *   0 件のときの「すべてに戻す」（RLS-009）も、filterUrl($request, null) でリンク先を作る。
 * - Controller（D チーム）：URL の category の値を確かめるときに isValid() を使える。
 *
 * URL の名前（category）と値（owner など）は、チーム横断 提案事項の案（D チームと合意前）。
 * カテゴリの正式な値と名前は、会員区分のマスタ（B・F チーム）で決まる。決まったら LABELS だけを書きかえるか、
 * 部品に categories で渡す。
 */
final class ReviewCategories
{
    /**
     * カテゴリを指定する URL の名前（例：/facilities/1001?tab=general&category=owner#reviews）。
     */
    public const QUERY_KEY = 'category';

    /**
     * カテゴリの選択肢（URL の値 => 表示する名前）。並びが、画面の順番になる（「すべて」は部品が先頭に付ける）。
     * 名前と順番は、設計書 REG-006・DTL-016 と、モック 12-detail-general.png のとおり。値は仮。
     * 専門家が書いた一般口コミを「専門家」の区分にするかは未定（RLS-006、チーム横断 提案事項。A・D と合意前）。
     * 決まったら、ここに足す。
     */
    public const LABELS = [
        'owner' => '飼育者',
        'non_owner' => '非飼育者',
        'allergy' => '犬アレルギー',
    ];

    /**
     * 正しいカテゴリの値かどうか。
     *
     * @param mixed $value 調べる値（URL の category の値など）
     * @param array<string, string> $labels 選択肢（省略すると LABELS）
     * @return bool 選択肢にある値なら true
     */
    public static function isValid(mixed $value, array $labels = self::LABELS): bool
    {
        return is_string($value) && array_key_exists($value, $labels);
    }

    /**
     * カテゴリで絞り込んだ一般口コミのリンク先（アプリの中のパス。例：/facilities/1001?tab=general&category=owner#reviews）。
     *
     * - 今の URL の条件を残し、category だけをかえる。null なら category を外す（「すべて」）。
     * - 一般口コミのタブを開くよう、tab を general にする（RLS-008 は一般口コミの中の絞り込みのため）。
     * - ページ（page）は、件数が変わるので外す（1 ページ目に戻す）。
     * - #reviews で口コミ領域へ移動する。
     *
     * @param \Cake\Http\ServerRequest $request 今のリクエスト（画面では $this->getRequest()）
     * @param string|null $category 選ぶカテゴリの値。null なら「すべて」
     * @return string リンク先。画面では $this->Url->build() に渡す
     */
    public static function filterUrl(ServerRequest $request, ?string $category): string
    {
        $query = $request->getQueryParams();
        unset($query[self::QUERY_KEY], $query['page']);
        $query[ReviewTabs::QUERY_KEY] = ReviewTabs::GENERAL;
        if ($category !== null) {
            $query[self::QUERY_KEY] = $category;
        }

        return $request->getPath() . '?' . http_build_query($query) . '#reviews';
    }
}
