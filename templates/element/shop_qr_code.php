<?php
/*
 * 【このファイルは？】
 * 施設管理画面の「店頭用QRコード」。対象施設の公開ページ（施設詳細）を開く QR コードの場所と、PNG 画像で保存する
 * ボタン、QR コードが使えないときの代わりの表示（施設の URL と施設 ID）、休業中・非公開のときの注意を出す。
 * 設計書 SCR-016 の SHOP-004（店頭用QRコード生成・保存）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。公開ページの URL に使う
 * @var string $facilityName 施設名（必須）。QR コードの読み上げの名前に使う。h() で囲んで表示する
 * @var string $status 施設の公開状態（必須）。public（公開）・closed（休業）・draft（下書き）・private（非公開）のどれか。
 *   D チームが施設のデータから渡す。休業・下書き・非公開のときは、QR コードの上に注意を出す（SHOP-004「注意事項」）
 * @var string|null $publicCode 画面に出す「施設 ID」（例：K7M2QX）。ないときは null（URL だけを出す）。
 *   形式は D・F チームと相談中（チーム横断 提案事項「公開用施設 ID」）なので、ここでは形を確かめずに h() で囲んで出す
 * @var int|null $headingLevel 見出し「店頭用QRコード」の段（2〜6）。省略すると 2（施設管理画面の h1 の下の区切り）
 */

