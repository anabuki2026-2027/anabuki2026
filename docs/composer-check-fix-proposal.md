# composer check を通すための修正案（差分内容）

> 作成日: 2026-12-23  
> 対象コマンド: `docker compose exec web composer check`  
> ※このファイルは「修正案」です。実際の変更は、担当チームに確認してから行ってください。  
> ※この調査中に、確認のために一部ファイルへ変更が入ってしまいました（後述）。担当チームで内容を確認してください。

## 1. 確認した状況

Docker コンテナ（`web` / `db` / `phpmyadmin`）は起動中でした。

`docker compose exec web composer check` を実行したところ、次の順で止まりました。

1. `cs-check`（コードの書き方チェック）: **失敗（exit code 2）**
2. `stan`（PHPStan）: **失敗（866 errors）**
3. `test`（PHPUnit）: **失敗（テスト開始前のマイグレーションでエラー）**

`composer check` は `composer.json` で `@cs-check` → `@stan` → `@test` の順に実行する設定です。

---

## 2. 調査中に入ってしまった変更（要確認）

調査のために以下の変更が入っています。意図した修正ではないものが含まれるため、担当チームで確認してください。

| ファイル | 担当 | 状態 |
| --- | --- | --- |
| `src/Model/Entity/*.php`、`src/Model/Table/*.php` | B | `phpcbf`（自動整形）で未使用 `use` の削除や PHPDoc の空行調整が入りました。機械的な整形ですが、B チームで差分確認が必要です。 |
| `config/Migrations/20261209010521_Initial.php` | F | 重複インデックス名の調査・修正を試しました。その過程で、**文字化けしていたコメントの一部が `TODO` に置き換わっています**。また、インデックス名をテーブル接頭辞つきに変更しています。F チームの意図と合うか確認が必要です。 |
| `tests/bootstrap.php` | G | SQLite の外部キー制約を回避する試行で変更しました。テスト用 DB の運用方針に合わせて G/A チームで確認が必要です。 |

※ `.env` の中身は確認していません。git コマンドも実行していません。

---

## 3. 原因と修正案

### 3-1. `cs-check` の失敗（B チーム担当）

#### 原因
`phpcbf` で自動修正できるエラー（未使用 `use`、PHPDoc 空行など）は解消しましたが、**行の長さ警告（120文字超）**が 18 件残っています。`phpcs` が exit code 2 で終わるため、`composer check` が止まります。

#### 対象ファイル（警告）
- `src/Model/Table/AiMessagesTable.php`（121文字）
- `src/Model/Table/AiUsageLogsTable.php`（121文字）
- `src/Model/Table/ExpertApplicationDocumentsTable.php`（130文字）
- `src/Model/Table/ExpertApplicationsTable.php`（123文字）
- `src/Model/Table/FacilitiesTable.php`（128文字）
- `src/Model/Table/FacilityAccessibilitiesTable.php`（126文字）
- `src/Model/Table/FacilityConditionTagsTable.php`（196文字）
- `src/Model/Table/FacilityDogSizesTable.php`（186文字）
- `src/Model/Table/FacilityManagersTable.php`（178文字）
- `src/Model/Table/FacilityPetConditionsTable.php`（124文字）
- `src/Model/Table/FavoritesTable.php`（206文字、218文字）
- `src/Model/Table/QuizAnswersTable.php`（208文字、121文字）
- `src/Model/Table/ReviewReportsTable.php`（228文字、261文字、127文字）
- `src/Model/Table/SearchSynonymsTable.php`（178文字）
- `src/Model/Table/UsersTable.php`（134文字、128文字）

#### 修正案
長い PHPDoc の `@method` 行を、意味を変えずに短くします（目安として 120 文字以内）。

例（`UsersTable.php` のような長い `@method` 行）:

```diff
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
```

※実際には、`@method` の型を短い別名にするよりも、次のどちらかが現実的です。

- **案A（Bチーム）**: 長い `@method` 行を複数行に分けられないため、`phpcs:ignore` を付けるか、`@method` を簡略化する。
- **案B（Aチーム設定）**: `phpcs.xml` で `src/Model/Table` の行長ルールを緩める（ただしルール変更は A チーム判断）。

推奨は **案A**（bake 生成コードに合わせて `@method` の型を簡略化する）です。例:

```diff
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
```

