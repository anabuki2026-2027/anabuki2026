<?php
/*
 * 【このファイルは？】
 * ボタン 1 つで送る更新（削除、非公開、公開、承認など）のフォーム。リンクではなく POST で送り、
 * CSRF のトークンと、競合を見分ける更新日時も一緒に送る。
 * 設計書 COM-003 の API-004（データ更新処理）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use Cake\Datasource\EntityInterface;
use Cake\Utility\Hash;

/**
 * @var \App\View\AppView $this
 * @var string $label ボタンの文字（必須）。「非公開にする」「削除する」のように、押すと何が起きるかが分かる文字にする
 * @var array|string $url 送る先（D チームと決める）。CakePHP の URL の配列か文字列
 * @var string|null $method 送り方。post（登録・状態の変更）、put・patch（変更）、delete（削除）のどれか。
 *   省略すると post。D チームの Controller の allowMethod() と同じにする
 * @var array<string, mixed>|null $data 一緒に送る値（項目名 => 値）。例：['status' => 'private']
 * @var \Cake\Datasource\EntityInterface|null $entity 更新する対象のデータ。渡すと、画面を開いたときの更新日時
 *   （_modified）を一緒に送り、ほかの操作による更新を上書きしないようにする（src/View/Helper/UpdateFormHelper.php）
 * @var string|null $variant 見た目の種類。primary（主操作）、secondary（副操作）、danger（取り消しにくい操作）。
 *   省略すると secondary
 * @var string|null $processingLabel 処理中に表示する文字。省略すると「処理中…」
 * @var string|null $ariaLabel 読み上げソフト向けの、くわしいボタンの名前。一覧で同じ文字のボタンが並ぶときに使う
 *   （例：label が「削除する」、ariaLabel が「さくら さんの口コミを削除する」）。
 *   見えている文字（label）を必ず中に含める（声で操作する人が、見えている文字で押せるように）
 */

/*
 * 使い方（各画面のファイル。例：お知らせ管理の一覧で、1 行ずつ「非公開にする」を置く）：
 *
 *    <?= $this->element('update_button', [
 *        'label' => '非公開にする',
 *        'url' => ['controller' => 'Notices', 'action' => 'hide', $notice->id],
 *        'entity' => $notice,
 *        'processingLabel' => '変更中…',
 *        'ariaLabel' => '「' . $notice->title . '」を非公開にする',
 *    ]) ?>
 *
 * 削除の例：
 *
 *    <?= $this->element('update_button', [
 *        'label' => '削除する',
 *        'url' => ['action' => 'delete', $review->id],
 *        'method' => 'delete',
 *        'entity' => $review,
 *        'variant' => 'danger',
 *        'processingLabel' => '削除中…',
 *    ]) ?>
 *
 * 【決まり】
 * ・この部品は <form> を作るので、別の <form> の中には置けない（HTML でフォームは入れ子にできない）。
 *   編集フォームの中に削除ボタンを置きたいときは、フォームの外（Form->end() のあと）に置く。
 * ・取り消せない操作（削除、利用停止など）で、押す前に確認したいときは、この部品ではなく、
 *   確認用のモーダル（templates/element/admin_modal.php の、fields を書かない形）を使う。
 *   この部品は、押すとすぐに送る（確認の小窓 confirm は、インラインの JavaScript が要るので使わない）。
 * ・ボタンを出すのは、その操作の権限がある人の画面だけにする（D チームが権限を確かめ、出すかどうかを渡す）。
 *   ボタンを隠すだけでは守れないので、送られた先でも D チームが必ず権限を確かめる（AUTH-003「直接アクセス」）。
 *
 * 【送ったあと】（D チーム。普通のフォームとして送る。チーム横断 提案事項「画面内通信の対象」、合意前）
 * ・成功：元の画面へ戻し、$this->Flash->success('非公開にしました。') のように結果を出す。
 *   一覧も新しい内容で表示される。
 * ・ほかの操作と重なった（競合）：保存せずに元の画面へ戻し、$this->Flash->error(NoticeMessages::CONFLICT) を出す。
 * ・権限がない、対象がない：保存せずに、403・404 のエラー画面を出す（SYS-001）。
 */

$labelText = isset($label) && is_string($label) ? trim($label) : '';
if ($labelText === '') {
    throw new InvalidArgumentException('更新ボタンの label（ボタンの文字）を指定してください。');
}
if (!isset($url) || (!is_string($url) && !is_array($url)) || $url === '' || $url === []) {
    throw new InvalidArgumentException('更新ボタンの url（送る先）を指定してください。');
}

// 送り方。GET は「見るだけ」の送り方なので、更新には使わない（API-004「参照用要求で更新しない」）。
$methodName = isset($method) && is_string($method) ? strtolower($method) : 'post';
if (!in_array($methodName, ['post', 'put', 'patch', 'delete'], true)) {
    throw new InvalidArgumentException('更新ボタンの method は、post・put・patch・delete のどれかにしてください。');
}

$variantName = $variant ?? 'secondary';
if (!in_array($variantName, ['primary', 'secondary', 'danger'], true)) {
    throw new InvalidArgumentException('更新ボタンの variant は、primary・secondary・danger のどれかにしてください。');
}

$dataValues = isset($data) && is_array($data) ? $data : [];
$targetEntity = isset($entity) && $entity instanceof EntityInterface ? $entity : null;
$processingText = isset($processingLabel) && is_string($processingLabel) && trim($processingLabel) !== ''
    ? $processingLabel : '処理中…';
$ariaLabelText = isset($ariaLabel) && is_string($ariaLabel) && trim($ariaLabel) !== '' ? $ariaLabel : null;

/*
 * E チームにお願いすること：
 *   ・update-button（フォーム。ボタンだけが見えるよう、行の中に並べられる形）と、update-button__button の見た目。
 *     --primary・--secondary・--danger の優先順位が分かる色と形にする（modal__button と同じ考え方）
 *   ・処理中の表示と二重送信の防止は、すべてのフォームの共通の決まり（templates/element/toast_region.php）のとおり
 */
?>
<?php
// valueSources：送られてきた値（リクエスト）を、隠し項目に自動で使わない。一覧で同じ名前の項目がほかの行にもあり、
// 自動で使うと、別の行の値が入ってしまうため。送る値は data で渡す。
?>
<?= $this->Form->create(null, [
    'url' => $url,
    'type' => $methodName,
    'valueSources' => ['context'],
    'class' => 'update-button',
]) ?>
    <?php foreach (Hash::flatten($dataValues) as $dataName => $dataValue) : ?>
        <?= $this->Form->hidden((string)$dataName, [
            'value' => is_scalar($dataValue) ? (string)$dataValue : '',
            'id' => false,
        ]) ?>
    <?php endforeach; ?>
    <?= $targetEntity !== null ? $this->UpdateForm->version($targetEntity) : '' ?>
    <button
        type="submit"
        class="update-button__button update-button__button--<?= h($variantName) ?>"
        data-processing-label="<?= h($processingText) ?>"
        <?php if ($ariaLabelText !== null) : ?>
            aria-label="<?= h($ariaLabelText) ?>"
        <?php endif; ?>
    >
        <?= h($labelText) ?>
    </button>
<?= $this->Form->end() ?>
