## 2024-05-23 - Infinite Redirect Loops in Legacy PHP
**Learning:** Legacy PHP files often use `if ($_SERVER['REQUEST_METHOD']='GET')` (assignment instead of comparison) combined with `header("Location: ...")`, causing infinite redirect loops on every page load.
**Action:** Always check for `isset($_GET['id'])` or specific action parameters before executing state-changing logic or redirects in GET requests.

## 2024-05-23 - HTML Comments masking PHP execution
**Learning:** Wrapping PHP `include` statements in HTML comments (`<!-- <?php include(...) ?> -->`) does NOT prevent PHP execution, but it hides the output (CSS/JS) from the browser, breaking the UI while still running server-side logic.
**Action:** When debugging "broken styles" or "missing scripts", check if the `<head>` includes are accidentally commented out.
