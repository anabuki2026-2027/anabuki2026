<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * エラー画面に出す見出しと説明を、エラーの番号（400・403・404・405・500・503）ごとにまとめたもの。
 * 設計書 SYS-002〜004・SYS-007、C チーム決定事項 15 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * エラー画面の見出しと説明。
 *
 * 使う場所：
 * - 画面：templates/Error/error400.php と error500.php が、エラーの番号から文言を選んで表示する。
 * - テスト（G チーム）：期待する文言として、この定数や forCode() を使う。
 *
 * 例外の文（$message）や URL には内部の情報が入ることがあるので、本番の画面には出さず、
 * ここの文言だけを出す（SYS-002「要求情報」、SYS-006「本番環境の情報非公開」）。
 * 番号ごとの補助の操作（前の画面へ戻る・ログインなど）は、SYS-008（エラーからの復帰）で足す。
 */
final class ErrorMessages
{
    /**
     * 400 番台で、下の表にない番号（401・429 など）のときに使う番号。
     */
    public const FALLBACK_CLIENT = 400;

    /**
     * 500 番台で、下の表にない番号（502 など）のときに使う番号。
     */
    public const FALLBACK_SERVER = 500;

    /**
     * エラーの番号ごとの見出しと説明（C チーム決定事項 15 の表）。
     *
     * @var array<int, array{heading: string, description: string}>
     */
    public const MESSAGES = [
        400 => [
            'heading' => 'リクエストを処理できませんでした',
            'description' => '入力内容やページの状態に問題があった可能性があります。',
        ],
        403 => [
            'heading' => 'このページを表示する権限がありません',
            'description' => 'ログインし直すと表示できる場合があります。',
        ],
        404 => [
            'heading' => 'ページが見つかりません',
            'description' => 'URL が変更されたか、ページが削除された可能性があります。',
        ],
        405 => [
            'heading' => 'この操作は行えません',
            'description' => '画面の操作からやり直してください。',
        ],
        500 => [
            'heading' => '処理を完了できませんでした',
            'description' => '時間をおいて、もう一度お試しください。',
        ],
        503 => [
            'heading' => 'ただいまご利用いただけません',
            'description' => '時間をおいて、もう一度お試しください。',
        ],
    ];

    /**
     * 受付番号の見出し（SYS-004「エラー番号」）。
     */
    public const RECEIPT_LABEL = '受付番号';

    /**
     * 受付番号の説明（SYS-004「エラー番号」。問い合わせとログの照合に使う）。
     */
    public const RECEIPT_GUIDE = 'お問い合わせの際は、この番号をお伝えください。';

    /**
     * エラーの番号に合う見出しと説明を返す。
     *
     * 表にない番号は、400 番台なら 400、それ以外（500 番台など）なら 500 の文言にする。
     * 例：401・429 は 400 の文言、502 は 500 の文言。
     *
     * @param int $code エラーの番号（HTTP ステータスコード）
     * @return array{heading: string, description: string}
     */
    public static function forCode(int $code): array
    {
        if (isset(self::MESSAGES[$code])) {
            return self::MESSAGES[$code];
        }
        if ($code >= 400 && $code < 500) {
            return self::MESSAGES[self::FALLBACK_CLIENT];
        }

        return self::MESSAGES[self::FALLBACK_SERVER];
    }
}
