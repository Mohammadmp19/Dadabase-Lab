## 2024-05-23 - Legacy Loop Behavior
**Learning:** Legacy PHP `foreach` loops in this codebase operate on a copy of the array; internal modifications (like `unset`) do not alter the current loop iteration sequence, though they affect the resulting array. This means elements removed during iteration are still visited by the loop if they haven't been visited yet.
**Action:** When refactoring legacy loops to other languages or algorithms, carefully verify if the loop operates on a snapshot or live data.
