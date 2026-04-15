<?php
/**
 * Template Name: 会社概要
 */
get_header(); ?>

<div class="page-hero">
  <div class="page-hero__inner">
    <h1 class="page-hero__title">会社概要</h1>
    <nav class="breadcrumb" aria-label="パンくずリスト">
      <ol class="breadcrumb__list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
        <li aria-current="page">会社概要</li>
      </ol>
    </nav>
  </div>
</div>

<div class="page-content">
  <div class="page-content__inner">

    <!-- ===== 代表挨拶 ===== -->
    <section class="company-section">
      <h2 class="company-section__title">代表挨拶</h2>
      <div class="president-message">
        <div class="president-message__photo">
          <!-- TODO: 代表者の写真 -->
          <div class="president-message__photo-placeholder">代表者写真</div>
        </div>
        <div class="president-message__body">
          <!-- TODO: 代表挨拶テキスト -->
          <p class="placeholder-note">代表挨拶のテキストをここに入れる</p>
          <p class="president-message__name">代表取締役 <strong><!-- TODO: 社長名 --></strong></p>
        </div>
      </div>
    </section>

    <!-- ===== 経営理念 ===== -->
    <section class="company-section company-section--philosophy">
      <h2 class="company-section__title">経営理念</h2>
      <div class="philosophy-wrap">
        <div class="philosophy-diagram">
          <!-- QCDサークル図（TOPと共通） -->
          <div class="philosophy-diagram__circles">
            <div class="philosophy-circle philosophy-circle--q">
              <span class="philosophy-circle__letter">Q</span>
              <span class="philosophy-circle__label">Quality<br>品質</span>
            </div>
            <div class="philosophy-circle philosophy-circle--c">
              <span class="philosophy-circle__letter">C</span>
              <span class="philosophy-circle__label">Cost<br>コスト</span>
            </div>
            <div class="philosophy-circle philosophy-circle--d">
              <span class="philosophy-circle__letter">D</span>
              <span class="philosophy-circle__label">Delivery<br>納期</span>
            </div>
          </div>
        </div>
        <div class="philosophy-text">
          <!-- TODO: 社長と共同作成後にテキストを差し替え -->
          <p class="placeholder-note">経営理念のテキストをここに入れる（社長と共同作成）</p>
        </div>
      </div>
    </section>

    <!-- ===== SDGs への取り組み ===== -->
    <section class="company-section">
      <h2 class="company-section__title">SDGsへの取り組み</h2>
      <div class="sdgs-block">
        <div class="sdgs-block__icons">
          <!-- TODO: 該当するSDGsアイコン画像に差し替え -->
          <div class="sdgs-block__icons-placeholder">SDGsアイコン</div>
        </div>
        <div class="sdgs-block__text">
          <!-- TODO: 取り組み内容テキスト -->
          <p class="placeholder-note">SDGsの取り組み内容をここに入れる</p>
        </div>
      </div>
    </section>

    <!-- ===== 会社情報 ===== -->
    <section class="company-section">
      <h2 class="company-section__title">会社情報</h2>
      <table class="company-table">
        <tbody>
          <tr>
            <th>社名</th>
            <td>東和機電工業株式会社</td>
          </tr>
          <tr>
            <th>設立</th>
            <td><!-- TODO: 設立年月日 --></td>
          </tr>
          <tr>
            <th>代表者</th>
            <td>代表取締役 <!-- TODO: 社長名 --></td>
          </tr>
          <tr>
            <th>所在地</th>
            <td>〒<!-- TODO: 郵便番号 --> 岐阜県<!-- TODO: 住所 --></td>
          </tr>
          <tr>
            <th>TEL</th>
            <td><a href="tel:000-000-0000">000-000-0000</a></td>
          </tr>
          <tr>
            <th>事業内容</th>
            <td><!-- TODO: 事業内容 --></td>
          </tr>
          <tr>
            <th>資本金</th>
            <td><!-- TODO: 資本金 --></td>
          </tr>
          <tr>
            <th>従業員数</th>
            <td><!-- TODO: 従業員数 --></td>
          </tr>
          <tr>
            <th>取引銀行</th>
            <td><!-- TODO: 取引銀行 --></td>
          </tr>
        </tbody>
      </table>
    </section>

    <!-- ===== 沿革 ===== -->
    <section class="company-section">
      <h2 class="company-section__title">沿革</h2>
      <dl class="company-history">
        <!-- TODO: 沿革データを入れる -->
        <div class="company-history__item">
          <dt><!-- TODO: 年月 --></dt>
          <dd><!-- TODO: 出来事 --></dd>
        </div>
        <div class="company-history__item">
          <dt><!-- TODO: 年月 --></dt>
          <dd><!-- TODO: 出来事 --></dd>
        </div>
      </dl>
      <p class="placeholder-note" style="margin-top:16px;">沿革データを入れてください</p>
    </section>

    <!-- ===== アクセス ===== -->
    <section class="company-section">
      <h2 class="company-section__title">アクセス</h2>
      <div class="access-block">
        <address class="access-block__address">
          〒<!-- TODO: 郵便番号 --> 岐阜県<!-- TODO: 住所 --><br>
          TEL: <a href="tel:000-000-0000">000-000-0000</a>
        </address>
        <div class="access-map">
          <!-- TODO: Google Maps 埋め込みコードをここに貼る -->
          <div class="access-map__embed placeholder-note">
            Google マップ埋め込み予定
          </div>
        </div>
      </div>
    </section>

    <!-- ===== お問い合わせ CTA ===== -->
    <div class="company-contact-cta">
      <p>会社概要に関するお問い合わせはこちら</p>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary">お問い合わせはこちら</a>
    </div>

  </div>
</div>

<?php get_footer(); ?>