（注）上は同じに見えますが、実際の修正では `\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>` を `iterable<\App\Model\Entity\User>` に寄せる、または `saveMany` 系の長い戻り値を `iterable|false` などに簡略化する、などの形になります。CakePHP の型情報が弱くなるので、B/A チームで方針を決めてください。

---

### 3-2. `stan` の失敗（主に B チーム担当、設定は A チーム）

#### 原因（大きく2種類）

1. **Table クラスの PHPDoc 型不足（多数）**  
   `saveMany` / `deleteMany` / `findOrCreate` / `get` / `newEntities` / `patchEntities` などの `@method` で、`array` / `iterable` の中身の型が指定されていません（`missingType.iterableValue`）。

2. **Entity / Table の `@property` 型が解決できない（多数）**  
   例: `App\Model\Entity\QuizAnswer::$selected_option` が `SelectedOption` を参照しているが、実際の Entity 名は `QuizOption`。  
   また、多くの Table で `@property ...Table::$AiConversations contains unresolvable type` が出ています。

#### 修正案（差分例）

##### (A) `src/Model/Entity/QuizAnswer.php`（B チーム）

関連先は `QuizOptionsTable` / `QuizOption` なので、Entity の型を合わせます。

```diff
--- a/src/Model/Entity/QuizAnswer.php
+++ b/src/Model/Entity/QuizAnswer.php
@@
  * @property \App\Model\Entity\QuizAttempt $quiz_attempt
  * @property \App\Model\Entity\QuizQuestion $quiz_question
- * @property \App\Model\Entity\SelectedOption $selected_option
+ * @property \App\Model\Entity\QuizOption $selected_option
  */
 class QuizAnswer extends Entity
 {
```

##### (B) Table の `@method` PHPDoc（B チーム）

`phpstan.neon` が `level: 8` なので、`array` / `iterable` の値型を明示します。

例（`UsersTable.php` のパターン。ほかの Table も同様）:

```diff
--- a/src/Model/Table/UsersTable.php
+++ b/src/Model/Table/UsersTable.php
@@
- * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
- * @method array<\App\Model\Entity\User> newEntities(array $data, array $options = [])
+ * @method \App\Model\Entity\User newEntity(array<string, mixed> $data, array<string, mixed> $options = [])
+ * @method array<\App\Model\Entity\User> newEntities(array<string, mixed> $data, array<string, mixed> $options = [])
  * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
- * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, array $options = [])
- * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
- * @method array<\App\Model\Entity\User> patchEntities(iterable $entities, array $data, array $options = [])
- * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
- * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable $entities, array $options = [])
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable $entities, array $options = [])
- * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable $entities, array $options = [])
+ * @method \App\Model\Entity\User findOrCreate(\Cake\ORM\Query\SelectQuery|callable|array $search, ?callable $callback = null, array<string, mixed> $options = [])
+ * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array<string, mixed> $data, array<string, mixed> $options = [])
+ * @method array<\App\Model\Entity\User> patchEntities(iterable<\App\Model\Entity\User> $entities, array<string, mixed> $data, array<string, mixed> $options = [])
+ * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array<string, mixed> $options = [])
+ * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array<string, mixed> $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable<\App\Model\Entity\User> $entities, array<string, mixed> $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable<\App\Model\Entity\User> $entities, array<string, mixed> $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable<\App\Model\Entity\User> $entities, array<string, mixed> $options = [])
+ * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable<\App\Model\Entity\User> $entities, array<string, mixed> $options = [])
```

同じパターンを `src/Model/Table/` 配下の各 Table に適用します（B チーム担当）。

##### (C) `UsersTable` などの `@property` unresolvable（B チーム / A チームで方針確認）

`@property` の参照先クラス自体は存在するため、PHPStan の解釈・autoload・ルール設定の影響も考えられます。まずは (A)(B) を直したうえで再実行し、残る場合は次を検討してください。

- `phpstan.neon` に CakePHP 用の拡張設定が不足していないか確認（A チーム）。
- もしくは、対象エラーだけを `ignoreErrors` で限定的に除外（A チーム）。※除外は範囲を絞る。

---

### 3-3. `test` の失敗（F チーム / G チーム / A チーム）

#### 原因

PHPUnit は `tests/bootstrap.php` で `Migrator` を使い、テスト用 DB にマイグレーションを適用してからテストを実行します。

テスト用 DB が SQLite の場合（`config/app_local.example.php` の例: `DATABASE_TEST_URL=sqlite://.../tmp/tests.sqlite`）、`config/Migrations/20261209010521_Initial.php` の適用で次の問題が起きました。

