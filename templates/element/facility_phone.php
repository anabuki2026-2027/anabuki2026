<?php
/*
 * 【このファイルは？】
 * 施設への電話問い合わせ。有効な電話番号のときだけ発信のリンク（tel:）を出し、未登録・不正な番号のときは
 * 「問い合わせ先未登録」と出す。PC でも番号を確認・コピーできるようにする。設計書 SCR-004 の DTL-007 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $phone 施設の電話番号（例：03-0000-1001）。未登録のときは null か空の文字
 * @var string|null $variant 使う場所。action（主要操作の「電話で問い合わせ」）か info（基本情報の電話番号の値）。
 *   省略すると action
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）で、2 か所に読み込む（DTL-007「配置場所」）。
// 主要操作：$this->element('facility_phone', ['phone' => $facility->phone])
// 基本情報：$this->element('facility_phone', ['phone' => $facility->phone, 'variant' => 'info'])
//           （「電話番号」という項目名は、基本情報（DTL-010）の側で書く）
// 施設のデータの項目名（phone）は仮。B・F チームと決まったら、呼び出す側で合わせる。
$phone = isset($phone) && is_string($phone) ? trim($phone) : '';
$variant = isset($variant) && $variant === 'info' ? 'info' : 'action';

// 発信できる番号かを確かめる（DTL-007「完成条件」：未登録・不正な番号から発信しない）。
// 番号の形と公開してよいかは B チームが確かめる（DTL-007 の連携）が、画面でも念のため確かめる。
// 区切りの記号（ハイフン、空白、かっこ）を除いて、次のどちらかの形なら有効とする。
// ・0 で始まる 10 けたか 11 けた（固定電話、携帯電話、0120 など）
// ・+81 で始まり、そのあとが 9 けたか 10 けた（国際の書き方）
$dialNumber = preg_replace('/[\s\-()]/u', '', $phone) ?? '';
$isValid = preg_match('/\A(?:0\d{9,10}|\+81\d{9,10})\z/', $dialNumber) === 1;

// 未登録・不正なときの文言（DTL-007「未登録・不正」）。
$noPhoneText = '問い合わせ先未登録';

/*
 * 【E チームへ：番号のコピー（PC 表示）】
 * テンプレートの中に JavaScript は書かないので、コピーのボタンは E チームの JavaScript にお願いする。
 * - [data-phone-copy] のボタンは、JavaScript がないと動かないので hidden にしてある。
 *   クリップボードが使えるとき（navigator.clipboard があるとき）だけ、hidden を外す。
 * - 押したら data-phone-copy の値（表示している番号）をクリップボードに入れ、成功したら data-copy-success の文言、
 *   失敗したら data-copy-failed の文言を、共通の通知（templates/element/toast_region.php）で出す。
 * JavaScript が動かないときも、番号は文字で出しているので、選んでコピーできる（DTL-007「PC 表示」）。
 *
 * 【E チームへ：見た目】
 * - 主要操作：.facility-phone--action（モック 04-detail.png の「電話で問い合わせ」のカード）。
 *   未登録のときは .facility-phone--none も付く。リンクではないので、押せるように見せない。
 * - 基本情報：.facility-phone--info。「タップするとそのまま発信できます」（.facility-phone__hint）は、
 *   PC では電話をかけられないことが多いので、画面幅で隠すかどうかを E チームが決める。
 * - アイコン：.facility-phone__icon。
 */
?>
<?php if ($variant === 'action') : ?>
    <?php if ($isValid) : ?>
        <a class="facility-phone facility-phone--action" href="tel:<?= h($dialNumber) ?>">
            <span class="facility-phone__icon" aria-hidden="true"></span>
            <span class="facility-phone__label">電話で問い合わせ</span>
            <span class="facility-phone__number"><?= h($phone) ?></span>
        </a>
    <?php else : ?>
        <div class="facility-phone facility-phone--action facility-phone--none">
            <span class="facility-phone__icon" aria-hidden="true"></span>
            <span class="facility-phone__label">電話で問い合わせ</span>
            <span class="facility-phone__number"><?= h($noPhoneText) ?></span>
        </div>
    <?php endif; ?>
<?php else : ?>
    <?php if ($isValid) : ?>
        <span class="facility-phone facility-phone--info">
            <a class="facility-phone__number" href="tel:<?= h($dialNumber) ?>"><?= h($phone) ?></a>
            <button
                type="button"
                class="facility-phone__copy"
                data-phone-copy="<?= h($phone) ?>"
                data-copy-success="電話番号をコピーしました。"
                data-copy-failed="コピーできませんでした。番号を選んでコピーしてください。"
                hidden
            >番号をコピー</button>
            <span class="facility-phone__hint">タップするとそのまま発信できます</span>
        </span>
    <?php else : ?>
        <span class="facility-phone facility-phone--info facility-phone--none"><?= h($noPhoneText) ?></span>
    <?php endif; ?>
<?php endif; ?>
