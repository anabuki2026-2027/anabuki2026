<?php
/*
 * 【このファイルは？】
 * 施設の「写真」。今の代表画像と、新しい写真のファイルを選ぶ欄、保存する前のプレビュー、
 * 掲載する権利の確認、入力エラー、保存のボタンを出す。施設管理画面と、運営管理者の施設登録・編集画面で使う。
 * 設計書 SCR-016 の SHOP-012（施設写真選択・アップロード）と、SCR-017 の FAC-011（施設写真アップロード）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $facilityName 施設名（必須）。今の写真の代替テキストに使う
 * @var string|null $currentSrc 今の代表画像の場所（例：/files/facilities/abc123.webp）。ないときは null
 * @var bool|null $currentIsStock true のとき、今の代表画像は運営が用意した既定の写真（FAC-010）。省略すると false
 * @var string|null $variant 使う画面。shop（施設管理画面。SCR-016）か admin（運営管理者の施設登録・編集画面。SCR-017）。
 *   省略すると shop。admin では、説明の文と権利の確認の文を、運営が施設の写真を載せるときの内容にする（FAC-011）
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う。使うのは権利の確認だけ（ファイルの欄は、ブラウザーの決まりで
 *   前の選択を残せない）
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 見出し「今の写真」「新しい写真を選ぶ」の段（2～6）。省略すると 3
 *   （施設管理画面の h1、項目「写真」の h2 の下）
 */

/*
 * 使い方（施設管理画面の「写真」。SCR-016）：
 *
 *    <?= $this->Form->create($facility, ['type' => 'file']) ?>
 *        <?= $this->element('facility_photo_upload', [
 *            'facilityName' => $facility->name,
 *            'currentSrc' => $facility->image_path,         // 項目名は仮（facility_image.php と同じ）
 *            'currentIsStock' => $facility->image_is_stock, // 同上
 *        ]) ?>
 *    <?= $this->Form->end() ?>
 *
 * 使い方（運営管理者の施設登録・編集画面の写真の欄。SCR-017。templates/Admin/Facilities/edit.php の予定）：
 *
 *    <?= $this->Form->create($facility, ['type' => 'file']) ?>
 *        <?= $this->element('facility_photo_upload', [
 *            'variant' => 'admin',
 *            'facilityName' => $facility->name,
 *            'currentSrc' => $facility->image_path,
 *            'currentIsStock' => $facility->image_is_stock,
 *        ]) ?>
 *    <?= $this->Form->end() ?>
 *    （写真がまだないときの「素材から選ぶ」は、facility_stock_photo_select.php を別のフォームで下に置く）
 *
 * ・写真は施設ごとに保存するので、新規登録の画面（add.php）には置かない。施設を一度保存したあとの編集の画面
 *   （edit.php）で写真を載せる。新規登録の画面には「写真は、施設を保存したあとに登録できます」の案内を出す案。
 * ・初回公開で載せるのは代表画像 1 枚だけ（FAC-011「初回公開範囲」）。複数の写真と並べ替えは、決まってから作る。
 * ・ファイルを送るので、フォームは必ず ['type' => 'file']（enctype="multipart/form-data"）にする。
 * ・保存のボタンはこの部品の中にある（「写真」は、施設情報のフォームとは別の画面なので）。
 * ・今の写真は、保存されている代表画像（サーバーの値）を出す。保存に失敗したときも、D チームは今の代表画像を
 *   そのまま渡す（SHOP-012・FAC-011「エラー時：登録済み画像を維持」）。
 * ・admin のときの権利の確認は、運営が「施設や撮影した人から、掲載の許可を得ている」ことを確かめたしるし
 *   （FAC-011「権利確認：運営が掲載権限を確認できるようにする」）。だれがいつ確かめたかは、D・B チームが
 *   保存のときに記録する（SCR-017 No.12「更新者、更新日時…を記録」）。
 *
 * 【送る値】
 * | 項目       | 名前（仮）    | 条件（SHOP-012）                                             |
 * | 写真       | image_file    | 必須。2MB 以下の PNG・JPEG・WebP                             |
 * | 権利の確認 | image_rights  | 必須。チェックすると 1、しないと 0（FormHelper の隠し項目）    |
 * ・名前は仮。B・F チームの項目名が決まったら、下の $fileField・$rightsField を書きかえる。
 * ・画面の accept と、E チームのプレビューでの確認は、使いやすくするためのもの。ファイルの種類・大きさは
 *   書きかえて送れるので、必ずサーバー（B・D チーム）で確かめる。拡張子や送られた種類（MIME）だけでなく、
 *   中身が本当に画像かも確かめ、壊れた画像は保存しない（SHOP-012「完成条件」、SCR-016 No.12）。
 * ・2MB は 2 × 1024 × 1024 バイト（2,097,152 バイト）として数える。サーバーの確認も同じ数にそろえる。
 *
 * 【まだ決まっていないこと（SCR-016 No.12）】
 * ・画像の保存先、ファイルの検査の方法、削除の方法。決まったら、D チームから今の代表画像の場所を受け取る形だけ合わせる。
 * ・運営が用意した写真から選ぶ（モック 25-shop-photo.png の「素材から選ぶ」）は、運営の施設登録の FAC-010 の範囲。
 *   施設管理者も選べるようにするかは決まっていないので、この部品には入れていない。
 */

