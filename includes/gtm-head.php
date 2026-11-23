<?php
// Zuvio Global School - Google Tag Manager (Head Script)
// Prevents duplicate container loading and guarantees exclusion from /admin/* routes.
if (!defined('ZUVIO_GTM_HEAD_RENDERED')) {
    $__gtm_uri = $_SERVER['REQUEST_URI'] ?? '';
    $__gtm_is_admin = (strpos($__gtm_uri, '/admin') === 0) || (isset($page_slug) && strpos((string)$page_slug, 'admin-') === 0);
    if (!$__gtm_is_admin) {
        define('ZUVIO_GTM_HEAD_RENDERED', true);
?>
<!-- Google Tag Manager -->
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-K9SLLCS8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<!-- End Google Tag Manager -->
<?php
    }
}
