<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 登録・変更・削除などの「データを更新するフォーム」を、画面で決まった形に作るための道具（Helper）。
 * 画面を開いたときの更新日時を一緒に送り、ほかの操作による更新を上書きしないようにする（競合の見分け）。
 * 設計書 COM-003 の API-004（データ更新処理）の、画面側の部分にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View\Helper;

use Cake\Datasource\EntityInterface;
use Cake\View\Helper;
use DateTimeInterface;

/**
 * データ更新のフォームの道具。
 *
 * すべての画面で、$this->UpdateForm として使える（src/View/AppView.php で読み込んでいる）。
 *
 * 【画面で更新のフォームを作るときの決まり（API-004、SEC-001）】
 * ・更新（登録・変更・削除・公開・非公開など）は、必ずフォームで送る。<a> のリンク（Html->link）で更新しない。
 *   リンクは GET で送られ、読み込みのやり直しや、ブラウザーの先読みで、意図せず更新されることがあるため
 *   （API-004「参照用要求で更新しない」）。
 * ・フォームは $this->Form->create() で作る。<form> を自分で書かない。
 *   Form->create() は、CSRF のトークン（_csrfToken。悪いサイトからの送信を防ぐ合言葉）を自動で入れる（SEC-001）。
 * ・送り方（HTTP メソッド）は、操作に合わせて Form->create() の type で選ぶ。D チームの Controller の
 *   allowMethod() と同じにする。
 *     登録・状態の変更（公開・非公開・承認など）：post
 *     変更（編集画面の保存）：put か patch（D チームと決める。bake で作ると patch・post・put のどれでも受け付ける）
 *     削除：delete
 *   ブラウザーのフォームは GET と POST でしか送れないので、put・patch・delete は、POST で送ったうえで
 *   _method という隠し項目で本当の送り方を伝える。Form->create() が自動で入れる。
 * ・ボタン 1 つで送る更新（削除、非公開、お気に入りの登録など）は、templates/element/update_button.php を使う。
 * ・Form->postLink() と、Form の confirm（確認の小窓）は使わない。どちらも画面にインラインの JavaScript を書き出し、
 *   JavaScript が動かないと送れないため（C チームはテンプレートに JavaScript を書かない）。
 *   取り消せない操作の確認は、確認用のモーダル（templates/element/admin_modal.php の、入力欄がない形）を使う。
 * ・既にあるデータを更新するフォームには、$this->UpdateForm->version($entity) を入れる（下の「競合」）。
 * ・項目ごとのエラーは、B チームの Model の入力チェックの結果を、Form->control() などがそのまま表示する
 *   （Form->create($entity) のように、Entity を渡して作る。エラーの id は「項目の id-error」になる）。
 *   画面側の入力チェック（required、maxlength）は、使いやすくするためのもの。正しさはサーバーで確かめる（VAL-001）。
 * ・処理中の表示と二重送信の防止（data-processing-label など）は、templates/element/toast_region.php の決まりに従う。
 *
 * 【競合（API-004「競合」、ERR-001「競合」）】
 * 2 人が同じデータを同時に編集すると、あとから保存した人が、先に保存した人の変更を気づかずに消してしまう。
 * これを防ぐために、画面を開いたときの更新日時（modified）を、隠し項目 _modified で一緒に送る。
 *
 *    <?= $this->Form->create($facility, ['type' => 'patch']) ?>
 *        <?= $this->UpdateForm->version($facility) ?>
 *        <?= $this->Form->control('name', ['label' => '施設名']) ?>
 *        <?= $this->Form->button('保存する', ['data-processing-label' => '保存中…']) ?>
 *    <?= $this->Form->end() ?>
 *
 * 出力される HTML：<input type="hidden" name="_modified" value="2026-11-29 10:15:00">
 *
 * B・D チームにお願いすること（案。合意前）：
 *   ・保存の前に、送られた _modified と、データベースの今の modified（下の VERSION_FORMAT の形の文字）を比べる。
 *     違っていたら保存せず、ほかの操作と重なったことを返す。画面内通信なら 409、普通のフォームなら
 *     $this->Flash->error(NoticeMessages::CONFLICT) で知らせる（文言は src/View/NoticeMessages.php）。
 *   ・比べてから保存するまでの間に、別の保存が割りこまないようにする（トランザクションの中で比べる、
 *     または「id と modified が両方合うときだけ更新する」条件で更新する。B・F チームの担当）。
 *   ・競合のときは、送られた入力で画面を作り直さず、データベースの最新の内容を読み直して表示する。
 *     入力で作り直すと、新しい更新日時が入ったフォームに古い内容が残り、次の保存で相手の変更を消してしまうため。
 *   ・_modified は、Entity に入れない（patchEntity() に modified として渡さない）。modified が送られた値になると、
 *     自動で更新日時を付ける仕組み（Timestamp）が働かず、競合を見分けられなくなるため。
 *     名前の先頭に「_」を付けて、テーブルの項目と区別している。
 * 更新日時は秒までなので、1 秒の中で 2 回保存されたときは見分けられない（MariaDB の DATETIME が秒までのため）。
 * 見分けたいときは、版の番号（1 ずつ増やす数）の項目を足す方法がある（F チームと相談）。
 *
 * 下の 2 行は、PHPStan（プログラムのミスを調べる道具）に型を伝えるためのもの。
 * 1 行目はどの画面（View）で使う道具か、2 行目は $helpers で読み込んだ Form を $this->Form で使えることを伝える。
 *
 * @extends \Cake\View\Helper<\Cake\View\View>
 * @property \Cake\View\Helper\FormHelper $Form
 */
