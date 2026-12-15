<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 専門家の資格申請の状態（確認待ち・承認済み・差し戻し）の値・名前・順番を 1 か所にまとめたもの。
 * 設計書 SCR-018 の ADM-008（資格申請確認への導線）の「現在状態」で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 専門家の資格申請の状態。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/admin_credential_todo.php の「状態」に使う。
 *   会員管理（SCR-019）の資格申請一覧（USR-002）でも使える。
 * - Model・Controller（B・D チーム）：正しい状態の値かを確かめるときに isValid() を使える。
 *
 * 状態は、チーム横断 提案事項「専門家の資格」の案（申請は確認待ちから始め、運営管理者が承認・差し戻しする。
 * 差し戻し後は修正して再申請できる。有効期限は持たない）。再申請した申請は、もう一度確認待ちになる。
 * 失効・取消（SCR-019 USR-002）は、有効期限を持たない案なので入れていない。
 * 値（pending など）は仮。B・F チームと決まったら、下の定数を書きかえる。
 */
final class CredentialStatuses
{
    /**
     * 確認待ち。運営管理者の確認（承認・差し戻し）を待っている。
     */
    public const PENDING = 'pending';

    /**
     * 承認済み。
     */
    public const APPROVED = 'approved';

    /**
     * 差し戻し。申請者が修正して再申請できる。
     */
    public const REJECTED = 'rejected';

    /**
     * 状態の名前。並びが、表示や選択肢の順番になる（SCR-019 USR-004「確認待ち、承認済み、差し戻し」の順）。
     */
    public const LABELS = [
        self::PENDING => '確認待ち',
        self::APPROVED => '承認済み',
        self::REJECTED => '差し戻し',
    ];

    /**
     * 正しい状態の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
