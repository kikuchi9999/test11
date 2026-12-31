<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.8
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

/*
 * Configure paths required to find CakePHP + general filepath constants
 */
require __DIR__ . DIRECTORY_SEPARATOR . 'paths.php';

/*
 * Bootstrap CakePHP.
 *
 * Does the various bits of setup that CakePHP needs to do.
 * This includes:
 *
 * - Registering the CakePHP autoloader.
 * - Setting the default application paths.
 */
require CORE_PATH . 'config' . DS . 'bootstrap.php';

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Configure\Engine\PhpConfig;
use Cake\Database\Type\StringType;
use Cake\Database\TypeFactory;
use Cake\Datasource\ConnectionManager;
use Cake\Error\ErrorTrap;
use Cake\Error\ExceptionTrap;
use Cake\Http\ServerRequest;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\Mailer\TransportFactory;
use Cake\Routing\Router;
use Cake\Utility\Security;

/**
 * Load global functions.
 */
require CAKE . 'functions.php';

/*
 * See https://github.com/josegonzalez/php-dotenv for API details.
 *
 * Uncomment block of code below if you want to use `.env` file during development.
 * You should copy `config/.env.example` to `config/.env` and set/modify the
 * variables as required.
 *
 * The purpose of the .env file is to emulate the presence of the environment
 * variables like they would be present in production.
 *
 * If you use .env files, be careful to not commit them to source control to avoid
 * security risks. See https://github.com/josegonzalez/php-dotenv#general-security-information
 * for more information for recommended practices.
*/
// if (!env('APP_NAME') && file_exists(CONFIG . '.env')) {
//     $dotenv = new \josegonzalez\Dotenv\Loader([CONFIG . '.env']);
//     $dotenv->parse()
//         ->putenv()
//         ->toEnv()
//         ->toServer();
// }

/*
 * Read configuration file and inject configuration into various
 * CakePHP classes.
 *
 * By default there is only one configuration file. It is often a good
 * idea to create multiple configuration files, and separate the configuration
 * that changes from configuration that does not. This makes deployment simpler.
 */
try {
    Configure::config('default', new PhpConfig());
    Configure::load('app', 'default', false);
} catch (\Exception $e) {
    exit($e->getMessage() . "\n");
}

/*
 * Load an environment local configuration file to provide overrides to your configuration.
 * Notice: For security reasons app_local.php **should not** be included in your git repo.
 */
if (file_exists(CONFIG . 'app_local.php')) {
    Configure::load('app_local', 'default');
}

/*
 * When debug = true the metadata cache should only last
 * for a short time.
 */
if (Configure::read('debug')) {
    Configure::write('Cache._cake_model_.duration', '+2 minutes');
    Configure::write('Cache._cake_core_.duration', '+2 minutes');
    // disable router cache during development
    Configure::write('Cache._cake_routes_.duration', '+2 seconds');
}

/*
 * Set the default server timezone. Using UTC makes time calculations / conversions easier.
 * Check https://php.net/manual/en/timezones.php for list of valid timezone strings.
 */
date_default_timezone_set(Configure::read('App.defaultTimezone'));

/*
 * Configure the mbstring extension to use the correct encoding.
 */
mb_internal_encoding(Configure::read('App.encoding'));

/*
 * Set the default locale. This controls how dates, number and currency is
 * formatted and sets the default language to use for translations.
 */
ini_set('intl.default_locale', Configure::read('App.defaultLocale'));

/*
 * Register application error and exception handlers.
 */
(new ErrorTrap(Configure::read('Error')))->register();
(new ExceptionTrap(Configure::read('Error')))->register();

/*
 * Include the CLI bootstrap overrides.
 */
if (PHP_SAPI === 'cli') {
    require CONFIG . 'bootstrap_cli.php';
}

/*
 * Set the full base URL.
 * This URL is used as the base of all absolute links.
 */
$fullBaseUrl = Configure::read('App.fullBaseUrl');
if (!$fullBaseUrl) {
    /*
     * When using proxies or load balancers, SSL/TLS connections might
     * get terminated before reaching the server. If you trust the proxy,
     * you can enable `$trustProxy` to rely on the `X-Forwarded-Proto`
     * header to determine whether to generate URLs using `https`.
     *
     * See also https://book.cakephp.org/4/en/controllers/request-response.html#trusting-proxy-headers
     */
    $trustProxy = false;

    $s = null;
    if (env('HTTPS') || ($trustProxy && env('HTTP_X_FORWARDED_PROTO') === 'https')) {
        $s = 's';
    }

    $httpHost = env('HTTP_HOST');
    if (isset($httpHost)) {
        $fullBaseUrl = 'http' . $s . '://' . $httpHost;
    }
    unset($httpHost, $s);
}
if ($fullBaseUrl) {
    Router::fullBaseUrl($fullBaseUrl);
}
unset($fullBaseUrl);

