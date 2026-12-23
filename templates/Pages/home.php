<?php
/**
 * イヌノコトのトップページ（SCR-001）。
 * 一覧データや遷移先は仮のものを含みます。各チームとの仕様確認後に合わせます。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'トップページ | イヌノコト');
$this->assign('navCurrent', 'top');
$this->Html->css('top', ['block' => true]);
$this->Html->meta('description', '愛犬と一緒に安心して出かけられる場所を探せる、イヌノコト。');
?>

<div class="top-page">
    <section class="top-hero" aria-labelledby="top-hero-title">
        <div class="top-hero__content">
            <p class="top-hero__eyebrow">GOOD PLACES, TOGETHER.</p>
            <h1 class="top-hero__title" id="top-hero-title">
                愛犬と、迷わず。<br>
                安心して出かけよう。
            </h1>
            <p class="top-hero__lead">
                犬が入れる、その先へ。同伴条件も、営業時間も。<br>
                あなたと愛犬にやさしいお店を見つけよう。
            </p>

            <form
                class="top-search"
                method="get"
                action="<?= $this->Url->build('/search') ?>"
                role="search"
            >
                <label class="top-search__label" for="top-keyword">お店を検索</label>
                <div class="top-search__controls">
                    <input
                        class="top-search__input"
                        id="top-keyword"
                        name="q"
                        type="search"
                        placeholder="店名・キーワード（例：カフェ テラス）"
                    >
                    <button class="top-search__submit" type="submit">検索</button>
                </div>
                <p class="top-search__hint">
                    スペースで区切ると、複数のキーワードで検索できます。
                </p>
            </form>
        </div>

        <div class="top-hero__visual" role="img" aria-label="愛犬と出かける人のイメージ">
            <span class="top-hero__image-note">写真はイメージです</span>
            <p class="top-hero__message">
                犬にも、人にも、心地よく。<br>
                <small>同伴条件 × 有識者の評価</small>
            </p>
        </div>
    </section>

    <section class="top-notice" aria-label="お知らせ">
        <h2 class="top-notice__heading">お知らせ</h2>
        <p class="top-notice__body">最新のお知らせをここに表示します。</p>
        <!-- URLは仮置きです。ルート確定後に変更します。 -->
        <a class="top-notice__link" href="<?= $this->Url->build('/notices') ?>">
            お知らせ一覧を見る
        </a>
    </section>

    <section class="top-discovery" aria-labelledby="top-discovery-title">
        <h2 class="top-discovery__heading" id="top-discovery-title">施設の探し方</h2>

        <a class="top-discovery-card top-discovery-card--map"
           href="<?= $this->Url->build('/map') ?>">
            <span class="top-discovery-card__visual" aria-hidden="true">地図で探す</span>
            <span class="top-discovery-card__title">地図から探す</span>
            <span class="top-discovery-card__description">
                現在地のまわりのお店を、地図で直感的に。
            </span>
            <span class="top-discovery-card__arrow" aria-hidden="true">→</span>
        </a>

        <a class="top-discovery-card top-discovery-card--list"
           href="<?= $this->Url->build('/search') ?>">
            <span class="top-discovery-card__visual" aria-hidden="true">リストから探す</span>
            <span class="top-discovery-card__title">リストから探す</span>
            <span class="top-discovery-card__description">
                一覧で並べて、情報を比べながら。
            </span>
            <span class="top-discovery-card__arrow" aria-hidden="true">→</span>
        </a>

        <a class="top-discovery-card top-discovery-card--ai"
           href="<?= $this->Url->build('/chat') ?>">
            <span class="top-discovery-card__visual" aria-hidden="true">AIと探す</span>
            <span class="top-discovery-card__title">AIに聞く</span>
            <span class="top-discovery-card__description">
                「大型犬と入れるテラス席のカフェ」のように文章で。
            </span>
            <span class="top-discovery-card__arrow" aria-hidden="true">→</span>
        </a>
    </section>

    <ul class="top-benefits" aria-label="検索でできること">
        <li class="top-benefits__item">犬のサイズ・同伴条件から探せる</li>
        <li class="top-benefits__item">営業時間・定休日もひと目で</li>
        <li class="top-benefits__item">有識者の評価を参考にできる</li>
    </ul>

    <section class="top-lower" aria-label="おすすめ情報">
        <section class="top-expert" aria-labelledby="top-expert-title">
            <p class="top-section-eyebrow">EXPERT PICKS</p>
            <h2 class="top-section-title" id="top-expert-title">
                有識者の評価が高いお店
            </h2>
            <p class="top-section-description">
                JDLI認定資格を運営が確認した有識者の評価です。
            </p>

            <!-- 以下はモックの表示例です。施設データ連携後に差し替えます。 -->
            <ol class="top-expert-list"
                aria-label="有識者評価施設ランキング（表示例）">
                <li class="top-expert-list__item">
                    <span class="top-expert-list__rank">1</span>
                    <span class="top-expert-list__image" aria-hidden="true">施設写真</span>
                    <span class="top-expert-list__details">
                        <strong>森のよりみちロッジ</strong>
                        <small>宿泊施設・軽井沢町</small>
                    </span>
                    <span class="top-expert-list__rating">
                        <strong>4.5</strong><small>2件</small>
                    </span>
                </li>
                <li class="top-expert-list__item">
                    <span class="top-expert-list__rank">2</span>
                    <span class="top-expert-list__image" aria-hidden="true">施設写真</span>
                    <span class="top-expert-list__details">
                        <strong>犬とアトリエ</strong>
                        <small>その他・武蔵野市</small>
                    </span>
                    <span class="top-expert-list__rating">
                        <strong>4.5</strong><small>1件</small>
                    </span>
                </li>
                <li class="top-expert-list__item">
                    <span class="top-expert-list__rank">3</span>
                    <span class="top-expert-list__image" aria-hidden="true">施設写真</span>
                    <span class="top-expert-list__details">
                        <strong>みなとテラスキッチン</strong>
                        <small>レストラン・横浜市</small>
                    </span>
                    <span class="top-expert-list__rating">
                        <strong>4.4</strong><small>1件</small>
                    </span>
                </li>
                <li class="top-expert-list__item">
                    <span class="top-expert-list__rank">4</span>
                    <span class="top-expert-list__image" aria-hidden="true">施設写真</span>
                    <span class="top-expert-list__details">
                        <strong>つきのわ珈琲</strong>
                        <small>カフェ・目黒区</small>
                    </span>
                    <span class="top-expert-list__rating">
                        <strong>4.4</strong><small>1件</small>
                    </span>
                </li>
                <li class="top-expert-list__item">
                    <span class="top-expert-list__rank">5</span>
                    <span class="top-expert-list__image" aria-hidden="true">施設写真</span>
                    <span class="top-expert-list__details">
                        <strong>そらの丘パーク</strong>
                        <small>公園・千葉市</small>
                    </span>
                    <span class="top-expert-list__rating">
                        <strong>4.4</strong><small>1件</small>
                    </span>
                </li>
            </ol>
            <p class="top-expert__note">※施設名・評価は画面モックの表示例です。</p>
        </section>

        <div class="top-promos">
            <section class="top-promo top-promo--ai" aria-labelledby="top-ai-title">
                <p class="top-section-eyebrow">YOUR OUTING ASSISTANT</p>
                <h2 class="top-promo__title" id="top-ai-title">
                    どこに行こう？<br>まずは、話してみよう。
                </h2>
                <p>「雨の日に、大型犬と行けるカフェ」あなたと愛犬に合う場所を一緒に。</p>
                <a class="top-promo__link" href="<?= $this->Url->build('/chat') ?>">
                    AIとおでかけ先を探す
                </a>
            </section>

            <section class="top-promo top-promo--quiz" aria-labelledby="top-quiz-title">
                <p class="top-section-eyebrow">LEARN ABOUT YOUR BEST FRIEND</p>
                <h2 class="top-promo__title" id="top-quiz-title">
                    知るほど、もっと。<br>犬との毎日が豊かに。
                </h2>
                <p>犬の歴史から、一緒に暮らすヒントまで。全10問のわんこ知識チェック。</p>
                <a class="top-promo__link" href="<?= $this->Url->build('/quiz') ?>">
                    わんこ知識チェックに挑戦
                </a>
            </section>

            <!-- 施設IDの送信先・パラメーター名はDチーム確認後に合わせます。 -->
            <form class="top-facility-id"
                  method="get"
                  action="<?= $this->Url->build('/facilities') ?>">
                <div class="top-facility-id__content">
                    <strong>施設IDで開く</strong>
                    <label for="facility-id">施設ID</label>
                    <small>店舗のQRコードが読み取れない場合はこちら</small>
                </div>
                <input class="top-facility-id__input"
                       id="facility-id"
                       name="id"
                       inputmode="numeric"
                       placeholder="例：1001">
                <button class="top-facility-id__submit" type="submit">開く</button>
            </form>
        </div>
    </section>

    <section class="top-idea" aria-labelledby="top-idea-title">
        <p class="top-section-eyebrow">OUR IDEA</p>
        <h2 class="top-section-title" id="top-idea-title">
            「入れる場所」から、「安心できる場所」へ。
        </h2>
        <p>
            おでかけ前の小さな不安を減らし、犬も飼い主も、
            自分に合った場所を選べるサービスを目指しています。
        </p>
        <ol class="top-idea__steps">
            <li><strong>01 探す</strong><span>地図・リスト・店名検索・絞り込み</span></li>
            <li><strong>02 知る</strong><span>営業時間・定休日・同伴条件・電話</span></li>
            <li><strong>03 評価する</strong><span>利用者の評価・有識者評価</span></li>
            <li><strong>04 管理する</strong><span>休業中はチェックひとつで非公開</span></li>
        </ol>
    </section>
</div>
