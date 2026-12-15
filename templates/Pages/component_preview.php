<?php
/*
 * 【このファイルは？】
 * 共通の部品（モーダル、通知、外部の機能の部品など）の表示を、一時的に確認するページ。
 * 確認したい共通の部品が増えたら、このページに足す。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 *
 * 【モーダルの確認】
 * 1. http://localhost:8765/pages/component_preview を開く。
 * 2. F12で開発者ツールのConsoleを開き「document.getElementById('modal-preview').showModal()」を実行（モーダル表示）。
 *
 * 【検索結果に戻る（DTL-001）の確認】
 * ページの下の「検索結果に戻る」の例のリンクを押してから、「検索結果に戻る」にマウスを乗せて、行き先の URL を見る。
 *
 * 【施設の代表画像（DTL-006）の確認】
 * ページの下の「施設の代表画像」で、写真・既定の写真・画像なし・読み込み失敗・カード用の 5 つの表示を見る。
 *
 * 【電話問い合わせ（DTL-007）の確認】
 * ページの下の「電話問い合わせ」で、有効・携帯・未登録・不正の 4 つを、主要操作と基本情報の 2 つの形で見る。
 * 有効な番号だけが tel: のリンクになり、未登録と不正な番号は「問い合わせ先未登録」になる。
 *
 * 【外部地図を開く（DTL-008）の確認】
 * ページの下の「外部地図を開く」で、正しい座標・座標なし・不正な座標・座標も住所もない、の 4 つを見る。
 * 正しい座標のときだけリンクになり、押すと新しい画面で地図が開く。
 *
 * 【周辺地図表示（DTL-014）の確認】
 * ページの下の「周辺地図表示」で、地図の代わりの表示（住所と外部の地図へのリンク）と、座標がないときに何も出ないことを見る。
 *
 * 【評価種別タブ切替（DTL-015）の確認】
 * ページの下の「評価種別タブ切替」でタブを押し、URL の tab と、選ばれているタブ・出ている中身が合っているかを見る。
 * 2 つ目の例は中身を渡していないので、タブの選ばれ方だけを見る。
 * 上の「口コミセクション（RLS-001）」にも同じタブと「みんなの評価」があるので、このページではタブ・中身・#reviews の
 * id が重なる（確認用なのでよい。本番の施設詳細では、口コミ領域は 1 つだけ置く）。
 *
 * 【口コミ領域への直接表示（DTL-020）の確認】
 * http://localhost:8765/pages/component_preview#reviews を開くと、最初の「みんなの評価」の見出し
 * （「口コミセクション（RLS-001）」の中）の位置まで移動する。
 * 「評価種別タブ切替」のタブを押したときも、読み込み直したあとに同じ見出しの位置へ移動する。
 *
 * 【専門家評価の投稿フロー表示（EXP-003）の確認】
 * ページの下の「専門家評価の投稿フロー表示」で、入力中と投稿完了の 2 つを見る。
 * 入力中は「専門家評価入力」、投稿完了は「投稿完了」に aria-current="step" が付き、その前の工程が「（完了）」になる。
 * 「（完了）」などの文字は読み上げ用なので、E チームの CSS ができると画面からは消える。
 *
 * 【口コミ投稿フロー表示（REV-001）の確認】
 * ページの下の「口コミ投稿フロー表示」で、投稿の入力中・投稿完了・編集の入力中・更新完了の 4 つを見る。
 * 投稿は「口コミ入力 → 投稿完了」、編集は「口コミ編集 → 更新完了」の名前になる。
 * 入力中は 3 番目、完了は 4 番目に aria-current="step" が付き、その前の工程が「（完了）」になる。
 *
 * 【口コミの投稿対象施設・投稿者表示（REV-004）の確認】
 * ページの下の「口コミの投稿対象施設・投稿者表示」で、飼育者・承認済みの専門家・確認待ちの専門家・情報が少ないときの 4 つを見る。
 * 承認済みの専門家だけ「（専門家）」と「一般口コミとして投稿します」の案内が出る。
 * 確認待ちの専門家と、区分がないときは「〇〇 さんとして投稿します」になる。
 *
 * 【口コミの総合評価入力（REV-006）の確認】
 * ページの下の「口コミの総合評価入力」で、次のことを見る（送信先はないので、送らずに見る）。
 * ・「総合評価（必須）」のまとまりに 1～5 のラジオボタンが並び、3 が選ばれている（編集のときの保存済みの評価の例）。
 * ・点数の下にエラーが出て、ラジオボタンに aria-invalid="true" が付いている。
 * ・Tab で評価へ移動し、矢印キーで点数を選び直せる。
 * 同じページに 2 つ置くと id とラジオボタンのまとまりが重なるので、例は 1 つだけにしている。
 *
 * 【口コミの星評価の選択状態・アクセシビリティ（REV-009）の確認】
 * 上の「口コミの総合評価入力」で、次のことを見る。
 * ・点数ごとに ★ と「5 段階中 3」などの文字が出る（文字は読み上げ用なので、E チームの CSS ができると画面からは消える）。
 * ・★ には aria-hidden="true" が付いている。
 * ・「選んでいる評価：5 段階中 3」の行は hidden なので、E チームの JavaScript ができるまでは見えない（F12 の Elements で見る）。
 *
 * 【口コミのコメント入力（REV-010）の確認】
 * ページの下の「口コミのコメント入力」で、次のことを見る（送信先はないので、送らずに見る）。
 * ・書く内容の案内と注意事項が、入力欄の上に出ている。
 * ・前の入力（2 行）が入っていて、文字数が「39 / 1000 文字」になっている（改行を 1 文字として数える）。
 * ・入力欄の下にエラーが出て、入力欄に aria-invalid="true" が付いている。
 * ・文字を入力しても、E チームの JavaScript ができるまでは、文字数は変わらない。
 * 同じページに 2 つ置くと id が重なるので、例は 1 つだけにしている。
 *
 * 【口コミのフォームエラー表示・キャンセル（REV-011）の確認】
 * ・ページの下の「口コミのフォームエラー表示・キャンセル」の「エラーで戻ってきたときの表示にする」を押す。
 *   押したあとは、ページを開いたときに、フォーカスがエラーの概要へ移る（リンクを押さずに開いたときは移さない）。
 * ・概要の見出しは「入力内容を確認してください（3 か所）」。「総合評価」のリンクで上の総合評価の 1 つ目の星へ、
 *   「コメント」のリンクで上のコメントの入力欄へ移る。項目にないエラーは、リンクなしで最後に出る。
 * ・「キャンセル」は、施設詳細（/facilities/1）へのリンクになっている。施設詳細の画面はまだないので、押すと 404 になる。
 * ・入力があるときの確認は、E チームの JavaScript ができるまで出ない。確認用モーダルの見た目は、
 *   F12 で開発者ツールの Console を開き「document.getElementById('review-discard').showModal()」で見る。
 *   「入力に戻る」で閉じ、「破棄して戻る」で /facilities/1 へ移動する。
 *
 * 【口コミの投稿・更新完了表示（REV-014）の確認】
 * ページの下の「口コミの投稿・更新完了表示」のリンクで、公開中・確認待ち・結果が分からない、と、投稿・更新を切り替えて見る。
 * ・見出しは「口コミを投稿しました」（更新では「口コミを更新しました」）で、説明の文に施設名「こもれびカフェ」が入る。
 * ・公開中・確認待ちでは「公開状態」が出る。確認待ちでは「施設の詳細画面にはまだ出ない」ことが書かれている。
 * ・結果が分からないときは、公開状態の代わりに、確認の方法の案内が出る（「もう一度投稿してください」は出ない）。
 * ・リンク：公開中は「施設の詳細で口コミを見る」（/facilities/1?tab=general#reviews）が先、マイページが後。
 *   確認待ちはマイページが先で、施設詳細のリンクに #reviews が付かない。結果が分からないときはマイページが先。
 * ・本番では完了の見出しへフォーカスが移るが、このページでは移さない（autofocus を false にしている）。
 * 施設詳細とマイページの画面はまだないので、押すと 404 の画面になる（リンク先の確認だけ）。
 *
 * 【口コミ画面の専門家評価画面への案内（REV-007）の確認】
 * ページの下の「口コミ画面の専門家評価画面への案内」で、まだ投稿していない専門家・投稿済みの専門家・専門家でない人の 3 つを見る。
 * リンクは「専門家評価を投稿する」と「自分の専門家評価を編集する」で、どちらも /expert-review?id=1001 へ行く。
 * 専門家でない人（資格の確認待ちを含む）のときは、何も出ない。
 *
 * 【ログイン案内・利用フロー表示（LOGIN-001）の確認】
 * ページの下の「ログイン案内・利用フロー表示」で、戻り先が口コミの投稿・施設詳細・なし・外部サイトの 4 つを見る。
 * 戻り先ごとに理由の文と流れが変わり、「ログイン」に aria-current="step" が付く。
 * 戻り先なしと外部サイト（//example.com）は、どちらもマイページへ移動する案内になる。ポイントの文は出ない。
 *
 * 【メールアドレス入力（LOGIN-003）の確認】
 * ページの下の「メールアドレス入力」で、空のときと、入力エラーで戻ったときの 2 つを見る。
 * 1 つ目を空のまま、または「abc」のまま「確認」を押すと、ブラウザーが止めて案内を出す（送られない）。
 * 2 つ目は、入力したメールアドレスが残り、欄の下にエラーが出て、入力欄に aria-invalid="true" が付く。
 *
 * 【パスワード入力（LOGIN-005）の確認】
 * ページの下の「パスワード入力」で、入力した文字が伏せ字になることを見る。
 * 1 つ目に入力して「送って戻る」を押すと、このページに戻り、メールアドレスは残るが、パスワードは空になる。
 * 2 つ目は、欄の下に未入力のエラーが出て、入力欄に aria-invalid="true" が付く。
 *
 * 【パスワード表示切替・再設定導線（LOGIN-006）の確認】
 * 上の「パスワード入力」の 2 つの欄で、「パスワードを忘れた場合」のリンクにマウスを乗せて、行き先の URL を見る。
 * 1 つ目（戻り先 /review?id=1001）は /password/forgot?redirect=%2Freview%3Fid%3D1001、2 つ目（戻り先なし）は
 * /password/forgot になる。切りかえのボタンは、E チームの JavaScript ができるまで hidden で見えない
 * （F12 の開発者ツールの Elements で、data-password-toggle のボタンに aria-pressed="false" が付いていることを見る）。
 *
 * 【新規会員登録画面への遷移（LOGIN-012）の確認】
 * ページの下の「新規会員登録画面への遷移」で、「新規会員登録」にマウスを乗せて、行き先の URL を見る。
 * 戻り先 /review?id=1001 は /register?redirect=%2Freview%3Fid%3D1001、戻り先なしと外部サイト（//example.com）は
 * /register になる。ログインしているときは何も出ない（このページはログインの仕組みがまだないので、いつも出る）。
 *
 * 【登録案内・利用フロー表示（REG-001）の確認】
 * ページの下の「登録案内・利用フロー表示」で、戻り先が口コミの投稿・お気に入り一覧・なし・外部サイトの 4 つを見る。
 * 戻り先ごとに、確認が済んだあとの文と流れが変わり、「新規会員登録」に aria-current="step" が付く。
 * 戻り先なしと外部サイト（//example.com）は、どちらもマイページへ移動する案内になる。
 * どの例にも、区分が口コミに表示されることと、資格の確認が済むまで専門家評価を投稿できないことの文が出る。
 *
 * 【登録後遷移先の引き継ぎ（REG-002）の確認】
 * ページの下の「登録後遷移先の引き継ぎ」で、3 つのフォームの「送って戻る」を押す。
 * 戻り先 /review?id=1001 のフォームは、URL に redirect=%2Freview%3Fid%3D1001 が付き、「送られた redirect」に出る。
 * 戻り先なしと外部サイト（//example.com）のフォームは、redirect が送られず、「送られた redirect：なし」になる。
 * 確認用なので GET で送っている（本番の登録のフォームは POST）。
 *
 * 【利用者カテゴリ選択（REG-006）の確認】
 * ページの下の「利用者カテゴリ選択」で、次のことを見る。
 * ・1 つ目は、どれも選ばれていない。選ばずに「送って戻る」を押すと、ブラウザーが止めて案内を出す。
 *   選んでから押すと、このページに戻り、選んだ区分が選ばれたままになる。
 * ・2 つ目は、選択肢にない値（admin）を渡しているので、どれも選ばれず、エラーが出て、ラジオボタンに aria-invalid="true" が付く。
 * ・F12 の開発者ツールの Elements で、専門家のラジオボタンに aria-describedby="register-category-expert-note" が付いていることを見る。
 *
 * 【有識者資格入力欄の表示切替（REG-007）の確認】
 * 上の「利用者カテゴリ選択」の 1 つ目のフォームの下に、「資格の登録」の枠が出る。
 * E チームの JavaScript ができるまでは、どの区分を選んでもいつも見える（JavaScript が動かないときと同じ表示）。
 * F12 の開発者ツールの Elements で、枠に data-register-expert-field="category"・data-register-expert-value="expert" が付き、
 * </body> の近くに id="register-expert-discard" の確認用モーダル（「入力した資格の情報を消しますか」）があることを見る。
 * Console で「document.getElementById('register-expert-discard').showModal()」を実行すると、確認用モーダルが開く。
 *
 * 【登録フォーム内エラー表示（REG-010）の確認】
 * ページの下の「登録フォーム内エラー表示」で、「入力の誤り」「システムのエラー」「両方」のリンクを押す。
 * 押したあとは、ページを開いたときに、フォーカスがエラーの概要へ移る（その位置まで画面が動く）。
 * 入力の誤りの一覧で「会員区分」のリンクを押すと、上の「利用者カテゴリ選択」の飼育者のラジオボタンへ移る
 * （ニックネームとメールアドレスの入力欄は、まだないので移らない）。リンクを押さずに開いたときは、フォーカスを移さない。
 *
 * 【既存会員ログイン画面への遷移（REG-015）の確認】
 * ページの下の「既存会員ログイン画面への遷移」で、「すでにアカウントをお持ちの方はログイン」にマウスを乗せて、行き先の URL を見る。
 * 戻り先 /review?id=1001 は /login?redirect=%2Freview%3Fid%3D1001、戻り先なしと外部サイト（//example.com）は
 * /login になる。ログインしているときは何も出ない（このページはログインの仕組みがまだないので、いつも出る）。
 *
 * 【マイページ見出し・会員向け案内（MEM-001）の確認】
 * ページの下の「マイページ見出し・会員向け案内」は、ログインしているときだけ出る。
 * そのまま開いたときは、何も出ない（見出しの下が空になる）ことを見る。
 * http://localhost:8765/pages/component_preview?previewLogin=1 で開くと（仮のログイン状態）、
 * 「MY PAGE」「マイページ」の見出しと、確認・管理できることの案内が出る。
 *
 * 【会員情報変更画面への導線（MEM-007）の確認】
 * ページの下の「会員情報変更画面への導線」も、ログインしているときだけ出る（previewLogin=1 で開く）。
 * 「会員情報を変更」にマウスを乗せて、行き先の URL が /member/edit であることを見る
 * （会員情報変更の画面はまだないので、押すと 404 の画面になる）。
 * F12 の開発者ツールの Elements で、リンクに aria-describedby="mypage-profile-edit-description" が付き、
 * 変更できる内容の説明の文を指していることを見る。
 *
 * 【パスワード変更導線（MEM-008）の確認】
 * ページの下の「パスワード変更導線」も、ログインしているときだけ出る（previewLogin=1 で開く）。
 * 「パスワードを変更」にマウスを乗せて、行き先の URL が /member/password であることを見る
 * （ログインしていない人向けの再設定 /password/forgot ではない。パスワード変更の画面はまだないので、押すと 404 の画面になる）。
 * F12 の開発者ツールの Elements で、リンクに aria-describedby="mypage-password-description" が付き、
 * 再設定との違いの説明の文を指していることを見る。
 *
 * 【愛犬プロフィール管理への導線（MEM-011）の確認】
 * ページの下の「愛犬プロフィール管理への導線」も、ログインしているときだけ出る（previewLogin=1 で開く）。
 * 登録済みは「愛犬情報を管理」、未登録は「愛犬を登録」になり、どちらも行き先の URL が /member/dog であることを見る
 * （愛犬プロフィール管理の画面はまだないので、押すと 404 の画面になる）。
 * 登録の状態が分からないとき（取り出しに失敗したとき）は、何も出ない。
 *
 * 【お気に入り一覧への導線（MEM-013）の確認】
 * ページの下の「お気に入り一覧への導線」も、ログインしているときだけ出る（previewLogin=1 で開く）。
 * 1 件以上と件数が分からないときは「お気に入りをすべて見る」が出て、行き先の URL が /favorites であることを見る
 * （お気に入り一覧の画面はまだないので、押すと 404 の画面になる）。0 件のときは何も出ない。
 *
 * 【各領域の取得失敗・空状態表示（MEM-016）の確認】
 * ページの下の「各領域の取得失敗・空状態表示」で、領域ごとに「まだない」と「読み込めなかった」の表示を見比べる。
 * ・「まだない」は「ありません」「登録されていません」の文、「読み込めなかった」は「読み込めませんでした」の文になり、
 *   見まちがえないことを見る。
 * ・お気に入りと口コミの「まだない」には「お店を探す」（/search）が出る。
 * ・「読み込めなかった」には「もう一度読み込む」が出て、押すとこのページを開き直す（URL の条件はそのまま）。
 *   最後の例（再読み込みしない）には出ない。
 * ・愛犬の「まだない」と、お気に入りの「読み込めなかった」は、previewLogin=1 で開くと、
 *   下に MEM-011・MEM-013 のリンクも出る（画面で組み合わせたときの見え方）。
 *
 * 【愛犬画像プレビュー（DOG-008）の確認】
 * ページの下の「愛犬画像プレビュー」のリンクで、写真を登録しているとき・していないときを切り替えて見る。
 * ・登録しているときは、写真（仮に cake-logo.png）と「今の写真」が出て、F12 の開発者ツールの Elements で、
 *   画像の alt が「こむぎの写真」になっていることを見る。
 * ・登録していないときは、共通の画像（dog-fallback.svg。まだないので画像は出ない）と「まだ写真が登録されていません」が出て、
 *   画像の alt が空（alt=""）になっていることを見る。
 * ・E チームの JavaScript ができるまでは、ファイルを選んでもプレビューは出ず、「保存する前にここで確認できません」の
 *   代わりの表示が出たままになる。プレビューの枠（data-image-preview）は hidden で隠れていて、
 *   data-image-preview-alt が「こむぎの新しい写真」（登録していないときは「愛犬の新しい写真」）になっていることを見る。
 *
 * 【マイページへ戻る（DOG-012）の確認】
 * ページの下の「マイページへ戻る」で、次のことを見る。
 * ・3 つの「マイページへ戻る」は、どれも行き先の URL が /mypage になっている
 *   （マイページの画面はまだないので、押すと 404 の画面になる）。
 * ・F12 の開発者ツールの Elements で、フォームがあるときの 2 つには data-discard-form="preview-dog-image-form" と
 *   data-discard-modal="dog-profile-discard" が付き、フォームがないときの 1 つには付いていないことを見る。
 * ・</body> の直前に、id="dog-profile-discard" の <dialog> が 1 つだけあることを見る。
 * ・入力があるときの確認は、E チームの JavaScript ができるまで出ない。確認用モーダルの見た目は、
 *   Console で「document.getElementById('dog-profile-discard').showModal()」を実行して見る。
 *   「入力に戻る」で閉じ、「破棄して戻る」で /mypage へ移動する。
 *
 * 【専門家評価の投稿対象・評価者情報表示（EXP-004）の確認】
 * ページの下の「専門家評価の投稿対象・評価者情報表示」で、すべてあるときと、画像・地域・認定がないときの 2 つを見る。
 * 2 つ目は、画像が共通の代替画像になり、「カフェ」だけ（「・」なし）と「〇〇 さんとして投稿します」が出る。
 *
 * 【専門家評価の 5 観点評価入力（EXP-006）の確認】
 * ページの下の「専門家評価の 5 観点評価入力」で、次のことを見る（送信先はないので、送らずに見る）。
 * ・安全性は 4、設備は 2 が選ばれていて、ほかは未選択になっている。
 * ・快適性と対応の下にエラーが出て、そのラジオボタンに aria-invalid="true" が付いている。
 * ・Tab で観点のまとまりへ移動し、矢印キーで点数を選べる。
 * 同じページに 2 つ置くと id とラジオボタンのまとまりが重なるので、例は 1 つだけにしている。
 *
 * 【専門家評価の専門家コメント入力（EXP-007）の確認】
 * ページの下の「専門家評価の専門家コメント入力」で、次のことを見る（送信先はないので、送らずに見る）。
 * ・書く内容の案内と注意事項が、入力欄の上に出ている。
 * ・前の入力（2 行）が入っていて、文字数が「34 / 1000 文字」になっている（改行を 1 文字として数える）。
 * ・入力欄の下にエラーが出て、入力欄に aria-invalid="true" が付いている。
 * ・文字を入力しても、E チームの JavaScript ができるまでは、文字数は変わらない。
 * id が重なるので、例は 1 つだけにしている。
 *
 * 【専門家評価の投稿キャンセル（EXP-008）の確認】
 * ・ページの下の「専門家評価の投稿キャンセル」の「キャンセル」は、施設詳細（/facilities/1）へのリンクになっている。
 *   施設詳細の画面はまだないので、押すと 404 の画面になる（リンク先の確認だけ）。
 * ・入力があるときの確認は、E チームの JavaScript ができるまで出ない。確認用モーダルの見た目は、
 *   F12 で開発者ツールの Console を開き「document.getElementById('expert-review-discard').showModal()」で見る。
 *   「入力に戻る」で閉じ、「破棄して戻る」で /facilities/1 へ移動する。
 *
 * 【専門家評価の投稿完了表示（EXP-011）の確認】
 * ページの下の「専門家評価の投稿完了表示」のリンクで、公開中・確認待ち・結果が分からない、と、投稿・更新を切り替えて見る。
 * ・公開中・確認待ちでは「公開状態」が出る。確認待ちでは「施設の詳細画面にはまだ出ない」ことが書かれている。
 * ・結果が分からないときは、公開状態の代わりに、確認の方法の案内が出る（「もう一度投稿してください」は出ない）。
 * ・本番では完了の見出しへフォーカスが移るが、このページでは移さない（autofocus を false にしている）。
 *
 * 【専門家評価の投稿完了後の遷移（EXP-012）の確認】
 * 上の「専門家評価の投稿完了表示」の中の 2 つのリンクを、公開状態を切り替えて見る。
 * ・公開中：「施設の詳細で専門家評価を見る」（/facilities/1?tab=expert#reviews）が先、マイページが後。
 * ・確認待ち：「マイページで受付状態を確認する」が先。施設詳細のリンクは「施設の詳細画面に戻る」で、#reviews が付かない。
 * ・結果が分からない：マイページで確認するリンクが先、施設の詳細画面で確認するリンクが後。
 * 施設詳細とマイページの画面はまだないので、押すと 404 の画面になる（リンク先の確認だけ）。
 *
 * 【店頭用QRコード生成・保存（SHOP-004）の確認】
 * ページの下の「店頭用QRコード」のリンクで、公開・休業・下書き・非公開・施設 ID なし、を切り替えて見る。
 * ・「施設のページの URL」が http://localhost:8765/facilities/1 の完全な URL になっている。
 *   localhost で開いているので、「開発用のパソコンの中でしか開けません」の注意が出る。
 * ・休業では休業中の注意、下書き・非公開では「公開されていません」の注意が出る。公開では状態の注意は出ない。
 * ・施設 ID なしでは、「施設 ID」と読み取れないときの案内が出ない。
 * ・E チームの JavaScript ができるまでは、QR コードと「PNG 画像を保存」は隠れたままで、
 *   「QR コードを表示できませんでした。」の代わりの表示が出る。QR コードにする URL は、
 *   F12 の開発者ツールで data-qr-url を見る（「施設のページの URL」と同じ値になっている）。
 *
 * 【管理メニュー・画面切り替え（SHOP-006）の確認】
 * ページの下の「管理メニュー」で、次のことを見る。
 * ・7 つの項目が、ダッシュボード、施設情報・営業時間、犬の同伴条件、写真、届いた評価、店頭用QRコード、
 *   運営からのお知らせ、の順に並ぶ。
 * ・各項目のリンク先が /manage/1（ダッシュボード）、/manage/1?section=info のようになっている。
 *   施設管理の画面はまだないので、押すと 404 の画面になる（リンク先の確認だけ）。
 * ・上の「選ぶ項目を切り替える」のリンクで項目を変えると、その項目にだけ aria-current="page" が付く。
 *   正しくない値（section=unknown）のときは、ダッシュボードが選ばれる。
 * ・「届いた評価」に 6 件、「運営からのお知らせ」に 2 件が出る。
 * ・Tab キーで項目を順に移動できる。開け閉めのボタンは、E チームの JavaScript ができるまで隠れたまま。
 *
 * 【運営管理画面の管理メニュー（ADM-002）の確認】
 * ページの下の「運営管理画面の管理メニュー」で、次のことを見る。
 * ・5 つの項目が、ホーム、施設、会員・有識者、口コミ・通報、お知らせ、の順に並ぶ。
 * ・各項目のリンク先が /admin、/admin/facilities、/admin/users、/admin/reviews、/admin/notices になっている。
 *   運営管理の画面はまだないので、押すとエラーの画面になる（リンク先の確認だけ）。
 * ・「選ぶ項目を切り替える」のリンクで項目を変えると、その項目にだけ aria-current="page" が付く。
 *   「指定なし」では、このページは管理画面ではないので、どの項目にも付かない。
 * ・「権限を切り替える」で「施設とお知らせだけ」にすると、ホーム・施設・お知らせの 3 つだけが出る。
 *   そのとき「会員・有識者」を選んでいても、どの項目にも aria-current が付かない。
 * ・Tab キーで項目を順に移動できる。開け閉めのボタンは、E チームの JavaScript ができるまで隠れたまま。
 *
 * 【資格申請確認への導線（ADM-008）の確認】
 * ページの下の「資格申請確認への導線」で、次のことを見る。
 * ・1 つ目：「資格の確認」の札、「けんじ さん（ドッグインタープリター 3級）」、申請日 2026.10.19
 *   （UTC の 10/18 18:30 を日本時間で表示）、状態「確認待ち」、「確認する」が出る。
 * ・2 つ目：名前の <b> がそのまま文字で出る（HTML が動かない）。資格の名前がないので「（1級）」だけ、
 *   申請日がないので「—」が出る。
 * ・認定番号とメールアドレスは、どちらにも出ない。
 * ・「確認する」のリンク先が /admin/users?application=12、/admin/users?application=15 になっている。
 *   会員管理の画面はまだないので、押すとエラーの画面になる（リンク先の確認だけ）。
 * ・「確認する」のリンクの文字に「（けんじ さんの資格申請）」が入っている（E チームの CSS で見た目だけ隠す予定）。
 *
 * 【通報確認への導線（ADM-009）の確認】
 * ページの下の「通報確認への導線」で、次のことを見る。
 * ・1 つ目：「評価への通報」の札、「こもれびカフェの一般口コミ」、本文の先頭 40 文字と「…」（改行は空白になる）、
 *   理由「個人情報が含まれている、不適切な表現が含まれている」（同じ理由は 1 回だけ）、
 *   受付日時 2026.10.20 14:05（UTC の 05:05 を日本時間で表示）、通報 2件、「確認する」が出る。
 * ・2 つ目：投稿の種類がないので「やまの葉カフェの評価」。本文の抜粋は出ず、受付日時は「—」。
 * ・通報者と投稿者の名前は、どちらにも出ない。
 * ・「確認する」のリンク先が /admin/reviews?report=31、/admin/reviews?report=32 になっている。
 *   口コミ・通報管理の画面はまだないので、押すとエラーの画面になる（リンク先の確認だけ）。
 *
 * 【お知らせ作成ショートカット（ADM-011）の確認】
 * ページの下の「お知らせ作成ショートカット」で、次のことを見る。
 * ・作成権限がある管理者の例にだけ「お知らせを作成」のリンクが出て、リンク先が /admin/notices/add になっている。
 *   お知らせ管理の画面はまだないので、押すとエラーの画面になる（リンク先の確認だけ）。
 * ・作成権限がない管理者の例と、渡し忘れた例には、何も出ない（F12 で見ると、枠の div の中が空）。
 *
 * 【施設基本情報・営業時間入力（SHOP-008）の確認】
 * ページの下の「施設基本情報・営業時間入力」で、次のことを見る（送信先はないので、送らずに見る）。
 * ・施設名・カテゴリ・紹介文に前の入力が入っていて、紹介文の文字数が「40 / 300 文字」になっている（改行を 1 文字として数える）。
 * ・開店時刻が 10:00、閉店時刻が 18:00、定休日は水曜日だけが選ばれている。
 * ・施設名と定休日の下にエラーが出て、施設名の入力欄に aria-invalid="true" が付いている。
 * ・URL に facilityEmpty=1 を付けると、新しい施設のように、すべて空・未選択になる（カテゴリは「選んでください」）。
 * id が重なるので、例は 1 つだけにしている。
 *
 * 【連絡先・アクセス・バリアフリー入力（SHOP-009）の確認】
 * ページの下の「連絡先・アクセス・バリアフリー入力」で、次のことを見る（上の SHOP-008 と同じフォームの続き）。
 * ・電話番号が 03-0000-1001、予算が 1,000～1,500円、アクセスは空になっている。どれも「（任意）」と文字数の案内が出る。
 * ・バリアフリーは、車いす対応トイレが「あり」、エレベーターが「なし」、補助犬向け案内が「未確認」
 *   （渡した値が正しくないので、未確認になる）。
 * ・電話番号とエレベーターの下にエラーが出て、aria-invalid="true" が付いている。
 * ・URL に facilityEmpty=1 を付けると、文字の項目は空、バリアフリーは 3 つとも「未確認」になる。
 *
 * 【施設写真選択・アップロード（SHOP-012）の確認】
 * ページの下の「施設写真選択・アップロード」のリンクで、写真あり・既定の写真・写真なし・エラーありを切り替えて見る。
 * ・「今の写真」に、渡した写真が出る。写真なしでは共通の画像と「まだ写真が登録されていません」、
 *   既定の写真では「写真はイメージです」と「運営が用意した写真」の文が出る。
 * ・ファイルの欄では、PNG・JPEG・WebP だけを選べる（accept）。
 * ・エラーありでは、ファイルの欄と権利の確認の下にエラーが出て、aria-invalid="true" が付き、権利の確認はチェックされたまま。
 * ・E チームの JavaScript ができるまでは、プレビューは出ず、「保存する前にここで確認できません」の代わりの表示が出る。
 * ・「この写真を保存する」を押すと、このページに送られるだけで、保存はされない（ブラウザーの必須の確認は見られる）。
 *
 * 【施設写真アップロード（FAC-011）の確認】
 * 上と同じ「施設写真選択・アップロード（SHOP-012・FAC-011）」の、「運営管理者の施設登録・編集画面（FAC-011）」の
 * リンクで切り替えて見る（URL に photoVariant=admin が付く）。ファイルの欄・プレビュー・エラーは SHOP-012 と同じ。
 * ・説明の文に「施設管理者のダッシュボード」と「施設から届いた写真を載せるときに使います」が出る。
 * ・権利の確認が「施設（または撮影した人）から、この写真を掲載する許可を得ていることを確認しました（必須）」になり、
 *   説明に「インターネットで見つけた写真や、ほかのサイトの写真は使えません」が出る。
 * ・写真なしでは「運営が用意した素材を代表画像にすることもできます」、既定の写真では「施設の写真を保存すると、
 *   この写真と入れかわります」が足される。
 * ・エラーありでも、「今の写真」には登録済みの写真がそのまま出る（FAC-011「エラー時：登録済み画像を維持」）。
 *
 * 【利用者側公開画面確認（SHOP-013）の確認】
 * ページの下の「利用者側公開画面確認」のリンクで、公開・休業・下書き・非公開を切り替えて見る。
 * ・「公開ページを確認」は /facilities/1 へのリンクで、押すと新しいタブで開く（施設詳細の画面はまだないので 404 になる）。
 * ・画面上部（header）だけ、休業では「休業中です。…」、下書き・非公開では「公開されていません。…」の案内が出る。
 *   公開のときと、ダッシュボード・各編集画面（inline）では、案内は出ない。
 * ・「（新しい画面で開きます）」は読み上げ用。E チームの CSS ができると、画面からは消える。
 *
 * 【施設登録・編集画面の入力（FAC-002～FAC-005）の確認】
 * ページの下の「施設登録・編集画面の入力（FAC-002～FAC-005）」のリンクで、編集・編集（年中無休）・新規登録・
 * エラーありを切り替えて見る。
 * ・編集：施設 ID に「K7M2QX」と「変更できません」の案内が出る（入力欄ではなく、文字だけ）。
 *   施設名・カテゴリ・紹介文に前の入力が入っていて、公開状態は「休業」が選ばれている。
 *   営業時間は「確認済み」、10:00～18:00、定休日は「定休日あり」で水曜日が選ばれている。
 *   所在地は東京都・渋谷区・道玄坂…、緯度 35.658034・経度 139.701636 で、「地図で確認」のリンクが出る
 *   （押すと Google マップが新しい画面で開き、渋谷駅の近くにピンが立つ）。電話番号・予算・アクセスも入っている。
 *   バリアフリーは「あり」「なし」「未確認」、確認情報は 2026-06-10・運営で、1 年以内なので注意は出ない。
 *   最終確認日のカレンダーでは、今日より後の日付を選べない。
 * ・編集（年中無休）：営業時間は「確認済み」、08:00～22:00、定休日は「年中無休」で、曜日はどれも選ばれていない。
 *   都道府県は、数（20）で渡しても「長野県」が選ばれ、緯度・経度は 36.348・138.597 になっている。
 *   バリアフリーの確認情報は 2025-10-01・施設で、「最終確認から 1 年以上たっています。…」の注意が出る。
 * ・新規登録：施設 ID は「登録すると、自動で発行されます。…」になり、ほかは空で、公開状態は「下書き」、
 *   営業時間は「未確認」が選ばれ、定休日の「定休日あり」「年中無休」はどちらも選ばれていない。
 *   都道府県は「選んでください」で、「地図で確認」の代わりに「緯度・経度を正しく入れて保存すると…」の案内が出る。
 *   バリアフリーは 3 つとも「未確認」、確認情報は空（確認者は「選んでください」）。
 * ・エラーあり：施設名・公開状態・閉店時刻・定休日の種類・都道府県・市区町村・経度・車いす対応トイレ・
 *   最終確認日・確認者の下にエラーが出て、aria-invalid="true" が付く。
 *   選んだ値（公開、確認済み、年中無休と月曜日）は、そのまま残っている。
 *   都道府県は正しくない値（99）を渡しているので「選んでください」になり、経度が範囲の外なので「地図で確認」は出ない。
 *   正しくない値（トイレの maybe、ない日付 2026-02-30、確認者の admin）は、未確認・空・「選んでください」になる。
 * ・公開状態の選択肢は、下書き・公開・休業・非公開の 4 つ（削除はない）。下に、それぞれの見え方の説明が出る。
 * ・営業時間の「確認済み」「未確認」の下にも、利用者からの見え方の説明が出る。
 * ・この例を出している間は、上の SHOP-008・SHOP-009 の入力欄は出ない（id が重なるため）。
 *
 * 【犬の同伴条件入力（FAC-007・FAC-008）の確認】
 * ページのいちばん下の「犬の同伴条件入力（FAC-007・FAC-008）」のリンクで、入力あり・新規登録・エラーありを切り替えて見る。
 * ・犬の体格（小型犬・中型犬・大型犬）と利用できる場所（店内・テラス席・個室）は「対応・条件付き・非対応・未確認」、
 *   犬用の設備（ドッグラン・水飲み場・足洗い場・ドッグメニュー）は「あり・なし・未確認」、
 *   リードは「常に着用・店内は着用・不要・未確認」から選べる。
 * ・入力あり（何も付けないとき）：小型犬・中型犬は対応、大型犬は条件付き、店内・テラス席は対応、個室は非対応、
 *   ドッグランはなし、水飲み場・ドッグメニューはあり。足洗い場は正しくない値を渡しているので「未確認」。
 *   リードは「店内は着用」。施設ルールは 2 行で、文字数は「36 / 300 文字」（改行を 1 文字として数える）。
 *   注意事項の <b> は太字にならず、そのまま文字で出る。
 * ・新規登録：すべて「未確認」が選ばれている（「非対応」「なし」「不要」にはならない）。施設ルール・注意事項は空で「0 / 300 文字」。
 * ・エラーありでは、「犬の体格」の説明の下にまとまり全体のエラー、店内・ドッグラン・リード・施設ルール・注意事項の下に
 *   項目のエラーが出て、aria-invalid="true" が付く。ドッグランは、設備にない値（条件付き）を渡しているので「未確認」、
 *   リードも選択肢にない値なので「未確認」。施設ルール・注意事項は、送った文がそのまま残っている
 *   （注意事項は 306 文字で、画面の上限より長いが、送られた値として残す。文字数は「306 / 300 文字」）。
 *
 * 【既定写真素材選択（FAC-010）の確認】
 * ページのいちばん下の「既定写真素材選択（FAC-010）」のリンクで、5 つの場合を切り替えて見る。
 * ・素材（カフェ・レストラン・宿泊施設・公園・犬と人）が、ラジオボタンで 1 つだけ選べる。
 *   素材の画像は、E チームが webroot/img/stock/ に用意するまで出ない（名前だけが出る）。
 * ・まだ選んでいない：どれも選ばれておらず、大きなプレビューは隠れている（hidden）。施設のカテゴリはカフェなので、
 *   カフェが先頭で「おすすめ」が付く。
 * ・選んである（カフェ）：カフェが選ばれ、大きなプレビューに「選んでいる素材：カフェ」が出る。
 * ・カテゴリが公園：公園が先頭で「おすすめ」が付く。
 * ・施設の写真がある：素材は出ず、「施設の写真が登録されているので、素材は選べません。…」だけが出る。保存のボタンもない。
 * ・エラーあり：ファイルの場所（../../config/app_local.php）を渡しても、どれも選ばれない。素材の下にエラーが出て、
 *   ラジオボタンに aria-invalid="true" が付く。
 * ・何も選ばずに「この素材を保存する」を押すと、ブラウザーが「選んでください」と止める（required）。
 *
 * 【公開ページ・登録内容確認（FAC-012）の確認】
 * ページのいちばん下の「公開ページ・登録内容確認（FAC-012）」で、公開状態ごとのリンクを並べて見る。
 * ・新規登録：リンクはなく、「施設を保存すると、ここから登録内容を確認できます。…」だけが出る。
 * ・下書き・非公開：「登録内容を確認」で、リンク先は /admin/facilities/preview/1（D チームが作る確認用の入口の案）。
 *   説明に「下書き（非公開）のため、利用者には表示されていません。…」が出る。
 * ・公開・休業：「公開ページを確認」で、リンク先は /facilities/1。休業では「休業中として表示されます。…」が出る。
 * ・どのリンクも新しい画面で開く（target="_blank" rel="noopener"）。まだ画面がないので 404 になる。
 * ・「未保存の変更は確認画面に反映されません。…」は hidden で隠れている（E チームの JavaScript で、入力を変えたら出る）。
 * ・「確認画面の上部の帯」の下書き・非公開のリンクで、帯の文を切り替えて見る。下書きでは「下書きの確認（公開されていません）」と
 *   「最後に保存した日時：2026年12月1日 14:30」、非公開では「非公開の施設の確認（公開されていません）」が出る（日時はない）。
 *
 * 【お気に入りボタンの初期表示（FAV-003）の確認】
 * ページのいちばん下の「お気に入りボタンの初期表示（FAV-003）」で、施設詳細用（detail）とカード用（card）の
 * それぞれで、未登録・登録済み・操作不可の 3 つを見る。
 * ・未登録は「お気に入りに追加」、登録済みは「お気に入りを解除」の文字になる（card では文字は読み上げ用。
 *   E チームの CSS ができるまでは、card でも文字が見える）。
 * ・F12 の開発者ツールで、どの状態でも、登録のフォーム（action が /favorites/add・method が post）と
 *   解除のフォーム（action が /favorites/delete。隠し項目の _method が DELETE）と操作不可の表示の 3 つがあり、
 *   今の状態のもの以外に hidden が付いていることを見る。どちらのフォームも facility_id は 1001。
 * ・押すと送られるが、お気に入りの画面（Controller）はまだないので、404 の画面になる。
 * ・操作不可は、ボタンを押しても何も起きない（aria-disabled="true"）。下に「お気に入りの状態を読み込めませんでした。」と
 *   「再読み込み」のリンクが出て、リンク先は今のページ（/pages/component_preview）になる。
 * ・読み上げ用の文字（visually-hidden）に「：こもれびカフェ（未登録）」などが入っていることを、開発者ツールで見る。
 *
 * 【お気に入り状態の画面内同期（FAV-005）の確認】
 * ページのいちばん下の「お気に入り状態の画面内同期（FAV-005）」に、同じ施設（id 1002）のボタンが、施設詳細用と
 * カード用で 2 つある。E チームの JavaScript ができるまでは、成功したときに JavaScript がする hidden の付けかえを、
 * Console で次のように試せる（登録済みにする例。未登録にするなら added を none に、delete を add にかえる）。
 *
 *     document.querySelectorAll('[data-favorite-button][data-favorite-facility="1002"]').forEach((el) => {
 *         el.dataset.favoriteState = 'added';
 *         el.querySelectorAll('[data-favorite-action], [data-favorite-unavailable]').forEach((part) => {
 *             part.hidden = part.dataset.favoriteAction !== 'delete';
 *         });
 *     });
 *
 * ・2 つのボタンが両方とも「お気に入りを解除」に変わり、施設 1001 のボタンは変わらないことを見る。
 * ・一覧で行を消す動き（data-favorite-list など）は、お気に入り一覧の画面（FAV-007〜FAV-009）を作ってから確認する。
 *
 * 【公開中のお気に入り施設表示（FAV-007）の確認】
 * ページのいちばん下の「公開中のお気に入り施設表示（FAV-007）」に、カードが 3 枚並ぶ。
 * ・1 枚目（こもれびカフェ）：画像、「東京都 渋谷区」「カフェ」、施設名、「専門家 4.3」「一般 3.0」（3 は 3.0 と出る）。
 * ・2 枚目（はるいろガーデン）：既定の写真（「写真はイメージです」）、専門家評価がないので「専門家 未評価」と出る。
 *   一般評価に 0 を渡しているが、1〜5 の数ではないので、0.0 ではなく「未評価」と出る。
 * ・3 枚目（森のよりみちロッジ）：画像・地域・カテゴリがないとき。代替画像が出て、地域とカテゴリの行は出ない。
 *   評価は、文字の "4.55" が「4.6」、5 が「5.0」と、小数 1 けたにそろって出る。
 * ・施設名と「詳細を見る」のリンク先が /facilities/（施設の id）であることを見る（施設詳細の画面はまだないので 404 になる）。
 * ・どのカードも、お気に入りのボタンは「お気に入りを解除」（登録済み）で出る。
 * ・開発者ツールで、一覧の <ul> に data-favorite-list、各 <li> に data-favorite-item が付いていることを見る。
 *   Console で次を実行すると、解除に成功したときに E チームの JavaScript がする「行を消す」を試せる。
 *
 *     document.querySelector('[data-favorite-list] [data-favorite-facility="2002"]').closest('[data-favorite-item]').remove();
 *
 * 【休業・非公開施設の表示（FAV-008）の確認】
 * ページのいちばん下の「休業・非公開施設の表示（FAV-008）」に、施設の状態ごとのカードが 4 枚並ぶ。
 * ・休業（みなとテラスキッチン）：通常のカードに「休業中」の印が出る。施設名と「詳細を見る」のリンクはあり、
 *   読み上げ用の文字に「（休業中）」が付く。
 * ・非公開（id 3002）・削除（id 3003）・状態の指定なし（id 3004）：どれも「現在表示できない施設」の見出しと、
 *   「この施設は現在公開されていないため、…お気に入りから解除できます。」と、文字の見える「お気に入りを解除」のボタンだけが出る。
 *   施設名（例では「ひみつの施設」を渡している）・画像・地域・カテゴリ・評価・施設詳細へのリンクは出ない。
 *   ページのソースで「ひみつの施設」を検索して、どこにも出ていないことを見る。
 *
 * 【お気に入り 0 件表示・施設検索導線（FAV-009）の確認】
 * ページのいちばん下の「お気に入り 0 件表示・施設検索導線（FAV-009）」で見る。
 * ・「お気に入りが 0 件のとき」：「お気に入りはまだありません。」「検索結果や施設の詳細の画面で、…追加できます。」と
 *   「お店を探す」のリンク（/search）が出る。開発者ツールで、一覧の <ul> に hidden が付いていることを見る。
 * ・「1 件あって、ほかのページにもあるとき」：カードが 1 枚出て、0 件の表示は hidden で隠れている。
 *   Console で次を実行すると、解除に成功して行がなくなったときに E チームの JavaScript がする切りかえを試せる。
 *   「このページのお気に入りは、すべて解除しました。」と「お気に入り一覧を読み込み直す」（/favorites）が出る。
 *
 *     const list = document.querySelector('[data-favorite-facility="4001"]').closest('[data-favorite-list]');
 *     list.querySelector('[data-favorite-item]').remove();
 *     list.hidden = true;
 *     const empty = list.nextElementSibling;
 *     empty.hidden = false;
 *     empty.focus();
 *
 * ・ほかの一覧（FAV-007・FAV-008 の例）にも、0 件の表示が hidden で隠れて入っている（画面には出ない）。
 *
 * 【通知の確認（NOTICE-001〜005）】
 * ・ページを開くたびに、成功・警告・エラー・案内の Flash を出す（Controller の $this->Flash->success() などと同じ経路）。
 *   成功・警告・エラーはヘッダーの下の共通通知領域（templates/element/toast_region.php）に、案内は <main> の中に出る。
 * ・E チームの CSS と JavaScript ができるまでは、色や位置は付かず、閉じるボタンも隠れたまま（hidden）。
 *   自動で閉じる、3 件まで、といった動きも、E チームの JavaScript ができてから確認する。
 * ・エラーの通知の「該当する項目へ移動」を押すと、下の「メールアドレス」の入力欄へ移動する。
 * ・画面内通信の通知（ひな形の複製）は、E チームの JavaScript がする処理を、Console で次のように試せる。
 *
 *     const toast = document.querySelector('[data-toast-template="success"]').content.firstElementChild.cloneNode(true);
 *     toast.querySelector('[data-toast-message]').textContent = '画面内通信の成功の例です。';
 *     document.querySelector('[data-toast-list="status"]').append(toast);
 *
 *   警告・エラーは、"success" を "warning"・"error" に、"status" を "alert" にかえる。
 */