$fileField = 'image_file';
$rightsField = 'image_rights';
$maxBytes = 2 * 1024 * 1024;
$acceptTypes = ['image/png', 'image/jpeg', 'image/webp'];

$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('施設の写真の facilityName には、施設名を指定してください。');
}
$currentSrcText = isset($currentSrc) && is_string($currentSrc) ? trim($currentSrc) : '';
$currentIsStockValue = isset($currentIsStock) && $currentIsStock === true;
$isAdmin = isset($variant) && $variant === 'admin';
$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 3;
$headingTag = 'h' . $headingLevelValue;
$hasValues = isset($values) && is_array($values);
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

// エラーの文字を、表示用の HTML にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
// 2 つ以上あるときは改行で区切る（admin_modal.php と同じ）。
$errorsFor = function (string $fieldName) use ($errorSource): array {
    $messages = $errorSource !== null ? ($errorSource[$fieldName] ?? null) : $this->Form->context()->error($fieldName);
    if (is_string($messages)) {
        $messages = [$messages];
    }
    if (!is_array($messages)) {
        return [];
    }

    return array_values(array_filter(
        $messages,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ));
};
$fileErrors = $errorsFor($fileField);
$rightsErrors = $errorsFor($rightsField);

// 権利の確認のチェック。入力エラーで戻ったときは、前の選択を残す。
$rightsSource = $hasValues ? ($values[$rightsField] ?? null) : $this->Form->getSourceValue($rightsField);
$rightsChecked = in_array($rightsSource, [true, 1, '1'], true);

$fileId = 'facility-photo-file';
$fileHintId = $fileId . '-hint';
$fileErrorId = $fileId . '-error';
$rightsId = 'facility-photo-rights';
$rightsNoteId = $rightsId . '-note';
$rightsErrorId = $rightsId . '-error';

// 保存する前のプレビュー（JavaScript が動いて、選んだ画像を読み込めるときに見せる）。SHOP-012「プレビュー」。
$this->start('facilityPhotoPreview');
?>
<figure class="facility-photo__preview" data-image-preview hidden>
    <?php // 画像（<img>）は、写真が選ばれてから E チームの JavaScript が入れる（src のない <img> は置けないため） ?>
    <div class="facility-photo__preview-frame" data-image-preview-frame></div>
    <figcaption class="facility-photo__preview-caption">
        選んだ写真（まだ保存されていません）。<span data-image-preview-name></span>
    </figcaption>
</figure>
<?php
$this->end();

// 代わりの表示（JavaScript がないとき・選んだ画像を読み込めなかったとき）。
$this->start('facilityPhotoFallback');
?>
<p class="facility-photo__fallback-text">
    選んだ写真を、保存する前にここで確認できません。保存したあとに、上の「今の写真」と施設の公開ページで確認してください。
</p>
<?php
$this->end();

$previewContent = $this->fetch('facilityPhotoPreview');
$previewFallback = $this->fetch('facilityPhotoFallback');
$this->reset('facilityPhotoPreview');
$this->reset('facilityPhotoFallback');

