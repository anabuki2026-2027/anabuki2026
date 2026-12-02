<?php
/*
 * 【このファイルは？】
 * 運営が用意した写真（素材）から、施設の代表画像を選ぶ欄。素材を画像つきで並べ、選んでいる素材の大きなプレビューと、
 * 入力エラー、保存のボタンを出す。施設の写真がまだないときだけ選べる。
 * 設計書 SCR-017 の FAC-010（既定写真素材選択）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\StockPhotos;

/**
 * @var \App\View\AppView $this
 * @var bool|null $hasPhoto true のとき、施設の本当の写真がもう登録されている。素材は選べないようにし、案内だけを出す
 *   （FAC-010「施設写真が未登録の場合に、運営が用意した既定画像を代表画像として選択する」）。省略すると false
 * @var string|null $category 施設のカテゴリの値（例：cafe）。合う素材を先頭に出し、「おすすめ」の印を付ける。省略してもよい
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （保存済みの素材、または入力エラーで戻ったときに送られてきた値）を使う
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（D・B チームの確認の結果）を使う
 * @var int|null $headingLevel 見出し「素材から選ぶ」の段（2～6）。省略すると 3
 */

/*
 * 使い方（運営管理者の施設登録・編集画面の写真の欄。SCR-017。templates/Admin/Facilities/edit.php の予定）：
 *
 *    写真の保存は、施設の情報や同伴条件とは別にする（保存のボタンはこの部品の中にある）。
 *    <?= $this->Form->create($facility) ?>
 *        <?= $this->element('facility_stock_photo_select', [
 *            'hasPhoto' => $facility->image_path !== null && !$facility->image_is_stock,   // 項目名は仮
 *            'category' => $facility->category,
 *        ]) ?>
 *    <?= $this->Form->end() ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 * 今の代表画像を見せるときは、facility_image.php（'stock' => true で「写真はイメージです」が付く）を上に置く。
 *
 * 【送る値】
 * | 項目       | 名前（仮）  | 送る値                                                   |
 * | 素材       | stock_photo | 選んだ素材の ID（StockPhotos::PHOTOS のキー。例：cafe）。必須 |
 * ・名前は仮。B・F チームと決まったら、StockPhotos::FIELD を書きかえる。
 * ・画面から送るのは素材の ID だけ。画像のファイルの場所は送らない。D チームは、StockPhotos::isValid() で使える ID かを
 *   確かめてから、StockPhotos::file() でファイルを決める（FAC-010「完成条件：任意のファイルパスを指定できない」）。
 *   選択肢にない ID が送られてきたら（送る値は書きかえられる）、保存せずにエラーを stock_photo に入れる。
 * ・施設の本当の写真がもう登録されているときは、この部品は選択肢を出さない。それでも素材の ID が送られてきたら、
 *   D チームは本当の写真を素材で上書きしない（画面に欄がなくても、送る値は書きかえられるため）。
 *
 * 【まだ決まっていないこと（SCR-017 No.9）】
 * ・素材の画像（E チームが用意する）。用意できるまでは、画像の場所に何も出ない（代替テキストは空にしている）。
 * ・施設管理画面（SCR-016）でも素材を選べるようにするか（facility_photo_upload.php の【まだ決まっていないこと】）。
 */

$field = StockPhotos::FIELD;
$hasPhotoValue = isset($hasPhoto) && $hasPhoto === true;
$categoryValue = isset($category) && is_string($category) ? $category : '';
$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 3;
$headingTag = 'h' . $headingLevelValue;
$hasValues = isset($values) && is_array($values);
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$messages = $errorSource !== null ? ($errorSource[$field] ?? null) : $this->Form->context()->error($field);
if (is_string($messages)) {
    $messages = [$messages];
}
$messages = is_array($messages)
    ? array_values(array_filter($messages, fn(mixed $message): bool => is_string($message) && trim($message) !== ''))
    : [];
$errorHtml = implode('<br>', array_map('h', $messages));

// 選んでいる素材（保存済み、または入力エラーで戻ったときに送られてきたもの）。使えない ID なら、何も選ばない。
$source = $hasValues ? ($values[$field] ?? null) : $this->Form->getSourceValue($field);
$selected = StockPhotos::isValid($source) ? (string)$source : '';

// 素材の並び。施設のカテゴリに合う素材を先頭にする（それ以外は StockPhotos の順のまま）。
$photos = StockPhotos::PHOTOS;
$recommended = array_filter($photos, fn(array $photo): bool => $categoryValue !== '' && $photo['category'] === $categoryValue);
$photos = $recommended + $photos;