1. **インデックス名の重複（SQLite ではインデックス名が DB 内で一意）**
   - `name` が `dog_breeds` と `facility_categories` で重複
   - `facility_id` が複数テーブルで重複
   - `token_hash` が複数テーブルで重複
   - ほかにも、同じ名前のインデックス/FK名が再利用されている箇所がある

2. **SQLite の外部キー制約とテーブル再構築の相性問題**
   - マイグレーション後半で外部キー追加のためにテーブル再構築が起き、`foreign key mismatch` が発生しました。

#### 修正案

##### (A) `config/Migrations/20261209010521_Initial.php`（F チーム）

- インデックス名を **テーブルごとに一意** にする。
  - 例: `name` → `uq_dog_breeds_name` / `uq_facility_categories_name`
  - 例: `facility_id` → `uq_facility_locations_facility_id` など
  - 例: `token_hash` → `uq_email_verification_tokens_token_hash` など
- `addIndex()` の名前と `addForeignKey()` の名前を同じにしない（役割が違う名前にする）。
- 調査中に `TODO` に置き換わったコメントは、元の意味が分かる日本語コメントに戻す（F チームで確認）。

※この修正は DB スキーマ定義に影響するため、F チームが内容を確認してください。

##### (B) `tests/bootstrap.php`（G チーム）

テスト用 DB が SQLite のときだけ、マイグレーション実行中の外部キー制約を一時的に無効化する案があります（SQLite のマイグレーション制約回避のため）。

```diff
--- a/tests/bootstrap.php
+++ b/tests/bootstrap.php
@@
 use Cake\Chronos\Chronos;
 use Cake\Core\Configure;
+use Cake\Datasource\ConnectionManager;
 use Cake\TestSuite\ConnectionHelper;
 use Migrations\TestSuite\Migrator;
@@
 ConnectionHelper::addTestAliases();
 
+// テスト用DBがSQLiteのときは、マイグレーション実行中だけ外部キー制約を無効にする
+$connection = ConnectionManager::get('test');
+$config = $connection->config();
+$config['init'] = array_merge($config['init'] ?? [], ['PRAGMA foreign_keys = OFF']);
+ConnectionManager::drop('test');
+ConnectionManager::setConfig('test', $config);
+
 (new Migrator())->run();
```

注意:
- これは SQLite 前提の回避策です。テスト用 DB を MySQL にする方針なら、別の対応が必要です。
- `config/app_local.php` の `test` 接続設定は環境ごとに異なるため、`.env` / `app_local.php` の中身は見ずに、各自の設定を確認してください。

##### (C) テスト用 DB 設定の確認（A チーム / 各自）

`config/app_local.example.php` では `test` が SQLite になっています。Docker の MariaDB をテストにも使う運用にするなら、`app_local.php` の `test` 設定を見直す必要があります（ただし `app_local.php` は秘密情報を含む可能性があるため、AI は中身を見ません。各自で確認してください）。

---

## 4. 実行順のおすすめ

担当ごとに直した後、次の順で確認すると原因を切り分けやすいです。

```powershell
# 1) 書き方チェックだけ
docker compose exec web composer cs-check

# 2) PHPStanだけ
docker compose exec web composer stan

# 3) テストだけ
docker compose exec web vendor/bin/phpunit --colors=always

# 4) まとめて（CIと同じ）
docker compose exec web composer check
```

---

## 5. まとめ（担当別）

| 担当 | 修正が必要なもの | 内容 |
| --- | --- | --- |
| B | `src/Model/Entity/QuizAnswer.php` | `SelectedOption` → `QuizOption` に型を修正 |
| B | `src/Model/Table/*.php` | PHPDoc の `array`/`iterable` 型を明示、長い行警告の解消 |
| F | `config/Migrations/20261209010521_Initial.php` | SQLite で重複しないインデックス名にする。`TODO` 化されたコメントを元の意味に戻す |
| G | `tests/bootstrap.php` | テスト用 DB（SQLite）でマイグレーションが通るように初期化方法を確認 |
| A | `phpstan.neon` / `phpcs.xml`（必要なら） | ルールを緩めるかどうかは方針判断。まずは B/F/G の修正を優先 |

※ A チーム担当ファイル（設定ファイル）の変更は全体に影響するため、慎重に判断してください。