/*
 * 使い方（施設管理画面のファイル。SCR-016。templates/Manage/Facilities/view.php の予定）：
 *
 *    <?= $this->element('shop_qr_code', [
 *        'facilityId' => $facility->id,
 *        'facilityName' => $facility->name,
 *        'status' => $facility->status,          // 項目名と値は仮。B・F チームと決まったら、呼び出す側で合わせる
 *        'publicCode' => $facility->public_code, // 同上
 *    ]) ?>
 *
 * 【QR コードにする URL】
 * ・任意の URL は受け取らない。施設の id から公開ページの URL（/facilities/{施設の id}）を作り、サービスの URL の設定
 *   （config/app.php の App.fullBaseUrl）を頭に付けた完全な URL にする（SHOP-004「生成先」「完成条件」）。
 *   モック 27-shop-qr.png の「サイトのトップページURL」の入力欄は、任意の URL を QR コードにできてしまうので作らない。
 * ・本番の URL（ドメイン）はまだ決まっていない（SCR-016 No.7）。決まるまでは開発用の URL で表示し、印刷しない
 *   （チーム横断 提案事項「QR コード」）。開発用のパソコンの中でしか開けない URL（localhost など）のときは、その注意を出す。
 * ・施設詳細の URL は案（チーム横断 提案事項の /facilities/{施設ID}。expert_review_next_links.php などと同じ）。
 *   施設 ID（public_code）を URL に使うと D・F チームと決まったら、下の $facilityPath を書きかえる。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('店頭用QRコードの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('店頭用QRコードの facilityName には、施設名を指定してください。');
}
$statusValue = $status ?? '';
if (!in_array($statusValue, ['public', 'closed', 'draft', 'private'], true)) {
    throw new InvalidArgumentException(
        '店頭用QRコードの status には、public・closed・draft・private のどれかを指定してください。',
    );
}
$publicCodeText = isset($publicCode) && is_string($publicCode) ? trim($publicCode) : '';
$headingLevel = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;

// 公開ページの完全な URL（案）。QR コードの中身と、代わりの表示の URL は、必ずこの同じ値にする。
$facilityPath = '/facilities/' . $facilityIdText;
$facilityUrl = $this->Url->build($facilityPath, ['fullBase' => true]);

// 開発用のパソコンの中でしか開けない URL か（localhost、127.0.0.1 など）。スマートフォンで読み取っても開けない。
$urlHost = strtolower(trim((string)parse_url($facilityUrl, PHP_URL_HOST), '[]'));
$isLocalUrl = $urlHost === 'localhost' || str_ends_with($urlHost, '.localhost') || $urlHost === '::1'
    || $urlHost === '0.0.0.0' || str_starts_with($urlHost, '127.');

// 公開状態ごとの注意（SHOP-004「注意事項」）。状態ごとの見え方はチーム横断 提案事項「施設の状態」の案に合わせている。
$statusNote = match ($statusValue) {
    'closed' => 'この施設は休業中です。QR コードを読み取ったお客様には、施設のページで休業中と表示されます。',
    'draft', 'private' => 'この施設は公開されていません。QR コードを読み取っても、お客様は施設のページを開けません'
        . '（「ページが見つかりません」と表示されます）。公開されてから掲示してください。',
    default => '',
};

// 保存する画像のファイル名。施設 ID があれば施設 ID、なければ施設の id を使う（英数字と - だけにする）。
$fileKey = preg_replace('/[^A-Za-z0-9-]/', '', $publicCodeText !== '' ? $publicCodeText : $facilityIdText);
$fileName = 'inunokoto-qr-' . ($fileKey !== '' ? $fileKey : $facilityIdText) . '.png';

// QR コードの場所と保存のボタン（JavaScript が動いて QR コードを作れるときに見せる）。
$this->start('shopQrContent');
?>
<div
    class="shop-qr__image"
    role="img"
    aria-label="<?= h('「' . $facilityNameText . '」の公開ページを開く QR コード') ?>"
    data-qr-code
    data-qr-url="<?= h($facilityUrl) ?>"
></div>
<button
    type="button"
    class="shop-qr__save"
    aria-disabled="true"
    data-qr-save
    data-qr-filename="<?= h($fileName) ?>"
>
    <span class="shop-qr__save-icon" aria-hidden="true"></span>
    PNG 画像を保存
</button>
<?php
$this->end();

// 代わりの表示（JavaScript がないとき・QR コードを作れなかったとき）。SHOP-004「エラー時」。
// 施設の URL と施設 ID は、この下の常に出す場所にあるので、ここではそれを案内する。
$this->start('shopQrFallback');
?>
<p class="shop-qr__fallback-text">
    QR コードを表示できませんでした。下の「施設のページの URL」<?= $publicCodeText !== '' ? 'か「施設 ID」' : '' ?>で、
    お店のページを案内できます。
</p>
<?php
$this->end();

$qrContent = $this->fetch('shopQrContent');
$qrFallback = $this->fetch('shopQrFallback');
$this->reset('shopQrContent');
$this->reset('shopQrFallback');

/*
 * 【E チームへ：QR コードの作成と保存（動き）】
 * 読み込み中・失敗・代わりの表示の切り替えは、templates/element/external_feature.php の決まりのとおり（feature は qr）。
 * data-external-start は付けていないので、ページを開いたらすぐ作る。そのうえで、次のことをお願いする。
 * - [data-qr-code] の中に、data-qr-url の URL をそのまま中身にした QR コードを描く（canvas か svg）。
 *   URL を書きかえたり、ほかの URL を足したりしない（SHOP-004「完成条件」：対象施設の正式な公開 URL だけ）。
 * - 描けたら、[data-qr-save] の aria-disabled を外す。押されたら、QR コードを PNG 画像にして、
 *   data-qr-filename の名前で保存（ダウンロード）させる。aria-disabled="true" のあいだは、押されても何もしない。
 * - 保存できなかったときは、結果 save-failed の文言で警告の通知を出す（QR コードの表示はそのまま残す）。
 * - 印刷して読み取れる画像にする：誤り訂正レベルは M 以上、まわりの余白（クワイエットゾーン）は 4 マス以上、
 *   白地に黒（濃い色）。保存する PNG は 1 辺 1000px 程度にし、小さく印刷してもぼやけないようにする。
 * - QR コードを作る部品（ライブラリー）は、CDN を使わずに自分のサーバーから配信する（チーム横断 提案事項「外部資材」）。
 *
 * 【E チームへ：見た目（モック 27-shop-qr.png）】
 * - .shop-qr：区切り全体。広い画面では、説明と注意（左）、QR コードの箱（右）の 2 列。狭い画面では 1 列。
 * - .shop-qr__heading（見出し）と .shop-qr__icon（見出しの QR の絵。読み上げない）、.shop-qr__lead（説明の文）。
 * - .shop-qr__note（注意）、--status（休業中・非公開の注意）、--local（開発用の URL の注意。モックの黄色の帯）。
 * - .shop-qr__image（QR コードの箱。描く前と描いたあとで大きさが変わらないようにする）、
 *   .shop-qr__save と .shop-qr__save-icon（「PNG画像を保存」のボタン。aria-disabled="true" のときは押せない見た目）。
 * - .shop-qr__fallback-text（QR コードを表示できなかったときの文）。
 * - .shop-qr__alt（施設の URL と施設 ID の一覧）、.shop-qr__url（長い URL が箱からはみ出さないように折り返す）、
 *   .shop-qr__url-note（新しい画面で開くことの案内）、.shop-qr__code（施設 ID。読みまちがえにくい字の形）、
 *   .shop-qr__hint（読み取れないときの案内）。
 */