use App\View\AdminSections;
use App\View\BarrierFree;
use App\View\BusinessHours;
use App\View\CredentialStatuses;
use App\View\DogConditions;
use App\View\FacilityStatuses;
use App\View\NoticeMessages;
use App\View\ReportReasons;
use App\View\ReviewCategories;
use App\View\ReviewTabs;
use App\View\ShopSections;
use App\View\StockPhotos;

// 確認用の Flash。ふつうは Controller（D チーム）が書くが、ここでは確認のために画面のファイルから入れている。
// レイアウト（templates/layout/default.php）は、このファイルのあとに作られるので、ここで入れた Flash がそのまま出る。
$this->getRequest()->getSession()->write('Flash.flash', [
    [
        'message' => '保存しました。（成功の例）',
        'key' => 'flash',
        'element' => 'flash/success',
        'params' => [],
    ],
    [
        'message' => NoticeMessages::INVALID,
        'key' => 'flash',
        'element' => 'flash/error',
        'params' => ['target' => 'preview-email'],
    ],
    [
        'message' => NoticeMessages::SESSION_EXPIRED,
        'key' => 'flash',
        'element' => 'flash/error',
        'params' => ['action' => ['label' => 'ログインする', 'url' => '/login']],
    ],
    [
        'message' => '<b>注意</b>の例です。HTML は動かず、そのまま文字で出ます。',
        'key' => 'flash',
        'element' => 'flash/warning',
        'params' => [],
    ],
    [
        'message' => '案内の例です。（案内は、まだ共通通知領域に移していません）',
        'key' => 'flash',
        'element' => 'flash/info',
        'params' => [],
    ],
]);

