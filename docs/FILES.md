# ファイル解説

このアプリに入っている「ファイル 1 つ 1 つが何をしているのか」と「どのチームの担当か」をまとめたページです。

> **はじめての人へ**
> 全部を覚える必要はありません。
> まずは [2 章](#2-チームと担当ファイル) で自分のチームがさわる場所を確認して、
> あとは「このファイルなんだろう？」と思ったときに、辞書のように調べてください。
> チームごとの作業のしかたは [チーム別ガイド](teams/README.md) にあります。

---

## もくじ

- [ファイル解説](#ファイル解説)
  - [もくじ](#もくじ)
  - [1. 先に知っておく言葉](#1-先に知っておく言葉)
  - [2. チームと担当ファイル](#2-チームと担当ファイル)
    - [チーム一覧](#チーム一覧)
    - [担当欄の見かた](#担当欄の見かた)
    - [チームどうしのつながり](#チームどうしのつながり)
  - [3. ページが表示されるまでの流れ](#3-ページが表示されるまでの流れ)
  - [4. 一番上にあるファイル](#4-一番上にあるファイル)
  - [5. config フォルダ（設定）](#5-config-フォルダ設定)
  - [6. src フォルダ（プログラム）](#6-src-フォルダプログラム)
    - [src フォルダの一番上](#src-フォルダの一番上)
    - [src/Controller フォルダ（D チーム）](#srccontroller-フォルダd-チーム)
    - [src/Model フォルダ（B チーム）](#srcmodel-フォルダb-チーム)
    - [src/View フォルダ（C チーム）](#srcview-フォルダc-チーム)
    - [その他のフォルダ](#その他のフォルダ)
  - [7. templates フォルダ（画面）](#7-templates-フォルダ画面)
    - [templates/layout フォルダ（画面の「外わく」）](#templateslayout-フォルダ画面の外わく)
    - [ページの中身](#ページの中身)
    - [templates/element フォルダ（使い回せるパーツ）](#templateselement-フォルダ使い回せるパーツ)
    - [その他](#その他)
  - [8. webroot フォルダ（CSS・画像など）](#8-webroot-フォルダcss画像など)
    - [webroot/css フォルダ（見た目）](#webrootcss-フォルダ見た目)
    - [webroot/font フォルダ（文字のデザイン）](#webrootfont-フォルダ文字のデザイン)
    - [webroot/img フォルダ（画像）](#webrootimg-フォルダ画像)
    - [webroot/js フォルダ（動き）](#webrootjs-フォルダ動き)
  - [9. tests フォルダ（自動チェック）](#9-tests-フォルダ自動チェック)
  - [10. bin フォルダ（コマンド）](#10-bin-フォルダコマンド)
  - [11. .github フォルダ（GitHub の設定）](#11-github-フォルダgithub-の設定)
  - [12. 自動で作られるフォルダ](#12-自動で作られるフォルダ)
  - [13. 中身が空の「.gitkeep」ってなに？](#13-中身が空のgitkeepってなに)

---

## 1. 先に知っておく言葉

このページによく出てくる言葉です。

| 言葉 | 意味 |
| --- | --- |
| **CakePHP** | このアプリを作るための「土台」。ログインやデータベースなど、よく使う機能が最初から用意されている。 |
| **PHP** | このアプリを書いているプログラミング言語。 |
| **データベース** | 会員の情報や投稿など、アプリのデータをしまっておく「表（Excel のようなもの）」の集まり。 |
| **Model（モデル）** | データベースとやりとりする係。データを出し入れする。 |
| **View（ビュー）** | 画面の係。ブラウザに表示される見た目を作る。 |
| **Controller（コントローラー）** | まとめ役。「どのデータを使って、どの画面を出すか」を決める。 |
| **URL** | ブラウザの上に表示されるアドレス。例：`http://localhost:8765/users` |
| **Docker（ドッカー）** | アプリを動かすのに必要なもの（PHP・Apache・データベース）を、**コンテナ（箱）** にまとめて動かす道具。全員が同じ箱を使うので、パソコンごとのちがいが出にくい。開発のときだけ使う（公開サーバーでは使わない）。 |
| **ライブラリ（部品）** | 他の人（世界のどこかにいるエンジニア）が作ってくれた、便利なプログラムのかたまり。 |
| **ログ** | アプリの「日記」。エラーが起きたときの記録が残る。 |
| **キャッシュ** | 速く動かすために、一時的にとっておくデータ。 |

Model・View・Controller の 3 つの関係は、レストランにたとえると分かりやすいです。

| 係 | レストランだと | このアプリだと |
| --- | --- | --- |
| Controller | 注文を受ける店員 | 「この URL が開かれたら、これをする」と決める |
| Model | 冷蔵庫から材料を出す人 | データベースからデータを持ってくる |
| View | お皿に盛り付ける人 | データを見やすい画面にする |

---

## 2. チームと担当ファイル

### チーム一覧

| チーム | 担当 | 主にさわる場所 |
| --- | --- | --- |
| **A** | 全体の統括・管理 | `config/`、`composer.json`、`.github/`、`src/Application.php`、`compose.yml`・`Dockerfile`・`docker/`（開発環境） |
| **B** | Model | `src/Model/` |
| **C** | View | `templates/`、`src/View/` |
| **D** | Controller | `src/Controller/` |
| **E** | デザイン | `webroot/css/`、`webroot/img/`、`webroot/font/` |
| **F** | DB（データベース） | `config/Migrations/`、`config/Seeds/`（Seeds はこれから作る） |
| **G** | テスト | `tests/` |

### 担当欄の見かた

このページの表の一番右の列には、そのファイルを**編集するチーム**を書いています。

| 書き方 | 意味 |
| --- | --- |
| `A` など | そのチームが編集する |
| `C・E` など | 2 つのチームが協力して編集する。さわる前にもう一方のチームに声をかける |
| `全員` | 全チームが、自分のパソコンの分だけ編集する |
| 👀 | 見るだけ。どのチームも基本的に編集しない（変えたいときは A に相談） |
| 🚫 | 絶対に編集しない（自動で作られる・上書きされる） |

> 自分のチームの担当でないファイルを変えたいときは、**そのチームに相談**してください。
> 担当がわからないときは A チームに聞いてください。

### チームどうしのつながり

1 つの機能（たとえば「会員登録」）を作るときは、だいたい次の順番でバトンをわたします。

```text
F（DB）       … データベースに「会員」の表を作る
   ↓
B（Model）    … 「会員」の表を読み書きするプログラムを作る
   ↓
D（Controller）… 「/users/add が開かれたら、会員を登録する」処理を作る
   ↓
C（View）     … 登録フォームの画面を作る
   ↓
E（デザイン）  … 画面の見た目（色・配置・画像）を整える
   ↓
G（テスト）    … ちゃんと動くかをチェックする
```

A チームは、この流れ全体を見守り、設定やルールを管理します。

---

## 3. ページが表示されるまでの流れ

ブラウザでアプリを開くと、次の順番でファイルが使われます。
上から下へ、バトンをわたすように進みます。右側は、その場所を担当するチームです。

```text
① ブラウザで URL を開く
        ↓
② webroot/index.php        … アプリの「玄関」。すべてここから入る         （🚫）
        ↓
③ config/ の設定ファイル     … アプリの設定を読み込む                     （A）
        ↓
④ src/Application.php      … 安全チェックなどをする                     （A）
        ↓
⑤ config/routes.php        … URL を見て「どの Controller の出番か」を決める（A・D）
        ↓
⑥ src/Controller/          … Controller が仕事をする                    （D）
        ↓                     必要なら src/Model/ でデータを持ってくる      （B）
        ↓                     そのデータはデータベースに入っている          （F）
⑦ templates/               … 画面（HTML）を作る                         （C）
        ↓                     webroot/css/ で見た目を整える               （E）
⑧ ブラウザに画面が表示される
```

---

## 4. 一番上にあるファイル

`anabuki2026` フォルダを開いてすぐの場所にあるファイルです。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `README.md` | アプリの説明書。準備のしかたや、毎日の作業の流れが書いてある。 | A |
| `index.php` | まちがって一番上の場所が開かれたときに、本当の玄関（`webroot/index.php`）へ案内するファイル。 | 🚫 |
| `.htaccess` | Apache への指示書。「来た人を全員 `webroot` フォルダへ案内して」と書いてある。Docker では最初から `webroot` を公開しているので、XAMPP で作業するとき（12/9 まで）や、公開サーバー（Xserver）で使う。 | 🚫 |
| `composer.json` | このアプリが使う部品（ライブラリ）の「買い物リスト」。 | A |
| `composer.lock` | 実際に使っている部品の「レシート」。バージョンまで正確に記録されているので、全員が同じ部品を使える。手で書きかえない（A がコマンドで更新する）。 | 🚫 |
| `.editorconfig` | VS Code などのエディタに「字下げはスペース 4 つ」などのルールを教えるファイル。 | 🚫 |
| `.gitattributes` | Git への細かい指示（改行のしかた、画像の扱い方など）。 | 🚫 |
| `.gitignore` | 「GitHub に送らないファイル」のリスト。パスワードが入ったファイルなどを守る。 | A |
| `.vscode/settings.json` | このフォルダを開いた人全員に効く VS Code の設定。字下げや改行をそろえたり、`templates` フォルダの `.php` にもちゃんとコードの色が付くようにしている。 | A |
| `.vscode/extensions.json` | 「入れてください」とおすすめする VS Code の拡張機能のリスト。 | A |
| `.vscode/tasks.json` | テストや書き方チェックなどのコマンドを、VS Code のメニュー（「ターミナル」→「タスクの実行...」）から実行できるようにするファイル。 | A |
| `AGENTS.md` | AI（Claude Code・Codex）が、このフォルダで作業するときに最初に読む説明書。`.env` を絶対に見ない・git の操作は人が行う、というルールや、チームの担当が書いてある。 | A |
| `.agents/skills/` | AI に覚えさせた「決まった作業の手順」。Claude Code と Codex で共通。`setup-check` は準備のチェック、`pr-check` はプルリクエストの前のチェック。 | A |
| `.claude/CLAUDE.md` | Claude Code 用の説明書。`AGENTS.md` を読みこんで、Claude Code だけの話を足している。 | A |
| `.claude/settings.json` | Claude Code に「してよいこと・してはいけないこと」を教える設定。`.env` などのパスワードの入ったファイルを読ませない、git のコマンドを動かさせない、など。 | A |
| `.claude/hooks/guard.php` | AI が道具を使う直前に毎回動く見張り役。`.env` の中身を見ようとしたり、git のコマンドを動かそうとしたら止める。Claude Code と Codex の両方から使う。 | A |
| `.claude/skills/` | Claude Code で `/setup-check`、`/pr-check` と打って呼び出すための入口。手順の中身は `.agents/skills/` にある。 | A |
| `.claude/settings.local.json` | Claude Code の、自分のパソコンだけの設定。GitHub には送られない。 | 全員 |
| `.codex/config.toml` | Codex（CLI・VS Code の拡張機能）の設定。見張り役がすり抜けられないようにしている。 | A |
| `.codex/hooks.json` | Codex が道具を使う直前に、見張り役（`.claude/hooks/guard.php`）を動かす設定。 | A |
| `.codex/rules/guard.rules` | Codex に「git と gh のコマンドは実行してはいけない」と教えるルール。 | A |
| `phpcs.xml` | 「コードの書き方がルールどおりか」をチェックする道具の設定。 | A |
| `phpstan.neon` | 「プログラムにミスがないか」を、動かす前にチェックする道具の設定。 | A |
| `psalm.xml` | `phpstan.neon` と同じ種類の、ミスを探す道具の設定。 | A |
| `phpunit.xml.dist` | 自動チェック（テスト）の設定。 | G |
| `compose.yml` | 開発環境（アプリ・DB・phpMyAdmin）をまとめて動かすための段取り表。`docker compose up -d` で起動する。アプリは <http://localhost:8765>、phpMyAdmin は <http://localhost:8081>、DB は `127.0.0.1:3307`。 | A |
| `Dockerfile` | アプリを動かす箱（コンテナ）の作り方。PHP 8.4 + Apache に、CakePHP に必要な部品を足す。 | A |
| `.dockerignore` | Docker の箱を作るときに、箱へ渡さないファイルのリスト。パスワードが入ったファイルを箱に入れないようにする。 | A |
| `.env.example` | `.env` の見本。DB の名前・ユーザー・パスワード（自分のパソコンの中だけで使う開発用の値）の項目が書いてある。これをコピーして `.env` を作る。 | A |
| `.env` | `compose.yml` が使う、自分のパソコン専用の値。`.env.example` をコピーして作る。GitHub には送らない。AI は中身を見ないので、困ったときは A チームに相談する。 | 全員 |
| `docker/php/php.ini` | 箱の中の PHP の設定（時刻・エラーの表示・速くするための設定など）。 | A |
| `docker/apache/000-default.conf` | 箱の中の Apache の設定。`webroot/` を公開する場所にして、`.htaccess` を使えるようにする。 | A |
| `docker-migration-plan.pdf` | 開発環境を XAMPP から Docker に移す計画。日程（12/2 の授業から Docker で作業する）、続けるかやめるかを決める日（11/27）、リスクと対策、決めたことがまとめてある。 | A |
| `scripts/create_branches.sh` | 各チームの main（`teamB/main` 〜 `teamG/main`）を、GitHub にまとめて作るスクリプト。最初に 1 回だけ A チームが使う。A チームは `main` を直接使うので、`teamA/main` は作らない。 | A |

---

## 5. config フォルダ（設定）

**ひとことで：アプリの設定がまとまっている場所。**
基本的に A チームが管理します。F チームはデータベースの表を作るファイルをここに置きます。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `app.php` | アプリ全体の基本の設定。時間（日本時間など）、エラーの出し方、メールの送り方などを決めている。全員共通。 | A |
| `app_local.php` | **自分のパソコン専用**の設定。データベースのパスワードなどが入っている。秘密の情報があるので、GitHub には送らない。 | 全員 |
| `app_local.example.php` | `app_local.php` の「見本」。最初の準備のときに、これをもとに `app_local.php` が自動で作られる。 | A |
| `.env.example` | 別の書き方で設定をするときの「見本」。今は使っていない。 | A |
| `bootstrap.php` | アプリが動き出すときに一番最初に読まれるファイル。上の設定ファイルを読み込んで、準備をする。 | A |
| `paths.php` | 「`webroot` フォルダはここ」「`logs` フォルダはここ」のように、フォルダの場所を決めている。 | 🚫 |
| `plugins.php` | 追加機能（プラグイン）の一覧。下の 3 つが入っている。 | A |
| `routes.php` | **URL の案内表**。「この URL が開かれたら、この Controller の出番」と決めている。新しい URL を作りたいときは、D が A に相談する。 | A・D |
| `schema/i18n.sql` | 翻訳機能を使うときに必要なデータベースの表。今は使っていない。 | 👀 |
| `schema/sessions.sql` | ログイン状態をデータベースに保存するときに必要な表。今は使っていない。 | 👀 |
| `Migrations/` | **データベースの表を作る・変えるためのファイル**を入れるフォルダ。`bin/cake bake migration ○○` を実行すると自動で作られる。 | F |
| `Migrations/20261209010521_Initial.php` | 最初の 38 個の表（施設・評価・会員・お気に入りなど）をまとめて作るマイグレーション。 | F |
| `Seeds/`（まだない） | データベースに最初から入れておくデータ（ためしの会員など）を書くフォルダ。 | F |

`plugins.php` に入っている追加機能：

- **DebugKit**：開発中、画面の右下に出てくる小さなアイコン。押すと「どんな処理が動いたか」が見られる。
- **Bake（ベイク）**：コマンドを 1 行打つだけで、Controller や Model のファイルを自動で作ってくれる。
- **Migrations（マイグレーション）**：データベースの表を、プログラムで作ったり変えたりできる。F チームが使う。

`routes.php` の案内のしかた：

| 開いた URL | 表示されるもの |
| --- | --- |
| `/`（トップ） | `templates/Pages/home.php` |
| `/pages/○○` | `templates/Pages/○○.php` |
| `/users/add` など | `UsersController` の `add` という処理 |

---

## 6. src フォルダ（プログラム）

**ひとことで：アプリの「頭脳」。PHP のプログラムが入っている場所。**

### src フォルダの一番上

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `Application.php` | アプリの「本部」。ページを開いたとき、Controller に届く前に「安全チェック」をいくつも順番に行う（エラーの処理、怪しいアクセスを止める、フォームのなりすまし防止など）。 | A |

### src/Controller フォルダ（D チーム）

**ひとことで：「どのデータを使って、どの画面を出すか」を決めるまとめ役。**

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `AppController.php` | **すべての Controller の「親」**。ここに書いたことは、全部の Controller で使える。今は「保存しました」のような、1 回だけ出るメッセージ（Flash）の機能を入れている。全体に影響するので、変えるときは A に相談する。 | D |
| `PagesController.php` | `templates/Pages/` にある画面を、そのまま表示するだけの Controller。トップページを出しているのはこれ。 | D |
| `PreviewController.php` | 共通の部品の確認ページ（`templates/Pages/component_preview.php`）を表示するための、お試し用の Controller。<http://localhost:8765/preview> で開く。 | D |
| `ErrorController.php` | 「ページが見つかりません」などのエラーが起きたときに出番になる Controller。 | 👀 |
| `Component/` | いろいろな Controller で使い回したい機能を入れるフォルダ。今は空っぽ。 | D |

> 新しく Controller を作るときは、名前を `○○Controller.php` にします（例：`UsersController.php`）。

### src/Model フォルダ（B チーム）

**ひとことで：データベースとやりとりする係。**
今はすべて空っぽです。F チームがデータベースに表を作ったら、B チームが Bake を使って自動でファイルを作れます。

| フォルダ | 何を入れる？ | 担当 |
| --- | --- | --- |
| `Table/` | **表全体**をあつかうファイル。「データを探す」「保存する」「入力のチェック（空欄はダメ、など）」を書く。例：`UsersTable.php` | B |
| `Entity/` | **データ 1 件分**をあつかうファイル。例：会員 1 人分 = `User.php` | B |
| `Behavior/` | いろいろな Table で使い回したい機能を入れる場所。 | B |
| `Facility/` | 施設検索・表示で使う計算をまとめたフォルダ。`FacilityDistance.php`（2 点間の直線距離）と `FacilityHours.php`（営業中判定・営業時間の文言）を入れる。 | B |

> たとえると、`Table` は「名簿」全体、`Entity` は名簿の「1 行」です。
> **F チームと B チームのちがい**：F は「名簿の用紙（表）」を作り、B は「名簿に書きこんだり読んだりするプログラム」を作ります。

### src/View フォルダ（C チーム）

画面を作るときの「土台」になるプログラムです。画面そのもの（HTML）は `templates/` フォルダにあります。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `AppView.php` | **すべての画面の「親」**。全部の画面で使いたい便利な道具（Helper）があれば、ここに書く。 | C |
| `AjaxView.php` | ページ全体を読み直さずに、一部分だけを入れかえるとき（Ajax）に使う。 | 👀 |
| `BusinessHours.php` | 施設の営業時間の状態（確認済み・未確認）と、定休日の種類（定休日あり・年中無休）の値・名前・順番を 1 か所にまとめたもの。設計書 SCR-017 の FAC-003（営業時間・定休日入力）で使う。 | C |
| `BarrierFree.php` | 施設のバリアフリー情報の項目（車いす対応トイレ、エレベーター、補助犬向け案内）と、状態（あり・なし・未確認）、確認情報（最終確認日・確認者の区分）の値・名前・順番を 1 か所にまとめたもの。設計書 SCR-016 の SHOP-009 と、SCR-017 の FAC-005（バリアフリー情報入力）で使う。 | C |
| `DogConditions.php` | 犬の同伴条件の項目（犬の体格、利用できる場所、犬用の設備）と、状態（対応・条件付き・非対応・未確認、あり・なし・未確認）、リード条件、施設ルール・注意事項の値・名前・順番を 1 か所にまとめたもの。設計書 SCR-017 の FAC-007（犬の体格・利用可能場所・設備入力）と FAC-008（リード条件・施設ルール・注意事項入力）で使う。 | C |
| `FacilityLocation.php` | 施設の所在地に使う、都道府県（47 個）の値・名前・順番と、緯度・経度の有効な範囲を 1 か所にまとめたもの。設計書 SCR-017 の FAC-004（連絡先・住所・アクセス・位置情報入力）と、SCR-004 の DTL-008（外部地図を開く）で使う。 | C |
| `StockPhotos.php` | 運営が用意した既定の写真（素材）の一覧。素材の ID・名前・画像のファイル・合うカテゴリを 1 か所にまとめたもの。設計書 SCR-017 の FAC-010（既定写真素材選択）で使う。 | C |
| `FacilityStatuses.php` | 施設の公開状態（下書き・公開・休業・非公開）の値・名前・順番と、利用者からの見え方の説明を 1 か所にまとめたもの。設計書 SCR-017 の FAC-002（施設基本情報入力）の「公開状態」で使う。 | C |
| `Helper/` | 画面で使い回せる便利な道具を入れるフォルダ。今は空っぽ。 | C |
| `Cell/` | 「お知らせ欄」のように、いろいろな画面に置ける小さなパーツを入れるフォルダ。今は空っぽ。 | C |

### その他のフォルダ

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `Middleware/HostHeaderMiddleware.php` | 本番で公開したときに、ニセのアドレスからのアクセスをはじく「警備員」。開発中は何もしない。 | A |
| `Console/Installer.php` | 最初の準備（`composer install`）のときに 1 回だけ自動で動く。`app_local.php` や、必要なフォルダを作ってくれる。 | 🚫 |

---

## 7. templates フォルダ（画面）

**ひとことで：ブラウザに表示される画面（HTML）が入っている場所。C チームがメインでさわります。**
見た目に関わる部分は E チームと協力します。

### templates/layout フォルダ（画面の「外わく」）

ページの上のメニューや下の部分など、**どのページでも同じ部分**です。
各ページの中身は、この「外わく」の中にはめこまれて表示されます。

```text
=============================
  上のメニュー     ← layout（外わく）
-----------------------------

  ページの中身     ← templates/○○/△△.php

-----------------------------
  下の部分         ← layout（外わく）
=============================
```

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `default.php` | ふつうのページの外わく。CSS の読み込みもここでしている。 | C・E |
| `error.php` | エラーページの外わく。 | C・E |
| `ajax.php` | Ajax 用。外わくなしで、中身だけを出す。 | 👀 |
| `email/html/default.php` | 見た目つきメールの外わく。 | C |
| `email/text/default.php` | 文字だけのメールの外わく。 | C |

### ページの中身

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `Pages/home.php` | 今のトップページ（CakePHP の最初の画面）。データベースにつながっているかなどを確認できる。あとで自分たちのトップページに作りかえる。 | C |
| `Error/error400.php` | 「ページが見つかりません」などのエラー画面。 | C |
| `Error/error500.php` | 「サーバーでエラーが起きました」のエラー画面。開発中は、エラーの原因がくわしく表示される。 | C |

> **新しいページを作るときのルール**
> `templates/Controller の名前/処理の名前.php` に作ります。
> 例：`UsersController` の `index` → `templates/Users/index.php`
> Controller の名前と処理の名前は D チームが決めるので、C チームは D チームと相談しながら作ります。

### templates/element フォルダ（使い回せるパーツ）

いろいろなページに何度も出てくる、小さな部品です。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `flash/success.php` | 成功したときのメッセージ（例：「保存しました」）の見た目。 | C・E |
| `flash/error.php` | 失敗したときのメッセージ（例：「保存できませんでした」）の見た目。 | C・E |
| `flash/info.php` | お知らせメッセージの見た目。 | C・E |
| `flash/warning.php` | 注意メッセージの見た目。 | C・E |
| `flash/default.php` | 上のどれにもあてはまらないメッセージの見た目。 | C・E |
| `facility_photo_upload.php` | 施設の「写真」。今の代表画像と、新しい写真のファイルを選ぶ欄、保存する前のプレビュー、掲載する権利の確認、入力エラー、保存のボタンを出す。施設管理画面と、運営管理者の施設登録・編集画面で使う。設計書 SCR-016 の SHOP-012（施設写真選択・アップロード）と、SCR-017 の FAC-011（施設写真アップロード）にあたる。 | C |
| `facility_stock_photo_select.php` | 運営が用意した写真（素材）から、施設の代表画像を選ぶ欄。素材を画像つきで並べ、選んでいる素材の大きなプレビューと、入力エラー、保存のボタンを出す。施設の写真がまだないときだけ選べる。設計書 SCR-017 の FAC-010（既定写真素材選択）にあたる。 | C |
| `facility_admin_preview_link.php` | 運営管理者の施設登録・編集画面の「公開ページを確認」「登録内容を確認」のリンク。各入力領域の保存のボタンの横に置く。公開・休業の施設は利用者向けの施設詳細を、下書き・非公開の施設は公開前の確認画面を、新しい画面で開く。設計書 SCR-017 の FAC-012（公開ページ・登録内容確認）にあたる。 | C |
| `facility_draft_banner.php` | 公開前の確認画面の上部に出す帯。「下書きの確認（公開されていません）」と、保存した内容だけが出ていることを伝える。運営管理者が、下書き・非公開の施設を、利用者向けの施設詳細と同じ見た目で確かめるときに使う。設計書 SCR-017 の FAC-012（公開ページ・登録内容確認）にあたる。 | C |
| `facility_dog_conditions_inputs.php` | 犬の同伴条件（犬の体格、利用できる場所、犬用の設備、リード条件、施設ルール・注意事項）の入力欄。項目ごとに「対応・条件付き・非対応・未確認」（設備は「あり・なし・未確認」）を選ぶ。項目ごとと、まとまりごとの入力エラーも表示する。設計書 SCR-017 の FAC-007（犬の体格・利用可能場所・設備入力）と FAC-008（リード条件・施設ルール・注意事項入力）にあたる。 | C |

### その他

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `email/html/default.php` | 見た目つきメールの本文の見本。 | C |
| `email/text/default.php` | 文字だけのメールの本文の見本。 | C |
| `cell/` | `src/View/Cell/` のパーツの画面を入れるフォルダ。今は空っぽ。 | C |

---

## 8. webroot フォルダ（CSS・画像など）

**ひとことで：ブラウザから直接見られるファイルを置く場所。E チームがメインでさわります。**

> ⚠️ ここに置いたファイルは、URL を打てば**だれでも見られます**。
> パスワードなど、見られて困るものは絶対に置かないでください。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `index.php` | **アプリの本当の「玄関」**。どのページを開いても、まずここを通る。 | 🚫 |
| `.htaccess` | Apache への指示書。`/users/add` のような URL でも、ちゃんと玄関（`index.php`）に案内する。Docker・公開サーバーのどちらでも使う。 | 🚫 |
| `favicon.ico` | ブラウザのタブに出る小さなアイコン。自分たちのアイコンに変えてもよい。 | E |

### webroot/css フォルダ（見た目）

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `normalize.min.css` | ブラウザ（Chrome、Edge など）ごとの見た目のちがいをそろえる。他の人が作ったもの。 | 🚫 |
| `milligram.min.css` | シンプルできれいな見た目にしてくれる。他の人が作ったもの。 | 🚫 |
| `fonts.css` | `font` フォルダの文字のデザイン（フォント）を使えるようにする。 | E |
| `cake.css` | CakePHP の最初から付いている見た目。 | 👀 |
| `home.css` | 今のトップページ（`Pages/home.php`）専用の見た目。 | 👀 |
| `style.css` | イヌノコトの全画面で使う共通の見た目（色、文字、ボタン、ヘッダー、フッター、下部ナビ）。`normalize`・`milligram`・`fonts`・`cake` より後に読み込んで、上書きする。1 つの画面だけの見た目は、画面ごとの CSS に書く。 | E |
| `top.css` | トップページ（`Pages/home.php`）だけの見た目。`style.css` より後に読み込む。 | E |
| `search.css` | 検索結果の画面（`/search`）だけの見た目。表示の切り替え・施設カード・お気に入りボタン・施設の画像。`style.css` より後に読み込む。 | E |

> 自分たちのデザインは、**新しい CSS ファイルを作って**書くのがおすすめです（例：`style.css`）。
> 作ったファイルは `templates/layout/default.php` で読み込みます（C チームと相談）。

### webroot/font フォルダ（文字のデザイン）

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `raleway-○○.woff2` | 英語の文字のデザイン（Raleway というフォント）。太さや文字の種類ごとにファイルが分かれている。 | 🚫 |
| `Raleway-License.txt` | Raleway フォントを使うときのルール。 | 👀 |
| `cakedingbats-webfont.○○` | CakePHP のアイコン用の文字。いろいろなブラウザで表示できるように、何種類も用意されている。 | 🚫 |

> 新しいフォントを追加するときは、E チームがこのフォルダに入れます。

### webroot/img フォルダ（画像）

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `cake-logo.png`、`cake.logo.svg` | CakePHP のロゴ。今のトップページで使っている。 | 👀 |
| `cake.icon.png` | CakePHP の小さなアイコン。 | 👀 |
| `cake.power.gif` | 「Powered by CakePHP（CakePHP で作りました）」の画像。 | 👀 |

> 自分たちの画像は、E チームがこのフォルダに入れます。

#### イヌノコトの素材

同じ用途の別ファイルには `-alt` や番号を付けています。同一画像をまとめた後の素材は全91点です。

| ファイル | 何をするもの？（元の素材名） | 担当 |
| --- | --- | --- |
| `icons/facility/accessibility.png` | バリアフリーアイコン（車椅子マーク） | E |
| `icons/facility/accessible-toilet.png` | 対応トイレ多機能トイレアイコン（トイレマーク） | E |
| `icons/facility/dog-policy.png` | 犬の同伴条件アイコン（犬マーク  同伴条件・設備） | E |
| `icons/facility/dog-run.png` | ドッグランアイコン | E |
| `icons/facility/elevator.png` | エレベーターアイコン（人物と昇降矢印マーク） | E |
| `icons/facility/paw-wash.png` | 犬の足洗い場アイコン | E |
| `icons/facility/terrace.png` | テラス席アイコン | E |
| `icons/facility/water.png` | 水飲み場アイコン | E |
| `icons/navigation/add.png` | プラス _ 作成アイコン（「＋」マーク）修正版 | E |
| `icons/navigation/assistant.png` | AI・アシスタントアイコン（キラキラ _ 星マーク _ AI検索 _ AIチャット欄）修正版 | E |
| `icons/navigation/back.png` | 戻る  前へアイコン（左矢印 ←  戻る矢印） | E |
| `icons/navigation/bookmark.png` | 保存・ブックマーク | E |
| `icons/navigation/close.png` | 閉じる  キャンセルアイコン（「×」マーク） | E |
| `icons/navigation/edit.png` | 編集アイコン（ペン _ 鉛筆マーク _ 編集中）修正版 | E |
| `icons/navigation/external-link.png` | 外部リンクアイコン（斜め右上矢印マーク  別サイトに飛ぶ矢印） | E |
| `icons/navigation/favorite.png` | お気に入り | E |
| `icons/navigation/gallery.png` | 写真・ギャラリー | E |
| `icons/navigation/home.png` | ホーム（4つの四角 _ グリッドアイコン）修正版 | E |
| `icons/navigation/list.png` | メニュー _ リスト表示アイコン（ハンバーガーメニュー・3本線マーク）修正版 | E |
| `icons/navigation/next.png` | 次へ  展開アイコン（右矢印 →） | E |
| `icons/navigation/no-time-limit.png` | 時間制限なし・条件 | E |
| `icons/navigation/public-view.png` | 利用者側の表示を見る（ビュー切り替えアイコン アカウント関連アイコン | E |
| `icons/navigation/public-view-2.png` | 利用者側の表示を見る（アカウント関連アイコン | E |
| `icons/navigation/public-view-3.png` | 利用者側の表示を見る（・アカウント関連アイコン | E |
| `icons/navigation/quiz.png` | ナレッジ・問題数アイコン1 | E |
| `icons/navigation/reset.png` | 初期化・更新アイコン（リロード  矢印の円マーク） | E |
| `icons/navigation/search.png` | 検索アイコン（虫眼鏡マーク _ 検索するところ）修正版 | E |
| `icons/navigation/send.png` | 投稿  コメント送信ボタン（紙飛行機等  ） | E |
| `icons/navigation/text-size.png` | 文字サイズ変更アイコン（テキスト切替マーク） | E |
| `icons/shop/access.png` | アクセスアイコン（徒歩・足跡マーク） | E |
| `icons/shop/access-alt.png` | アクセスアイコン（電車） | E |
| `icons/shop/budget.png` | 予算・料金アイコン（お金  円マーク  財布等） | E |
| `icons/shop/calendar.png` | 定休日・カレンダーアイコン（カレンダーマーク） | E |
| `icons/shop/category.png` | お店カテゴリ表示アイコン | E |
| `icons/shop/current-location.png` | 現在地  GPS使用アイコン（青い二重丸ターゲットマーク） | E |
| `icons/shop/directions-alt.png` | 地図アプリ連携アイコン（方位磁針  案内マーク） | E |
| `icons/shop/hours.png` | 営業時間・所要時間アイコン（時計マーク） | E |
| `icons/shop/map-pin.png` | マップピン・地図アプリ連携（修正版） | E |
| `icons/shop/no-results.png` | お店が見つからなかった時のアイコン（未検出・404等） | E |
| `icons/shop/phone.png` | 電話・発信アイコン（受話器マーク） | E |
| `icons/shop/pin-1.png` | ピン1  位置情報アイコン（マップピンマーク、数字付きピン） (2) | E |
| `icons/shop/pin-2.png` | ピン2  位置情報アイコン（マップピンマーク、数字付きピン） | E |
| `icons/shop/pin-3.png` | ピン3  位置情報アイコン（マップピンマーク、数字付きピン） | E |
| `icons/shop/pin-4.png` | ピン4  位置情報アイコン（マップピンマーク、数字付きピン） | E |
| `icons/shop/pin-5.png` | ピン5  位置情報アイコン（マップピンマーク、数字付きピン） | E |
| `icons/shop/qr-code.png` | QRコードアイコン（店舗用QRコード） | E |
| `icons/shop/store.png` | 店舗  お店アイコン（建物マーク  店舗情報） | E |
| `icons/status/attention.png` | 重要  注意アイコン1 | E |
| `icons/status/checklist.png` | TO DO・チェックリスト | E |
| `icons/status/dashboard.png` | ダッシュボードアイコン | E |
| `icons/status/data.png` | データアイコン（データベース  ストレージマーク  運営用データ確認）1 | E |
| `icons/status/important.png` | 重要バッジ（「重要」強調ラベルマーク）2 | E |
| `icons/status/notice-alt.png` | お知らせ (1) | E |
| `icons/status/points.png` | ポイントアイコン（「P」マーク  肉球ポイントマーク）1 | E |
| `icons/status/published.png` | 掲載中バッジ（緑色ラベル表示）  管理ページ 営業中店舗分類 | E |
| `icons/status/rating.png` | 評価・レビュー | E |
| `icons/status/report.png` | 通報・報告1 | E |
| `icons/status/reviews.png` | 届いた評価・クチコミ管理（届いた評価  評価割合  有識者評価・同伴評価の分析） | E |
| `icons/status/reviews-alt.png` | 届いた評価・クチコミ管理（届いた評価 ／ 評価割合 ／ 有識者評価・同伴評価の分析） | E |
| `icons/status/shop-badge.png` | 店舗バッジ付きショップアイコン1 | E |
| `icons/status/unpublished.png` | 掲載停止  休業中  非公開バッジ（灰色ラベル  目隠しマーク） | E |
| `icons/status/unpublished-alt.png` | 掲載停止 ／ 休業中 ／ 非公開バッジ（灰色ラベル ／ 目隠しマーク） | E |
| `icons/status/warning.png` | 警告・エラー | E |
| `icons/user/account.png` | 利用者 ／ アカウント名アイコン（人物シルエットマーク） | E |
| `icons/user/account-alt.png` | 利用者  アカウント名アイコン（人物シルエットマーク） | E |
| `icons/user/allergy.png` | 犬アレルギー表示アイコン（アレルギーマーク） | E |
| `icons/user/allergy-alt.png` | 犬アレルギー表示アイコン（アレルギーマーク） (1) | E |
| `icons/user/email.png` | メールアイコン | E |
| `icons/user/email-alt.png` | メールアイコン | E |
| `icons/user/expert.png` | 有識者バッジ（確認中・不可も同じ画像） | E |
| `icons/user/logout.png` | ログアウトボタン | E |
| `icons/user/logout-alt.png` | ログアウトボタン (1) | E |
| `icons/user/non-expert.png` | 非有識者マーク | E |
| `icons/user/non-owner.png` | 非飼育者アイコン ／ バッジ | E |
| `icons/user/non-owner-2.png` | 非飼育者アイコン  バッジ | E |
| `icons/user/non-owner-3.png` | 非飼育者アイコン  バッジ (1) | E |
| `icons/user/owner.png` | 飼育者アイコン ／ バッジ（犬の顔シルエットマーク ／ 飼い主カテゴリ） | E |
| `icons/user/owner-alt.png` | 飼育者アイコン  バッジ（犬の顔シルエットマーク  飼い主カテゴリ） | E |
| `icons/user/password.png` | パスワードアイコン（鍵マーク） (1) | E |
| `icons/user/password-alt.png` | パスワードアイコン（鍵マーク） | E |
| `icons/user/password-toggle.png` | パスワード表示切替アイコン（目の開マーク） | E |
| `icons/user/password-toggle-alt.png` | パスワード表示切替アイコン（目の閉マーク） | E |
| `icons/user/signed-in.png` | ログイン中表示アイコン | E |
| `icons/user/signed-in-alt.png` | ログイン中表示アイコン (1) | E |
| `illustrations/concept.png` | 私たちの考え（コンセプト）アイコン | E |
| `illustrations/concept-2.png` | 私たちの考え（コンセプト）アイコン2 | E |
| `illustrations/event.png` | 各種イベント用のイラスト | E |
| `illustrations/event-alt.png` | 各種イベント用のイラスト | E |
| `illustrations/tagline.png` | キャッチコピーのイラスト | E |
| `illustrations/tagline-alt.png` | キャッチコピーのイラスト | E |
| `logo/inunokoto.png` | イヌノコト公式ロゴ（肉球付きイヌマーク） | E |

### webroot/js フォルダ（動き）

JavaScript（画面に動きをつけるプログラム）を入れるフォルダです。
担当は **C・E** です（画面の動きは C、見た目のアニメーションは E が中心）。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `site-header.js` | スマートフォン用メニューを開閉し、文字サイズの選択を保存する。 | C・E |

---

## 9. tests フォルダ（自動チェック）

**ひとことで：「アプリがちゃんと動くか」を、人の代わりに自動でチェックするプログラム。G チームの担当です。**
PowerShell で `docker compose exec web composer test` を実行すると動きます（Docker の箱の中で動きます）。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `bootstrap.php` | チェックを始める前の準備。チェック用のデータベースを用意する。 | G |
| `schema.sql` | チェック用のデータベースの表を書く場所。今は使っていない。 | 👀 |
| `TestCase/ApplicationTest.php` | `src/Application.php` がちゃんと動くかのチェック。 | G |
| `TestCase/Controller/PagesControllerTest.php` | `PagesController` のチェック。トップページが表示されるか、ないページでちゃんとエラーになるか、などを確かめる。 | G |
| `Fixture/` | チェックで使う「ためしのデータ」を入れるフォルダ。マイグレーションの表ごとに 1 つずつある。 | G |
| `Fixture/AiUsageLogsFixture.php` | `ai_usage_logs` のチェック用データ。 | G |
| `Fixture/ExpertApplicationDocumentsFixture.php` | `expert_application_documents` のチェック用データ。 | G |
| `TestCase/` の中の空のフォルダ | 新しく作ったプログラムのチェックを入れる場所。`src/` と同じ形にそろえる。 | G |

> 例：D チームが `src/Controller/UsersController.php` を作ったら、
> G チームは `tests/TestCase/Controller/UsersControllerTest.php` を作ってチェックします。

---

## 10. bin フォルダ（コマンド）

**ひとことで：CakePHP に命令するためのファイル。Docker の箱の中で、`docker compose exec web bin/cake ○○` の形で使う。**

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `cake` | `bin/cake ○○` と打ったときに動く入り口。箱の中（Linux）では、これが動く。 | 🚫 |
| `cake.bat` | Windows の PowerShell で `bin/cake ○○` と打ったときに動く入り口。XAMPP で作業するとき（12/9 まで）だけ使う。 | 🚫 |
| `cake.php` | `cake` と `cake.bat` が中で使っているファイル。 | 🚫 |
| `bash_completion.sh` | コマンドを途中まで打って Tab キーを押すと、残りを自動で入力してくれる機能。 | 🚫 |

よく使う命令の例（どれも PowerShell で、`cd C:\xampp\htdocs\anabuki2026` をしてから打つ）：

| 打つコマンド | 何が起きる？ | 使うチーム |
| --- | --- | --- |
| `docker compose exec web bin/cake bake migration CreateUsers` | 「会員の表を作る」ためのファイルを自動で作る | F |
| `docker compose exec web bin/cake migrations migrate` | データベースの表を最新の状態にする | 全員 |
| `docker compose exec web bin/cake bake model Users` | `UsersTable.php` と `User.php` を自動で作る | B |
| `docker compose exec web bin/cake bake controller Users` | `UsersController.php` を自動で作る | D |
| `docker compose exec web bin/cake bake template Users` | `templates/Users/` の画面を自動で作る | C |
| `docker compose exec web composer test` | 自動チェック（テスト）を実行する | G |

> 箱の中で作られたファイルも、`C:\xampp\htdocs\anabuki2026` の中にそのまま出てきます（VS Code ですぐ開けます）。

> `bin/cake migrations migrate` は、F チームが表を変えたあと、**全員が自分のパソコンで実行**します。
> 実行しないと、自分のパソコンのデータベースだけ古いままになってしまいます。

---

## 11. .github フォルダ（GitHub の設定）

**ひとことで：GitHub で自動的に動くしくみの設定。** A チームがさわります。

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `workflows/ci.yml` | プルリクエストを出したときに、自動チェック（テスト）とコードの書き方チェック、PHPStan（動かす前にミスを探す道具）を、GitHub が代わりにやってくれる設定。 | A |
| `workflows/stale.yml` | 長いあいだ放置されている Issue やプルリクエストを、自動で閉じる設定。 | A |
| `dependabot.yml` | 使っている部品に新しいバージョンが出たら、自動で「更新しませんか？」とプルリクエストを作ってくれる設定。 | A |
| `ISSUE_TEMPLATE.md` | Issue（「ここがおかしい」「こうしてほしい」の報告）を書くときの見本。 | A |
| `PULL_REQUEST_TEMPLATE.md` | プルリクエストを書くときの見本。 | A |

> `ISSUE_TEMPLATE.md` と `PULL_REQUEST_TEMPLATE.md` は、まだ英語のままです。チーム用に日本語で書きかえると使いやすくなります。

---

## 12. 自動で作られるフォルダ

ここにあるフォルダは、パソコンの中で自動で作られます。GitHub には送られません。

| フォルダ | 何が入っている？ | 担当 |
| --- | --- | --- |
| `vendor/` | `composer install` でダウンロードした部品（CakePHP 本体など）。編集しても、次の `composer install` で元に戻ってしまう。**アプリが使うのは Docker の保管庫の中のもの**で、Windows 側の `vendor/` は VS Code の候補表示のためだけにある。 | 🚫 |
| `tmp/` | 一時的なファイル（キャッシュなど）。Docker では保管庫の中にあるので、Windows 側の `tmp/` は使われない。アプリの動きがおかしいときは、`docker compose exec web bin/cake cache clear_all` でキャッシュを消すと直ることがある。 | 🚫 |
| `logs/` | アプリの「日記」。Docker では保管庫の中にあるので、`docker compose exec web cat logs/error.log` で見る。エラーの原因のヒントが書いてある。 | 👀 |
| `.phpunit.cache/` | 自動チェックを速くするための一時ファイル。 | 🚫 |

---

## 13. 中身が空の「.gitkeep」ってなに？

Git には「**空っぽのフォルダは記録できない**」というルールがあります。
そこで、空っぽのフォルダにも GitHub に送れるように、中身が空のファイルを 1 つ入れています。それが `.gitkeep` です。

フォルダにファイルを作ったあとは、`.gitkeep` は消しても残してもどちらでも大丈夫です。

---

## 14. docs フォルダ（説明書）

話し合いの内容や、作業のまとめを置くフォルダです。（担当: A）

| ファイル | 何をするもの？ | 担当 |
| --- | --- | --- |
| `FILES.md` | このプロジェクトのファイルを、フォルダごとに説明した一覧。 | A |
| `teams/README.md` | チームごとの担当や、CakePHP の名前の決まり（表は複数形など）。 | A |
| `plugins.md` | 使っている外部の部品（プラグイン）の説明。 | A |
| `concerns.md` | みんなで話し合いたいこと・気になっていること。 | A |
| `composer-check-fix-proposal.md` | `composer check` を通すための修正方針（マイグレーション・テスト・モデル）。 | B・F |
| `search-interface.md` | 施設検索（SCR-002）で、D → View / B → D の受け渡し名・形と実装案。 | B（D・C 確認待ち） |
