# 施設検索（SCR-002）B・D・C 受け渡し仕様（案）

> 作成日: 2026-12-30  
> 対象: `/search`（施設検索・検索結果画面 / SCR-002）  
> 関連部品: `templates/element/search_*.php`、`templates/element/facility_card*.php`  
> 状態: **B チーム案**（D・C チーム確認待ち）

## 目的

C チームが作成した検索画面の部品が期待する値と、B チーム（Model）が用意する値の名前・形を合わせます。  
D チームは Controller でこの形にそろえて View に渡し、B チームはこの形で取り出せる検索処理・整形処理を用意します。

## 前提

- 画面本体 `templates/Pages/search.php` と Controller（`/search`）はこの時点では未作成です。
- C チームの担当は部品の HTML と目印（class / `data-*` / URL の形）です。見た目は E チーム、検索処理・データ受け渡しは B・D チームです。
- 「0 件」と「検索失敗」は別の状態です。0 件は空の結果、失敗は `$searchError` で表示します。

## D → View に渡す変数（確定したい名前）

| 変数 | 型 | 必須 | 説明 |
| --- | --- | --- | --- |
| `$filters` | `array<string, mixed>` | 必須 | 確定済みの検索条件。URL クエリ名と同じキーを使う。 |
| `$options` | `array<string, array<string, string>>` | 推奨 | 条件の値 => 表示名の表。チップ表示・選択肢表示に使う。 |
| `$facilities` | `array<int, array<string, mixed>>` | 必須 | 施設カード 1 件分の配列の一覧（表示順のまま）。 |
| `$totalCount` | `int` | 必須 | 検索結果の総件数（0 件判定・件数表示に使う）。 |
| `$searchError` | `string\|bool\|null` | 任意 | 検索失敗時だけ設定。`true` または利用者向けメッセージ文字列。通常時・0 件時は `null`。 |

## `$filters` の形（URL クエリと同じ）

部品が参照するキーは `search_filter_panel.php` / `search_condition_chips.php` / `search_view_switch.php` / `component_preview.php` に合わせます。

| キー | 型 | 複数 | 例 | B チーム案 |
| --- | --- | --- | --- | --- |
| `q` | `string` | いいえ | `'カフェ'` | キーワード。前後空白はトリム。空文字は未指定扱い。 |
| `prefecture` | `string` | いいえ | `'13'` | エリア条件。**`FacilityLocation::PREFECTURES` のコード（`'01'`〜`'47'`）**（表示名は `$options['prefecture']` で持つ）。都道府県名（`'東京都'`）も受け付けてコードへ変換する。 |
| `categories` | `string[]` | はい | `['cafe']` | 施設カテゴリ。**案: `facility_categories.id` を文字列で渡す**（既存テーブルに code カラムがないため）。表示名は `facility_categories.name`。 |
| `sizes` | `string[]` | はい | `['small']` | 犬サイズ。**案: `dog_sizes.size_code`**（`DogConditions::SIZES` のキーと合わせる）。 |
| `conditions` | `string[]` | はい | `['small_cafe']` | 条件・設備タグ。**案: `condition_tags.code`**（`DogConditions::PLACES + AMENITIES` のキーと合わせる）。 |
| `access` | `string[]` | はい | `['toilet']` | バリアフリー。**案: `BarrierFree::ITEMS` のキー**（`facility_accessibilities` の項目に対応付ける）。 |
| `openNow` | `string\|int\|bool` | いいえ | `'1'` | `1` / `true` のとき「いま営業中」のみ。 |
| `favorites` | `string\|int\|bool` | いいえ | `'1'` | `1` / `true` のときお気に入りのみ。会員は `user_id`、ゲストは `visitor_key`（D が判定して B に渡す）。 |
| `sort` | `string` | いいえ | `'recommended'` | 並び順。未指定時のデフォルトは D・B で決める。許可値以外はデフォルトに戻す。 |
| `page` | `int\|string` | いいえ | `2` | ページ番号。1 ページ目は URL に出さない運用を推奨（`search_reset_link` / チップの仕様と一致）。 |

### `$filters` の扱いルール（B 案）

- View に渡す `$filters` は **確定済み**（バリデーション後）の値にする。未対応の値は無視またはデフォルトへ戻す。
- 配列系は空文字・重複を除いた配列に正規化する。
- `q` は `trim` 後に空なら未指定。
- `openNow` / `favorites` は有効なときだけ `'1'`（または `true`）として扱う。
- `page` は 1 以上の整数。範囲外は 1 ページ目に丸める。

