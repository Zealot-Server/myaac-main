<?php
define('MYAAC', true);
define('SYSTEM', dirname(__DIR__) . '/system/');
define('LIBS', SYSTEM . 'libs/');
define('BASE_URL', 'https://www.zealot.website/');
define('PAGE', 'news');
$config = [
  'charset' => 'utf-8',
  'recaptcha_enabled' => false,
  'google_analytics_id' => 'G-VW890MBQTD',
];
class FakeTwig
{
  public function render($name)
  {
    return $name;
  }
}
$twig = new FakeTwig();
require SYSTEM . 'functions.php';
require_once SYSTEM . 'libs/zealot/seo.php';
function checkSeo($ok, $message)
{
  if (!$ok) {
    throw new RuntimeException($message);
  }
}
$_GET = [];
$head = template_header();
checkSeo(
  str_contains($head, '<link rel="canonical" href="https://www.zealot.website/"'),
  'homepage canonical missing'
);
checkSeo(str_contains($head, 'application/ld+json'), 'site-name schema missing');
checkSeo(str_contains($head, 'index, follow'), 'homepage should be indexable');
checkSeo(
  template_ga_code() === 'google_analytics.html.twig',
  'analytics should be available on public landing pages'
);
$_GET = ['token' => 'secret-token'];
$head = template_header();
checkSeo(str_contains($head, 'noindex, follow'), 'sensitive parameter must not be indexed');
checkSeo(!str_contains($head, 'secret-token'), 'sensitive parameter leaked into metadata');
checkSeo(template_ga_code() === '', 'analytics must not run on parameterized pages');
checkSeo(
  zealotSeoMetadata('accountmanagement', [])['indexable'] === false,
  'account pages must not be indexed'
);
checkSeo(
  zealotSeoMetadata('downloadclient', ['subtopic' => 'downloadclient'])['indexable'] === true,
  'download page must be indexable'
);
checkSeo(
  zealotSeoMetadata('downloadclient', ['downloadclient' => ''])['indexable'] === true,
  'legacy public route must be indexable'
);
checkSeo(
  zealotSeoMetadata('downloadclient', ['downloadclient' => '', 'token' => 'secret'])[
    'indexable'
  ] === false,
  'legacy route with extra parameters must not be tracked'
);
checkSeo(
  zealotSeoMetadata('news', ['subtopic' => 'news', 'p' => 'secret-token'])['indexable'] === false,
  'ambiguous routes must not be tracked'
);
echo "SEO metadata and analytics eligibility validated\n";
