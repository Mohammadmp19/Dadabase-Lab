## 2024-05-22 - Infinite Loop in Production Code
**Learning:** Found a critical bug in `جدول محصول/show.php` where `if ($_SERVER['REQUEST_METHOD']='GET')` creates an infinite update/redirect loop. This also causes a SQL Injection vulnerability and unnecessary database writes on every page load.
**Action:** Always check assignment vs comparison in conditionals. For performance, broken logic is often the biggest bottleneck.
