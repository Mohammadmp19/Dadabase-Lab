## 2024-05-23 - [O(N^2) Nested Loop in Comment Processing]
**Learning:** The legacy codebase used a nested `foreach` loop (O(N^2)) to group threaded comments, which scales poorly with the number of comments.
**Action:** Replace nested loops with a two-pass O(N) approach using hash maps (associative arrays) to group items by parent ID.
