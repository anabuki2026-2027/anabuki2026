<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設の公開状態（下書き・公開・休業・非公開）の値・名前・順番と、利用者からの見え方の説明を 1 か所にまとめたもの。
 * 設計書 SCR-017 の FAC-002（施設基本情報入力）の「公開状態」で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 施設の公開状態。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_basic_inputs.php の「公開状態」の選択肢と説明に使う。
 * - Model（B チーム）：入力チェックで、正しい公開状態の値かを確かめるときに isValid() を使える
 *   （FAC-002 の B の担当：公開状態を検証する）。
 *
 * 状態は、チーム横断 提案事項「施設の状態」の案（下書き、公開、休業、非公開、削除の 5 つ。確認待ちは作らない）。
 * 削除は、この選択肢に入れない。削除済みの施設は編集のフォームを出さない（FAC-001「対象不正」）ので、
 * 選んで保存する状態ではなく、別の操作で行う（削除の方法は未決定）。
 * 値（draft など）は仮で、shop_public_page_link.php・shop_qr_code.php が受け取る値と同じにしている。
 * B・F チームと決まったら、下の定数を書きかえる。
 */
final class FacilityStatuses
{
    /**
     * 下書き。新しい施設は、まずこの状態で登録する（FAC-002「初期値：新規登録時は未公開状態」）。
     */
    public const DRAFT = 'draft';

    /**
     * 公開。
     */
    public const PUBLIC = 'public';

    /**
     * 休業。
     */
    public const CLOSED = 'closed';

    /**
     * 非公開。
     */
    public const PRIVATE = 'private';

    /**
     * 状態の名前。並びが、選択肢の順番になる（FAC-002「下書き、公開、休業、非公開」の順）。
     */
    public const LABELS = [
        self::DRAFT => '下書き',
        self::PUBLIC => '公開',
        self::CLOSED => '休業',
        self::PRIVATE => '非公開',
    ];

    /**
     * 利用者からの見え方（チーム横断 提案事項「施設の状態」の表の案）。選ぶときの説明に使う。
     */
    public const DESCRIPTIONS = [
        self::DRAFT => '利用者には表示されません。入力の途中の施設に使います。',
        self::PUBLIC => '検索・地図・施設詳細に表示されます。',
        self::CLOSED => '検索・地図に休業中の印を付けて表示されます。営業時間と同伴条件は表示されず、新しい口コミも受け付けません。',
        self::PRIVATE => '利用者には表示されません。公開をやめた施設に使います。',
    ];

    /**
     * 正しい公開状態の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