$this->append('modals', $this->element('modal', [
    'id' => 'modal-preview',
    'title' => 'モーダルの確認',
    'description' => '共通モーダルの表示確認用です。',
    'body' => '<p>ここにモーダルの本文が表示されます。</p>',
    'actions' => $this->element('modal_actions'),
    'kind' => 'view',
]));
?>
<h1>共通部品の確認ページ</h1>

<h2>モーダル</h2>
<p>ブラウザーの開発者ツールからモーダルを開きます。</p>

<h2>入力エラーの移動先</h2>
<p>エラーの通知の「該当する項目へ移動」を押すと、この入力欄へ移動します。</p>
<label for="preview-email">メールアドレス</label>
<input type="email" id="preview-email" aria-invalid="true" aria-describedby="preview-email-error">
<p id="preview-email-error">メールアドレスの形で入力してください。（項目の近くのエラーの例）</p>

<h2>外部の機能の部品</h2>
<p>JavaScript がまだないので、代わりの表示だけが出ます（「現在地を使う」ボタンは隠れたまま）。</p>
<?= $this->element('external_feature', [
    'id' => 'preview-location',
    'feature' => 'location',
    'label' => '現在地から探す（確認用）',
    'content' => '<button type="button" data-external-start>現在地を使う</button>',
    'fallback' => '<p>地域を選んで探すこともできます。（代わりの表示の例）</p>',
    'keepFallback' => true,
    'loadingMessage' => '現在地を確認しています…',
    'messages' => [
        'success' => '現在地の周辺を表示しています。',
        'denied' => '位置情報の利用が許可されていません。ブラウザーの設定で許可するか、地域を選んで探してください。',
        'failed' => '現在地を確認できませんでした。地域を選んで探してください。',
    ],
]) ?>