class UpdateFormHelper extends Helper
{
    /**
     * 画面を開いたときの更新日時を送る、隠し項目の名前。
     */
    public const VERSION_FIELD = '_modified';

    /**
     * 更新日時を文字にするときの形（例：2026-11-29 10:15:00）。
     */
    public const VERSION_FORMAT = 'Y-m-d H:i:s';

    /**
     * この道具の中で使う、ほかの道具。
     *
     * @var array<int|string, string|array<string, mixed>>
     */
    protected array $helpers = ['Form'];

    /**
     * 画面を開いたときの更新日時を、隠し項目にして返す。
     *
     * 新しく登録するデータ（まだ保存していない Entity）や、更新日時の項目がないデータには、
     * 比べる相手がないので何も出さない。
     *
     * @param \Cake\Datasource\EntityInterface $entity 更新する対象のデータ
     * @param string $field 更新日時の項目の名前。テーブルの項目が modified でないときだけ指定する
     * @return string 隠し項目の HTML。出さないときは空の文字
     */
    public function version(EntityInterface $entity, string $field = 'modified'): string
    {
        $value = $this->versionValue($entity, $field);
        if ($value === null) {
            return '';
        }

        // id は付けない。1 つの画面に更新のフォームがいくつあっても、id が重ならないようにするため。
        return $this->Form->hidden(self::VERSION_FIELD, ['value' => $value, 'id' => false]);
    }

    /**
     * 画面を開いたときの更新日時を、送る形の文字にして返す。
     *
     * 隠し項目を自分で作るとき（templates/element/admin_modal.php の hidden に渡すときなど）に使う。
     *    'hidden' => ['_modified' => $this->UpdateForm->versionValue($application)],
     *
     * @param \Cake\Datasource\EntityInterface $entity 更新する対象のデータ
     * @param string $field 更新日時の項目の名前
     * @return string|null 更新日時の文字。新しく登録するデータや、更新日時がないときは null
     */
    public function versionValue(EntityInterface $entity, string $field = 'modified'): ?string
    {
        if ($entity->isNew()) {
            return null;
        }

        $value = $entity->get($field);
        if (!$value instanceof DateTimeInterface) {
            return null;
        }

        return $value->format(self::VERSION_FORMAT);
    }
}