// 選択肢（ラジオボタン 1 つに、素材の画像と名前を入れる）。
// 画像の代替テキストは空にする（すぐ横の名前で、何の素材かを伝えているため）。
$options = [];
foreach ($photos as $photoId => $photo) {
    $src = $this->Url->image($photo['file']);
    $text = '<img class="facility-stock__thumb" src="' . h($src) . '" alt="" loading="lazy">'
        . '<span class="facility-stock__name">' . h($photo['label']) . '</span>';
    if (array_key_exists($photoId, $recommended)) {
        $text .= '<span class="facility-stock__badge">おすすめ</span>';
    }
    $options[] = [
        'value' => $photoId,
        'text' => $text,
        'id' => 'facility-stock-' . str_replace('_', '-', $photoId),
        // プレビューを入れかえるときに使う（E チームの JavaScript）
        'data-stock-src' => $src,
        'data-stock-name' => $photo['label'],
    ];
}
$selectedSrc = $selected !== '' ? $this->Url->image(StockPhotos::PHOTOS[$selected]['file']) : '';
$selectedName = $selected !== '' ? StockPhotos::PHOTOS[$selected]['label'] : '';

$leadId = 'facility-stock-lead';
$errorId = 'facility-stock-error';

/*
 * E チームにお願いすること：
 * 【見た目】モック 25-shop-photo.png の「素材から選ぶ」
 *   ・facility-stock（全体）、__title（見出し）、__lead（説明）、__note（写真があるときの案内）
 *   ・facility-stock__options（素材の並び。fieldset。広い画面では横に 5 つ、狭い画面では 2 つずつ折り返す）、
 *     __options-label（legend。見た目では隠してもよいが、読み上げには残す）
 *   ・facility-stock__option（素材 1 つ。<label> の中に <input type="radio">、__thumb（画像）、__name（名前）、
 *     __badge（「おすすめ」））。モックのように画像の左下に名前を重ねる。
 *     ラジオボタンは消さずに見えないようにだけする（display: none にしない。キーボードと読み上げソフトで選べなくなるため）。
 *     選んでいる素材は、色だけでなく太い枠や印でも分かるようにし、フォーカスが分かる枠も出す
 *   ・facility-stock__preview（選んでいる素材の大きなプレビュー。facility_image.php と同じ比率）、
 *     __preview-frame、__preview-image、__preview-caption
 *   ・facility-stock__actions、__save（保存のボタン。facility_photo_upload.php の保存のボタンと同じ形）
 * 【JavaScript】選ぶ素材を変えたら、保存する前にプレビューを入れかえる（FAC-010「保存前確認」）
 *   ・ラジオボタン（name="stock_photo"）の change で、選んだ input の data-stock-src を [data-stock-preview-frame] の中の
 *     <img class="facility-stock__preview-image" alt=""> の src に入れ（なければ作る）、data-stock-name を
 *     [data-stock-preview-name] に textContent で入れて、[data-stock-preview] の hidden を外す
 *   ・JavaScript がないときは、並んでいる素材の画像そのものがプレビューの代わりになる（大きなプレビューは、
 *     保存済みの素材か、入力エラーで戻ったときの素材だけを出す）
 *   ・保存のボタンの処理中の表示と二重送信の防止は、すべてのフォームの共通の決まり（toast_region.php）のとおり
 */
?>
<section class="facility-stock" aria-labelledby="facility-stock-title">
    <<?= $headingTag ?> class="facility-stock__title" id="facility-stock-title">素材から選ぶ</<?= $headingTag ?>>

    <?php if ($hasPhotoValue) : ?>
        <p class="facility-stock__note">
            施設の写真が登録されているので、素材は選べません。素材は、施設の写真が届くまでの代わりの画像です。
        </p>
    <?php else : ?>
        <p class="facility-stock__lead" id="<?= h($leadId) ?>">
            施設の写真が届くまで、運営が用意した写真を代表画像にできます。素材は施設の本当の写真ではないので、
            施設の詳細画面では「写真はイメージです」と表示されます。写真が届いたら、写真のアップロードで入れかえてください。
        </p>

        <fieldset class="facility-stock__options" aria-describedby="<?= h($leadId . ' ' . $errorId) ?>">
            <legend class="facility-stock__options-label">代表画像にする素材（必須）</legend>
            <?= $this->Form->radio($field, $options, [
                'value' => $selected,
                'required' => true,
                'escape' => false,
                'label' => ['class' => 'facility-stock__option'],
                'aria-invalid' => $messages !== [] ? 'true' : null,
            ]) ?>
            <?php // 中に空白を入れない（エラーがないときに :empty で見えなくするため） ?>
            <p class="facility-field__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
        </fieldset>

        <figure class="facility-stock__preview" data-stock-preview<?= $selected === '' ? ' hidden' : '' ?>>
            <div class="facility-stock__preview-frame" data-stock-preview-frame>
                <?php if ($selected !== '') : ?>
                    <img class="facility-stock__preview-image" src="<?= h($selectedSrc) ?>" alt="">
                <?php endif; ?>
            </div>
            <figcaption class="facility-stock__preview-caption">
                選んでいる素材：<span data-stock-preview-name><?= h($selectedName) ?></span>
                （「この素材を保存する」を押すと、代表画像になります）
            </figcaption>
        </figure>

        <div class="facility-stock__actions">
            <?= $this->Form->button('この素材を保存する', [
                'type' => 'submit',
                'class' => 'facility-stock__save',
                'data-processing-label' => '保存中…',
            ]) ?>
        </div>
    <?php endif; ?>
</section>