<h2>口コミセクション（RLS-001）</h2>
<p>
    施設詳細の口コミ領域です。外わく（見出し「みんなの評価」と #reviews）は facility_reviews.php（DTL-020）を使っています。
    評価概要の場所には、仮の文字を入れています。
    <a href="#reviews">口コミ領域へ移動する（直接表示の確認）</a>
</p>
<p>
    タブ（RLS-007）：URL に ?tab= がないときは、専門家評価を開きます（C チーム決定事項 9）。
    タブを押すと ?tab=general#reviews のようにページを読み直して、選んだタブを開きます。
</p>
<p>
    カテゴリの絞り込み（RLS-008）：一般口コミのタブの中にあります。押すと ?tab=general&amp;category=owner#reviews のように
    ページを読み直します。タブを切り替えても、選んだカテゴリは URL に残ります。
</p>
<p>
    一般口コミのカード（RLS-010）：見本の 3 件を表示します。「ゆき」さんの口コミは、ログインしている本人の投稿の例です
    （「あなたの口コミ」と「編集する」）。「たかし」さんの口コミは、更新ありの例です。
</p>
<p>
    通報（RLS-014）：未ログインのときは、「通報する」がログイン画面へのリンクになります。
    URL に previewLogin=1 を付けると、仮のログイン状態になり、「通報する」は通報モーダルを開くボタンになります
    （E チームの JavaScript ができるまでは hidden で隠れています。モーダルは Console で
    document.getElementById('report-9002').showModal() や document.getElementById('report-expert-8002').showModal() で開けます）。
</p>
<p>
    投稿の案内（RLS-016）：口コミ領域の一番下にあります（0 件のときは、0 件の表示の中にも出ます）。
    未ログインは「ログインして口コミを投稿する」です。previewLogin=1 でログイン中、さらに previewExpert=1 で専門家、
    previewPosted=1 で投稿済み（編集の案内）、previewClosed=1 で投稿できない施設の表示になります。
</p>
<p>
    専門家評価のカード（RLS-011）：見本の 2 件を表示します。「佐藤 あおい」さんの評価は、本人の評価の例です。
    「田中 けん」さんの評価は、設備の点数がない（未評価）例です。
</p>
<p>
    0 件の表示（RLS-009）：一般口コミで「犬アレルギー」を選ぶと「絞り込みに一致しない」の表示に、
    URL に previewEmpty=1 を付けると未投稿の表示に、previewError=1 を付けると読み込めなかったときの表示になります。
</p>
<?php
// 確認用の一般口コミ（仮のデータ）。ふつうは B チームが取り出し、D チームの Controller が渡す。
$previewGeneralReviews = [
    [
        'id' => 9001,
        'nickname' => 'ゆき',
        'category' => 'owner',
        'rating' => 5,
        'body' => "スタッフの方がすぐに水を用意してくれて、こむぎも落ち着いて過ごせました。\nテラス席は日陰が多く、夏でも安心です。",
        'created' => new DateTimeImmutable('2026-10-18 03:00:00', new DateTimeZone('UTC')),
        'is_edited' => false,
        'dog' => ['breed' => 'トイプードル', 'size' => '小型犬'],
    ],
    [
        'id' => 9002,
        'nickname' => 'たかし',
        'category' => 'non_owner',
        'rating' => 4,
        'body' => '犬連れの方が多めですが、席の間隔が広くて気になりませんでした。',
        'created' => new DateTimeImmutable('2026-09-17 05:30:00', new DateTimeZone('UTC')),
        'modified' => new DateTimeImmutable('2026-09-20 01:00:00', new DateTimeZone('UTC')),
        'dog' => null,
    ],
    [
        'id' => 9003,
        'nickname' => 'ken_w',
        'category' => 'owner',
        'rating' => 1,
        'body' => '混雑していて、入口で少し待ちました。',
        'created' => new DateTimeImmutable('2026-10-15 09:00:00', new DateTimeZone('UTC')),
    ],
];
// 確認用の専門家評価（仮のデータ）。「佐藤 あおい」さんは、ログインしている本人の評価の例。
$previewExpertReviews = [
    [
        'id' => 8001,
        'nickname' => '佐藤 あおい',
        'certification' => '認定2級',
        'scores' => ['safety' => 5, 'comfort' => 4, 'cleanliness' => 5, 'facilities' => 4, 'service' => 4],
        'overall' => 4.4,
        'body' => '通路が広く、大型犬でも他の席の犬と距離を取りやすい配置です。水の器は入口近くにあり、到着してすぐ休ませられます。',
        'modified' => new DateTimeImmutable('2026-10-19 02:00:00', new DateTimeZone('UTC')),
    ],
    [
        'id' => 8002,
        'nickname' => '田中 けん',
        'certification' => '認定1級',
        // 設備の点数がない例（「未評価」と表示する）
        'scores' => ['safety' => 4, 'comfort' => 4, 'cleanliness' => 5, 'service' => 5],
        'overall' => 4.5,
        'body' => '床が滑りにくく、シニア犬でも歩きやすい店内です。エレベーターがないため、2階席を希望する場合は事前確認を。',
        'modified' => new DateTimeImmutable('2026-10-18 06:00:00', new DateTimeZone('UTC')),
    ],
];
// 新しい順（ふつうは B チームが取り出すときに並べる）
usort($previewGeneralReviews, fn(array $a, array $b): int => $b['created'] <=> $a['created']);
$previewRequest = $this->getRequest();
// 確認用の仮のログイン状態（previewLogin=1 のときだけ）。ふつうはログインの仕組み（D チーム）が identity を入れる。
// ヘッダー（レイアウト）も、このあとに作られるので、ログイン中の表示になる。
if ($previewRequest->getQuery('previewLogin') === '1') {
    $this->setRequest($previewRequest->withAttribute('identity', ['id' => 1, 'nickname' => 'ゆき']));
}
$previewFailed = $previewRequest->getQuery('previewError') === '1';
// 投稿の案内に渡す値（ふつうは D チームが判定して渡す）
$previewPostOptions = [
    'facilityId' => 1001,
    'isExpert' => $previewRequest->getQuery('previewExpert') === '1',
    'hasReview' => $previewRequest->getQuery('previewPosted') === '1',
    'hasExpertReview' => $previewRequest->getQuery('previewPosted') === '1',
    'closedReason' => $previewRequest->getQuery('previewClosed') === '1'
        ? '休業中のため、新しい口コミは受け付けていません。' : null,
];
if ($previewRequest->getQuery('previewEmpty') === '1') {
    $previewGeneralReviews = [];
    $previewExpertReviews = [];
}
$previewExpertCards = [];
foreach ($previewExpertReviews as $previewReview) {
    $previewExpertCards[] = $this->element('expert_review_card', [
        'review' => $previewReview,
        'isOwn' => $previewReview['id'] === 8001,
        'editUrl' => '/expert-review?id=1001',
        'canReport' => $previewReview['id'] !== 8001,
    ]);
}
$previewExpertContent = $previewFailed || $previewExpertCards === []
    ? $this->element('review_empty', ['type' => 'expert', 'failed' => $previewFailed])
    : $this->element('review_card_list', ['label' => '専門家評価', 'cards' => $previewExpertCards]);
// カテゴリの絞り込み（ふつうは B チームが取り出すときに絞り込む）
$previewCategory = $previewRequest->getQuery('category');
$previewShownReviews = array_values(array_filter(
    $previewGeneralReviews,
    fn(array $review): bool => !ReviewCategories::isValid($previewCategory) || $review['category'] === $previewCategory,
));
$previewCards = [];
foreach ($previewShownReviews as $previewReview) {
    $previewCards[] = $this->element('review_card', [
        'review' => $previewReview,
        // 本人かどうか、通報できるかどうかは、ふつうは D チームが判定して渡す
        'isOwn' => $previewReview['id'] === 9001,
        'editUrl' => '/review?id=1001',
        'canReport' => $previewReview['id'] !== 9001,
    ]);
}
$previewGeneralContent = $previewFailed || $previewCards === []
    ? $this->element('review_empty', [
        'type' => 'general',
        'failed' => $previewFailed,
        'post' => $this->element('review_post_link', ['variant' => 'compact'] + $previewPostOptions),
    ])
    : $this->element('review_card_list', ['label' => '一般口コミ', 'cards' => $previewCards]);

// 確認用。ふつうは D チームの Controller が $activeTab と、読み込めなかったかどうかを渡す。
$previewTab = ReviewTabs::resolveActive(
    $previewRequest->getQuery('tab'),
    count($previewExpertReviews),
    count($previewGeneralReviews),
);
?>
<?= $this->element('review_section', [
    'headingLevel' => 3,
    'summary' => '<p>（評価概要の場所：RLS-003〜006）</p>',
    'tabs' => $this->element('review_tabs', [
        'active' => $previewTab,
        'counts' => ['expert' => count($previewExpertReviews), 'general' => count($previewGeneralReviews)],
    ]),
    'list' => $this->element('review_tab_panel', [
        'type' => 'expert',
        'active' => $previewTab,
        'content' => $previewExpertContent,
    ]) . $this->element('review_tab_panel', [
        'type' => 'general',
        'active' => $previewTab,
        'content' => $this->element('review_category_filter') . $previewGeneralContent,
    ]),
    'post' => $this->element('review_post_link', $previewPostOptions),
]) ?>

<h2>検索結果に戻る（DTL-001）</h2>
<p>下のリンクで、このページの URL に検索の条件（back[...]）を付けて開き直すと、「検索結果に戻る」の行き先が変わります。</p>
<ul>
    <li>
        <a href="<?= $this->Url->build('/pages/component_preview') ?>">条件なし</a>
        （直接来たとき。行き先は /search）
    </li>
    <li>
        <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query(['back' => [
            'q' => 'カフェ',
            'categories' => ['cafe'],
            'sort' => 'recommended',
            'page' => '2',
        ]])) ?>">リストの 2 ページ目から来たとき</a>
    </li>
    <li>
        <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query(['back' => [
            'view' => 'map',
            'range' => '10',
            'lat' => '35.659',
            'lng' => '139.700',
            'zoom' => '14',
        ]])) ?>">地図から来たとき</a>
    </li>
    <li>
        <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query(['back' => [
            'q' => 'カフェ',
            'userId' => '123',
            'next' => 'https://example.com/',
        ]])) ?>">決めていない名前の条件が付いているとき</a>
        （q だけが残る）
    </li>