## `$options` の形

チップの表示名に使います。キーは `$filters` と同じです。

```php
$options = [
    'prefecture' => [
        '13' => '東京都',
        '14' => '神奈川県',
    ],
    'categories' => [
        '1' => 'カフェ',
        '2' => 'ドッグラン',
    ],
    'sizes' => [
        'small' => '小型犬',
        'medium' => '中型犬',
    ],
    'conditions' => [
        'small_cafe' => '小型犬OK',
        'terrace' => 'テラス席あり',
    ],
    'access' => [
        'toilet' => '多目的トイレ',
        'slope' => 'スロープあり',
    ],
];
```

| キー | 省略時の挙動 | B チーム案 |
| --- | --- | --- |
| `prefecture` | 名前が引けず値がそのまま表示される | `FacilityLocation::PREFECTURES`（`'01' => '北海道'`〜`'47' => '沖縄県'`）。 |
| `categories` | 同上 | `FacilityCategoriesTable` を `display_order` 順で取得。 |
| `sizes` | `DogConditions::SIZES` を使用 | `DogSizesTable` と `DogConditions::SIZES` のコードを一致させる。 |
| `conditions` | `DogConditions::PLACES + AMENITIES` を使用 | `ConditionTagsTable`（`is_active=1`）と一致させる。 |
| `access` | `BarrierFree::ITEMS` を使用 | `BarrierFree::ITEMS` のキーと `facility_accessibilities` の判定を一致させる。 |

## `$facilities` の形（施設カード 1 件分）

`facility_card.php` が参照するキーに合わせます。

```php
$facilities = [
    [
        'id' => 101,
        'code' => 'tokyo-dogrun-a',
        'name' => '渋谷わんこカフェ',
        'status' => 'public',          // public | closed
        'image' => '/img/facilities/tokyo-dogrun-a-main.jpg',
        'imageStock' => false,
        'category' => 'カフェ',
        'region' => '東京都 渋谷区',
        'hours' => '営業中 18:00まで',
        'isOpen' => true,              // true | false | null（不明）
        'schedule' => '10:00〜18:00・定休日 月',
        'expertRating' => 4.8,         // 1〜5 の数値。未評価は null
        'generalRating' => 4.2,        // 1〜5 の数値。未評価は null
        'reviewCount' => 24,           // 0 以上の整数
        'conditions' => ['小型犬OK', 'テラス席'],
        'favorited' => false,
    ],
];
```

| キー | 型 | 未設定時の表示 | B チーム案（元データ） |
| --- | --- | --- | --- |
| `id` | `int\|string` | お気に入りボタン非表示 | `facilities.id` |
| `code` | `string` | 詳細リンク非表示 | `facilities.facility_code`（`/facilities/{code}` 用） |
| `name` | `string` | `名前未登録` | `facilities.facility_name` |
| `status` | `string` | 公開扱い | `facilities.status`。カードが表示するのは `public` / `closed` のみ。 |
| `image` | `string\|null` | 代替画像 | `facility_photos` の代表画像（`is_main` 優先、次に `display_order`）。 |
| `imageStock` | `bool` | 施設写真扱い | 運営素材なら `true`。判定元が無い場合は F/D と確認。 |
| `category` | `string` | 非表示 | `facility_categories.name` |
| `region` | `string` | 非表示 | `facility_locations.prefecture` + 市区町村などを表示用に組み立て。 |
| `hours` | `string` | `営業時間は確認してください` | 当日の営業状態から文言を生成。 |
| `isOpen` | `bool\|null` | 色分けなし | 営業中なら `true`、時間外なら `false`、判定不能なら `null`。 |
| `schedule` | `string` | 非表示 | 通常営業時間・定休日の要約。 |
| `expertRating` | `float\|int\|null` | `未評価` | `expert_evaluations` の平均。算出方法（5項目平均の平均など）は B/D で確定。 |
| `generalRating` | `float\|int\|null` | `未評価` | `reviews.rating` の平均（対象ステータスは B/D/F で確認）。 |
| `reviewCount` | `int\|null` | 非表示 | 一般口コミ件数（対象ステータスを揃える）。 |
| `conditions` | `string[]` | `対応条件は確認中です` | カードに出す代表条件名。休業中カードでは表示されない。 |
| `favorited` | `bool` | 未登録表示 | ログイン会員は `favorites.user_id`、ゲストは `favorites.visitor_key` で判定。 |