/*
 * 【E チームへ：選んだ写真の確認とプレビュー（動き）】
 * 読み込み中・失敗・代わりの表示の切り替えと通知は、templates/element/external_feature.php の決まりのとおり
 * （feature は image、field は facility-photo-file）。そのうえで、次のことをお願いする。
 * - ページを開いたら、FileReader か URL.createObjectURL が使えるかを確かめ、使えれば状態を idle にする。
 *   始めるのは、ファイルの欄（data-image-input）でファイルが選ばれたとき（change）。
 * - 選ばれたファイルを、送る前に確かめる（画面内検証）。結果の名前は次のとおり。
 *   ・種類が data-image-accept にない → invalid-type
 *   ・大きさが data-image-max-bytes より大きい → too-large
 *   ・画像として読み込めない（壊れている） → failed
 *   どれかに当たったら、プレビューを隠し、ファイルの欄を空にする（value = ''。不正な画像を送らないため）。
 * - 問題がなければ、[data-image-preview-frame] の中を、選んだ画像の <img class="facility-photo__preview-image" alt="">
 *   1 つに入れかえ、[data-image-preview-name] にファイル名を textContent で入れて、[data-image-preview] の hidden を
 *   外す（結果は success。通知は出さない）。alt は空にする（すぐ下のキャプションで「選んだ写真」と伝えているため）。
 * - ファイルの選択が取り消されたら（ファイルが 0 個）、プレビューを隠し、エラーの表示を消す。
 * - URL.createObjectURL を使うときは、次の画像を選んだときやページを離れるときに revokeObjectURL で片づける。
 * - 保存のボタンの処理中の表示と二重送信の防止は、すべてのフォームの共通の決まり（toast_region.php）のとおり。
 *   大きな写真は送るのに時間がかかるので、とくに二重送信を防ぐ（SHOP-010「二重送信」と同じ考え方）。
 *
 * 【E チームへ：見た目（モック 25-shop-photo.png）】
 * - .facility-photo（全体）、__lead（説明の文）、__title（見出し）、__current（今の写真。横幅いっぱいの大きな画像）、
 *   __current-note（写真がないとき・既定の写真のときの文）。今の写真の画像は facility_image.php の見た目。
 * - .facility-photo__upload（新しい写真を選ぶ欄）、facility-field（__label、__hint、__input、__error）は
 *   facility_basic_inputs.php と同じ見た目。
 * - .facility-photo__preview（プレビュー。今の写真と同じ形で、まだ保存されていないことが分かる枠や印）、
 *   __preview-frame（画像の枠）、__preview-image、__preview-caption、.facility-photo__fallback-text。
 * - .facility-photo__rights（権利の確認のチェック）、__rights-note（確認する内容の説明）。
 * - .facility-photo__actions、.facility-photo__save（保存のボタン。モック 23-shop-info.png の「保存する」と同じ形）。
 */
