## 2024-05-23 - Environment Limitations & Code Patterns
**Learning:** The environment lacks PHP CLI, making local script verification impossible. The codebase uses procedural PHP with `mysqli` and often has raw SQL queries.
**Action:** Rely on careful static analysis and logic verification. Ensure SQL is safe and logic accounts for PHP version behavior (though version is unknown, assume standard behavior).

## 2024-05-23 - Performance Anti-Pattern: O(N^2) Tree Building
**Learning:** `تمرین 8/index.php` builds a comment tree using nested loops over the same array, checking every comment against every other comment to find replies.
**Action:** Replace with a two-pass O(N) approach using a hash map to group replies by parent ID.