### 休業中（`closed`）の扱い

- `status=closed` のカードは表示できます。
- 休業中カードでは `hours` / `schedule` / `conditions` は部品側で非表示になります（値はあっても問題ありません）。
- `status` が `public` / `closed` 以外（下書き・非公開など）は一覧に出さない想定です。

## `$totalCount` と `$searchError`

| 変数 | 例 | 表示の考え方 |
| --- | --- | --- |
| `$totalCount` | `24` | 通常結果の件数。`0` は「該当なし」。 |
| `$searchError` | `null` | 正常（0 件を含む）。 |
| `$searchError` | `true` | 失敗時の定型メッセージを表示。 |
| `$searchError` | `'キーワードは100文字以内で入力してください。'` | その文言を表示。 |

B チーム案:

- 検索成功時は `$totalCount` に件数、`$facilities` に配列（0 件なら空配列）を返す。
- 検索失敗時は例外を握りつぶして空配列にしない。D が失敗を判別できる結果（例外、Result オブジェクト、`error` 付き戻り値）を返す。
- `$searchError` がある場合、画面は 0 件表示ではなく失敗メッセージを優先する（D 側で分岐）。

## B チームの実装案

1. **D と名前を確定**: 特に `conditions`（条件・設備タグ）と `prefecture` / `categories` の値形式（code か id か）を先に決める。
2. **`FacilitiesTable` に検索 Finder を追加**: `findSearch(array $filters, array $context = [])` のような形で、公開/休業中の対象、絞り込み、並び順、ページングを担当する。
3. **選択肢取得を用意**: `$options` 用にカテゴリ・地域・サイズ・条件タグを返すメソッド（または各 Table の Finder）を用意する。
4. **カード用整形を用意**: Entity/配列から `facility_card.php` のキーへ変換する整形処理を用意する。N+1 を避けるため、一覧取得時に関連テーブルを `contain` / 集計する。
5. **G とテスト観点を共有**: 正常検索、0 件、無効な条件、営業中判定、お気に入り判定、休業中表示の期待値を共有する。

## 実装済みの B 側メソッドと D 側の呼び出し例

`src/Model/Table/FacilitiesTable.php` と補助クラス `src/Model/Facility/*` に、次のメソッドを追加しました。

| メソッド / クラス | 役割 |
| --- | --- |
| `findSearch(SelectQuery $query, array $filters = [], array $context = [])` | `Facilities.status` の絞り込み（公開相当 + 休業中）、`q` / `prefecture` / `categories` / `sizes` / `conditions` / `access` / `openNow` / `favorites` の絞り込み、並び順、関連の一括取得（`contain`）。絞り込みは `EXISTS` 副問合せで行い、行の重複を避ける。 |
| `countSearch(array $filters = [], array $context = []): int` | 条件に合う施設の総件数（`$totalCount` 用）。 |
| `normalizeSearchFilters(array $filters): array` | 検索条件の正規化（空白除去・重複除去・無効値の除外・`page` の丸め・地図の `lat` / `lng` / `range` の検証）。 |
| `getSearchOptions(): array` | `$options` 用の `prefecture` / `categories` / `sizes` / `conditions` / `access` の「値 => 表示名」。`prefecture` は `FacilityLocation::PREFECTURES` をそのまま返す。 |
| `getRatingSummary(string\|int $facilityId)` / `getRatingSummaries(array $facilityIds)` | 専門家 5 観点平均・総合平均、一般口コミ平均と件数を `status = 'published'` のみで一括集計（N+1 対策）。 |
| `formatSearchResults(iterable $facilities, array $context = []): array` | `facility_card.php` / `MapPins.php` のキーへ整形。DB の `published` をカード側の `public` に変換し、評価・お気に入り・営業時間文言・条件名を付ける。 |
| `getMapResults(array $filters = [], array $context = []): array` | 地図検索用。`facilities` / `totalCount` / `range` / `nextCount` / `outOfRangeCount` / `center` を返す。中心からの Haversine 距離で近い順に並べ、範囲外件数と 1 段階広げたときに増える件数を数える。 |
| `App\Model\Facility\FacilityHours` | 当日の `facility_special_hours`（臨時休業・特別営業）を最優先し、通常は `facility_opening_hours` の当日曜日＋祝日 `7` から `hours` / `isOpen` / `schedule` を生成。 |
| `App\Model\Facility\FacilityDistance` | 2 点間の直線距離（km）を Haversine 公式で計算。座標の検査は `FacilityLocation` を使う。 |

