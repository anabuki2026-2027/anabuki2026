<?php
/*
 * 【このファイルは？】
 * 施設のお気に入りボタン（検索結果の施設カードと、施設詳細の施設ヘッダーで共通に使う部品）。
 * 未登録・登録済み・操作不可（状態を取得できない）の 3 つの状態を、文言・アイコン・読み上げで区別して表示する。
 * 設計書 SCR-012 の FAV-003（お気に入りボタンの初期表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。送る値と、ボタンの目印に使う
 * @var string|null $facilityName 施設名。読み上げで、どの施設のボタンかを伝えるのに使う。
 *   検索結果のようにボタンが並ぶ画面では、必ず渡す
 * @var bool|null $favorited 今の登録状態。true：登録済み、false：未登録。
 *   状態を取得できなかったときは null にする（省略しても同じ）。null のときは操作不可として表示する（FAV-003「エラー時」）
 * @var string|null $variant 使う場所。detail（施設詳細の施設ヘッダー。アイコンと文字）か
 *   card（検索結果の施設カード。アイコンだけ。文字は読み上げ用）。省略すると detail
 * @var array|string|null $addUrl 登録を送る先。省略すると ['controller' => 'Favorites', 'action' => 'add']（仮。D チームと決める）
 * @var array|string|null $deleteUrl 解除を送る先。省略すると ['controller' => 'Favorites', 'action' => 'delete']（仮。D チームと決める）
 */