Cache::setConfig(Configure::consume('Cache'));
ConnectionManager::setConfig(Configure::consume('Datasources'));
TransportFactory::setConfig(Configure::consume('EmailTransport'));
Mailer::setConfig(Configure::consume('Email'));
Log::setConfig(Configure::consume('Log'));
Security::setSalt(Configure::consume('Security.salt'));

/*
 * Setup detectors for mobile and tablet.
 * If you don't use these checks you can safely remove this code
 * and the mobiledetect package from composer.json.
 */
ServerRequest::addDetector('mobile', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isMobile();
});
ServerRequest::addDetector('tablet', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isTablet();
});

/*
 * You can enable default locale format parsing by adding calls
 * to `useLocaleParser()`. This enables the automatic conversion of
 * locale specific date formats. For details see
 * @link https://book.cakephp.org/4/en/core-libraries/internationalization-and-localization.html#parsing-localized-datetime-data
 */
// \Cake\Database\TypeFactory::build('time')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('date')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetime')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestamp')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetimefractional')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestampfractional')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('datetimetimezone')
//    ->useLocaleParser();
// \Cake\Database\TypeFactory::build('timestamptimezone')
//    ->useLocaleParser();

/*
 * Custom Inflector rules, can be set to correctly pluralize or singularize
 * table, model, controller names or whatever other string is passed to the
 * inflection functions.
 */
//Inflector::rules('plural', ['/^(inflect)or$/i' => '\1ables']);
//Inflector::rules('irregular', ['red' => 'redlings']);
//Inflector::rules('uninflected', ['dontinflectme']);

// set a custom date and time format
// see https://book.cakephp.org/4/en/core-libraries/time.html#setting-the-default-locale-and-format-string
// and https://unicode-org.github.io/icu/userguide/format_parse/datetime/#datetime-format-syntax
//\Cake\I18n\FrozenDate::setToStringFormat('dd.MM.yyyy');
//\Cake\I18n\FrozenTime::setToStringFormat('dd.MM.yyyy HH:mm');

$arrayKen = array("","北海道","青森県","岩手県","宮城県","秋田県","山形県","福島県","茨城県","栃木県","群馬県","埼玉県","千葉県","東京都","神奈川県","新潟県","富山県","石川県","福井県","山梨県","長野県","岐阜県","静岡県","愛知県","三重県","滋賀県","京都府","大阪府","兵庫県","奈良県","和歌山県","鳥取県","島根県","岡山県","広島県","山口県","徳島県","香川県","愛媛県","高知県","福岡県","佐賀県","長崎県","熊本県","大分県","宮崎県","鹿児島県","沖縄県");	
Configure::write('KEN_ARRAY', $arrayKen);

$arrayBosyuu = array(
'1' => '一般のみ',
'2' => '会員のみ',
'3' => '一般／会員共通',
'4' => '一般／会員共通（会員優待あり）'
);
Configure::write('BOSYUU_ARRAY', $arrayBosyuu);

$arrayGyousyu = array(
'1' =>'製造',
'2' =>'サービス',
'3' =>'その他'
);
Configure::write('GYOUSYU_ARRAY', $arrayGyousyu);

$arrayHoukokusyo = array(
'1' =>'本会合',
'2' =>'幹事会'
);
Configure::write('HOUKOKUSYO_ARRAY', $arrayHoukokusyo);

$arrayToFlg = array(
'1' =>'追加配信先にのみ送信',
'2' =>'重複していない会員及び追加配信先に送信する',
'3' =>'すべての会員及び追加配信先に送信する'
);
Configure::write('TOFLG_ARRAY', $arrayToFlg);

$arrayChiiki = array('アジア','太洋州','北米','中南米','欧州','中東','アフリカ');
Configure::write('CHIIKI_ARRAY', $arrayChiiki);

$arrayChiiki01 = array('インド','インドネシア','カンボジア','北朝鮮','シンガポール','スリランカ','タイ','大韓民国（韓国）','台湾','中華人民共和国（中国）','香港','マカオ','ネパール','パキスタン','バングラデシュ','東ティモール','フィリピン','ブータン','ブルネイ','ベトナム','マレーシア','ミャンマー','モルディブ','モンゴル','ラオス');
Configure::write('CHIIKI01_ARRAY', $arrayChiiki01);

$arrayChiiki02 = array('オーストラリア','キリバス','サモア','ソロモン','ツバル','トンガ','ナウル','ニューカレドニア','ニュージーランド','バヌアツ','パプアニューギニア','パラオ','フィジー','マーシャル','ミクロネシア');
Configure::write('CHIIKI02_ARRAY', $arrayChiiki02);

$arrayChiiki03 = array('アメリカ合衆国（米国）','北マリアナ諸島','グアム','ハワイ','カナダ');
Configure::write('CHIIKI03_ARRAY', $arrayChiiki03);