?>
<section class="shop-qr" id="shop-qr" aria-labelledby="shop-qr-heading">
    <h<?= $headingLevel ?> class="shop-qr__heading" id="shop-qr-heading">
        <span class="shop-qr__icon" aria-hidden="true"></span>
        店頭用QRコード
    </h<?= $headingLevel ?>>
    <p class="shop-qr__lead">
        店頭に掲示すると、読み取ったお客様が、お店の公開ページ（施設の詳細画面）を開けます。
    </p>

    <?php if ($statusNote !== '') : ?>
        <p class="shop-qr__note shop-qr__note--status"><?= h($statusNote) ?></p>
    <?php endif; ?>
    <?php if ($isLocalUrl) : ?>
        <p class="shop-qr__note shop-qr__note--local">
            この URL（<?= h($urlHost) ?>）は、開発用のパソコンの中でしか開けません。
            スマートフォンで読み取っても開けないので、印刷して掲示しないでください。
        </p>
    <?php endif; ?>

    <?= $this->element('external_feature', [
        'id' => 'shop-qr-area',
        'feature' => 'qr',
        'label' => '「' . $facilityNameText . '」の店頭用QRコード',
        'content' => $qrContent,
        'fallback' => $qrFallback,
        'loadingMessage' => 'QR コードを作っています…',
        'messages' => [
            'unsupported' => 'この端末では QR コードを作れません。下の施設のページの URL で案内できます。',
            'failed' => 'QR コードを作れませんでした。ページを読み込み直すか、下の施設のページの URL で案内してください。',
            'save-failed' => 'QR コードの画像を保存できませんでした。もう一度お試しください。',
        ],
    ]) ?>

    <?php // 代わりの表示（SHOP-004「代替表示」）。QR コードが出ても出なくても、いつも出す ?>
    <dl class="shop-qr__alt">
        <dt>施設のページの URL</dt>
        <dd>
            <a class="shop-qr__url" href="<?= h($facilityUrl) ?>" target="_blank" rel="noopener">
                <?= h($facilityUrl) ?>
            </a>
            <span class="shop-qr__url-note">（新しい画面で開きます）</span>
        </dd>
        <?php if ($publicCodeText !== '') : ?>
            <dt>施設 ID</dt>
            <dd class="shop-qr__code"><?= h($publicCodeText) ?></dd>
        <?php endif; ?>
    </dl>
    <?php if ($publicCodeText !== '') : ?>
        <p class="shop-qr__hint">
            QR コードが読み取れないときは、トップページの「施設 ID で開く」に
            <?= h($publicCodeText) ?> を入力すると、お店のページを開けます。
        </p>
    <?php endif; ?>
</section>