/*
 * 使い方：
 *
 * 施設詳細（templates/Facilities/view.php の予定。SCR-004 DTL-005。施設ヘッダーの近く）：
 *
 *    <?= $this->element('favorite_button', [
 *        'facilityId' => $facility->id,
 *        'facilityName' => $facility->name,
 *        'favorited' => $isFavorited,
 *    ]) ?>
 *
 * 検索結果の施設カード（SCR-002 SRC-020。カードの画像の右上）：
 *
 *    <?= $this->element('favorite_button', [
 *        'facilityId' => $facility->id,
 *        'facilityName' => $facility->name,
 *        'favorited' => $facility->is_favorited,
 *        'variant' => 'card',
 *    ]) ?>
 *
 * ・$isFavorited、is_favorited の名前は仮（B・D チームと決める）。状態は B チームが取り出し、D チームが渡す（FAV-003「連携」）。
 *   取り出しに失敗したときは、false ではなく null を渡してもらう。false にすると、登録済みの施設が
 *   「未登録」に見え、押すと二重に登録しようとしてしまうため。
 * ・ログインしていなくても使える（SCR-012「ログイン条件」）。会員か訪問者かは、送った先で D チームが見分けるので、
 *   この部品ではログイン状態を見ない。
 * ・この部品は <form> を作るので、別の <form> の中には置けない。また、カード全体を <a> で囲むと、
 *   その中にはボタンを置けない（HTML の決まり）。カードのリンクは「詳細を見る」と施設名だけにする。
 * ・施設の確認画面（下書きの確認。facility_draft_banner.php）では、この部品を出さない。
 *
 * 【登録と解除の送り方】（案。D チームと合意前）
 * ・押したときに「登録する」「解除する」のどちらかを、送る先で区別する（登録：add に POST、解除：delete に DELETE）。
 *   「今と反対にする」（切りかえ）にしないのは、画面が古いときや続けて押したときに、思った状態と逆になるのを防ぐため
 *   （FAV-004「二重操作」、SCR-012 No.7）。
 * ・どちらも、施設の id を facility_id で送る。CSRF のトークンも一緒に送られる（FormHelper が付ける）。
 * ・JavaScript がないときは、普通のフォームとして送られる。D チームは、送ったあとに元の画面へ戻し、
 *   $this->Flash->success('お気に入りに追加しました。') のように結果を出す（update_button.php と同じ）。
 * ・押したあとに、同じ施設のほかのボタンや一覧を、画面を移動せずに更新する動き（画面内通信）は、
 *   FAV-005（お気に入り状態の画面内同期）で足す。
 *
 * 【文言とアイコン】（FAV-003「未登録」「登録済み」「アクセシビリティ」）
 * | 状態     | 文字（detail で見える）  | アイコン             | 読み上げ                                                         |
 * | 未登録   | お気に入りに追加         | 枠だけのしおり       | お気に入りに追加：（施設名）（未登録）                           |
 * | 登録済み | お気に入りを解除         | 塗りつぶしたしおり   | お気に入りを解除：（施設名）（登録済み）                         |
 * | 操作不可 | お気に入り               | 斜線などで使えない形 | お気に入り：（施設名）（状態を確認できないため、操作できません） |
 * ・文字は「押すと何が起きるか」、アイコンは「今の状態」を表す。色だけで区別しない。
 * ・aria-pressed（押されている・いない）は使わない。押すと文字が変わるボタンに aria-pressed を付けると、
 *   読み上げで「押されている」の意味が逆に聞こえるため（login_password_input.php と同じ考え）。
 *   今の状態は、読み上げ用の文字（visually-hidden）で伝える。
 * ・モック 04-detail.png の文字は「お気に入り」だけだが、設計書 FAV-003 の「追加する操作であることを示す」
 *   「解除できることを示す」に合わせて、状態ごとに文字を変えた（設計書を優先）。
 * ・card のときは、モック 02-search-list.png のとおりアイコンだけを見せ、文字は読み上げ用にする。
 *
 * 【操作不可のとき】（FAV-003「エラー時」）
 * ・ボタンは置くが、送らない（type="button"）。aria-disabled="true" にして、Tab キーで止まれるようにし、
 *   読み上げで「操作できない」ことと理由が伝わるようにする（disabled にすると、Tab キーで止まれず理由が伝わらない）。
 * ・ボタンの下に「お気に入りの状態を読み込めませんでした。」と、今の画面をもう一度開く「再読み込み」のリンクを出す。
 *   リンクにするのは、JavaScript がなくても再読み込みできるようにするため。
 * ・検索結果で全部の施設の状態が取り出せなかったときは、カードごとに同じ案内が並ぶ。まとめて 1 つの案内にするかは、
 *   検索結果の画面を作るときに E チームと相談する。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('お気に入りボタンの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
$variantName = isset($variant) && $variant === 'card' ? 'card' : 'detail';

// 状態。true・false だけを登録状態として扱い、それ以外（null、省略、ほかの値）は「状態を取得できない」にする。
// 分からないのに未登録として表示すると、登録済みの施設を二重に登録しようとしてしまうため。
$stateName = match ($favorited ?? null) {
    true => 'added',
    false => 'none',
    default => 'unavailable',
};

// 送る先（仮）。D チームと決まったら、ここを書きかえる。
$addUrlValue = isset($addUrl) && (is_string($addUrl) || is_array($addUrl)) && $addUrl !== '' && $addUrl !== []
    ? $addUrl : ['controller' => 'Favorites', 'action' => 'add'];
$deleteUrlValue = isset($deleteUrl) && (is_string($deleteUrl) || is_array($deleteUrl))
    && $deleteUrl !== '' && $deleteUrl !== []
    ? $deleteUrl : ['controller' => 'Favorites', 'action' => 'delete'];

// 状態ごとの文字。label は見える文字（card では読み上げ用）、state は読み上げ用の状態、processing は処理中の文字。
$stateTexts = [
    'none' => ['label' => 'お気に入りに追加', 'state' => '未登録', 'processing' => '追加中…'],
    'added' => ['label' => 'お気に入りを解除', 'state' => '登録済み', 'processing' => '解除中…'],
    'unavailable' => ['label' => 'お気に入り', 'state' => '状態を確認できないため、操作できません', 'processing' => ''],
];
$texts = $stateTexts[$stateName];

// 読み上げ用に、見える文字のあとに付ける文字（例：「：こもれびカフェ（未登録）」）
$srText = ($facilityNameText !== '' ? '：' . $facilityNameText : '') . '（' . $texts['state'] . '）';

// 再読み込みのリンク先。今の画面のパスと条件（例：/search?q=カフェ&page=2）。
$request = $this->getRequest();
$queryString = http_build_query($request->getQueryParams());
$reloadPath = $request->getPath() . ($queryString !== '' ? '?' . $queryString : '');

$wrapperClass = 'favorite-button favorite-button--' . $variantName . ' favorite-button--' . $stateName;

/*
 * E チームにお願いすること（見た目。FAV-003「連携」）：
 *   ・favorite-button--detail：アイコンと文字のボタン（モック 04-detail.png の「お気に入り」。施設ヘッダーの右）
 *   ・favorite-button--card：アイコンだけの丸いボタン（モック 02-search-list.png。カードの画像の右上）。
 *     favorite-button__label は、card のときは画面に見せない（visually-hidden と同じ指定）。指で押しやすい大きさを取る
 *   ・favorite-button__icon：しおりのアイコン。--none は枠だけ、--added は塗りつぶし、--unavailable は使えないと分かる形
 *     （薄くする、斜線を入れるなど）。色だけで区別しない
 *   ・favorite-button__message：操作不可のときの案内と「再読み込み」のリンク（card では、カードの中に収まるように）
 *   ・キーボードで選んだときに、どのボタンか分かる枠（フォーカスの表示）
 *
 * E チームにお願いすること（動き）：
 *   ・処理中の表示と二重送信の防止は、すべてのフォームの共通の決まり（templates/element/toast_region.php）のとおり。
 *     ただし、このボタンは中にアイコンと読み上げ用の文字があるので、data-processing-label の文字に変えるのは
 *     favorite-button__label の中だけにする（ボタン全体の文字を変えると、アイコンが消えるため）
 */
