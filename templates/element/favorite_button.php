<?php
/*
 * 【このファイルは？】
 * 施設のお気に入りボタン（検索結果の施設カードと、施設詳細の施設ヘッダーで共通に使う部品）。
 * 未登録・登録済み・操作不可（状態を取得できない）の 3 つの状態を、文言・アイコン・読み上げで区別して表示する。
 * 登録・解除したあとは、画面を移動せずに、同じ施設のボタンとお気に入り一覧をまとめて最新の状態にする。
 * 設計書 SCR-012 の FAV-003（お気に入りボタンの初期表示）と FAV-005（お気に入り状態の画面内同期）にあたる。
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
 * 【中の作り】（FAV-005 のため）
 * 1 つの部品の中に、登録のフォーム・解除のフォーム・操作不可の表示の 3 つを置き、今の状態のもの以外は hidden で隠す。
 * 登録・解除したあとは、E チームの JavaScript が hidden を付けかえるだけで、表示を最新の状態にできる
 * （JavaScript の中に、ボタンの HTML をもう一度書かなくてよい。C は HTML、E は動きの担当を分けるため）。
 * JavaScript がないときは、隠れたフォームは使われず、見えているフォームが普通に送られる。
 *
 * | 目印                                   | 付ける場所       | 意味                                                    |
 * | data-favorite-button                   | 部品の外側       | お気に入りボタン 1 つ分                                 |
 * | data-favorite-facility="1001"          | 部品の外側       | 対象の施設の id。同じ施設のボタンを探すのに使う         |
 * | data-favorite-state="none"             | 部品の外側       | 今の状態。none（未登録）・added（登録済み）・unavailable（操作不可） |
 * | data-favorite-action="add"・"delete"   | 中の <form>      | 登録のフォームか、解除のフォームか                      |
 * | data-favorite-unavailable              | 中の <div>       | 操作不可のときの表示（ボタンと再読み込みの案内）        |
 *
 * 【登録と解除の送り方】（案。D チームと合意前）
 * ・押したときに「登録する」「解除する」のどちらかを、送る先で区別する（登録：add に POST、解除：delete に DELETE）。
 *   「今と反対にする」（切りかえ）にしないのは、画面が古いときや続けて押したときに、思った状態と逆になるのを防ぐため
 *   （FAV-004「二重操作」、SCR-012 No.7）。
 * ・どちらも、施設の id を facility_id で送る。CSRF のトークンも一緒に送られる（FormHelper が付ける）。
 * ・どちらのフォームにも data-async-form を付ける（画面内通信。チーム横断 提案事項「画面内通信の対象」）。
 *   data-async-target は付けない。更新のしかたは、下の「E チームにお願いすること（動き）」のとおり。
 * ・JavaScript がないときは、普通のフォームとして送られる。D チームは、送ったあとに元の画面へ戻し、
 *   $this->Flash->success('お気に入りに追加しました。') のように結果を出す（update_button.php と同じ）。
 *
 * 【D チームにお願いすること（応答の形。案。チーム横断 X-15 の JSON に足す。合意前）】
 * Accept: application/json の要求には、成功したとき、次の形で返す。
 *    { "success": true, "message": "お気に入りに追加しました。", "errors": null,
 *      "data": { "facilityId": 1001, "favorited": true } }
 * ・data.favorited は、保存したあとの本当の状態（true：登録済み、false：未登録）。押したボタンから決めつけず、
 *   画面はこの値に合わせる。
 * ・すでに登録済みの施設に「登録」が届いたとき（ほかのタブで先に登録したなど）は、エラーにせず、
 *   成功として favorited: true を返す。解除も同じ（未登録なら favorited: false）。画面を正しい状態にそろえるため。
 * ・message の文は、登録は「お気に入りに追加しました。」、解除は「お気に入りを解除しました。」（案）。
 * ・失敗したときは、ほかの画面内通信と同じ形で返す（NoticeMessages.php の表）。画面は、操作の前の状態のままにする
 *   （FAV-005「エラー時」）。
 *
 * 【お気に入り一覧などで、解除した施設を消すとき】（FAV-005「更新対象」、チーム横断 提案事項「画面内通信の対象」）
 * お気に入り一覧（SCR-012）など、解除したら行を消す画面では、一覧の部品に次の目印を付ける。
 * 一覧の画面を作るとき（FAV-007〜FAV-009）は、この約束に合わせる。
 * | 目印                  | 付ける場所                         | 意味                                                  |
 * | data-favorite-list    | 一覧（<ul> など）                  | 解除したら行を消す一覧                                |
 * | data-favorite-item    | 一覧の 1 行（<li> など）           | 施設 1 件分。中に、その施設のこの部品を 1 つだけ置く  |
 * | data-favorite-empty   | 0 件の表示（hidden を付けておく）  | 行がなくなったら見せる。tabindex="-1" を付ける        |
 * data-favorite-empty は、data-favorite-list のすぐ次（同じ親の中の、次の要素）に置く。どの一覧の 0 件の表示かが分かるように。
 * お気に入り一覧では、favorite_list.php が、この形で出す（0 件の表示は favorite_empty.php）。
 * お気に入りのみの検索（FAV-010。絞り込み中に解除した施設を検索結果から除く）も、同じ目印で消せるようにする。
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

// 読み上げ用に、見える文字のあとに付ける文字の、施設名の部分（例：「：こもれびカフェ」）
$srName = $facilityNameText !== '' ? '：' . $facilityNameText : '';

// 登録・解除のフォーム。state は、そのフォームが見えているときの状態（data-favorite-state の値）。
// label は見える文字（card では読み上げ用）、stateText は読み上げ用の状態、processing は処理中の文字。
$favoriteForms = [
    'add' => [
        'state' => 'none',
        'url' => $addUrlValue,
        'method' => 'post',
        'label' => 'お気に入りに追加',
        'stateText' => '未登録',
        'processing' => '追加中…',
    ],
    'delete' => [
        'state' => 'added',
        'url' => $deleteUrlValue,
        'method' => 'delete',
        'label' => 'お気に入りを解除',
        'stateText' => '登録済み',
        'processing' => '解除中…',
    ],
];

// 再読み込みのリンク先。今の画面のパスと条件（例：/search?q=カフェ&page=2）。
$request = $this->getRequest();
$queryString = http_build_query($request->getQueryParams());
$reloadPath = $request->getPath() . ($queryString !== '' ? '?' . $queryString : '');

/*
 * E チームにお願いすること（見た目。FAV-003「連携」）：
 *   ・favorite-button--detail：アイコンと文字のボタン（モック 04-detail.png の「お気に入り」。施設ヘッダーの右）
 *   ・favorite-button--card：アイコンだけの丸いボタン（モック 02-search-list.png。カードの画像の右上）。
 *     favorite-button__label は、card のときは画面に見せない（visually-hidden と同じ指定）。指で押しやすい大きさを取る
 *   ・favorite-button__icon：しおりのアイコン。登録のフォーム（favorite-button__form--add）の中は枠だけ、
 *     解除のフォーム（favorite-button__form--delete）の中は塗りつぶし、操作不可（favorite-button__unavailable）の中は
 *     使えないと分かる形（薄くする、斜線を入れるなど）。色だけで区別しない
 *   ・favorite-button__message：操作不可のときの案内と「再読み込み」のリンク（card では、カードの中に収まるように）
 *   ・キーボードで選んだときに、どのボタンか分かる枠（フォーカスの表示）
 *   ・hidden の付いたフォームと表示は、見せない（display の指定で hidden を打ち消さない）
 *
 * E チームにお願いすること（動き。data-async-form のフォームの決まり〔templates/element/toast_region.php〕に足す）：
 *   ・処理中：共通の決まりのとおり。ただし、このボタンは中にアイコンと読み上げ用の文字があるので、
 *     data-processing-label の文字に変えるのは favorite-button__label の中だけにする（ボタン全体の文字を変えると、
 *     アイコンが消えるため）。
 *     また、同じ施設（data-favorite-facility が同じ）のほかのお気に入りボタンにも aria-busy="true" を付け、
 *     終わるまで送らないようにする（カードと詳細など、別のボタンから続けて送られ、応答の順番が逆になって
 *     状態が食い違うのを防ぐ。FAV-004「二重操作」、SCR-012 No.7）
 *   ・成功：data.facilityId と同じ data-favorite-facility を持つ、ページの中のすべての data-favorite-button について、
 *     data.favorited が true なら added、false なら none にする（FAV-005「更新対象」）。
 *       - data-favorite-state をその値にする
 *       - added なら data-favorite-action="delete" のフォームだけ、none なら "add" のフォームだけ hidden を外し、
 *         もう 1 つのフォームと data-favorite-unavailable には hidden を付ける
 *       - 押したボタンが隠れるので、押した部品の中で、新しく見えたフォームのボタンにフォーカスを移す
 *         （フォーカスがページの先頭に戻らないように。キーボードで続けて操作できるように）
 *     そのあとで、message を成功の通知で出す（FAV-005「成功時」。読み上げで結果が伝わる）
 *   ・成功で data.favorited が false のとき：同じ施設の部品が data-favorite-item の中にあり、その行が
 *     data-favorite-list の中にあれば、その行を消す（上の「お気に入り一覧などで、解除した施設を消すとき」）。
 *       - 押したボタンが消える行にあったときは、フォーカスを次の行の最初のお気に入りボタンへ移す。次の行がなければ
 *         前の行、行が 1 つもなくなったら data-favorite-empty へ移す
 *       - 行が 1 つもなくなったら、data-favorite-list に hidden を付け、data-favorite-empty の hidden を外す
 *   ・失敗：ボタンの表示も一覧も、操作の前のまま変えない（FAV-005「エラー時」）。通知は共通の決まりのとおり
 */
