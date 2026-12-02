<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * エラー画面に出す見出し・説明と復帰操作を、エラーの番号（400・403・404・405・500・503）ごとにまとめたもの。
 * 設計書 SYS-002〜004・SYS-007・SYS-008、C チーム決定事項 15 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * エラー画面の見出し・説明と復帰操作。
 *
 * 使う場所：
 * - 画面：templates/Error/error400.php と error500.php が、エラーの番号から文言を選んで表示する。
 *   復帰操作は templates/element/error_actions.php が、actionsFor() の結果を表示する。
 * - テスト（G チーム）：期待する文言として、この定数や forCode()・actionsFor() を使う。
 *
 * 例外の文（$message）や URL には内部の情報が入ることがあるので、本番の画面には出さず、
 * ここの文言だけを出す（SYS-002「要求情報」、SYS-006「本番環境の情報非公開」）。
 *
 * 【復帰操作（SYS-008、C チーム決定事項 15）】
 * | 番号 | 出す操作（左から順）                     |
 * | 400  | 前の画面へ戻る、トップページへ           |
 * | 403  | ログイン、トップページへ                 |
 * | 404  | 施設を探す、トップページへ               |
 * | 405  | 前の画面へ戻る、トップページへ           |
 * | 500  | 再読み込み（閲覧のときだけ）、トップページへ |
 * | 503  | 再読み込み（閲覧のときだけ）、トップページへ |
 *
 * - トップページへは、すべての番号で出す必須の導線（SYS-003・SYS-008）。
 * - 再読み込みは、登録・更新の処理では出さない。同じ処理がもう一度送られ、二重に登録されるおそれがあるため
 *   （SYS-008「再試行」）。更新の処理で 500 が出たときは、代わりに UPDATE_NOTE を出す。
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
     * 見出しの上に、エラーの番号と一緒に出す文字（例：「Error 404」）。
     * 番号を見て状態を見分けられるようにする（SYS-002「表示区分」）。
     */
    public const CODE_LABEL = 'Error';

    /**
     * 受付番号の見出し（SYS-004「エラー番号」）。
     */
    public const RECEIPT_LABEL = '受付番号';

    /**
     * 受付番号の説明（SYS-004「エラー番号」。問い合わせとログの照合に使う）。
     */
    public const RECEIPT_GUIDE = 'お問い合わせの際は、この番号をお伝えください。';

    /**
     * 復帰操作：トップページへ（必須。すべての番号で出す）。
     */
    public const ACTION_TOP = 'top';

    /**
     * 復帰操作：前の画面へ戻る（JavaScript が動くときだけ出す）。
     */
    public const ACTION_BACK = 'back';

    /**
     * 復帰操作：ログイン。
     */
    public const ACTION_LOGIN = 'login';

    /**
     * 復帰操作：施設を探す。
     */
    public const ACTION_SEARCH = 'search';

    /**
     * 復帰操作：再読み込み（JavaScript が動くときと、閲覧の処理のときだけ出す）。
     */
    public const ACTION_RELOAD = 'reload';

    /**
     * 復帰操作の文字。
     *
     * @var array<string, string>
     */
    public const ACTION_LABELS = [
        self::ACTION_TOP => 'トップページへ',
        self::ACTION_BACK => '前の画面へ戻る',
        self::ACTION_LOGIN => 'ログイン',
        self::ACTION_SEARCH => '施設を探す',
        self::ACTION_RELOAD => '再読み込み',
    ];

    /**
     * エラーの番号ごとの補助の操作（トップページへに追加して出すもの。C チーム決定事項 15 の表）。
     *
     * @var array<int, list<string>>
     */
    public const SUPPORT_ACTIONS = [
        400 => [self::ACTION_BACK],
        403 => [self::ACTION_LOGIN],
        404 => [self::ACTION_SEARCH],
        405 => [self::ACTION_BACK],
        500 => [self::ACTION_RELOAD],
        503 => [self::ACTION_RELOAD],
    ];

    /**
     * 登録・更新の処理で 500 が出たときの注意（C チーム決定事項 15、SYS-004「再試行」）。
     */
    public const UPDATE_NOTE = '同じ操作をくり返す前に、登録や更新が完了しているか確認してください。';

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
        return self::MESSAGES[self::normalize($code)];
    }

    /**
     * エラーの番号に合う復帰操作を、出す順に返す。最後は必ずトップページへ。
     *
     * 表にない番号は、forCode() と同じく 400 か 500 の操作にする。
     *
     * @param int $code エラーの番号（HTTP ステータスコード）
     * @param bool $isUpdate 登録・更新の処理で起きたエラーなら true（閲覧なら false）
     * @return list<string> ACTION_ で始まる定数の値
     */
    public static function actionsFor(int $code, bool $isUpdate): array
    {
        $actions = [];
        foreach (self::SUPPORT_ACTIONS[self::normalize($code)] as $action) {
            // 再読み込みは閲覧のときだけ（SYS-008「再試行」）。
            if ($action === self::ACTION_RELOAD && $isUpdate) {
                continue;
            }
            $actions[] = $action;
        }
        $actions[] = self::ACTION_TOP;

        return $actions;
    }

    /**
     * 登録・更新の処理で 500 番台（503 以外）が出たときは UPDATE_NOTE を、それ以外は null を返す。
     *
     * 503（一時的な停止）は、処理を受け付ける前に止まっているので出さない（決定事項 15 は 500 だけ）。
     *
     * @param int $code エラーの番号（HTTP ステータスコード）
     * @param bool $isUpdate 登録・更新の処理で起きたエラーなら true（閲覧なら false）
     * @return string|null
     */
    public static function updateNoteFor(int $code, bool $isUpdate): ?string
    {
        if ($isUpdate && self::normalize($code) === self::FALLBACK_SERVER) {
            return self::UPDATE_NOTE;
        }

        return null;
    }

    /**
     * エラーの番号を、表にある番号にそろえる。
     *
     * @param int $code エラーの番号（HTTP ステータスコード）
     * @return int MESSAGES と SUPPORT_ACTIONS にある番号
     */
    private static function normalize(int $code): int
    {
        if (isset(self::MESSAGES[$code])) {
            return $code;
        }
        if ($code >= 400 && $code < 500) {
            return self::FALLBACK_CLIENT;
        }

        return self::FALLBACK_SERVER;
    }
}