</ul>
<?= $this->element('back_to_search') ?>

<h2>施設の代表画像（DTL-006）</h2>
<p>施設の写真の代わりに、CakePHP のロゴを使っています。代替画像（facility-fallback.svg）は E チームが用意するまで表示されません。</p>
<h3>施設の写真</h3>
<?= $this->element('facility_image', [
    'name' => 'こもれびカフェ',
    'src' => 'cake-logo.png',
    'alt' => '店内のソファー席（確認用）',
]) ?>
<h3>運営が用意した既定の写真（「写真はイメージです」が出る）</h3>
<?= $this->element('facility_image', [
    'name' => 'こもれびカフェ',
    'src' => 'cake-logo.png',
    'stock' => true,
]) ?>
<h3>画像がないとき（共通の代替画像）</h3>
<?= $this->element('facility_image', ['name' => 'こもれびカフェ', 'src' => null]) ?>
<h3>読み込みに失敗したとき（E チームの JavaScript ができるまでは、代替テキストが出る）</h3>
<?= $this->element('facility_image', ['name' => 'こもれびカフェ', 'src' => '/img/not-found.png']) ?>
<h3>カード用（loading="lazy"）</h3>
<?= $this->element('facility_image', ['name' => 'こもれびカフェ', 'src' => 'cake-logo.png', 'variant' => 'card']) ?>

<h2>電話問い合わせ（DTL-007）</h2>
<p>「番号をコピー」のボタンは、E チームの JavaScript ができるまで隠れたままです。</p>
<?php
$phonePreviews = [
    '有効な番号' => '03-0000-1001',
    '携帯電話の番号' => '090-1234-5678',
    '未登録' => null,
    '不正な番号（けたが足りない）' => '03-0000',
];
?>
<?php foreach ($phonePreviews as $phoneCase => $phoneValue) : ?>
    <h3><?= h($phoneCase) ?></h3>
    <?= $this->element('facility_phone', ['phone' => $phoneValue]) ?>
    <dl>
        <dt>電話番号</dt>
        <dd><?= $this->element('facility_phone', ['phone' => $phoneValue, 'variant' => 'info']) ?></dd>
    </dl>
<?php endforeach; ?>

<h2>外部地図を開く（DTL-008）</h2>
<?php
$mapPreviews = [
    '正しい座標' => ['lat' => '35.659000', 'lng' => '139.700000'],
    '座標なし（住所だけを出す）' => ['lat' => null, 'lng' => null],
    '不正な座標（日本の範囲の外。住所だけを出す）' => ['lat' => '135.0', 'lng' => '35.0'],
    '座標も住所もない（何も出さない）' => ['lat' => null, 'lng' => null, 'address' => null],
];
?>
<?php foreach ($mapPreviews as $mapCase => $mapValues) : ?>
    <h3><?= h($mapCase) ?></h3>
    <?= $this->element('facility_map_link', $mapValues + [
        'address' => '東京都渋谷区サンプル町 1-2-3（架空の住所）',
        'access' => '渋谷駅から徒歩8分',
    ]) ?>
<?php endforeach; ?>

<h2>周辺地図表示（DTL-014）</h2>
<p>E チームの JavaScript ができるまでは、地図の代わりに、住所と外部の地図へのリンクが出ます。</p>
<?= $this->element('facility_map', [
    'name' => 'こもれびカフェ',
    'lat' => '35.659000',
    'lng' => '139.700000',
    'address' => '東京都渋谷区サンプル町 1-2-3（架空の住所）',
    'headingLevel' => 3,
]) ?>
<p>座標がないときは、何も出ません（この下に何も出なければ正しい）。</p>
<?= $this->element('facility_map', ['name' => 'こもれびカフェ', 'lat' => null, 'lng' => null, 'headingLevel' => 3]) ?>

<h2>評価種別タブ切替（DTL-015）</h2>
<p>タブを押すと、URL に ?tab= が付いて読み込み直し、選んだタブの中身が出ます。</p>
<?php $this->start('previewReviews'); ?>
<?= $this->element('review_tabs', [
    'counts' => ['expert' => 2, 'general' => 4],
    'panels' => [
        'expert' => '<p>専門家評価の一覧がここに出ます。（確認用）</p>',
        'general' => '<p>一般口コミの一覧がここに出ます。（確認用）</p>',
    ],
]) ?>
<?php $this->end(); ?>
<?= $this->element('facility_reviews', ['content' => $this->fetch('previewReviews'), 'headingLevel' => 3]) ?>
<p>専門家評価が 0 件で、一般口コミが 1 件以上のとき（URL に tab がなければ、一般口コミが選ばれる）</p>
<?= $this->element('review_tabs', [
    'counts' => ['expert' => 0, 'general' => 4],
    'panels' => ['expert' => null, 'general' => null],
]) ?>

<h2>専門家評価の投稿フロー表示（EXP-003）</h2>
<h3>専門家評価の入力中</h3>
<?= $this->element('expert_review_flow') ?>
<h3>投稿完了の表示</h3>
<?= $this->element('expert_review_flow', ['current' => 'complete']) ?>

<h2>口コミ投稿フロー表示（REV-001）</h2>
<h3>投稿の入力中</h3>
<?= $this->element('review_flow') ?>
<h3>投稿完了の表示</h3>
<?= $this->element('review_flow', ['current' => 'complete']) ?>
<h3>編集の入力中</h3>
<?= $this->element('review_flow', ['mode' => 'edit']) ?>
<h3>更新完了の表示</h3>
<?= $this->element('review_flow', ['mode' => 'edit', 'current' => 'complete']) ?>

<h2>口コミの投稿対象施設・投稿者表示（REV-004）</h2>
<h3>飼育者が投稿するとき</h3>
<?= $this->element('review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'area' => '渋谷区',
    'imageSrc' => 'cake-logo.png',
    'reviewerName' => 'ゆき',
    'memberCategory' => 'owner',
]) ?>
<h3>承認済みの専門家が投稿するとき</h3>
<?= $this->element('review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'area' => '渋谷区',
    'imageSrc' => 'cake-logo.png',
    'reviewerName' => '佐藤 あおい',
    'memberCategory' => 'expert',
    'isExpert' => true,
]) ?>
<h3>資格の確認待ちの専門家が投稿するとき</h3>
<?= $this->element('review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'area' => '渋谷区',
    'reviewerName' => '田中 ひろ',
    'memberCategory' => 'expert',
    'isExpert' => false,
]) ?>
<h3>画像・地域・会員区分がないとき</h3>
<?= $this->element('review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'reviewerName' => 'ゆき',
]) ?>

<h2>口コミの総合評価入力（REV-006・REV-009）</h2>
<p>確認用のため、送信のボタンは置いていません。前の入力とエラーは、value と errors で渡しています。</p>
<?= $this->Form->create(null, ['id' => 'preview-review-rating']) ?>
<?= $this->element('review_rating_input', [
    'value' => 3,
    'errors' => ['_required' => '総合評価を 1～5 から選んでください。（確認用）'],
]) ?>
<?= $this->Form->end() ?>

<h2>口コミのコメント入力（REV-010）</h2>
<p>確認用のため、送信のボタンは置いていません。前の入力とエラーは、value と errors で渡しています。</p>
<?= $this->Form->create(null, ['id' => 'preview-review-comment']) ?>
<?= $this->element('review_comment_input', [
    'value' => "テラス席は日陰が多く、夏でも休みやすかったです。\r\n水入れも用意されていました。",
    'errors' => ['maxLength' => 'コメントは 1000 文字以内で入力してください。（確認用）'],
]) ?>
<?= $this->Form->end() ?>

<h2 id="preview-review-errors">口コミのフォームエラー表示・キャンセル（REV-011）</h2>
<?php $previewReviewErrorsSelected = $this->getRequest()->getQuery('reviewErrors') === '1'; ?>
<p>
    <a href="<?= $this->Url->build('/pages/component_preview?reviewErrors=1') ?>">エラーで戻ってきたときの表示にする</a>
</p>
<h3>エラーの概要</h3>
<?= $this->element('review_error_summary', [
    'errors' => [
        'rating' => ['_required' => '総合評価を 1～5 から選んでください。（確認用）'],
        'body' => ['maxLength' => 'コメントは 1000 文字以内で入力してください。（確認用）'],
        'facility_id' => 'この施設には口コミを投稿できません。（確認用。項目にないエラー）',
    ],
    'autofocus' => $previewReviewErrorsSelected,
]) ?>
<h3>キャンセル</h3>
<p>上の「口コミのコメント入力」のフォームを、入力があるかを調べるフォームとして結び付けています。</p>
<?= $this->element('review_cancel', ['facilityId' => 1, 'formId' => 'preview-review-comment']) ?>

<h2 id="preview-review-complete">口コミの投稿・更新完了表示（REV-014）</h2>
<?php
$previewReviewCompleteStatus = $this->getRequest()->getQuery('reviewComplete');
if (!in_array($previewReviewCompleteStatus, ['published', 'pending', 'unknown'], true)) {
    $previewReviewCompleteStatus = 'published';
}
$previewReviewCompleteUpdate = $this->getRequest()->getQuery('reviewUpdate') === '1';
$previewReviewCompleteLinks = [
    '公開中' => ['reviewComplete' => 'published'],
    '確認待ち' => ['reviewComplete' => 'pending'],
    '結果が分からない' => ['reviewComplete' => 'unknown'],
    '公開中（更新）' => ['reviewComplete' => 'published', 'reviewUpdate' => '1'],
    '結果が分からない（更新）' => ['reviewComplete' => 'unknown', 'reviewUpdate' => '1'],
];
?>
<ul>
    <?php foreach ($previewReviewCompleteLinks as $previewLinkLabel => $previewLinkQuery) : ?>
        <li>
            <?php $previewLinkUrl = $this->Url->build('/pages/component_preview?' . http_build_query($previewLinkQuery)); ?>
            <a href="<?= $previewLinkUrl ?>#preview-review-complete"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->element('review_complete', [
    'facilityId' => 1,
    'facilityName' => 'こもれびカフェ',
    'status' => $previewReviewCompleteStatus,
    'isUpdate' => $previewReviewCompleteUpdate,
    'autofocus' => false,
]) ?>

<h2>口コミ画面の専門家評価画面への案内（REV-007）</h2>
<h3>専門家評価をまだ投稿していない専門家</h3>
<?= $this->element('review_expert_guide', ['facilityId' => 1001, 'isExpert' => true]) ?>
<h3>専門家評価を投稿済みの専門家</h3>
<?= $this->element('review_expert_guide', ['facilityId' => 1001, 'isExpert' => true, 'hasExpertReview' => true]) ?>
<h3>専門家でない人（この下に何も出なければ正しい）</h3>
<?= $this->element('review_expert_guide', ['facilityId' => 1001, 'isExpert' => false]) ?>

<h2>ログイン案内・利用フロー表示（LOGIN-001）</h2>
<p>
    確認用なので、このページには「ログイン」の大きい見出し（h1）が 4 つ出る。
    本番のログイン画面では、この部品を 1 つだけ置く。
</p>
<h3>戻り先が口コミの投稿のとき（/review?id=1001）</h3>
<?= $this->element('login_guide', ['redirect' => '/review?id=1001']) ?>
<h3>戻り先が施設詳細のとき（/facilities/1001?tab=general）</h3>
<?= $this->element('login_guide', ['redirect' => '/facilities/1001?tab=general']) ?>
<h3>戻り先がないとき</h3>
<?= $this->element('login_guide') ?>
<h3>戻り先が外部サイトのとき（//example.com。マイページへの案内になる）</h3>
<?= $this->element('login_guide', ['redirect' => '//example.com']) ?>

<h2>メールアドレス入力（LOGIN-003）</h2>
<p>確認用なので、2 つの欄の id（login-email）が重なる。本番のログイン画面では、この部品を 1 つだけ置く。</p>
<h3>はじめて開いたとき（空）</h3>
<?= $this->Form->create(null, ['id' => 'preview-login-email', 'url' => '#']) ?>
<?= $this->element('login_email_input') ?>
<?= $this->Form->button('確認') ?>
<?= $this->Form->end() ?>
<h3>入力エラーで戻ったとき（形が違う）</h3>
<?= $this->Form->create(null, ['id' => 'preview-login-email-error', 'url' => '#']) ?>
<?= $this->element('login_email_input', [
    'value' => 'yuki@example',
    'errors' => ['メールアドレスの形で入力してください。'],
]) ?>
<?= $this->Form->end() ?>

<h2>パスワード入力（LOGIN-005）</h2>
<p>確認用なので、欄の id（login-email・login-password）が重なる。本番のログイン画面では、それぞれ 1 つだけ置く。</p>
<h3>メールアドレスと並べたとき（送って戻ると、パスワードだけ空になる。戻り先 /review?id=1001）</h3>
<?= $this->Form->create(null, ['id' => 'preview-login-password']) ?>
<?= $this->element('login_email_input') ?>
<?= $this->element('login_password_input', ['redirect' => '/review?id=1001']) ?>
<?= $this->Form->button('送って戻る') ?>
<?= $this->Form->end() ?>
<h3>入力エラーで戻ったとき（未入力）</h3>
<?= $this->Form->create(null, ['id' => 'preview-login-password-error', 'url' => '#']) ?>
<?= $this->element('login_password_input', ['errors' => ['パスワードを入力してください。']]) ?>
<?= $this->Form->end() ?>

<h2>新規会員登録画面への遷移（LOGIN-012）</h2>
<p>確認用なので、見出しの id（login-register-title）が重なる。本番のログイン画面では、この部品を 1 つだけ置く。</p>
<h3>戻り先が口コミの投稿のとき（/review?id=1001）</h3>
<?= $this->element('login_register_link', ['redirect' => '/review?id=1001', 'headingLevel' => 4]) ?>
<h3>戻り先がないとき</h3>
<?= $this->element('login_register_link', ['headingLevel' => 4]) ?>
<h3>戻り先が外部サイトのとき（//example.com。引き継がない）</h3>
<?= $this->element('login_register_link', ['redirect' => '//example.com', 'headingLevel' => 4]) ?>

<h2>登録案内・利用フロー表示（REG-001）</h2>
<p>
    確認用なので、このページには「新規会員登録」の大きい見出し（h1）が 4 つ出る。
    本番の新規会員登録画面では、この部品を 1 つだけ置く。
</p>
<h3>戻り先が口コミの投稿のとき（/review?id=1001）</h3>
<?= $this->element('register_guide', ['redirect' => '/review?id=1001']) ?>
<h3>戻り先がお気に入り一覧のとき（/favorites）</h3>
<?= $this->element('register_guide', ['redirect' => '/favorites']) ?>
<h3>戻り先がないとき</h3>
<?= $this->element('register_guide') ?>
<h3>戻り先が外部サイトのとき（//example.com。マイページへの案内になる）</h3>
<?= $this->element('register_guide', ['redirect' => '//example.com']) ?>

<h2 id="preview-register-redirect">登録後遷移先の引き継ぎ（REG-002）</h2>
<p>
    見えない項目なので、画面には何も出ません。「送って戻る」を押すと、送られた値を下に出します。
    確認用なので GET で送っています（本番の登録のフォームは POST で送ります）。