?>
<div
    class="favorite-button favorite-button--<?= h($variantName) ?>"
    data-favorite-button
    data-favorite-facility="<?= h($facilityIdText) ?>"
    data-favorite-state="<?= h($stateName) ?>"
>
    <?php foreach ($favoriteForms as $actionName => $form) : ?>
        <?php
        // valueSources：送られてきた値（リクエスト）を、隠し項目に自動で使わない。検索結果では同じ名前の項目が
        // ほかのカードにもあり、自動で使うと、別の施設の id が入ってしまうため（update_button.php と同じ）。
        ?>
        <?= $this->Form->create(null, [
            'url' => $form['url'],
            'type' => $form['method'],
            'valueSources' => ['context'],
            'class' => 'favorite-button__form favorite-button__form--' . $actionName,
            'data-async-form' => true,
            'data-favorite-action' => $actionName,
            'hidden' => $stateName !== $form['state'],
        ]) ?>
            <?= $this->Form->hidden('facility_id', ['value' => $facilityIdText, 'id' => false]) ?>
            <button
                type="submit"
                class="favorite-button__button"
                data-processing-label="<?= h($form['processing']) ?>"
            >
                <span class="favorite-button__icon" aria-hidden="true"></span>
                <span class="favorite-button__label"><?= h($form['label']) ?></span>
                <span class="visually-hidden"><?= h($srName . '（' . $form['stateText'] . '）') ?></span>
            </button>
        <?= $this->Form->end() ?>
    <?php endforeach; ?>
    <div
        class="favorite-button__unavailable"
        data-favorite-unavailable
        <?= $stateName !== 'unavailable' ? 'hidden' : '' ?>
    >
        <button type="button" class="favorite-button__button" aria-disabled="true">
            <span class="favorite-button__icon" aria-hidden="true"></span>
            <span class="favorite-button__label">お気に入り</span>
            <span class="visually-hidden"><?= h($srName . '（状態を確認できないため、操作できません）') ?></span>
        </button>
        <p class="favorite-button__message">
            お気に入りの状態を読み込めませんでした。
            <a class="favorite-button__reload" href="<?= $this->Url->build($reloadPath) ?>">再読み込み</a>
        </p>
    </div>
</div>
