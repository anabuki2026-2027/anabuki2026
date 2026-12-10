<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 文字サイズ（小・中・大）の種類と、保存した文字サイズを読み取る決まりを 1 か所にまとめたもの。
 * 設計書 COM-001 の COM-006（文字サイズ切り替え）、SCR-001 の TOP-007（文字サイズ変更）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

use Cake\Http\ServerRequest;

/**
 * 文字サイズ。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/layout/default.php が、<html> の data-font-size に今の文字サイズを出す。
 *   templates/element/header.php が、ボタンの名前と、選択中のボタン（aria-pressed="true"）に使う。
 * - テスト（G チーム）：保存した文字サイズが復元されるか、正しくない値のときに標準になるかの確認に使う。
 *
 * 【保存と復元（COM-006「状態保持」）】
 * 選んだ文字サイズは、ブラウザーのクッキー（COOKIE_NAME）に、値（small・medium・large）で保存する。
 * 画面を開いたときは、サーバーでこのクッキーを読んで、<html> と選択中のボタンを最初から合わせて出す。
 * そのため、再表示のときに、標準の大きさで一瞬表示されてから変わる（ちらつく）ことがない。
 * 保存がない、または正しくない値のときは、標準（STANDARD）を使う（COM-006「初期値」）。
 *
 * 【E チームへの目印】
 * - ボタン：data-font-size-option="small|medium|large"（ヘッダーとスマートフォン用メニューに 1 組ずつある）
 * - 今の文字サイズ：<html data-font-size="small|medium|large">
 * - 保存先：クッキー font_size（path は /）
 * 小・中・大の具体的な倍率は、設計書 COM-001 の確認事項 No.6 のとおり、まだ決まっていない。
 */
final class FontSizes
{
    /**
     * 選んだ文字サイズを保存するクッキーの名前。
     */
    public const COOKIE_NAME = 'font_size';

    /**
     * 小。
     */
    public const SMALL = 'small';

    /**
     * 中（標準）。
     */
    public const MEDIUM = 'medium';

    /**
     * 大。
     */
    public const LARGE = 'large';

    /**
     * 保存がないときに使う標準の文字サイズ（COM-006「初期値」）。
     */
    public const STANDARD = self::MEDIUM;

    /**
     * ボタンに出す名前。並びが、画面のボタンの順番になる（COM-006「選択肢」）。
     */
    public const LABELS = [
        self::SMALL => '小',
        self::MEDIUM => '中',
        self::LARGE => '大',
    ];

    /**
     * 正しい文字サイズの値かどうか。
     *
     * @param mixed $value 調べる値（クッキーの値など）
     * @return bool small・medium・large のどれかなら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }

    /**
     * 今の文字サイズを決める。クッキーに正しい値があればそれを、なければ標準を使う。
     *
     * @param \Cake\Http\ServerRequest $request 今のリクエスト（画面のファイルでは $this->getRequest()）
     * @return string small・medium・large のどれか
     */
    public static function current(ServerRequest $request): string
    {
        $saved = $request->getCookie(self::COOKIE_NAME);
        if (is_string($saved) && self::isValid($saved)) {
            return $saved;
        }

        return self::STANDARD;
    }
}