</p>
<?php $previewSentRedirect = $this->getRequest()->getQuery('redirect'); ?>
<p>送られた redirect：<?= h(is_string($previewSentRedirect) ? $previewSentRedirect : 'なし') ?></p>
<?php
$previewRedirectCases = [
    'review' => ['戻り先が口コミの投稿のとき（/review?id=1001）', '/review?id=1001'],
    'none' => ['戻り先がないとき', null],
    'external' => ['戻り先が外部サイトのとき（//example.com。入れない）', '//example.com'],
];
?>
<?php foreach ($previewRedirectCases as $previewCaseKey => [$previewCaseLabel, $previewCaseRedirect]) : ?>
    <h3><?= h($previewCaseLabel) ?></h3>
    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => '/pages/component_preview#preview-register-redirect',
        'id' => 'preview-register-redirect-' . $previewCaseKey,
    ]) ?>
    <?= $this->element('register_redirect_input', ['redirect' => $previewCaseRedirect]) ?>
    <?= $this->Form->button('送って戻る') ?>
    <?= $this->Form->end() ?>
<?php endforeach; ?>

<h2>利用者カテゴリ選択（REG-006）</h2>
<p>
    確認用なので、2 つの欄の id（register-category-… と category-…）が重なる。
    本番の新規会員登録画面では、この部品を 1 つだけ置く。
</p>
<h3>はじめて開いたとき（未選択。送って戻ると、選んだ区分が残る）</h3>
<?= $this->Form->create(null, ['id' => 'preview-register-category']) ?>
<?= $this->element('register_category_select') ?>
<?= $this->element('register_expert_fields', [
    'fields' => '<p><label>認定番号（確認用。REG-008・009 の入力欄が入る場所）'
        . $this->Form->text('preview_certification_number', ['value' => 'DI-2026-00123']) . '</label></p>',
]) ?>
<?= $this->Form->button('送って戻る') ?>
<?= $this->Form->end() ?>
<h3>入力エラーで戻ったとき（選択肢にない値 admin が送られた）</h3>
<?= $this->Form->create(null, ['id' => 'preview-register-category-error', 'url' => '#']) ?>
<?= $this->element('register_category_select', [
    'value' => 'admin',
    'errors' => ['あなたに近いものを、選択肢から 1 つ選んでください。（確認用）'],
]) ?>
<?= $this->Form->end() ?>

<h2 id="preview-register-errors">登録フォーム内エラー表示（REG-010）</h2>
<?php
$previewRegisterErrorCase = $this->getRequest()->getQuery('registerErrors');
$previewRegisterErrorLinks = ['入力の誤り' => 'input', 'システムのエラー' => 'system', '両方' => 'both'];
$previewRegisterErrorSelected = in_array($previewRegisterErrorCase, $previewRegisterErrorLinks, true);
if (!$previewRegisterErrorSelected) {
    $previewRegisterErrorCase = 'input';
}
?>
<ul>
    <?php foreach ($previewRegisterErrorLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'registerErrors' => $previewLinkValue,
            ])) ?>"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->element('register_error_summary', [
    'fields' => [
        'nickname' => ['label' => 'ニックネーム', 'id' => 'register-nickname'],
        'email' => ['label' => 'メールアドレス', 'id' => 'register-email'],
        'category' => ['label' => '会員区分', 'id' => 'category-owner'],
    ],
    'errors' => $previewRegisterErrorCase === 'system' ? [] : [
        'category' => ['_required' => 'あなたに近いものを、選択肢から 1 つ選んでください。（確認用）'],
        'nickname' => [
            '_empty' => 'ニックネームを入力してください。（確認用）',
            'reserved' => '「運営」「公式」などを含む名前は使えません。（確認用）',
        ],
        'terms' => '利用規約に同意してください。（確認用。fields にない項目）',
    ],
    'systemError' => $previewRegisterErrorCase === 'input' ? null : true,
    'autofocus' => $previewRegisterErrorSelected,
]) ?>

<h2>既存会員ログイン画面への遷移（REG-015）</h2>
<h3>戻り先が口コミの投稿のとき（/review?id=1001）</h3>
<?= $this->element('register_login_link', ['redirect' => '/review?id=1001']) ?>
<h3>戻り先がないとき</h3>
<?= $this->element('register_login_link') ?>
<h3>戻り先が外部サイトのとき（//example.com。引き継がない）</h3>
<?= $this->element('register_login_link', ['redirect' => '//example.com']) ?>

<h2>マイページ見出し・会員向け案内（MEM-001）</h2>
<p>
    ログインしているときだけ出ます。URL に previewLogin=1 を付けると、仮のログイン状態になって表示されます。
    確認用なので、このページには「マイページ」の大きい見出し（h1）が出ます。本番のマイページでは、この部品を 1 つだけ置きます。
</p>
<?= $this->element('mypage_guide') ?>

<h2>会員情報変更画面への導線（MEM-007）</h2>
<p>ログインしているときだけ出ます（previewLogin=1 で確認します）。</p>
<?= $this->element('mypage_profile_edit_link') ?>

<h2>パスワード変更導線（MEM-008）</h2>
<p>ログインしているときだけ出ます（previewLogin=1 で確認します）。</p>
<?= $this->element('mypage_password_link') ?>

<h2>愛犬プロフィール管理への導線（MEM-011）</h2>
<p>ログインしているときだけ出ます（previewLogin=1 で確認します）。</p>
<h3>愛犬を登録済みのとき</h3>
<?= $this->element('mypage_dog_link', ['hasDog' => true]) ?>
<h3>愛犬が未登録のとき</h3>
<?= $this->element('mypage_dog_link', ['hasDog' => false]) ?>
<h3>登録の状態が分からないとき（取り出しに失敗したとき。何も出ない）</h3>
<?= $this->element('mypage_dog_link') ?>

<h2>お気に入り一覧への導線（MEM-013）</h2>
<p>ログインしているときだけ出ます（previewLogin=1 で確認します）。</p>
<h3>お気に入りが 3 件のとき</h3>
<?= $this->element('mypage_favorites_link', ['count' => 3]) ?>
<h3>お気に入りが 0 件のとき（何も出ない）</h3>
<?= $this->element('mypage_favorites_link', ['count' => 0]) ?>
<h3>件数が分からないとき（取り出しに失敗したとき）</h3>
<?= $this->element('mypage_favorites_link') ?>

<h2>各領域の取得失敗・空状態表示（MEM-016）</h2>
<p>
    マイページの各領域で、表示するものがないときの表示です。
    会員情報と資格の確認の状態は、「まだない」状態がないので、「読み込めなかった」だけです。
</p>
<h3>会員情報：読み込めなかった</h3>
<?= $this->element('mypage_region_status', ['region' => 'profile', 'state' => 'failed']) ?>
<h3>資格の確認の状態：読み込めなかった</h3>
<?= $this->element('mypage_region_status', ['region' => 'expert', 'state' => 'failed']) ?>
<h3>愛犬：まだない（previewLogin=1 で「愛犬を登録」も出る）</h3>
<?= $this->element('mypage_region_status', ['region' => 'dog', 'state' => 'empty']) ?>
<?= $this->element('mypage_dog_link', ['hasDog' => false]) ?>
<h3>愛犬：読み込めなかった</h3>
<?= $this->element('mypage_region_status', ['region' => 'dog', 'state' => 'failed']) ?>
<?= $this->element('mypage_dog_link') ?>
<h3>お気に入り：まだない</h3>
<?= $this->element('mypage_region_status', ['region' => 'favorites', 'state' => 'empty']) ?>
<?= $this->element('mypage_favorites_link', ['count' => 0]) ?>
<h3>お気に入り：読み込めなかった（previewLogin=1 で「お気に入りをすべて見る」も出る）</h3>
<?= $this->element('mypage_region_status', ['region' => 'favorites', 'state' => 'failed']) ?>
<?= $this->element('mypage_favorites_link') ?>
<h3>口コミ：まだない</h3>
<?= $this->element('mypage_region_status', ['region' => 'reviews', 'state' => 'empty']) ?>
<h3>口コミ：読み込めなかった</h3>
<?= $this->element('mypage_region_status', ['region' => 'reviews', 'state' => 'failed']) ?>
<h3>口コミ：読み込めなかった（再読み込みしない。reload を false にしたとき）</h3>
<?= $this->element('mypage_region_status', ['region' => 'reviews', 'state' => 'failed', 'reload' => false]) ?>

<h2 id="preview-dog-image">愛犬画像プレビュー（DOG-008）</h2>
<?php
$previewDogImageCase = $this->getRequest()->getQuery('dogImage') === 'none' ? 'none' : 'photo';
$previewDogImageLinks = ['写真を登録しているとき' => 'photo', '写真を登録していないとき' => 'none'];
?>
<ul>
    <?php foreach ($previewDogImageLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'dogImage' => $previewLinkValue,
            ])) ?>#preview-dog-image"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<p>
    確認用のため、送信のボタンは置いていません。写真のファイルを選ぶ欄は DOG-007 の範囲なので、
    この部品とつなぐための目印だけを付けた仮の欄です。
</p>
<?= $this->Form->create(null, ['type' => 'file', 'id' => 'preview-dog-image-form']) ?>
<?= $this->element('dog_image_preview', [
    'dogName' => $previewDogImageCase === 'photo' ? 'こむぎ' : null,
    'imageSrc' => $previewDogImageCase === 'photo' ? 'cake-logo.png' : null,
]) ?>
<label for="dog-image-file">愛犬の写真（確認用の仮の欄）</label>
<?= $this->Form->file('dog_image_file', [
    'id' => 'dog-image-file',
    'accept' => 'image/png,image/jpeg,image/webp',
    'aria-describedby' => 'dog-image-file-error',
    'data-image-input' => true,
    'data-image-accept' => 'image/png,image/jpeg,image/webp',
    'data-image-max-bytes' => 2 * 1024 * 1024,
]) ?>
<p id="dog-image-file-error"></p>
<?= $this->Form->end() ?>

<h2>マイページへ戻る（DOG-012）</h2>
<h3>フォームがあるとき（画面上部とフォーム下部の 2 か所に置いた例）</h3>
<p>
    入力があるかを調べるフォームには、上の「愛犬画像プレビュー」のフォームを指定しています。
    2 か所に置いても、確認用モーダルは 1 つだけ作られます。
</p>
<?= $this->element('dog_back_to_mypage', ['formId' => 'preview-dog-image-form']) ?>
<?= $this->element('dog_back_to_mypage', ['formId' => 'preview-dog-image-form']) ?>
<h3>フォームがないとき（取得失敗・利用停止。確認なしで戻る）</h3>
<?= $this->element('dog_back_to_mypage') ?>

<h2>専門家評価の投稿対象・評価者情報表示（EXP-004）</h2>
<h3>すべての情報があるとき</h3>
<?= $this->element('expert_review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'area' => '渋谷区',
    'imageSrc' => 'cake-logo.png',
    'reviewerName' => '佐藤 あおい',
    'certification' => '認定2級',
]) ?>
<h3>画像・地域・認定がないとき</h3>
<?= $this->element('expert_review_target', [
    'facilityName' => 'こもれびカフェ',
    'category' => 'カフェ',
    'reviewerName' => '佐藤 あおい',
]) ?>

<h2>専門家評価の 5 観点評価入力（EXP-006）</h2>
<p>確認用のため、送信のボタンは置いていません。前の入力とエラーは、values と errors で渡しています。</p>
<?= $this->Form->create(null, ['id' => 'preview-expert-viewpoints']) ?>
<?= $this->element('expert_viewpoint_inputs', [
    'values' => ['safety' => 4, 'facilities' => '2', 'service' => 9],
    'errors' => [
        'comfort' => ['_required' => '快適性を 1～5 から選んでください。（確認用）'],
        'service' => '対応は 1～5 から選んでください。（確認用）',
    ],
    'headingLevel' => 3,
]) ?>
<?= $this->Form->end() ?>

<h2>専門家評価の専門家コメント入力（EXP-007）</h2>
<p>確認用のため、送信のボタンは置いていません。前の入力とエラーは、value と errors で渡しています。</p>
<?= $this->Form->create(null, ['id' => 'preview-expert-comment']) ?>
<?= $this->element('expert_comment_input', [
    'value' => "入口から席までの通路に段差がありません。\r\n床がすべりやすいので注意。",
    'errors' => ['custom' => '確認できない断定が含まれていないか、見直してください。（確認用）'],
]) ?>
<?= $this->Form->end() ?>

<h2>専門家評価の投稿キャンセル（EXP-008）</h2>
<p>入力があるかを調べるフォームには、上の「5 観点評価入力」のフォームを指定しています。</p>
<?= $this->element('expert_review_cancel', ['facilityId' => 1, 'formId' => 'preview-expert-viewpoints']) ?>

<h2>専門家評価の投稿完了表示（EXP-011）</h2>
<?php
$previewCompleteStatus = $this->getRequest()->getQuery('expertComplete');
if (!in_array($previewCompleteStatus, ['published', 'pending', 'unknown'], true)) {
    $previewCompleteStatus = 'published';
}
$previewCompleteUpdate = $this->getRequest()->getQuery('expertUpdate') === '1';
$previewCompleteLinks = [
    '公開中' => ['expertComplete' => 'published'],
    '確認待ち' => ['expertComplete' => 'pending'],
    '結果が分からない' => ['expertComplete' => 'unknown'],
    '公開中（更新）' => ['expertComplete' => 'published', 'expertUpdate' => '1'],
];
?>
<ul>
    <?php foreach ($previewCompleteLinks as $previewLinkLabel => $previewLinkQuery) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query($previewLinkQuery)) ?>">
                <?= h($previewLinkLabel) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->element('expert_review_complete', [
    'facilityName' => 'こもれびカフェ',
    'status' => $previewCompleteStatus,
    'isUpdate' => $previewCompleteUpdate,
    'actions' => $this->element('expert_review_next_links', [
        'facilityId' => 1,
        'status' => $previewCompleteStatus,
    ]),
    'autofocus' => false,
]) ?>

<h2>店頭用QRコード（SHOP-004）</h2>
<?php
$previewQrCases = [
    '公開' => ['shopQr' => 'public'],
    '休業' => ['shopQr' => 'closed'],
    '下書き' => ['shopQr' => 'draft'],
    '非公開' => ['shopQr' => 'private'],
    '公開（施設 ID なし）' => ['shopQr' => 'public', 'shopQrNoCode' => '1'],
];
$previewQrStatus = $this->getRequest()->getQuery('shopQr');
if (!in_array($previewQrStatus, ['public', 'closed', 'draft', 'private'], true)) {
    $previewQrStatus = 'public';
}
?>
<ul>
    <?php foreach ($previewQrCases as $previewLinkLabel => $previewLinkQuery) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query($previewLinkQuery)) ?>#shop-qr">
                <?= h($previewLinkLabel) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->element('shop_qr_code', [
    'facilityId' => 1,
    'facilityName' => 'こもれびカフェ',
    'status' => $previewQrStatus,
    'publicCode' => $this->getRequest()->getQuery('shopQrNoCode') === '1' ? null : 'K7M2QX',
]) ?>

<h2>管理メニュー（SHOP-006）</h2>
<p>
    本番では、URL の section の値を D チームが ShopSections::resolve() で項目に直して渡します。
    このページでは、URL の shopSection の値で同じことをしています。
