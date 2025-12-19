## 2024-05-23 - Infinite Redirect and Write Loop
**Learning:** Found a catastrophic performance anti-pattern where an assignment operator (`=`) was used instead of comparison (`==`) in a conditional check for request method (`if ($_SERVER['REQUEST_METHOD']='GET')`).
**Impact:** This caused the code block to execute on *every* request, triggering a database UPDATE (often with empty/invalid data) and a `header("Location: ...")` redirect to the same page, resulting in an infinite loop that hammers the server and database.
**Action:** Always verify conditional logic, especially when it involves state-changing operations like database writes or redirects. Use strict comparison (`===`) where possible.
