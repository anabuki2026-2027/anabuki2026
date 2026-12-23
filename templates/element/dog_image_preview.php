<?php
/*
 * 【このファイルは？】
 * 愛犬プロフィール管理画面の、愛犬の写真の表示。登録している写真（ないときは共通の画像）と、
 * 選んだ写真を保存する前に確かめるプレビュー、プレビューできなかったときの案内を出す。
 * 設計書 SCR-011 の DOG-008（愛犬画像プレビュー）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $dogName 登録している愛犬の名前。写真の代替テキストに使う。
 *   未登録のとき・名前が分からないときは null（省略してよい）。そのときは「愛犬」として文を作る
 * @var string|null $imageSrc 登録している写真の場所（例：/files/dogs/abc123.webp）。写真がないときは null か空の文字。
 *   入力エラーで戻ったときも、D チームは保存されている写真（サーバーの値）を渡す（DOG-008「エラー時」）
 * @var string|null $field 写真のファイルを選ぶ欄（DOG-007）の id。省略すると dog-image-file。
 *   プレビューと、プレビューできなかったときの文を、この欄に結びつける
 */

/*
 * 使い方（愛犬プロフィール管理の画面のファイル。SCR-011。templates/Member/dog.php の予定。
 * 「愛犬の写真」の欄の、ファイルを選ぶ欄の近くに置く）：
 *
 *    <?= $this->Form->create($dog, ['type' => 'file']) ?>
 *        （名前・犬種・体格・性格の欄。DOG-003～DOG-006）
 *        <?= $this->element('dog_image_preview', [
 *            'dogName' => $dog->isNew() ? null : $dog->getOriginal('name'),
 *            'imageSrc' => $dog->image_path,   // 項目名は仮。B・F チームと決まったら合わせる
 *        ]) ?>
 *        （写真のファイルを選ぶ欄。DOG-007。id は dog-image-file）
 *        （「プロフィールを保存」。DOG-009）
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所と、$dog・image_path の名前は仮（D・B チームと合意前）。
 * ・dogName には、保存されている名前を渡す。入力エラーで戻ったときに、送られてきた（まだ保存していない）名前を
 *   代替テキストに使わないため。
 *
 * 【写真を選ぶ欄（DOG-007）にお願いすること】
 * E チームの JavaScript が、選んだファイルを送る前に確かめられるように、ファイルの欄に次の目印を付ける
 * （facility_photo_upload.php の写真の欄と同じ）。
 *   ・id="dog-image-file"（この部品の field と同じ値）
 *   ・data-image-input、data-image-accept="image/png,image/jpeg,image/webp"、data-image-max-bytes="2097152"（2MB）
 *   ・aria-describedby に「dog-image-file-error」を入れ、エラーの場所 <p id="dog-image-file-error"> を置く
 * 画面での確認は使いやすくするためのもので、種類・大きさ・壊れていないかは、必ずサーバー（D チーム）で確かめる
 * （DOG-007「サーバー検証」）。
 *
 * 【表示（DOG-008）】
 * | 状態                     | 「今の写真」                         | 代替テキスト                        |
 * | 写真を登録している       | 登録している写真                     | （名前）の写真                      |
 * | 写真を登録していない     | 共通の画像と「まだ写真が…」の文     | なし（装飾の画像として扱う）        |
 * | 写真を選んだ（保存前）   | そのまま（選んだ写真は下のプレビュー） | プレビューは（名前）の新しい写真    |
 * | 選んだ写真を読み込めない | そのまま                             | プレビューは出さない                |
 * ・選んだ写真は「今の写真」と入れかえず、別の枠（プレビュー）に「まだ保存されていません」と書いて出す
 *   （DOG-008「未保存表示」）。読み込めなかったときも、「今の写真」は変わらない（DOG-008「エラー時」）。
 * ・JavaScript が動かないときは、プレビューの代わりに、保存したあとに確かめる案内を出す。
 *
 * 【まだ決まっていないこと（SCR-011 No.6・No.9）】
 * ・画像の保存先と公開の URL の形。決まったら、D チームから写真の場所を受け取る形だけ合わせる。
 * ・共通の画像のファイル（dog-fallback.svg は仮の名前）。webroot/img/ は E チームの担当。
 */

$dogNameText = isset($dogName) && is_string($dogName) ? trim($dogName) : '';
$imageSrcText = isset($imageSrc) && is_string($imageSrc) ? trim($imageSrc) : '';
$fieldId = isset($field) && is_string($field) && $field !== '' ? $field : 'dog-image-file';
$hasImage = $imageSrcText !== '';

// 共通の画像（未登録のとき・読み込みに失敗したとき）。ファイル名は仮。E チームと決まったら書きかえる。
$fallbackSrc = 'dog-fallback.svg';

// 代替テキスト。名前が分からないときは「愛犬」にする。共通の画像は情報を持たないので、装飾の画像として空にする。
$subject = $dogNameText !== '' ? $dogNameText : '愛犬';
$currentAlt = $hasImage ? $subject . 'の写真' : '';
$previewAlt = $subject . 'の新しい写真';