CakePHP 5 のカスタム Finder は **名前付き引数** で呼びます。

```php
// D チームの Controller 例（疑似コード：/search）
$facilitiesTable = $this->fetchTable('Facilities');
$options = $facilitiesTable->getSearchOptions();
$filters = $facilitiesTable->normalizeSearchFilters($this->request->getQueryParams());
$context = [
    'now' => new DateTimeImmutable(),       // openNow / カードの営業時間判定用
    'isHoliday' => false,                   // 祝日判定（D 側で設定）
    'userId' => $this->Authentication->getIdentity()?->get('id'),
    'visitorKey' => $this->request->getCookie('visitor_key'),
];

$query = $facilitiesTable->find('search', filters: $filters, context: $context);
$totalCount = $facilitiesTable->countSearch($filters, $context);
$facilities = $facilitiesTable->formatSearchResults(
    $query->limit(12)->page($filters['page'])->all(),
    $context,
);

$this->set(compact('filters', 'options', 'facilities', 'totalCount', 'searchError'));
```

```php
// D チームの Controller 例（疑似コード：/map）
$filters = $facilitiesTable->normalizeSearchFilters($this->request->getQueryParams());
$context = [
    'now' => new DateTimeImmutable(),
    'userId' => $this->Authentication->getIdentity()?->get('id'),
    'visitorKey' => $this->request->getCookie('visitor_key'),
];
$map = $facilitiesTable->getMapResults($filters, $context);
// $map['facilities'], $map['totalCount'], $map['range'], $map['nextCount'] を
// templates/Pages/map.php へ渡す（MapPins::numbered() は最大 100 件まで）。
```

実装の前提・未確定点:

- 対象ステータスは `FacilitiesTable::SEARCH_STATUSES = ['published', 'public', 'closed']` です。**DB とバリデーションは `published`、C 部品と `src/View/FacilityStatuses.php` は `public`** なので、整形時に `public` へ変換しています。どちらを正にするかは D・F と確認が必要です。
- `prefecture` は `FacilityLocation::PREFECTURES`（`'01'`〜`'47'`）を正とし、都道府県名も受け取ってコードへ変換します。DB の `facility_locations.prefecture` にコードが入る前提です。
- `sizes` は `facility_dog_sizes.is_allowed = true` を必須条件にしています（許可されていないサイズは絞り込まない）。
- `categories` / `sizes` / `conditions` は code と id の両方を受け付ける仮実装です（確定後に片方へ絞ります）。
- `openNow` は `$context['now']`（または `date` + `time` / `dayOfWeek` + `time`）で判定し、祝日は `isHoliday` または `dayOfWeek = 7` で扱います。
- `favorites` は `$context['userId']` / `$context['visitorKey']` のどちらも無いとき、0 件になるようにしています。
- `sort=rating` は専門家 5 観点平均と一般口コミ平均の合算降順、`sort=relevance` は `q` の一致位置（施設名 > 説明 > その他）のスコア降順です。
- `imageStock` の判定元が未確定のため、当面 `false` を返しています（F・D と確認が必要です）。
- 検索失敗時の `$searchError` の組み立ては D 側の担当です。B 側は例外を握りつぶしません。

## D チームへの確認依頼

- `conditions` のクエリ名をこのまま採用してよいか（`amenities` に変える場合は C 部品も同時変更）。
- `prefecture` / `categories` / `sizes` / `conditions` / `access` の値を「code」で統一するか、「id」で統一するか。
- `facilities.status` を `published` にするか `public` にするか（`FacilitiesTable` のバリデーションと C 部品 / `FacilityStatuses` が食い違っています）。
- `favorites=1` のとき、ゲストは `visitor_key` を D が `$context` で渡す想定でよいか。
- 検索失敗時の戻り値形式（例外を投げる / `['error' => ...]` を返す / Result 型）をどれにするか。
- 1 ページ件数（12 件案）と `sort` の許可値・デフォルト値。
- `$totalCount` を部品に渡す場所（`search_empty` / 件数表示 / ページング）を画面本体でどう置くか。

## C チームへの確認依頼

- `conditions` を正式なクエリ名として採用してよいか（`amenities` 案が残る場合は部品側の参照名変更が必要）。
- `$options['prefecture']` の値形式（都道府県コード/slug/id）が決まったら、チップ表示例の確認をお願いしたい。
- `imageStock` の判定元が未確定のため、当面 `false` でも表示崩れがないか確認したい。