$arrayChiiki04 = array('アルゼンチン','アンティグア・バーブーダ','ウルグアイ','エクアドル','エルサルバドル','ガイアナ','キューバ','グアテマラ','グレナダ','コスタリカ','コロンビア','ジャマイカ','スリナム','セントクリストファー・ネーヴィス','セントビンセント','セントルシア','チリ','ドミニカ','ドミニカ共和国','トリニダード・トバゴ','ニカラグア','ハイチ','パナマ','バハマ','パラグアイ','バルバドス','ブラジル','ベネズエラ','ベリーズ','ペルー','ボリビア','ホンジュラス','メキシコ');
Configure::write('CHIIKI04_ARRAY', $arrayChiiki04);

$arrayChiiki05 = array('アイスランド','アイルランド','アゼルバイジャン','アルバニア','アルメニア','アンドラ','イタリア','ウクライナ','ウズベキスタン','英国','ジブラルタル','エストニア','オーストリア','オランダ','カザフスタン','キプロス','ギリシャ','キルギス','グルジア','クロアチア','サンマリノ','スイス','スウェーデン','スペイン','スロバキア','スロベニア','セルビア','モンテネグロ','タジキスタン','チェコ','デンマーク','ドイツ','トルクメニスタン','ノルウェー','バチカン','ハンガリー','フィンランド','フランス','ブルガリア','ベラルーシ','ベルギー','ボスニア・ヘルツェゴビナ','ポーランド','ポルトガル','マケドニア（旧ユーゴスラビア共和国）','マルタ','モナコ','モルドバ','ラトビア','リトアニア','リヒテンシュタイン','ルクセンブルク','ルーマニア','ロシア');
Configure::write('CHIIKI05_ARRAY', $arrayChiiki05);

$arrayChiiki06 = array('アフガニスタン','アラブ首長国連邦','イエメン','イスラエル','イラク','イラン','オマーン','カタール','クウェート','サウジアラビア','シリア','トルコ','バーレーン','ヨルダン','レバノン');
Configure::write('CHIIKI06_ARRAY', $arrayChiiki06);

$arrayChiiki07 = array('アルジェリア','アンゴラ','ウガンダ','エジプト','エチオピア','エリトリア','ガーナ','カーボヴェルデ','ガボン','カメルーン','ガンビア','ギニア','ギニアビサウ','ケニア','コートジボワール','コモロ','コンゴ共和国','コンゴ民主共和国','サントメ・プリンシペ','ザンビア','シエラレオネ','ジブチ','ジンバブエ','スーダン','スワジランド','赤道ギニア','セーシェル','セネガル','ソマリア','タンザニア','チャド','中央アフリカ','チュニジア','トーゴ','ナイジェリア','ナミビア','ニジェール','西サハラ','ブルキナファソ','ブルンジ','ベナン','ボツワナ','マダガスカル','マラウイ','マリ','南アフリカ共和国','モザンビーク','モーリシャス','モーリタニア','モロッコ','リビア','リベリア','ルワンダ','レソト','南スーダン');
Configure::write('CHIIKI07_ARRAY', $arrayChiiki07);


define('FULL_PATH', "/josa_admin/");	

//アップロードフォルダーパス
define('HOUKOKUS_ATTACHED_PATH', "/www/josa_houkoku_attached/");	//報告書
define('HOUKOKUS_ATTACHED_URL', "/josa_houkoku_attached/");	//報告書

//define('MAIL_ATTACHED_PATH', "/virtual/service/josa.or.jp/http/cake_1.3.9/josa/admin/mail_attached/");				//メール
define('MAIL_ATTACHED_PATH', "/virtual/143.125.247.152/home/cake_1.3.9/josa/admin/mail_attached/");				//メール
define('MAIL_ATTACHED_URL', "/admin/static/");				//メール
	
// メール送信設定
$smtpOptions = array('port'=> 25, 'host' => 'localhost', 'timeout' => 30);
Configure::write('_J_SEND_MAIL_SMTP', $smtpOptions);
//Configure::write('_J_SEND_MAIL_DELIVERY', 'smtp'); // phpのmail関数を使用する場合は、mail に変更
Configure::write('_J_SEND_MAIL_DELIVERY', 'mail'); // 
Configure::write('_J_SEND_MAIL_XMAILER', ''); // mailのヘッダー情報に書き出されるxMailer デフォルトだとcakephpになってしまうため、書き換え
Configure::write('_J_SEND_MAIL_FROM', '海外邦人安全協会<josa@josa.or.jp>');
Configure::write('_J_SEND_MAIL_SUBJECT1', '[海外邦人安全協会]メーリングリスト');
Configure::write('_J_SEND_MAIL_SUBJECT2', '[海外邦人安全協会]海外安全情報');
Configure::write('_J_SEND_MAIL_SUBJECT3', '[海外邦人安全協会]パスワード問合せ');


Configure::write('_J_KAIZYOU_NAME', 'トナカイ神田タワービル２階　２０１号室');
Configure::write('_J_KAIZYOU_ADDRESS', '東京都千代田区神田東松下町１２番地１');