// 保存する前のプレビュー（JavaScript が動いて、選んだ画像を読み込めるときに見せる）。
$this->start('dogImagePreview');
?>
<figure class="dog-image__preview" data-image-preview hidden>
    <?php // 画像（<img>）は、写真が選ばれてから E チームの JavaScript が入れる（src のない <img> は置けないため） ?>
    <div class="dog-image__preview-frame" data-image-preview-frame data-image-preview-alt="<?= h($previewAlt) ?>"></div>
    <figcaption class="dog-image__preview-caption">
        <span class="dog-image__preview-badge">まだ保存されていません</span>
        選んだ写真です。「プロフィールを保存」を押すと、今の写真と入れかわります。
        <span data-image-preview-name></span>
    </figcaption>
</figure>
<?php
$this->end();

// 代わりの表示（JavaScript がないとき・選んだ画像を読み込めなかったとき）。
$this->start('dogImageFallback');
?>
<p class="dog-image__fallback-text">
    選んだ写真を、保存する前にここで確認できません。保存したあとに、この画面の「今の写真」で確認してください。
</p>
<?php
$this->end();

$previewContent = $this->fetch('dogImagePreview');
$previewFallback = $this->fetch('dogImageFallback');
$this->reset('dogImagePreview');
$this->reset('dogImageFallback');

/*
 * 【E チームへ：選んだ写真のプレビュー（動き）】
 * 読み込み中・失敗・代わりの表示の切り替えと通知は、templates/element/external_feature.php の決まりのとおり
 * （feature は image、field は dog-image-file）。施設の写真（facility_photo_upload.php）と同じ処理を使えるように、
 * 目印の名前をそろえている。そのうえで、次のことをお願いする。
 * - 始めるのは、ファイルの欄（data-image-input）でファイルが選ばれたとき（change）。
 * - 種類が data-image-accept にない → invalid-type、大きさが data-image-max-bytes より大きい → too-large、
 *   画像として読み込めない → failed。どれかに当たったら、プレビューを隠し、ファイルの欄を空にする（value = ''）。
 *   「今の写真」（[data-dog-image-current]）は、どの結果でも書きかえない（DOG-008「エラー時」）。
 * - 問題がなければ、[data-image-preview-frame] の中を、選んだ画像の <img class="dog-image__preview-image"> 1 つに
 *   入れかえる。alt には [data-image-preview-frame] の data-image-preview-alt の値を入れる（愛犬の名前を含む文。
 *   DOG-008「アクセシビリティ」）。[data-image-preview-name] にファイル名を textContent で入れ、
 *   [data-image-preview] の hidden を外す（結果は success。通知は出さない）。
 * - ファイルの選択が取り消されたら（ファイルが 0 個）、プレビューを隠し、エラーの表示を消す。
 * - URL.createObjectURL を使うときは、次の画像を選んだときやページを離れるときに revokeObjectURL で片づける。
 *
 * 【E チームへ：今の写真の読み込みに失敗したとき（動き）】
 * - img[data-dog-image-current] の error で、src を data-fallback-src の値にかえ、alt を空にし、
 *   .dog-image__current の data-image-kind を none にかえる。data-image-kind が none なら何もしない（くり返さない）。
 *   facility_image.php と同じ処理。
 *
 * 【E チームへ：見た目（DOG-008「連携」、DOG-013）】
 * - .dog-image（全体）。PC では、写真とフォームを横に並べる（DOG-013）。
 * - .dog-image__current（今の写真）、__img（写真。表示する大きさと切り抜きは E チームが決める）、__caption（文）。
 *   data-image-kind="photo"（登録している写真）と none（共通の画像）で、同じ大きさの枠にする。
 * - .dog-image__preview（プレビュー。今の写真と同じ形で、まだ保存されていないことが分かる枠）、
 *   __preview-frame、__preview-image、__preview-caption、__preview-badge（「まだ保存されていません」の印。
 *   色だけでなく文でも分かるようにしている）、.dog-image__fallback-text。
 */
?>
<div class="dog-image" data-dog-image>
    <figure class="dog-image__current" data-image-kind="<?= $hasImage ? 'photo' : 'none' ?>">
        <img
            class="dog-image__img"
            src="<?= $this->Url->image($hasImage ? $imageSrcText : $fallbackSrc) ?>"
            alt="<?= h($currentAlt) ?>"
            data-dog-image-current
            data-fallback-src="<?= $this->Url->image($fallbackSrc) ?>"
        >
        <figcaption class="dog-image__caption">
            <?php if ($hasImage) : ?>
                今の写真
            <?php else : ?>
                まだ写真が登録されていません。共通の画像が表示されています。
            <?php endif; ?>
        </figcaption>
    </figure>

    <?= $this->element('external_feature', [
        'id' => 'dog-image-preview-area',
        'feature' => 'image',
        'label' => '選んだ愛犬の写真のプレビュー',
        'content' => $previewContent,
        'fallback' => $previewFallback,
        'field' => $fieldId,
        'loadingMessage' => '選んだ写真を読み込んでいます…',
        'messages' => [
            'invalid-type' => 'PNG・JPEG・WebP の画像を選んでください。今の写真はそのままです。',
            'too-large' => '写真が 2MB より大きいです。小さくした写真を選んでください。今の写真はそのままです。',
            'unsupported' => 'この端末では、保存する前に写真を確認できません。保存したあとに確認してください。',
            'failed' => '選んだ写真を読み込めませんでした。壊れていない画像を選び直してください。今の写真はそのままです。',
        ],
    ]) ?>
</div>