?>
<div class="facility-photo">
    <p class="facility-photo__lead">
        <?php if ($isAdmin) : ?>
            ここで保存した写真が、施設の詳細画面・検索結果・施設管理者のダッシュボードの代表画像（1 枚）になります。
            施設から届いた写真を載せるときに使います。
        <?php else : ?>
            ここで保存した写真が、施設の詳細画面・検索結果・ダッシュボードの代表画像（1 枚）になります。
        <?php endif; ?>
    </p>

    <section class="facility-photo__current" aria-labelledby="facility-photo-current-title">
        <<?= $headingTag ?> class="facility-photo__title" id="facility-photo-current-title">今の写真</<?= $headingTag ?>>
        <?= $this->element('facility_image', [
            'name' => $facilityNameText,
            'src' => $currentSrcText !== '' ? $currentSrcText : null,
            'stock' => $currentIsStockValue,
        ]) ?>
        <?php if ($currentSrcText === '') : ?>
            <p class="facility-photo__current-note">
                まだ写真が登録されていません。共通の画像が表示されています。
                <?php if ($isAdmin) : ?>
                    施設の写真が届くまでは、運営が用意した素材を代表画像にすることもできます。
                <?php endif; ?>
            </p>
        <?php elseif ($currentIsStockValue) : ?>
            <p class="facility-photo__current-note">
                運営が用意した写真が表示されています（「写真はイメージです」と表示されます）。
                <?php if ($isAdmin) : ?>
                    施設の写真を保存すると、この写真と入れかわります。
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </section>

    <section class="facility-photo__upload" aria-labelledby="facility-photo-upload-title">
        <<?= $headingTag ?> class="facility-photo__title" id="facility-photo-upload-title">新しい写真を選ぶ</<?= $headingTag ?>>

        <div class="facility-field">
            <label class="facility-field__label" for="<?= h($fileId) ?>">写真のファイル（必須）</label>
            <p class="facility-field__hint" id="<?= h($fileHintId) ?>">
                2MB までの PNG・JPEG・WebP の画像を 1 枚選んでください。保存すると、今の写真と入れかわります。
                保存できなかったときは、今の写真がそのまま使われます。
            </p>
            <?= $this->Form->file($fileField, [
                'id' => $fileId,
                'class' => 'facility-field__input',
                'accept' => implode(',', $acceptTypes),
                'required' => true,
                'aria-describedby' => $fileHintId . ' ' . $fileErrorId,
                'aria-invalid' => $fileErrors !== [] ? 'true' : null,
                'data-image-input' => true,
                'data-image-accept' => implode(',', $acceptTypes),
                'data-image-max-bytes' => $maxBytes,
            ]) ?>
            <?php // 中に空白を入れない（エラーがないときに :empty で見えなくするため） ?>
            <p class="facility-field__error" id="<?= h($fileErrorId) ?>"><?= implode('<br>', array_map('h', $fileErrors)) ?></p>
        </div>

        <?= $this->element('external_feature', [
            'id' => 'facility-photo-preview-area',
            'feature' => 'image',
            'label' => '選んだ写真のプレビュー',
            'content' => $previewContent,
            'fallback' => $previewFallback,
            'field' => $fileId,
            'loadingMessage' => '選んだ写真を読み込んでいます…',
            'messages' => [
                'invalid-type' => 'PNG・JPEG・WebP の画像を選んでください。',
                'too-large' => '写真が 2MB より大きいです。小さくした写真を選んでください。',
                'unsupported' => 'この端末では、保存する前に写真を確認できません。保存したあとに確認してください。',
                'failed' => '選んだ写真を読み込めませんでした。壊れていない画像を選び直してください。',
            ],
        ]) ?>

        <div class="facility-photo__rights">
            <?= $this->Form->checkbox($rightsField, [
                'id' => $rightsId,
                'checked' => $rightsChecked,
                'required' => true,
                'aria-describedby' => $rightsNoteId . ' ' . $rightsErrorId,
                'aria-invalid' => $rightsErrors !== [] ? 'true' : null,
            ]) ?>
            <?php if ($isAdmin) : ?>
                <label class="facility-photo__rights-label" for="<?= h($rightsId) ?>">
                    施設（または撮影した人）から、この写真を掲載する許可を得ていることを確認しました（必須）
                </label>
                <p class="facility-photo__rights-note" id="<?= h($rightsNoteId) ?>">
                    施設から届いた写真か、運営が撮影して施設が掲載を認めた写真を選んでください。
                    インターネットで見つけた写真や、ほかのサイトの写真は使えません。
                    人の顔がはっきり写っているときは、写っている人の同意を得ているかも確かめてください。
                </p>
            <?php else : ?>
                <label class="facility-photo__rights-label" for="<?= h($rightsId) ?>">
                    この写真を掲載する権利があることを確認しました（必須）
                </label>
                <p class="facility-photo__rights-note" id="<?= h($rightsNoteId) ?>">
                    自分で撮影した写真か、撮影した人・権利を持つ人から掲載の許可を得た写真を選んでください。
                    人の顔がはっきり写っているときは、写っている人の同意を得てください。
                </p>
            <?php endif; ?>
            <p class="facility-field__error" id="<?= h($rightsErrorId) ?>"><?= implode('<br>', array_map('h', $rightsErrors)) ?></p>
        </div>

        <div class="facility-photo__actions">
            <?= $this->Form->button('この写真を保存する', [
                'type' => 'submit',
                'class' => 'facility-photo__save',
                'data-processing-label' => '保存中…',
            ]) ?>
        </div>
    </section>
</div>