</p>
<?php $previewSection = ShopSections::resolve($this->getRequest()->getQuery('shopSection')); ?>
<p>選ぶ項目を切り替える：</p>
<ul>
    <?php foreach (array_merge(array_keys(ShopSections::LABELS), ['unknown']) as $previewSectionKey) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'shopSection' => $previewSectionKey,
            ])) ?>#preview-shop-menu"><?= h($previewSectionKey) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<div id="preview-shop-menu">
    <?= $this->element('shop_menu', [
        'facilityId' => 1,
        'current' => $previewSection,
        'counts' => [ShopSections::REVIEWS => 6, ShopSections::NOTICES => 2, ShopSections::PHOTOS => 0],
    ]) ?>
</div>

<h2>運営管理画面の管理メニュー（ADM-002）</h2>
<p>
    本番では、選んでいる項目は表示中の画面の Controller から決まり、権限で使える項目は D チームが渡します。
    このページでは、URL の adminSection と adminAllowed の値で同じことをしています。
</p>
<?php
$previewAdminSection = $this->getRequest()->getQuery('adminSection');
$previewAdminLimited = $this->getRequest()->getQuery('adminAllowed') === 'limited';
$previewAdminLink = fn(array $query): string => $this->Url->build('/pages/component_preview?' . http_build_query(
    $query + array_filter([
        'adminSection' => AdminSections::isValid($previewAdminSection) ? $previewAdminSection : null,
        'adminAllowed' => $previewAdminLimited ? 'limited' : null,
    ]),
)) . '#preview-admin-menu';
?>
<p>選ぶ項目を切り替える：</p>
<ul>
    <?php foreach (array_merge(array_keys(AdminSections::LABELS), ['']) as $previewAdminKey) : ?>
        <li>
            <a href="<?= $previewAdminLink(['adminSection' => $previewAdminKey]) ?>">
                <?= h($previewAdminKey !== '' ? $previewAdminKey : '指定なし') ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<p>権限を切り替える：</p>
<ul>
    <li><a href="<?= $previewAdminLink(['adminAllowed' => '']) ?>">すべての項目（運営管理者）</a></li>
    <li><a href="<?= $previewAdminLink(['adminAllowed' => 'limited']) ?>">施設とお知らせだけ</a></li>
</ul>
<div id="preview-admin-menu">
    <?= $this->element('admin_menu', array_filter([
        'current' => AdminSections::isValid($previewAdminSection) ? $previewAdminSection : null,
        'allowed' => $previewAdminLimited ? [AdminSections::FACILITIES, AdminSections::NOTICES] : null,
    ])) ?>
</div>

<h2>資格申請確認への導線（ADM-008）</h2>
<p>管理者ダッシュボードの要対応一覧に並べる、資格申請の項目の例です。</p>
<ul class="admin-todo-list">
    <li>
        <?= $this->element('admin_credential_todo', [
            'applicationId' => 12,
            'applicantName' => 'けんじ',
            'qualification' => 'ドッグインタープリター',
            'grade' => '3級',
            // UTC の 10/18 18:30 は、日本時間では 10/19 03:30。表示は 2026.10.19 になる
            'appliedAt' => new DateTimeImmutable('2026-10-18 18:30:00', new DateTimeZone('UTC')),
            'status' => CredentialStatuses::PENDING,
        ]) ?>
    </li>
    <li>
        <?= $this->element('admin_credential_todo', [
            'applicationId' => 15,
            'applicantName' => '<b>さくら</b>',
            'grade' => '1級',
            'status' => CredentialStatuses::PENDING,
        ]) ?>
    </li>
</ul>

<h2>通報確認への導線（ADM-009）</h2>
<p>管理者ダッシュボードの要対応一覧に並べる、通報の項目の例です。本番では、上の資格申請の項目と同じ一覧に並べます。</p>
<ul class="admin-todo-list">
    <li>
        <?= $this->element('admin_report_todo', [
            'reportId' => 31,
            'facilityName' => 'こもれびカフェ',
            'reviewType' => ReviewTabs::GENERAL,
            'excerpt' => "店員の田中さんの携帯番号は 090-0000-0000 です。\n予約はこちらに直接どうぞ。とても親切でした。",
            'reasons' => [ReportReasons::PERSONAL_INFO, ReportReasons::INAPPROPRIATE, ReportReasons::PERSONAL_INFO],
            // UTC の 10/20 05:05 は、日本時間では 10/20 14:05
            'receivedAt' => new DateTimeImmutable('2026-10-20 05:05:00', new DateTimeZone('UTC')),
            'count' => 2,
        ]) ?>
    </li>
    <li>
        <?= $this->element('admin_report_todo', [
            'reportId' => 32,
            'facilityName' => 'やまの葉カフェ',
            'reasons' => [ReportReasons::INCORRECT],
            'count' => 1,
        ]) ?>
    </li>
</ul>

<h2>お知らせ作成ショートカット（ADM-011）</h2>
<p>作成権限がある管理者（canCreate が true）：</p>
<div id="preview-notice-create-allowed">
    <?= $this->element('admin_notice_create_link', ['canCreate' => true]) ?>
</div>
<p>作成権限がない管理者（canCreate が false）と、渡し忘れたとき（何も出ない）：</p>
<div id="preview-notice-create-denied">
    <?= $this->element('admin_notice_create_link', ['canCreate' => false]) ?>
    <?= $this->element('admin_notice_create_link') ?>
</div>

<h2>施設基本情報・営業時間入力（SHOP-008）</h2>
<p>確認用のため、保存のボタンは置いていません。前の入力とエラーは、values と errors で渡しています。</p>
<?php
$previewFacilityValues = $this->getRequest()->getQuery('facilityEmpty') === '1' ? [] : [
    'name' => 'こもれびカフェ',
    'category' => 'cafe',
    'description' => "緑を眺める窓辺で、愛犬とゆっくりひと休み。\r\n広めの通路と落ち着いた席があります。",
    'open_time' => '10:00:00',
    'close_time' => '18:00',
    'closed_days' => ['wed', 'holiday'],
    'phone' => '03-0000-1001',
    'budget' => '1,000～1,500円',
    'access' => '',
    'barrier_free_toilet' => 'yes',
    'barrier_free_elevator' => 'no',
    'barrier_free_assistance_dog' => 'maybe',
];
$previewFacilityErrors = $previewFacilityValues === [] ? [] : [
    'name' => ['maxLength' => '施設名は 40 文字以内で入力してください。（確認用）'],
    'closed_days' => '定休日の曜日を選び直してください。（確認用）',
    'phone' => '電話番号は、半角の数字とハイフンで入力してください。（確認用）',
    'barrier_free_elevator' => 'エレベーターは「あり」「なし」「未確認」から選んでください。（確認用）',
];
?>
<?php
$previewCategories = [
    'cafe' => 'カフェ',
    'restaurant' => 'レストラン',
    'hotel' => '宿泊施設',
    'leisure' => 'レジャー',
    'shop' => 'ショップ',
    'park' => '公園',
];
// 施設登録・編集画面（FAC-002～FAC-005）の例を出しているときは、id が重なるので、ここでは入力欄を出さない。
$previewAdminCase = $this->getRequest()->getQuery('facilityAdmin');
$previewAdminCase = in_array($previewAdminCase, ['edit', 'everyday', 'add', 'error'], true) ? $previewAdminCase : null;
$previewAdminNote = 'いまは下の「施設登録・編集画面の入力（FAC-002～FAC-005）」の例を出しているので、'
    . 'ここには出していません。';
?>
<?= $this->Form->create(null, ['id' => 'preview-facility-info']) ?>
<?php if ($previewAdminCase === null) : ?>
    <?= $this->element('facility_basic_inputs', [
        'categories' => $previewCategories,
        'values' => $previewFacilityValues,
        'errors' => $previewFacilityErrors,
    ]) ?>
    <?= $this->element('facility_hours_inputs', [
        'values' => $previewFacilityValues,
        'errors' => $previewFacilityErrors,
    ]) ?>
<?php else : ?>
    <p><?= h($previewAdminNote) ?></p>
<?php endif; ?>
<h2>連絡先・アクセス・バリアフリー入力（SHOP-009）</h2>
<p>上の SHOP-008 と同じフォームの中に続けて置いています（本番の施設管理画面と同じ並び）。</p>
<?php if ($previewAdminCase === null) : ?>
    <?= $this->element('facility_contact_inputs', [
        'values' => $previewFacilityValues,
        'errors' => $previewFacilityErrors,
    ]) ?>
<?php else : ?>
    <p><?= h($previewAdminNote) ?></p>
<?php endif; ?>
<?= $this->Form->end() ?>

<h2>施設写真選択・アップロード（SHOP-012・FAC-011）</h2>
<?php
$previewPhotoCase = $this->getRequest()->getQuery('photo');
$previewPhotoVariant = $this->getRequest()->getQuery('photoVariant') === 'admin' ? 'admin' : 'shop';
$previewPhotoLinks = [
    '写真あり' => 'photo',
    '既定の写真' => 'stock',
    '写真なし' => 'none',
    'エラーあり' => 'error',
];
$previewPhotoVariants = [
    'shop' => '施設管理画面（SHOP-012）',
    'admin' => '運営管理者の施設登録・編集画面（FAC-011）',
];
?>
<p>いま出している画面：<?= h($previewPhotoVariants[$previewPhotoVariant]) ?></p>
<?php foreach ($previewPhotoVariants as $previewVariantValue => $previewVariantLabel) : ?>
    <p><?= h($previewVariantLabel) ?></p>
    <ul>
        <?php foreach ($previewPhotoLinks as $previewLinkLabel => $previewLinkValue) : ?>
            <li>
                <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                    'photo' => $previewLinkValue,
                    'photoVariant' => $previewVariantValue,
                ])) ?>#preview-facility-photo"><?= h($previewLinkLabel) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endforeach; ?>
<?= $this->Form->create(null, ['type' => 'file', 'id' => 'preview-facility-photo']) ?>
<?= $this->element('facility_photo_upload', [
    'variant' => $previewPhotoVariant,
    'facilityName' => 'こもれびカフェ',
    'currentSrc' => $previewPhotoCase === 'none' ? null : 'cake-logo.png',
    'currentIsStock' => $previewPhotoCase === 'stock',
    'values' => $previewPhotoCase === 'error' ? ['image_rights' => '1'] : [],
    'errors' => $previewPhotoCase === 'error' ? [
        'image_file' => ['mimeType' => 'PNG・JPEG・WebP の画像を選んでください。写真をもう一度選んでください。（確認用）'],
        'image_rights' => '権利の確認のエラーの例です。（確認用）',
    ] : [],
]) ?>
<?= $this->Form->end() ?>

<h2>利用者側公開画面確認（SHOP-013）</h2>
<?php
$previewPublicStatus = $this->getRequest()->getQuery('publicStatus');
if (!in_array($previewPublicStatus, ['public', 'closed', 'draft', 'private'], true)) {
    $previewPublicStatus = 'public';
}
$previewPublicLinks = ['公開' => 'public', '休業' => 'closed', '下書き' => 'draft', '非公開' => 'private'];
?>
<ul>
    <?php foreach ($previewPublicLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'publicStatus' => $previewLinkValue,
            ])) ?>#preview-public-link"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<div id="preview-public-link">
    <h3>画面上部（header）</h3>
    <?= $this->element('shop_public_page_link', ['facilityId' => 1, 'status' => $previewPublicStatus]) ?>
    <h3>ダッシュボード・各編集画面（inline）</h3>
    <?= $this->element('shop_public_page_link', [
        'facilityId' => 1,
        'status' => $previewPublicStatus,
        'variant' => 'inline',
    ]) ?>
</div>

<h2>施設登録・編集画面の入力（FAC-002～FAC-005）</h2>
<p>
    運営管理者の施設登録・編集画面（SCR-017）の基本情報・営業時間・所在地と連絡先です。
    上の SHOP-008・SHOP-009 の例と id が重なるので、下のリンクで選んだときだけ出します。
    確認用のため、保存のボタンは置いていません。
</p>
<?php
$previewAdminLinks = ['編集' => 'edit', '編集（年中無休）' => 'everyday', '新規登録' => 'add', 'エラーあり' => 'error'];
?>
<ul>
    <?php foreach ($previewAdminLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'facilityAdmin' => $previewLinkValue,
            ])) ?>#preview-admin-facility"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?php if ($previewAdminCase !== null) : ?>
    <?php
    $previewAdminValues = match ($previewAdminCase) {
        'add' => [],
        'error' => [
            'name' => '',
            'category' => 'cafe',
            'description' => '緑を眺める窓辺で、愛犬とゆっくりひと休み。',
            'status' => FacilityStatuses::PUBLIC,
            BusinessHours::STATUS_FIELD => BusinessHours::CONFIRMED,
            'open_time' => '10:00',
            'close_time' => '',
            BusinessHours::CLOSED_TYPE_FIELD => BusinessHours::NONE,
            'closed_days' => ['mon'],
            'prefecture' => '99',
            'city' => '',
            'address_line' => '道玄坂1-2-3',
            'latitude' => '35.658034',
            'longitude' => '200',
            'phone' => '03-0000-1001',
            BarrierFree::fieldName('toilet') => 'maybe',
            BarrierFree::CHECKED_ON_FIELD => '2026-02-30',
            BarrierFree::CHECKED_BY_FIELD => 'admin',
        ],
        'everyday' => [
            'name' => '森のよりみちロッジ',
            'category' => 'hotel',
            'description' => '森に囲まれた、愛犬と泊まれるロッジです。',
            'status' => FacilityStatuses::PUBLIC,
            BusinessHours::STATUS_FIELD => BusinessHours::CONFIRMED,
            'open_time' => '08:00',
            'close_time' => '22:00',
            BusinessHours::CLOSED_TYPE_FIELD => BusinessHours::NONE,
            'closed_days' => [],
            'prefecture' => 20,
            'city' => '北佐久郡軽井沢町',
            'address_line' => '軽井沢1000',
            'latitude' => 36.348,
            'longitude' => 138.597,
            BarrierFree::fieldName('toilet') => BarrierFree::YES,
            BarrierFree::fieldName('elevator') => BarrierFree::NO,
            BarrierFree::fieldName('assistance_dog') => BarrierFree::YES,
            // 1 年以上前の確認日（古い情報の注意が出る）。日付のオブジェクトでも受け取れることも見る
            BarrierFree::CHECKED_ON_FIELD => new DateTimeImmutable('2025-10-01'),
            BarrierFree::CHECKED_BY_FIELD => BarrierFree::CHECKED_BY_FACILITY,
        ],
        default => [
            'name' => 'こもれびカフェ',
            'category' => 'cafe',
            'description' => "緑を眺める窓辺で、愛犬とゆっくりひと休み。\r\n広めの通路と落ち着いた席があります。",
            'status' => FacilityStatuses::CLOSED,
            BusinessHours::STATUS_FIELD => BusinessHours::CONFIRMED,
            'open_time' => '10:00',
            'close_time' => '18:00',
            BusinessHours::CLOSED_TYPE_FIELD => BusinessHours::WEEKLY,
            'closed_days' => ['wed'],
            'prefecture' => '13',
            'city' => '渋谷区',
            'address_line' => '道玄坂1-2-3 こもれびビル1階',
            'latitude' => '35.658034',
            'longitude' => '139.701636',
            'phone' => '03-0000-1001',
            'budget' => '1,000～1,500円',
            'access' => '渋谷駅から徒歩8分',
            BarrierFree::fieldName('toilet') => BarrierFree::YES,
            BarrierFree::fieldName('elevator') => BarrierFree::NO,
            BarrierFree::fieldName('assistance_dog') => BarrierFree::UNKNOWN,
            BarrierFree::CHECKED_ON_FIELD => '2026-06-10',
            BarrierFree::CHECKED_BY_FIELD => BarrierFree::CHECKED_BY_OPERATOR,
        ],
    };
    $previewAdminErrors = $previewAdminCase === 'error' ? [
        'name' => ['_empty' => '施設名を入力してください。（確認用）'],
        'status' => '公開に必要な項目がそろっていないため、公開にできません。下書きで保存してください。（確認用）',
        'close_time' => '「確認済み」のときは、閉店時刻を入力してください。（確認用）',
        BusinessHours::CLOSED_TYPE_FIELD => '「年中無休」のときは、定休日の曜日を選ばないでください。（確認用）',
        'prefecture' => '都道府県を選んでください。（確認用）',
        'city' => '市区町村を入力してください。（確認用）',
        'longitude' => '経度は 122～154 の数で入力してください。（確認用）',
        BarrierFree::fieldName('toilet') => '車いす対応トイレは「あり」「なし」「未確認」から選んでください。（確認用）',
        BarrierFree::CHECKED_ON_FIELD => '最終確認日は、今日までの正しい日付で入力してください。（確認用）',
        BarrierFree::CHECKED_BY_FIELD => '確認者は「施設」か「運営」から選んでください。（確認用）',
    ] : [];
    ?>
    <?= $this->Form->create(null, ['id' => 'preview-admin-facility']) ?>
    <?= $this->element('facility_basic_inputs', [
        'variant' => 'admin',
        'categories' => $previewCategories,
        'publicCode' => $previewAdminCase === 'add' ? null : 'K7M2QX',
        'values' => $previewAdminValues,
        'errors' => $previewAdminErrors,
    ]) ?>
    <?= $this->element('facility_hours_inputs', [
        'variant' => 'admin',
        'values' => $previewAdminValues,
        'errors' => $previewAdminErrors,
    ]) ?>
    <?= $this->element('facility_contact_inputs', [
        'variant' => 'admin',
        'values' => $previewAdminValues,
        'errors' => $previewAdminErrors,
    ]) ?>
    <?= $this->Form->end() ?>
