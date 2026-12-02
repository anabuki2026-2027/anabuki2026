<?php
/*
 * 【このファイルは？】
 * 口コミ・専門家評価のカードに置く「通報する」の操作 1 つ分。ログイン中なら通報モーダルを開くボタンと、
 * そのモーダル（review_report_modal.php）を用意する。未ログインなら、ログイン画面へ案内するリンクにする。
 * 設計書 SCR-014 の RLS-014（口コミ通報モーダル表示・終了）と、SCR-004 の DTL-019（口コミ通報）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $reviewId 通報する口コミ・専門家評価の id（1 以上の整数）
 * @var string|null $reviewType general（一般口コミ。省略したとき）か expert（専門家評価）
 * @var string|null $author 投稿した人の表示名（モーダルの「通報する評価」の確認と、ボタンの読み上げに使う）
 * @var string|null $excerpt 本文（モーダルの「通報する評価」の確認に使う。先頭の 80 文字だけを表示する）
 * @var array|string|null $url 通報を送る先。省略すると ['controller' => 'Reports', 'action' => 'add']（仮。D チームと決める）
 */

/*
 * 使い方：review_card.php と expert_review_card.php の操作の場所で、通報できるとき（canReport が true）だけ読み込む。
 *
 *    <?= $this->element('review_report_action', [
 *        'reviewId' => 123,
 *        'reviewType' => 'general',
 *        'author' => 'ゆき',
 *        'excerpt' => '（本文）',
 *    ]) ?>
 *
 * 【ログインしているかどうかで変える】（チーム横断 提案事項 8 節「通報はログイン必須。未ログインならログイン画面へ案内」。合意前）
 * ・ログイン中：「通報する」のボタンを置き、通報モーダルを modals ブロックに足す（モーダルは </body> の前にまとめて出る）。
 * ・未ログイン：「通報する」を、ログイン画面へのリンクにする。ログインしたら、今の画面に戻る（redirect。名前は仮）。
 *   モーダルは足さない（未ログインでは送れないため）。
 * ・ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 * ・自分の投稿かどうか、通報できる状態かどうかは、この部品では判定しない（呼び出す側が canReport で判断する。D チームの担当）。
 *
 * 【JavaScript がないとき】（方針 Q3 の案 A）
 * <dialog> のモーダルは JavaScript がないと開かないので、ログイン中の「通報する」のボタンは hidden で隠しておき、
 * E チームの JavaScript が hidden を外す（templates/element/error_actions.php と同じやり方）。
 * 未ログインのときのリンクは、普通のリンクなので、JavaScript がなくても表示する。
 *
 * 【モーダルの開け閉めとフォーカス】（RLS-014「終了方法」「アクセシビリティ」）
 * modal.php の決まりのとおり、E チームの JavaScript が行う。
 * ・data-modal-open のボタンを押したら、同じ id の <dialog> を showModal() で開く（開いている間は、モーダルの中だけを操作できる）
 * ・未入力のとき：キャンセル・背景を押す・Escape キーで閉じる。入力があるとき：背景では閉じず、破棄の確認を出す（C チーム決定事項 4）
 * ・閉じたら、開く前にフォーカスがあった「通報する」のボタンへ、フォーカスを戻す
 */

$reviewIdText = isset($reviewId) && (is_int($reviewId) || is_string($reviewId)) ? (string)$reviewId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $reviewIdText)) {
    throw new InvalidArgumentException('「通報する」の reviewId には、口コミの id（1 以上の整数）を指定してください。');
}
$reviewTypeValue = $reviewType ?? 'general';
if ($reviewTypeValue !== 'general' && $reviewTypeValue !== 'expert') {
    throw new InvalidArgumentException('「通報する」の reviewType には、general か expert を指定してください。');
}
$authorName = isset($author) && is_string($author) ? trim($author) : '';
$excerptText = isset($excerpt) && is_string($excerpt) ? $excerpt : '';
// 送る先（仮）。D チームと決まったら、ここを書きかえる（review_report_modal.php の使い方の例と同じ）。
$reportUrl = isset($url) && (is_string($url) || is_array($url)) && $url !== '' && $url !== []
    ? $url : ['controller' => 'Reports', 'action' => 'add'];

// モーダルの id（review_report_modal.php と同じ付け方）
$modalId = ($reviewTypeValue === 'expert' ? 'report-expert-' : 'report-') . $reviewIdText;

// 読み上げで、どの投稿の「通報する」かが分かるように添える文字（例：ゆき さんの口コミ）
$targetText = ($authorName !== '' ? $authorName . ' さんの' : '') . ($reviewTypeValue === 'expert' ? '専門家評価' : '口コミ');

// ログイン状態は、サーバーで確認したもの（ログインの仕組みが入れる identity）だけを使う（header.php と同じ。COM-005）。
$request = $this->getRequest();
$isLoggedIn = $request->getAttribute('identity') !== null;

if ($isLoggedIn) {
    $this->append('modals', $this->element('review_report_modal', [
        'reviewId' => $reviewIdText,
        'reviewType' => $reviewTypeValue,
        'url' => $reportUrl,
        'author' => $authorName,
        'excerpt' => $excerptText,
    ]));
}

// 未ログインのときのリンク先。ログイン画面の URL は header.php の $loginUrl と同じ（D チームと決まったら、すべて書きかえる）。
// 戻り先（redirect）は、今の画面のパスと条件（例：/facilities/1001?tab=general）。
// 名前の redirect は CakePHP の Authentication の標準の名前（仮。チーム横断 X-17、D チームと合意前）。
// 外部サイトへ飛ばされないよう、戻り先として許可するかどうかは、D チームがログインの処理で確かめる。
$queryString = http_build_query($request->getQueryParams());
$returnPath = $request->getPath() . ($queryString !== '' ? '?' . $queryString : '');
$loginUrl = '/login?' . http_build_query(['redirect' => $returnPath]);

/*
 * E チームにお願いすること：
 *   ・動き：data-modal-open のボタン（review-card__action--report）の hidden を外す（JavaScript が動くときだけ見せるため）
 *   ・見た目：review-card__action--report（旗のアイコンと「通報する」。モック 04-detail.png・12-detail-general.png）。
 *     未ログインのときのリンク（review-card__action--report-login）も、同じ見た目にする
 */
?>
<?php if ($isLoggedIn) : ?>
    <button
        type="button"
        class="review-card__action review-card__action--report"
        aria-haspopup="dialog"
        aria-controls="<?= h($modalId) ?>"
        data-modal-open="<?= h($modalId) ?>"
        hidden
    >
        通報する<span class="visually-hidden">：<?= h($targetText) ?></span>
    </button>
<?php else : ?>
    <a
        class="review-card__action review-card__action--report review-card__action--report-login"
        href="<?= $this->Url->build($loginUrl) ?>"
    >
        通報する<span class="visually-hidden">：<?= h($targetText) ?>（ログイン画面へ移動します）</span>
    </a>
<?php endif; ?>