?>
<?php if ($stateName === 'unavailable') : ?>
    <div class="<?= h($wrapperClass) ?>" data-favorite-button data-favorite-facility="<?= h($facilityIdText) ?>">
        <button type="button" class="favorite-button__button" aria-disabled="true">
            <span class="favorite-button__icon" aria-hidden="true"></span>
            <span class="favorite-button__label"><?= h($texts['label']) ?></span>
            <span class="visually-hidden"><?= h($srText) ?></span>
        </button>
        <p class="favorite-button__message">
            お気に入りの状態を読み込めませんでした。
            <a class="favorite-button__reload" href="<?= $this->Url->build($reloadPath) ?>">再読み込み</a>
        </p>
    </div>
<?php else : ?>
    <?php
    // valueSources：送られてきた値（リクエスト）を、隠し項目に自動で使わない。検索結果では同じ名前の項目が
    // ほかのカードにもあり、自動で使うと、別の施設の id が入ってしまうため（update_button.php と同じ）。
    ?>
    <?= $this->Form->create(null, [
        'url' => $stateName === 'added' ? $deleteUrlValue : $addUrlValue,
        'type' => $stateName === 'added' ? 'delete' : 'post',
        'valueSources' => ['context'],
        'class' => $wrapperClass,
        'data-favorite-button' => true,
        'data-favorite-facility' => $facilityIdText,
    ]) ?>
        <?= $this->Form->hidden('facility_id', ['value' => $facilityIdText, 'id' => false]) ?>
        <button
            type="submit"
            class="favorite-button__button"
            data-processing-label="<?= h($texts['processing']) ?>"
        >
            <span class="favorite-button__icon" aria-hidden="true"></span>
            <span class="favorite-button__label"><?= h($texts['label']) ?></span>
            <span class="visually-hidden"><?= h($srText) ?></span>
        </button>
    <?= $this->Form->end() ?>
<?php endif; ?>
