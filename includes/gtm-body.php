<?php
// Zuvio Global School - Google Tag Manager (Body Noscript Iframe)
// Prevents duplicate output and guarantees exclusion from /admin/* routes.
if (!defined('ZUVIO_GTM_BODY_RENDERED')) {
    $__gtm_uri = $_SERVER['REQUEST_URI'] ?? '';
    $__gtm_is_admin = (strpos($__gtm_uri, '/admin') === 0) || (isset($page_slug) && strpos((string)$page_slug, 'admin-') === 0);
    if (!$__gtm_is_admin) {
        define('ZUVIO_GTM_BODY_RENDERED', true);
?>
<!-- Google Tag Manager (noscript) -->
<noscript>
  <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K9SLLCS8"
  height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<?php
    }
}