<?php endif; ?>

<h2>犬の同伴条件入力（FAC-007・FAC-008）</h2>
<p>
    運営管理者の施設登録・編集画面（SCR-017）の犬の同伴条件です。基本情報とは別の「保存する」で保存する（FAC-009）ので、
    別のフォームにしています。確認用のため、保存のボタンは置いていません。
</p>
<?php
$previewDogCase = $this->getRequest()->getQuery('dog');
$previewDogLinks = ['入力あり' => 'filled', '新規登録' => 'empty', 'エラーあり' => 'error'];
$previewDogValues = match ($previewDogCase) {
    'empty' => [],
    'error' => [
        DogConditions::sizeField('small') => DogConditions::NO,
        DogConditions::sizeField('medium') => DogConditions::NO,
        DogConditions::sizeField('large') => DogConditions::NO,
        DogConditions::placeField('indoor') => DogConditions::YES,
        // 設備に「条件付き」はないので、未確認になる
        DogConditions::amenityField('dog_run') => DogConditions::CONDITIONAL,
        // 選択肢にない値は、未確認になる
        DogConditions::LEASH_FIELD => 'sometimes',
        DogConditions::RULES_FIELD => '詳しくは https://example.com を見てください。',
        DogConditions::CAUTIONS_FIELD => str_repeat('長い注意事項です。', 34),
    ],
    default => [
        DogConditions::sizeField('small') => DogConditions::YES,
        DogConditions::sizeField('medium') => DogConditions::YES,
        DogConditions::sizeField('large') => DogConditions::CONDITIONAL,
        DogConditions::placeField('indoor') => DogConditions::YES,
        DogConditions::placeField('terrace') => DogConditions::YES,
        DogConditions::placeField('private_room') => DogConditions::NO,
        DogConditions::amenityField('dog_run') => DogConditions::NO,
        DogConditions::amenityField('water_bowl') => DogConditions::YES,
        DogConditions::amenityField('dog_menu') => DogConditions::YES,
        // 正しくない値（maybe）は未確認になる
        DogConditions::amenityField('foot_wash') => 'maybe',
        DogConditions::LEASH_FIELD => 'indoor',
        DogConditions::RULES_FIELD => "椅子やソファに乗せないでください。\r\n混雑時はリードを短く持ってください。",
        DogConditions::CAUTIONS_FIELD => '犬用の敷物をお持ちください。<b>排泄物</b>は飼い主が処理してください。',
    ],
};
$previewDogErrors = $previewDogCase === 'error' ? [
    'dog_sizes' => 'すべての体格が「非対応」のときは、場所を「対応」にできません。（確認用）',
    DogConditions::placeField('indoor') => '体格がすべて「非対応」なので、選び直してください。（確認用）',
    DogConditions::amenityField('dog_run') => 'ドッグランは「あり」「なし」「未確認」から選んでください。（確認用）',
    DogConditions::LEASH_FIELD => 'リードは、選択肢から選んでください。（確認用）',
    DogConditions::RULES_FIELD => '施設ルールに URL は書けません。（確認用）',
    DogConditions::CAUTIONS_FIELD => '注意事項は 300 文字以内で入力してください。（確認用）',
] : [];
?>
<ul>
    <?php foreach ($previewDogLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'dog' => $previewLinkValue,
            ])) ?>#preview-dog-conditions"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->Form->create(null, ['id' => 'preview-dog-conditions']) ?>
<?= $this->element('facility_dog_conditions_inputs', [
    'values' => $previewDogValues,
    'errors' => $previewDogErrors,
]) ?>
<?= $this->Form->end() ?>

<h2>既定写真素材選択（FAC-010）</h2>
<p>
    運営管理者の施設登録・編集画面（SCR-017）の写真の欄です。素材の画像は E チームが用意するまで表示されません。
    「この素材を保存する」を押すと、このページに送られるだけで、保存はされません。
</p>
<?php
$previewStockCase = $this->getRequest()->getQuery('stock');
$previewStockLinks = [
    'まだ選んでいない' => 'none',
    '選んである（カフェ）' => 'selected',
    'カテゴリが公園' => 'park',
    '施設の写真がある' => 'photo',
    'エラーあり' => 'error',
];
$previewStockValues = match ($previewStockCase) {
    'selected' => [StockPhotos::FIELD => 'cafe'],
    // 選択肢にない ID（ファイルの場所）は、どれも選ばない
    'error' => [StockPhotos::FIELD => '../../config/app_local.php'],
    default => [],
};
?>
<ul>
    <?php foreach ($previewStockLinks as $previewLinkLabel => $previewLinkValue) : ?>
        <li>
            <a href="<?= $this->Url->build('/pages/component_preview?' . http_build_query([
                'stock' => $previewLinkValue,
            ])) ?>#preview-stock-photo"><?= h($previewLinkLabel) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?= $this->Form->create(null, ['id' => 'preview-stock-photo']) ?>
<?= $this->element('facility_stock_photo_select', [
    'hasPhoto' => $previewStockCase === 'photo',
    'category' => $previewStockCase === 'park' ? 'park' : 'cafe',
    'values' => $previewStockValues,
    'errors' => $previewStockCase === 'error' ? [
        StockPhotos::FIELD => '選んだ素材は使えません。一覧から選び直してください。（確認用）',
    ] : [],
]) ?>
<?= $this->Form->end() ?>

<h2 id="preview-admin-preview">公開ページ・登録内容確認（FAC-012）</h2>
<p>
    運営管理者の施設登録・編集画面（SCR-017）の、各入力領域の保存のボタンの横に置くリンクです。
    公開状態ごとの見え方を並べています（施設詳細と確認画面はまだないので、押すと 404 になります）。
</p>
<?php
$previewAdminPreviewCases = [
    'new' => ['新規登録（まだ保存していない）', null, null],
    'draft' => ['下書き', 1, FacilityStatuses::DRAFT],
    'public' => ['公開', 1, FacilityStatuses::PUBLIC],
    'closed' => ['休業', 1, FacilityStatuses::CLOSED],
    'private' => ['非公開', 1, FacilityStatuses::PRIVATE],
];
?>
<?php foreach ($previewAdminPreviewCases as $previewArea => [$previewCaseLabel, $previewCaseId, $previewCaseStatus]) : ?>
    <h3><?= h($previewCaseLabel) ?></h3>
    <form class="preview-admin-preview-form" action="#preview-admin-preview">
        <p>
            <label>
                施設名（確認用。書きかえると、E チームの JavaScript で未保存の注意が出る予定）
                <input type="text" name="preview_name_<?= h($previewArea) ?>" value="こもれびカフェ">
            </label>
        </p>
        <button type="submit">保存する</button>
        <?= $this->element('facility_admin_preview_link', [
            'facilityId' => $previewCaseId,
            'status' => $previewCaseStatus,
            'area' => $previewArea,
        ]) ?>
    </form>
<?php endforeach; ?>

<h3>確認画面の上部の帯</h3>
<?php
$previewDraftBanner = $this->getRequest()->getQuery('draftBanner') === 'private'
    ? FacilityStatuses::PRIVATE
    : FacilityStatuses::DRAFT;
?>
<ul>
    <li><a href="<?= $this->Url->build('/pages/component_preview?draftBanner=draft') ?>#preview-admin-preview">下書き</a></li>
    <li><a href="<?= $this->Url->build('/pages/component_preview?draftBanner=private') ?>#preview-admin-preview">非公開</a></li>
</ul>
<?= $this->element('facility_draft_banner', [
    'status' => $previewDraftBanner,
    'savedAt' => $previewDraftBanner === FacilityStatuses::DRAFT ? '2026-12-01 14:30:00' : null,
]) ?>

<h2 id="preview-favorite-button">お気に入りボタンの初期表示（FAV-003）</h2>
<?php
$previewFavoriteCases = [
    'none' => ['未登録', false],
    'added' => ['登録済み', true],
    'unavailable' => ['操作不可（状態を取得できない）', null],
];
?>
<?php foreach (['detail' => '施設詳細用（detail）', 'card' => '検索結果のカード用（card）'] as $previewVariant => $previewVariantLabel) : ?>
    <h3><?= h($previewVariantLabel) ?></h3>
    <?php foreach ($previewFavoriteCases as [$previewCaseLabel, $previewFavorited]) : ?>
        <h4><?= h($previewCaseLabel) ?></h4>
        <?= $this->element('favorite_button', [
            'facilityId' => 1001,
            'facilityName' => 'こもれびカフェ',
            'favorited' => $previewFavorited,
            'variant' => $previewVariant,
        ]) ?>
    <?php endforeach; ?>
<?php endforeach; ?>

<h2 id="preview-favorite-sync">お気に入り状態の画面内同期（FAV-005）</h2>
<p>同じ施設（id 1002）のボタンが 2 つある。登録・解除に成功したら、両方が同じ状態に変わる（E チームの JavaScript）。</p>
<h3>施設詳細用（detail）</h3>
<?= $this->element('favorite_button', [
    'facilityId' => 1002,
    'facilityName' => 'みなとテラスキッチン',
    'favorited' => false,
]) ?>
<h3>検索結果のカード用（card）</h3>
<?= $this->element('favorite_button', [
    'facilityId' => 1002,
    'facilityName' => 'みなとテラスキッチン',
    'favorited' => false,
    'variant' => 'card',
]) ?>

<h2 id="preview-favorite-card">公開中のお気に入り施設表示（FAV-007）</h2>
<?php
$previewFavoriteCards = [
    [
        'facilityId' => 2001,
        'status' => FacilityStatuses::PUBLIC,
        'name' => 'こもれびカフェ',
        'region' => '東京都 渋谷区',
        'category' => 'カフェ',
        'imageSrc' => 'cake-logo.png',
        'expertRating' => 4.3,
        'generalRating' => 3,
    ],
    [
        'facilityId' => 2002,
        'status' => FacilityStatuses::PUBLIC,
        'name' => 'はるいろガーデン',
        'region' => '東京都 世田谷区',
        'category' => '公園',
        'imageSrc' => 'cake-logo.png',
        'imageStock' => true,
        'expertRating' => null,
        'generalRating' => 0,
    ],
    [
        'facilityId' => 2003,
        'status' => FacilityStatuses::PUBLIC,
        'name' => '森のよりみちロッジ',
        'expertRating' => '4.55',
        'generalRating' => 5,
    ],
];
$previewFavoriteCardHtml = [];
foreach ($previewFavoriteCards as $previewFavoriteCard) {
    $previewFavoriteCardHtml[] = $this->element('favorite_card', $previewFavoriteCard + ['headingLevel' => 3]);
}
?>
<?= $this->element('favorite_list', ['cards' => $previewFavoriteCardHtml]) ?>

<h2 id="preview-favorite-unavailable">休業・非公開施設の表示（FAV-008）</h2>
<?php
$previewHiddenFacility = [
    'name' => 'ひみつの施設',
    'region' => '東京都 港区',
    'category' => 'カフェ',
    'imageSrc' => 'cake-logo.png',
    'expertRating' => 4.0,
    'generalRating' => 4.0,
];
$previewUnavailableCards = [
    [
        'facilityId' => 3001,
        'status' => FacilityStatuses::CLOSED,
        'name' => 'みなとテラスキッチン',
        'region' => '神奈川県 横浜市',
        'category' => 'レストラン',
        'imageSrc' => 'cake-logo.png',
        'expertRating' => 4.4,
        'generalRating' => 4.0,
    ],
    ['facilityId' => 3002, 'status' => FacilityStatuses::PRIVATE] + $previewHiddenFacility,
    ['facilityId' => 3003, 'status' => 'deleted'] + $previewHiddenFacility,
    ['facilityId' => 3004] + $previewHiddenFacility,
];
$previewUnavailableCardHtml = [];
foreach ($previewUnavailableCards as $previewUnavailableCard) {
    $previewUnavailableCardHtml[] = $this->element('favorite_card', $previewUnavailableCard);
}
?>
<?= $this->element('favorite_list', [
    'cards' => $previewUnavailableCardHtml,
    'label' => '休業・非公開のお気に入りの施設（確認用）',
]) ?>

<h2 id="preview-favorite-empty">お気に入り 0 件表示・施設検索導線（FAV-009）</h2>
<h3>お気に入りが 0 件のとき</h3>
<?= $this->element('favorite_list', ['cards' => [], 'label' => 'お気に入りの施設（0 件の確認用）']) ?>
<h3>1 件あって、ほかのページにもあるとき（行をすべて解除したときの表示が隠れている）</h3>
<?= $this->element('favorite_list', [
    'cards' => [
        $this->element('favorite_card', [
            'facilityId' => 4001,
            'status' => FacilityStatuses::PUBLIC,
            'name' => 'つきのわ珈琲',
            'region' => '東京都 目黒区',
            'category' => 'カフェ',
            'expertRating' => 4.4,
            'generalRating' => 4.0,
        ]),
    ],
    'label' => 'お気に入りの施設（ページの確認用）',
    'paged' => true,
]) ?>
